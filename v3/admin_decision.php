<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

function render_result($title, $message, $ok = true) {
  $color = $ok ? '#22c55e' : '#ef4444';
  echo '<!doctype html><html><head><meta charset="UTF-8"><title>' . htmlspecialchars($title) . '</title>'
    . '<meta name="viewport" content="width=device-width, initial-scale=1">'
    . '<style>body{font-family:-apple-system,Segoe UI,Roboto,sans-serif;background:#fbf9f6;color:#1c1730;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;padding:24px;}
    .card{max-width:440px;background:#fff;border:1px solid #e7e9f0;border-radius:18px;padding:36px;text-align:center;box-shadow:0 20px 50px rgba(28,23,48,.1);}
    .dot{width:48px;height:48px;border-radius:50%;background:' . $color . ';margin:0 auto 16px;}
    h1{font-size:1.25rem;margin:0 0 10px;} p{color:#5c6478;margin:0;}</style></head>'
    . '<body><div class="card"><div class="dot"></div><h1>' . htmlspecialchars($title) . '</h1><p>' . $message . '</p></div></body></html>';
  exit;
}

$action = $_GET['action'] ?? '';
$token = $_GET['token'] ?? '';

if (!in_array($action, ['approve', 'reject'], true) || !preg_match('/^[a-f0-9]{64}$/', $token)) {
  render_result('Invalid link', 'This link is malformed or incomplete.', false);
}

$pdo = db();
$column = $action === 'approve' ? 'approve_token' : 'reject_token';

$stmt = $pdo->prepare("SELECT * FROM login_requests WHERE $column = ? AND status = 'pending' LIMIT 1");
$stmt->execute([$token]);
$request = $stmt->fetch();

if (!$request) {
  render_result('Already handled', 'This request has already been approved or rejected, or the link has expired.', false);
}

if ($action === 'reject') {
  reject_login_request($pdo, $request['id']);
  render_result('Request rejected', htmlspecialchars($request['company_name']) . ' has been notified.', true);
}

try {
  $result = approve_login_request($pdo, $request['id']);
} catch (Exception $e) {
  render_result('Something went wrong', 'Could not create the account. Please try again or check the server logs.', false);
}

render_result('Request approved', 'Login credentials have been emailed to ' . htmlspecialchars($request['email']) . '.', true);
