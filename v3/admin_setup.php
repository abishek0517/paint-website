<?php
session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

$pdo = db();
$alreadySetUp = (int) $pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn() > 0;

$error = '';
$done = false;

if (!$alreadySetUp && $_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_check($_POST['csrf'] ?? '')) {
    $error = 'Your session expired. Please try again.';
  } else {
    $username = clean_input($_POST['username'] ?? '');
    $email = clean_input($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['confirm'] ?? '');

    if ($username === '' || !is_valid_email($email)) {
      $error = 'Please enter a username and a valid email address.';
    } elseif (strlen($password) < 8) {
      $error = 'Password must be at least 8 characters.';
    } elseif ($password !== $confirm) {
      $error = 'Passwords do not match.';
    } else {
      // Re-check under the wire to avoid a race creating two admins.
      $stillEmpty = (int) $pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn() === 0;
      if (!$stillEmpty) {
        redirect('admin_login.php');
      }
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $pdo->prepare('INSERT INTO admins (username, email, password_hash) VALUES (?, ?, ?)')
        ->execute([$username, $email, $hash]);
      $done = true;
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
  <title>Admin Setup — Reefcoating.com</title>
  <meta name="theme-color" content="#fbf9f6" />
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath fill='%2329e0c6' d='M12 2C8 8 4 11.5 4 15a8 8 0 0 0 16 0c0-3.5-4-7-8-13z'/%3E%3C/svg%3E" />
  <link rel="stylesheet" href="css/style.css?v=<?php echo @filemtime(__DIR__ . '/css/style.css'); ?>" />
</head>
<body>

  <div id="ambient-bg" aria-hidden="true"></div>
  <div id="ambient-fade" aria-hidden="true"></div>
  <div id="grain"></div>

  <header class="site-header">
    <div class="container header-inner">
      <a href="index.php" class="logo">
        <span class="logo-mark"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C8 8 4 11.5 4 15a8 8 0 0 0 16 0c0-3.5-4-7-8-13z"/></svg></span>
        Reefcoating<span>.com</span>
      </a>
      <nav class="nav" aria-label="Primary">
        <a href="index.php" class="nav-link">Home</a>
      </nav>
    </div>
  </header>

  <main>
    <section class="page-hero reveal" style="padding-bottom:20px;">
      <span class="eyebrow">Admin Setup</span>
      <h1><?php echo $alreadySetUp ? 'Already set up.' : 'Create the admin account.'; ?></h1>
      <p class="lead">
        <?php echo $alreadySetUp
          ? 'An admin account already exists for this site.'
          : 'This one-time form only works while no admin account exists yet.'; ?>
      </p>
    </section>

    <section class="page-section">
      <div class="container">
        <?php if ($alreadySetUp): ?>
          <div class="auth-card reveal" style="text-align:center;">
            <p class="auth-links"><a href="admin_login.php">Go to admin login</a></p>
          </div>
        <?php elseif ($done): ?>
          <div class="auth-card reveal" style="text-align:center;">
            <div class="form-success">Admin account created.</div>
            <p class="auth-links"><a href="admin_login.php">Log in now</a></p>
          </div>
        <?php else: ?>
          <form class="auth-card reveal" method="POST" action="admin_setup.php" novalidate>
            <?php if ($error): ?>
              <div class="form-alert"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($csrf); ?>" />
            <div class="form-group">
              <label for="username">Admin username</label>
              <input type="text" id="username" name="username" autocomplete="username" required />
            </div>
            <div class="form-group">
              <label for="email">Admin email</label>
              <input type="email" id="email" name="email" autocomplete="email" required />
            </div>
            <div class="form-group">
              <label for="password">Password</label>
              <div class="password-field">
                <input type="password" id="password" name="password" autocomplete="new-password" minlength="8" required />
                <button type="button" class="password-toggle" data-target="password" aria-label="Show password"></button>
              </div>
            </div>
            <div class="form-group">
              <label for="confirm">Confirm password</label>
              <div class="password-field">
                <input type="password" id="confirm" name="confirm" autocomplete="new-password" minlength="8" required />
                <button type="button" class="password-toggle" data-target="confirm" aria-label="Show password"></button>
              </div>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">Create Admin Account</button>
          </form>
        <?php endif; ?>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container">
      <div class="footer-bottom">
        <p>&copy; 2026 Reefcoating.com. All rights reserved.</p>
      </div>
    </div>
  </footer>

  <script src="js/main.js?v=<?php echo @filemtime(__DIR__ . '/js/main.js'); ?>"></script>
</body>
</html>
