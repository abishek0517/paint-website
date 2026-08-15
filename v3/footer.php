<?php $loggedIn = !empty($_SESSION['user_id']); ?>
  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <a href="index.php" class="logo">
            <span class="logo-mark"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C8 8 4 11.5 4 15a8 8 0 0 0 16 0c0-3.5-4-7-8-13z"/></svg></span>
            Reefcoating<span>.com</span>
          </a>
          <p>Turning unwanted paint stock into a responsible, closed-loop supply chain for manufacturers worldwide.</p>
        </div>
        <div class="footer-col">
          <h4>Navigate</h4>
          <ul>
            <li><a href="index.php">Home</a></li>
            <?php if ($loggedIn): ?>
              <li><a href="about.php">About</a></li>
              <li><a href="services.php">Services</a></li>
            <?php else: ?>
              <li><a href="#" data-locked="true">About</a></li>
              <li><a href="#" data-locked="true">Services</a></li>
            <?php endif; ?>
          </ul>
        </div>
        <div class="footer-col">
          <h4><?php echo $loggedIn ? 'Account' : 'Access'; ?></h4>
          <ul>
            <li><a href="contact.php">Contact</a></li>
            <?php if ($loggedIn): ?>
              <li><a href="dashboard.php">My Account</a></li>
              <li><a href="logout.php">Log Out</a></li>
            <?php else: ?>
              <li><a href="login.php">Log In</a></li>
              <li><a href="mailto:b.sankar.uk@gmail.com">b.sankar.uk@gmail.com</a></li>
            <?php endif; ?>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; 2026 Reefcoating.com. All rights reserved.</p>
        <p>Sustainable · Cost-Effective · Social Impact · Global Reach</p>
      </div>
    </div>
  </footer>

  <?php if (!$loggedIn): ?>
  <div id="lock-modal" class="modal-overlay">
    <div class="modal" role="dialog" aria-modal="true" aria-labelledby="lock-modal-title" aria-describedby="lock-modal-desc" tabindex="-1">
      <button class="modal-close" aria-label="Close">✕</button>
      <div class="modal-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="11" width="16" height="10" rx="2"></rect><path d="M8 11V7a4 4 0 0 1 8 0v4"></path></svg>
      </div>
      <h3 id="lock-modal-title">Restricted Access</h3>
      <p id="lock-modal-desc">This section is available only to registered Paint &amp; Paint-related Raw Material Manufacturers and authorized users. Eligible manufacturers can request access below.</p>
      <div class="modal-actions">
        <a class="btn btn-primary" href="contact.php">Request Access</a>
        <button class="btn btn-ghost modal-dismiss">Close</button>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <a href="admin_login.php" class="admin-entry" aria-label="Admin" title="Admin"></a>

  <script src="js/main.js?v=<?php echo @filemtime(__DIR__ . '/js/main.js'); ?>"></script>
