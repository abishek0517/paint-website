<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/mailer.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  redirect('contact.php');
}

// Honeypot: real visitors never fill this hidden field, bots often do.
if (!empty($_POST['website'] ?? '')) {
  redirect('contact.php?sent=1');
}

$companyName = clean_input($_POST['company_name'] ?? '');
$contactName = clean_input($_POST['contact_name'] ?? '');
$email = clean_input($_POST['email'] ?? '');
$phone = clean_input($_POST['phone'] ?? '');
$message = clean_input($_POST['message'] ?? '');

if ($companyName === '' || $contactName === '' || !is_valid_email($email)) {
  redirect('contact.php?error=1');
}

$pdo = db();

$approveToken = make_token();
$rejectToken = make_token();

$stmt = $pdo->prepare(
  'INSERT INTO login_requests (company_name, contact_name, email, phone, message, approve_token, reject_token)
   VALUES (?, ?, ?, ?, ?, ?, ?)'
);
$stmt->execute([$companyName, $contactName, $email, $phone, $message, $approveToken, $rejectToken]);

$approveUrl = SITE_URL . '/admin_decision.php?action=approve&token=' . $approveToken;
$rejectUrl = SITE_URL . '/admin_decision.php?action=reject&token=' . $rejectToken;

$adminBody = '<p><strong>' . htmlspecialchars($companyName) . '</strong> has requested manufacturer access.</p>'
  . '<table style="width:100%;border-collapse:collapse;margin:16px 0;">'
  . '<tr><td style="padding:6px 0;color:#666;">Contact</td><td style="padding:6px 0;"><strong>' . htmlspecialchars($contactName) . '</strong></td></tr>'
  . '<tr><td style="padding:6px 0;color:#666;">Email</td><td style="padding:6px 0;">' . htmlspecialchars($email) . '</td></tr>'
  . '<tr><td style="padding:6px 0;color:#666;">Phone</td><td style="padding:6px 0;">' . ($phone !== '' ? htmlspecialchars($phone) : '—') . '</td></tr>'
  . '<tr><td style="padding:6px 0;color:#666;vertical-align:top;">Message</td><td style="padding:6px 0;">' . ($message !== '' ? nl2br(htmlspecialchars($message)) : '—') . '</td></tr>'
  . '</table>'
  . '<p style="margin-top:24px;">'
  . '<a href="' . htmlspecialchars($approveUrl) . '" style="background:#22c55e;color:#fff;padding:12px 24px;border-radius:999px;text-decoration:none;font-weight:bold;margin-right:12px;">Approve</a>'
  . '<a href="' . htmlspecialchars($rejectUrl) . '" style="background:#ef4444;color:#fff;padding:12px 24px;border-radius:999px;text-decoration:none;font-weight:bold;">Reject</a>'
  . '</p>';

send_mail(ADMIN_EMAIL, 'Reefcoating Admin', 'New manufacturer access request — ' . $companyName, email_wrapper('New Access Request', $adminBody));

redirect('contact.php?sent=1');
