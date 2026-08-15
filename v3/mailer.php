<?php
require_once __DIR__ . '/config.php';

if (is_dir(__DIR__ . '/PHPMailer/src')) {
  require_once __DIR__ . '/PHPMailer/src/Exception.php';
  require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
  require_once __DIR__ . '/PHPMailer/src/SMTP.php';
}

/**
 * Sends via, in order of precedence:
 *  1. MAIL_DEBUG mode — saves the email as an openable HTML file instead of
 *     sending anything. Use this when no real mail sending is configured.
 *  2. SMTP (via PHPMailer) — used when SMTP_HOST is defined in config.php.
 *     This is what actually delivers to real inboxes (Gmail, etc).
 *  3. PHP's built-in mail() — fallback for hosting with a local MTA and no
 *     SMTP configured. Deliverability to Gmail/Outlook can be inconsistent
 *     without SPF/DKIM set up for the sending domain.
 */
function send_mail($toEmail, $toName, $subject, $htmlBody) {
  if (defined('MAIL_DEBUG') && MAIL_DEBUG) {
    $dir = __DIR__ . '/mail_debug';
    if (!is_dir($dir)) mkdir($dir, 0777, true);

    $filename = date('Y-m-d_His') . '_' . preg_replace('/[^a-z0-9]+/i', '-', $toEmail) . '.html';
    $page = '<!doctype html><html><head><meta charset="UTF-8"><title>' . htmlspecialchars($subject) . '</title></head><body style="background:#f4f4f4;padding:40px;">'
      . '<div style="max-width:600px;margin:0 auto;background:#fff;padding:24px;border-radius:12px;">'
      . '<p style="color:#888;font-size:12px;">To: ' . htmlspecialchars($toEmail) . ' &nbsp;|&nbsp; Subject: ' . htmlspecialchars($subject) . '</p>'
      . '<hr />' . $htmlBody . '</div></body></html>';

    file_put_contents($dir . '/' . $filename, $page);
    return true;
  }

  if (defined('SMTP_HOST') && SMTP_HOST !== '') {
    try {
      $port = defined('SMTP_PORT') ? (int) SMTP_PORT : 587;

      $mail = new PHPMailer\PHPMailer\PHPMailer(true);
      $mail->CharSet = PHPMailer\PHPMailer\PHPMailer::CHARSET_UTF8;
      $mail->isSMTP();
      $mail->Host = SMTP_HOST;
      $mail->Port = $port;
      $mail->SMTPAuth = true;
      $mail->Username = SMTP_USER;
      $mail->Password = SMTP_PASS;
      // Port 465 = implicit SSL (SMTPS). Port 587 (or anything else) = STARTTLS.
      // Some networks/hosts block one but not the other, so this auto-selects
      // the matching encryption mode instead of hardcoding STARTTLS.
      $mail->SMTPSecure = $port === 465
        ? PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS
        : PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;

      $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
      $mail->addReplyTo(ADMIN_EMAIL);
      $mail->addAddress($toEmail, $toName ?: '');
      $mail->isHTML(true);
      $mail->Subject = $subject;
      $mail->Body = $htmlBody;

      return $mail->send();
    } catch (Exception $e) {
      error_log('send_mail SMTP error: ' . $e->getMessage());
      return false;
    }
  }

  $headers = [];
  $headers[] = 'MIME-Version: 1.0';
  $headers[] = 'Content-Type: text/html; charset=UTF-8';
  $headers[] = sprintf('From: %s <%s>', MAIL_FROM_NAME, MAIL_FROM);
  $headers[] = sprintf('Reply-To: %s', ADMIN_EMAIL);

  $to = $toName ? sprintf('%s <%s>', $toName, $toEmail) : $toEmail;

  return @mail($to, $subject, $htmlBody, implode("\r\n", $headers));
}

function email_wrapper($title, $bodyHtml) {
  return '<div style="font-family:Arial,Helvetica,sans-serif;max-width:560px;margin:0 auto;color:#1c1730;">'
    . '<h2 style="color:#0b1f3f;">' . htmlspecialchars($title) . '</h2>'
    . $bodyHtml
    . '<p style="margin-top:32px;font-size:12px;color:#888;">Reefcoating.com — automated notification</p>'
    . '</div>';
}
