<?php
// Include after session_start(). Optionally set $activeNav before including
// (one of 'home' | 'about' | 'services' | 'contact') to highlight that item.
$loggedIn = !empty($_SESSION['user_id']);
$activeNav = $activeNav ?? '';

function nav_class($key, $activeNav) {
  return 'nav-link' . ($key === $activeNav ? ' active' : '');
}
?>
  <header class="site-header">
    <div class="container header-inner">
      <a href="index.php" class="logo">
        <span class="logo-mark"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C8 8 4 11.5 4 15a8 8 0 0 0 16 0c0-3.5-4-7-8-13z"/></svg></span>
        Reefcoating<span>.com</span>
      </a>
      <nav class="nav" aria-label="Primary">
        <a href="index.php" class="<?php echo nav_class('home', $activeNav); ?>">Home</a>

        <?php if ($loggedIn): ?>
          <a href="about.php" class="<?php echo nav_class('about', $activeNav); ?>">About</a>
          <a href="services.php" class="<?php echo nav_class('services', $activeNav); ?>">Services</a>
        <?php else: ?>
          <a href="#" class="nav-link locked" data-locked="true" aria-label="About (restricted)">
            About
            <svg class="lock-badge" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="11" width="16" height="10" rx="2"></rect><path d="M8 11V7a4 4 0 0 1 8 0v4"></path></svg>
          </a>
          <a href="#" class="nav-link locked" data-locked="true" aria-label="Services (restricted)">
            Services
            <svg class="lock-badge" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="11" width="16" height="10" rx="2"></rect><path d="M8 11V7a4 4 0 0 1 8 0v4"></path></svg>
          </a>
        <?php endif; ?>

        <a href="contact.php" class="<?php echo nav_class('contact', $activeNav); ?>">Contact</a>

        <?php if ($loggedIn): ?>
          <a href="logout.php" class="<?php echo nav_class('logout', $activeNav); ?>">Log Out</a>
          <a href="dashboard.php" class="nav-cta">My Account</a>
        <?php else: ?>
          <a href="login.php" class="<?php echo nav_class('login', $activeNav); ?>">Log In</a>
          <a href="contact.php" class="nav-cta">Request Access</a>
        <?php endif; ?>
      </nav>
      <button class="nav-toggle" aria-label="Toggle menu" aria-expanded="false"><span></span></button>
    </div>
  </header>
