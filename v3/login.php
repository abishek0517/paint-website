<?php
session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

if (!empty($_SESSION['user_id'])) {
  redirect('dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_check($_POST['csrf'] ?? '')) {
    $error = 'Your session expired. Please try again.';
  } else {
    $username = clean_input($_POST['username'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    $pdo = db();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && (int) $user['is_active'] === 0) {
      $error = 'This account has been deactivated. Contact us if you believe this is a mistake.';
    } elseif ($user && password_verify($password, $user['password_hash'])) {
      session_regenerate_id(true);
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['username'] = $user['username'];

      $pdo->prepare('UPDATE users SET last_login_at = NOW() WHERE id = ?')->execute([$user['id']]);

      if ((int) $user['must_reset'] === 1) {
        redirect('reset_password.php?first=1');
      }
      redirect('dashboard.php');
    }

    if ($error === '') {
      $error = 'Incorrect username or password.';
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
  <title>Manufacturer Login — Reefcoating.com</title>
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
    <section class="hero login-hero">
      <canvas id="paint-trail" aria-hidden="true"></canvas>
      <div class="container login-hero-inner">
        <div class="drop-bounce" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C8 8 4 11.5 4 15a8 8 0 0 0 16 0c0-3.5-4-7-8-13z"/></svg>
        </div>
        <span class="eyebrow">Manufacturer Portal</span>
        <h1>Log in to your <span class="gradient-text">account.</span></h1>
        <p class="lead">Use the username and password sent to you by email after approval. Stir the canvas above while you're at it.</p>

        <div class="tilt-wrap">
          <div class="rainbow-frame tilt<?php echo $error ? ' has-error' : ''; ?>">
            <form class="auth-card" method="POST" action="login.php" novalidate>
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
              <p class="auth-links"><a href="forgot_password.php">Forgot your password?</a></p>
            </form>
          </div>
        </div>
      </div>
    </section>
  </main>

  <?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
