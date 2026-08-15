<?php
session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

$pdo = db();
require_admin($pdo);

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_check($_POST['csrf'] ?? '')) {
  redirect('admin_dashboard.php');
}

$action = $_POST['action'] ?? '';

if ($action === 'approve' || $action === 'reject') {
  $requestId = (int) ($_POST['request_id'] ?? 0);
  if ($requestId <= 0) {
    redirect('admin_dashboard.php?error=1');
  }

  if ($action === 'approve') {
    try {
      $result = approve_login_request($pdo, $requestId);
      redirect('admin_dashboard.php?' . ($result ? 'approved=1' : 'error=1'));
    } catch (Exception $e) {
      redirect('admin_dashboard.php?error=1');
    }
  } else {
    $result = reject_login_request($pdo, $requestId);
    redirect('admin_dashboard.php?' . ($result ? 'rejected=1' : 'error=1'));
  }
}

if ($action === 'deactivate_user' || $action === 'activate_user') {
  $userId = (int) ($_POST['user_id'] ?? 0);
  if ($userId <= 0) {
    redirect('admin_dashboard.php?error=1');
  }

  $active = $action === 'activate_user' ? 1 : 0;
  $stmt = $pdo->prepare('UPDATE users SET is_active = ? WHERE id = ?');
  $stmt->execute([$active, $userId]);

  redirect('admin_dashboard.php?' . ($active ? 'activated=1' : 'deactivated=1'));
}

redirect('admin_dashboard.php?error=1');
