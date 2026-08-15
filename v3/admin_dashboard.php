<?php
session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

$pdo = db();
$admin = require_admin($pdo);
$csrf = csrf_token();

$pending = $pdo->query("SELECT * FROM login_requests WHERE status = 'pending' ORDER BY created_at DESC")->fetchAll();
$decided = $pdo->query("SELECT * FROM login_requests WHERE status != 'pending' ORDER BY decided_at DESC")->fetchAll();
$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Dashboard — Reefcoating.com</title>
  <meta name="theme-color" content="#fbf9f6" />
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath fill='%238b5cf6' d='M12 2C8 8 4 11.5 4 15a8 8 0 0 0 16 0c0-3.5-4-7-8-13z'/%3E%3C/svg%3E" />
  <link rel="stylesheet" href="css/style.css?v=<?php echo @filemtime(__DIR__ . '/css/style.css'); ?>" />
</head>
<body>

  <div id="ambient-bg" aria-hidden="true"></div>
  <div id="ambient-fade" aria-hidden="true"></div>
  <div id="grain"></div>
  <div id="admin-status"></div>

  <header class="site-header">
    <div class="container header-inner">
      <a href="index.php" class="logo">
        <span class="logo-mark"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C8 8 4 11.5 4 15a8 8 0 0 0 16 0c0-3.5-4-7-8-13z"/></svg></span>
        Reefcoating<span>.com</span>
      </a>
      <nav class="nav" aria-label="Primary">
        <a href="index.php" class="nav-link">Home</a>
        <a href="admin_logout.php" class="nav-link">Log Out</a>
      </nav>
    </div>
  </header>

  <main>
    <section class="page-hero reveal" style="padding-bottom:20px;">
      <span class="eyebrow">Admin Dashboard</span>
      <h1>Welcome, <span class="gradient-text"><?php echo htmlspecialchars($admin['username']); ?></span>.</h1>
      <p class="lead">Review manufacturer access requests and manage registered accounts.</p>
    </section>

    <section class="page-section">
      <div class="container">
        <div class="section-head reveal">
          <span class="eyebrow">Pending Requests</span>
          <h2><?php echo count($pending); ?> awaiting review</h2>
        </div>

        <?php if (!$pending): ?>
          <p class="empty-state">No pending requests right now.</p>
        <?php else: ?>
          <div class="table-scroll reveal">
            <table class="admin-table">
              <thead>
                <tr><th>Company</th><th>Contact</th><th>Email</th><th>Phone</th><th>Submitted</th><th>Message</th><th>Actions</th></tr>
              </thead>
              <tbody>
                <?php foreach ($pending as $r): ?>
                <tr>
                  <td><?php echo htmlspecialchars($r['company_name']); ?></td>
                  <td><?php echo htmlspecialchars($r['contact_name']); ?></td>
                  <td><?php echo htmlspecialchars($r['email']); ?></td>
                  <td><?php echo htmlspecialchars($r['phone'] ?: '—'); ?></td>
                  <td><?php echo htmlspecialchars(date('d M Y, H:i', strtotime($r['created_at']))); ?></td>
                  <td style="max-width:220px;"><?php echo $r['message'] ? htmlspecialchars(mb_strimwidth($r['message'], 0, 80, '…')) : '—'; ?></td>
                  <td>
                    <div class="admin-actions-cell">
                      <form method="POST" action="admin_action.php">
                        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($csrf); ?>" />
                        <input type="hidden" name="request_id" value="<?php echo (int) $r['id']; ?>" />
                        <input type="hidden" name="action" value="approve" />
                        <button type="submit" class="btn btn-sm" style="background:var(--c4);color:#fff;">Approve</button>
                      </form>
                      <form method="POST" action="admin_action.php">
                        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($csrf); ?>" />
                        <input type="hidden" name="request_id" value="<?php echo (int) $r['id']; ?>" />
                        <input type="hidden" name="action" value="reject" />
                        <button type="submit" class="btn btn-sm" style="background:var(--c1);color:#fff;">Reject</button>
                      </form>
                    </div>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <section class="page-section alt">
      <div class="container">
        <div class="section-head reveal">
          <span class="eyebrow">Recent Decisions</span>
          <h2>All approved / rejected</h2>
        </div>

        <?php if (!$decided): ?>
          <p class="empty-state">No decisions yet.</p>
        <?php else: ?>
          <div class="table-scroll reveal">
            <table class="admin-table">
              <thead>
                <tr><th>Company</th><th>Contact</th><th>Email</th><th>Status</th><th>Decided</th></tr>
              </thead>
              <tbody>
                <?php foreach ($decided as $r): ?>
                <tr>
                  <td><?php echo htmlspecialchars($r['company_name']); ?></td>
                  <td><?php echo htmlspecialchars($r['contact_name']); ?></td>
                  <td><?php echo htmlspecialchars($r['email']); ?></td>
                  <td><span class="badge <?php echo htmlspecialchars($r['status']); ?>"><?php echo htmlspecialchars($r['status']); ?></span></td>
                  <td><?php echo $r['decided_at'] ? htmlspecialchars(date('d M Y, H:i', strtotime($r['decided_at']))) : '—'; ?></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <section class="page-section">
      <div class="container">
        <div class="section-head reveal">
          <span class="eyebrow">Registered Users</span>
          <h2><?php echo count($users); ?> manufacturer account<?php echo count($users) === 1 ? '' : 's'; ?></h2>
        </div>

        <?php if (!$users): ?>
          <p class="empty-state">No registered users yet.</p>
        <?php else: ?>
          <div class="table-scroll reveal">
            <table class="admin-table">
              <thead>
                <tr><th>Username</th><th>Email</th><th>Joined</th><th>Last Login</th><th>Status</th><th>Actions</th></tr>
              </thead>
              <tbody>
                <?php foreach ($users as $u): $active = (int) $u['is_active'] === 1; ?>
                <tr>
                  <td><?php echo htmlspecialchars($u['username']); ?></td>
                  <td><?php echo htmlspecialchars($u['email']); ?></td>
                  <td><?php echo htmlspecialchars(date('d M Y', strtotime($u['created_at']))); ?></td>
                  <td><?php echo $u['last_login_at'] ? htmlspecialchars(date('d M Y, H:i', strtotime($u['last_login_at']))) : 'Never'; ?></td>
                  <td><span class="badge <?php echo $active ? 'approved' : 'rejected'; ?>"><?php echo $active ? 'Active' : 'Deactivated'; ?></span></td>
                  <td>
                    <form method="POST" action="admin_action.php">
                      <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($csrf); ?>" />
                      <input type="hidden" name="user_id" value="<?php echo (int) $u['id']; ?>" />
                      <input type="hidden" name="action" value="<?php echo $active ? 'deactivate_user' : 'activate_user'; ?>" />
                      <button type="submit" class="btn btn-sm" style="background:<?php echo $active ? 'var(--c1)' : 'var(--c4)'; ?>;color:#fff;">
                        <?php echo $active ? 'Deactivate' : 'Activate'; ?>
                      </button>
                    </form>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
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
  <script>
    (function () {
      var statusEl = document.getElementById('admin-status');
      if (!statusEl) return;
      var params = new URLSearchParams(window.location.search);
      var messages = {
        approved: { text: 'Request approved — credentials emailed to the requester.', type: 'success' },
        rejected: { text: 'Request rejected — requester notified.', type: 'success' },
        deactivated: { text: 'Account deactivated — that user can no longer log in.', type: 'success' },
        activated: { text: 'Account re-activated.', type: 'success' },
        error: { text: 'That action could not be processed.', type: 'alert' }
      };
      var shown = ['approved', 'rejected', 'deactivated', 'activated', 'error'].filter(function (k) { return params.has(k); });
      shown.forEach(function (key) {
        var info = messages[key];
        var toast = document.createElement('div');
        toast.className = 'form-toast ' + info.type;
        toast.setAttribute('role', 'status');
        toast.textContent = info.text;
        statusEl.appendChild(toast);
        setTimeout(function () {
          toast.classList.add('leaving');
          setTimeout(function () { toast.remove(); }, 250);
        }, 5000);
      });
      if (shown.length) {
        var cleanUrl = new URL(window.location.href);
        shown.forEach(function (k) { cleanUrl.searchParams.delete(k); });
        window.history.replaceState({}, '', cleanUrl.toString());
      }
    })();
  </script>
</body>
</html>
