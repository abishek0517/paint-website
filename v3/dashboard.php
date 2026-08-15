<?php
session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

$user = require_login(db());
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Manufacturer Dashboard — Reefcoating.com</title>
  <meta name="theme-color" content="#0a0a0f" />
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath fill='%2329e0c6' d='M12 2C8 8 4 11.5 4 15a8 8 0 0 0 16 0c0-3.5-4-7-8-13z'/%3E%3C/svg%3E" />
  <link rel="stylesheet" href="css/style.css?v=<?php echo @filemtime(__DIR__ . '/css/style.css'); ?>" />
</head>
<body>

  <div id="ambient-bg" aria-hidden="true"></div>
  <div id="ambient-fade" aria-hidden="true"></div>
  <div id="grain"></div>

  <?php $activeNav = ''; require __DIR__ . '/header.php'; ?>

  <main>
    <section class="page-hero reveal">
      <span class="eyebrow">Manufacturer Portal</span>
      <h1>Welcome back, <span class="gradient-text"><?php echo htmlspecialchars($user['username']); ?></span>.</h1>
      <p class="lead">You're logged in as a registered paint manufacturer. About and Services are now unlocked in the navigation above.</p>
    </section>

    <section class="page-section">
      <div class="container" style="max-width:520px;">
        <div class="chip-group reveal">
          <h4>Account</h4>
          <div class="chip-list">
            <span class="chip"><?php echo htmlspecialchars($user['email']); ?></span>
            <span class="chip">Member since <?php echo htmlspecialchars(date('M Y', strtotime($user['created_at']))); ?></span>
          </div>
        </div>
      </div>
    </section>
  </main>

  <?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
