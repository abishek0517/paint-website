<?php
session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/mailer.php';

$sent = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_check($_POST['csrf'] ?? '')) {
    $error = 'Your session expired. Please try again.';
  } else {
    $email = clean_input($_POST['email'] ?? '');

    if (!is_valid_email($email)) {
      $error = 'Please enter a valid email address.';
    } else {
      $pdo = db();
      $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
      $stmt->execute([$email]);
      $user = $stmt->fetch();

      // Always show the same success message whether or not the account
      // exists, so this can't be used to probe which emails are registered.
      if ($user) {
        $token = make_token();
        $pdo->prepare('UPDATE users SET reset_token = ?, reset_expires = DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE id = ?')
          ->execute([$token, $user['id']]);

        $resetUrl = SITE_URL . '/reset_password.php?token=' . $token;
        $body = '<p>We received a request to reset your Reefcoating.com password.</p>'
          . '<p><a href="' . htmlspecialchars($resetUrl) . '" style="background:#8b5cf6;color:#fff;padding:12px 24px;border-radius:999px;text-decoration:none;font-weight:bold;">Reset Password</a></p>'
          . '<p style="margin-top:20px;font-size:13px;color:#888;">This link expires in 1 hour. If you didn\'t request this, you can ignore this email.</p>';
        send_mail($user['email'], $user['username'], 'Reset your Reefcoating.com password', email_wrapper('Password Reset', $body));
      }

      $sent = true;
    }
  }
}

$csrf = csrf_token();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Forgot Password — Reefcoating.com</title>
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
      <h1>Reset your password.</h1>
      <p class="lead">Enter the email address on file and we'll send you a reset link.</p>
    </section>

    <section class="page-section">
      <div class="container">
        <?php if ($sent): ?>
          <div class="auth-card reveal" style="text-align:center;">
            <p>If that email address is registered, a reset link has been sent. It expires in 1 hour.</p>
            <p class="auth-links"><a href="login.php">Back to login</a></p>
          </div>
        <?php else: ?>
          <form class="auth-card reveal" method="POST" action="forgot_password.php" novalidate>
            <?php if ($error): ?>
              <div class="form-alert"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($csrf); ?>" />
            <div class="form-group">
              <label for="email">Email address</label>
              <input type="email" id="email" name="email" autocomplete="email" required />
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">Send Reset Link</button>
            <p class="auth-links"><a href="login.php">Back to login</a></p>
          </form>
        <?php endif; ?>
      </div>
    </section>
  </main>

  <?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
