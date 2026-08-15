<?php
session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

$pdo = db();
$error = '';
$user = null;
$viaToken = false;

$token = $_GET['token'] ?? $_POST['token'] ?? '';

if ($token !== '') {
  $viaToken = true;
  $stmt = $pdo->prepare('SELECT * FROM users WHERE reset_token = ? AND reset_expires > NOW() LIMIT 1');
  $stmt->execute([$token]);
  $user = $stmt->fetch();

  if (!$user) {
    $error = 'This reset link is invalid or has expired. Please request a new one.';
  }
} elseif (!empty($_SESSION['user_id'])) {
  $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
  $stmt->execute([$_SESSION['user_id']]);
  $user = $stmt->fetch();
} else {
  redirect('login.php');
}

$done = false;

if ($user && $_SERVER['REQUEST_METHOD'] === 'POST' && !$error) {
  $password = (string) ($_POST['password'] ?? '');
  $confirm = (string) ($_POST['confirm'] ?? '');

  if (strlen($password) < 8) {
    $error = 'Password must be at least 8 characters.';
  } elseif ($password !== $confirm) {
    $error = 'Passwords do not match.';
  } else {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $pdo->prepare('UPDATE users SET password_hash = ?, must_reset = 0, reset_token = NULL, reset_expires = NULL WHERE id = ?')
      ->execute([$hash, $user['id']]);

    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $done = true;
  }
}

if ($done) {
  redirect('dashboard.php');
}

$csrf = csrf_token();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Reset Password — Reefcoating.com</title>
  <meta name="theme-color" content="#0a0a0f" />
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath fill='%2329e0c6' d='M12 2C8 8 4 11.5 4 15a8 8 0 0 0 16 0c0-3.5-4-7-8-13z'/%3E%3C/svg%3E" />
  <link rel="stylesheet" href="css/style.css?v=<?php echo @filemtime(__DIR__ . '/css/style.css'); ?>" />
</head>
<body>

  <div id="ambient-bg" aria-hidden="true"></div>
  <div id="ambient-fade" aria-hidden="true"></div>
  <div id="grain"></div>

  <?php require __DIR__ . '/header.php'; ?>

  <main>
    <section class="page-hero reveal" style="padding-bottom:20px;">
      <span class="eyebrow">Manufacturer Portal</span>
      <h1>Choose a new password.</h1>
      <p class="lead"><?php echo $viaToken ? 'Set a new password for your account below.' : 'This is your first login — please set a password only you know.'; ?></p>
    </section>

    <section class="page-section">
      <div class="container">
        <?php if ($error && !$user): ?>
          <div class="auth-card reveal" style="text-align:center;">
            <div class="form-alert"><?php echo htmlspecialchars($error); ?></div>
            <p class="auth-links"><a href="forgot_password.php">Request a new reset link</a></p>
          </div>
        <?php else: ?>
          <form class="auth-card reveal" method="POST" action="reset_password.php<?php echo $viaToken ? '?token=' . htmlspecialchars($token) : ''; ?>" novalidate>
            <?php if ($error): ?>
              <div class="form-alert"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($csrf); ?>" />
            <?php if ($viaToken): ?><input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>" /><?php endif; ?>
            <div class="form-group">
              <label for="password">New password</label>
              <div class="password-field">
                <input type="password" id="password" name="password" autocomplete="new-password" minlength="8" required />
                <button type="button" class="password-toggle" data-target="password" aria-label="Show password"></button>
              </div>
            </div>
            <div class="form-group">
              <label for="confirm">Confirm new password</label>
              <div class="password-field">
                <input type="password" id="confirm" name="confirm" autocomplete="new-password" minlength="8" required />
                <button type="button" class="password-toggle" data-target="confirm" aria-label="Show password"></button>
              </div>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">Set Password</button>
          </form>
        <?php endif; ?>
      </div>
    </section>
  </main>

  <?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
