<?php
require_once __DIR__ . '/mailer.php';

function make_token() {
  return bin2hex(random_bytes(32));
}

function make_password($length = 12) {
  $lower = 'abcdefghjkmnpqrstuvwxyz'; // no i, l, o (readability)
  $upper = 'ABCDEFGHJKMNPQRSTUVWXYZ';
  $digits = '23456789'; // no 0, 1
  $symbols = '!@#$%&*';
  $all = $lower . $upper . $digits . $symbols;

  $password = [
    $lower[random_int(0, strlen($lower) - 1)],
    $upper[random_int(0, strlen($upper) - 1)],
    $digits[random_int(0, strlen($digits) - 1)],
    $symbols[random_int(0, strlen($symbols) - 1)],
  ];

  for ($i = count($password); $i < $length; $i++) {
    $password[] = $all[random_int(0, strlen($all) - 1)];
  }

  shuffle($password);
  return implode('', $password);
}

function slugify_username($base) {
  $slug = strtolower(trim($base));
  $slug = preg_replace('/[^a-z0-9]+/', '.', $slug);
  $slug = trim($slug, '.');
  if ($slug === '') $slug = 'manufacturer';
  return $slug;
}

function make_unique_username($pdo, $baseName, $email) {
  $base = slugify_username($baseName);
  if ($base === 'manufacturer' || strlen($base) < 3) {
    $base = slugify_username(explode('@', $email)[0]);
  }

  $candidate = $base;
  $suffix = 0;
  $stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE username = ?');

  while (true) {
    $stmt->execute([$candidate]);
    if ((int) $stmt->fetchColumn() === 0) {
      return $candidate;
    }
    $suffix++;
    $candidate = $base . $suffix;
  }
}

function clean_input($value) {
  return htmlspecialchars(trim((string) $value), ENT_QUOTES, 'UTF-8');
}

function is_valid_email($email) {
  return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function redirect($path) {
  header('Location: ' . $path);
  exit;
}

function csrf_token() {
  if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = make_token();
  }
  return $_SESSION['csrf'];
}

function csrf_check($token) {
  return isset($_SESSION['csrf']) && is_string($token) && hash_equals($_SESSION['csrf'], $token);
}

/**
 * Call at the top of any page that requires a logged-in user. Redirects to
 * login.php if not authenticated, or to reset_password.php if the account
 * still has a forced password reset pending (so a first-time user can't
 * wander off to About/Services before actually setting their own password).
 * Returns the user row on success.
 */
function require_login($pdo) {
  if (empty($_SESSION['user_id'])) {
    redirect('login.php');
  }

  $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
  $stmt->execute([$_SESSION['user_id']]);
  $user = $stmt->fetch();

  if (!$user || (int) $user['is_active'] === 0) {
    redirect('logout.php');
  }

  $currentScript = basename($_SERVER['SCRIPT_NAME']);
  if ((int) $user['must_reset'] === 1 && $currentScript !== 'reset_password.php') {
    redirect('reset_password.php?first=1');
  }

  return $user;
}

/**
 * Call at the top of any admin-only page. Redirects to admin_login.php if
 * not authenticated as an admin. Returns the admin row on success.
 */
function require_admin($pdo) {
  if (empty($_SESSION['admin_id'])) {
    redirect('admin_login.php');
  }

  $stmt = $pdo->prepare('SELECT * FROM admins WHERE id = ? LIMIT 1');
  $stmt->execute([$_SESSION['admin_id']]);
  $admin = $stmt->fetch();

  if (!$admin) {
    redirect('admin_logout.php');
  }

  return $admin;
}

/**
 * Approves a pending login_requests row: creates the user account with a
 * random temporary password, marks the request approved, and emails the
 * requester their credentials. Shared by the emailed-link flow
 * (admin_decision.php) and the admin dashboard (admin_action.php).
 * Returns ['username' => ..., 'password' => ...] on success, or null if the
 * request was not pending (already handled).
 */
function approve_login_request($pdo, $requestId) {
  $stmt = $pdo->prepare("SELECT * FROM login_requests WHERE id = ? AND status = 'pending' LIMIT 1");
  $stmt->execute([$requestId]);
  $request = $stmt->fetch();
  if (!$request) return null;

  $username = make_unique_username($pdo, $request['contact_name'], $request['email']);
  $password = make_password(12);
  $passwordHash = password_hash($password, PASSWORD_DEFAULT);

  $pdo->beginTransaction();
  try {
    $pdo->prepare(
      'INSERT INTO users (request_id, username, email, password_hash, must_reset) VALUES (?, ?, ?, ?, 1)'
    )->execute([$request['id'], $username, $request['email'], $passwordHash]);

    $pdo->prepare("UPDATE login_requests SET status = 'approved', decided_at = NOW() WHERE id = ?")
      ->execute([$request['id']]);

    $pdo->commit();
  } catch (Exception $e) {
    $pdo->rollBack();
    throw $e;
  }

  $loginUrl = SITE_URL . '/login.php';
  $body = '<p>Your request for manufacturer access to Reefcoating.com has been approved.</p>'
    . '<table style="width:100%;border-collapse:collapse;margin:16px 0;">'
    . '<tr><td style="padding:6px 0;color:#666;">Username</td><td style="padding:6px 0;"><strong>' . htmlspecialchars($username) . '</strong></td></tr>'
    . '<tr><td style="padding:6px 0;color:#666;">Temporary password</td><td style="padding:6px 0;"><strong>' . htmlspecialchars($password) . '</strong></td></tr>'
    . '</table>'
    . '<p><a href="' . htmlspecialchars($loginUrl) . '" style="background:#8b5cf6;color:#fff;padding:12px 24px;border-radius:999px;text-decoration:none;font-weight:bold;">Log In</a></p>'
    . '<p style="margin-top:20px;font-size:13px;color:#888;">For security, please log in and reset your password as soon as possible.</p>';

  send_mail($request['email'], $request['contact_name'], 'Your Reefcoating.com access has been approved', email_wrapper('Access Approved', $body));

  return ['username' => $username, 'password' => $password, 'request' => $request];
}

/**
 * Rejects a pending login_requests row and notifies the requester. Returns
 * the request row on success, or null if it was not pending.
 */
function reject_login_request($pdo, $requestId) {
  $stmt = $pdo->prepare("SELECT * FROM login_requests WHERE id = ? AND status = 'pending' LIMIT 1");
  $stmt->execute([$requestId]);
  $request = $stmt->fetch();
  if (!$request) return null;

  $pdo->prepare("UPDATE login_requests SET status = 'rejected', decided_at = NOW() WHERE id = ?")->execute([$request['id']]);

  $body = '<p>Thank you for your interest in Reefcoating.com.</p>'
    . '<p>After review, we are unable to grant manufacturer access at this time.</p>';
  send_mail($request['email'], $request['contact_name'], 'Your Reefcoating.com access request', email_wrapper('Access Request Update', $body));

  return $request;
}
