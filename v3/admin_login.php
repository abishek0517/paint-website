<?php
session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

$pdo = db();

if (!empty($_SESSION['admin_id'])) {
  redirect('admin_dashboard.php');
}

if ((int) $pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn() === 0) {
  redirect('admin_setup.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_check($_POST['csrf'] ?? '')) {
    $error = 'Your session expired. Please try again.';
  } else {
    $username = clean_input($_POST['username'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    $stmt = $pdo->prepare('SELECT * FROM admins WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
      session_regenerate_id(true);
      $_SESSION['admin_id'] = $admin['id'];
      $_SESSION['admin_username'] = $admin['username'];
      $pdo->prepare('UPDATE admins SET last_login_at = NOW() WHERE id = ?')->execute([$admin['id']]);
      redirect('admin_dashboard.php');
    }

    $error = 'Incorrect username or password.';
  }
}

$csrf = csrf_token();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Login — Reefcoating.com</title>
  <meta name="theme-color" content="#fbf9f6" />
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath fill='%238b5cf6' d='M12 2C8 8 4 11.5 4 15a8 8 0 0 0 16 0c0-3.5-4-7-8-13z'/%3E%3C/svg%3E" />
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
      <span class="eyebrow">Admin</span>
      <h1>Admin sign in.</h1>
      <p class="lead">Internal access only — manage manufacturer access requests and accounts.</p>
    </section>

    <section class="page-section">
      <div class="container">
        <form class="auth-card reveal" method="POST" action="admin_login.php" novalidate>
          <?php if ($error): ?>
            <div class="form-alert"><?php echo htmlspecialchars($error); ?></div>
          <?php endif; ?>
          <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($csrf); ?>" />
          <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" autocomplete="username" required />
          </div>
          <div class="form-group">
            <label for="password">Password</label>
            <div class="password-field">
              <input type="password" id="password" name="password" autocomplete="current-password" required />
              <button type="button" class="password-toggle" data-target="password" aria-label="Show password"></button>
            </div>
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">Log In</button>
        </form>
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
