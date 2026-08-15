<?php
// Copy this file to config.php and fill in your real values.
// config.php is never served as source by PHP hosting — but keep it out of
// version control / never share it, since it holds live DB credentials.
//
// LOCAL (XAMPP) values, if testing on your own machine first:
//   DB_HOST = 'localhost', DB_USER = 'root', DB_PASS = '' (XAMPP's default),
//   SITE_URL = 'http://localhost/v3' (or whatever folder name you used in htdocs)
//   MAIL_DEBUG = true
// PRODUCTION values, once on the real CyberPanel host: use the DB credentials
// CyberPanel gives you, SITE_URL = 'https://reefcoating.com', MAIL_DEBUG = false.

// --- Database (create these in CyberPanel > Databases, or phpMyAdmin) ---
define('DB_HOST', 'localhost');
define('DB_PORT', 3306); // XAMPP on this machine uses 3307 — see setup notes
define('DB_NAME', 'reefcoat_app');
define('DB_USER', 'reefcoat_app');
define('DB_PASS', 'CHANGE_ME');

// --- Site ---
define('SITE_URL', 'https://reefcoating.com'); // no trailing slash
define('SITE_NAME', 'Reefcoating.com');

// --- Mail debug mode ---
// true  = emails are saved as viewable HTML files in mail_debug/ instead of
//         actually sending (use this locally — XAMPP has no mail server).
// false = real emails are sent via PHP's mail() (use this on live hosting).
define('MAIL_DEBUG', true);

// --- Admin ---
// Approval requests and copies of activity are sent here.
define('ADMIN_EMAIL', 'abishekkannan04@gmail.com');

// --- Mail "From" address ---
// Ideally an address on your own domain once email (MX/SPF) is set up in
// CyberPanel, e.g. no-reply@reefcoating.com. Using a Gmail address as the
// From: header on shared hosting will often get flagged as spam — a
// same-domain From address is more reliable once DNS/mail is configured.
define('MAIL_FROM', 'no-reply@reefcoating.com');
define('MAIL_FROM_NAME', 'Reefcoating.com');

// --- SMTP (optional but recommended — more reliable than mail()) ---
// Leave SMTP_HOST blank ('') to fall back to PHP's mail().
// Port 587 (STARTTLS) is standard, but some networks/hosts block it — if
// emails silently fail to send, try port 465 (SMTPS/implicit SSL) instead.
// mailer.php auto-selects the right encryption mode based on this port.
define('SMTP_HOST', '');
define('SMTP_PORT', 587);
define('SMTP_USER', '');
define('SMTP_PASS', '');
