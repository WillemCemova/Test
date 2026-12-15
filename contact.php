<?php
// Cemova demo request handler. Runs on the Strato webspace (PHP). Sends the form to $to.
$to      = 'info@cemova.eu';
$subject = 'Cemova demo request';

header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo '{"ok":false}'; exit; }
if (!empty($_POST['website'])) { echo '{"ok":true}'; exit; } // honeypot: silently accept bots

$name    = trim(strip_tags($_POST['name'] ?? ''));
$company = trim(strip_tags($_POST['company'] ?? ''));
$email   = trim($_POST['email'] ?? '');
$message = trim(strip_tags($_POST['message'] ?? ''));

if ($name === '' || $company === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
  http_response_code(422); echo '{"ok":false,"error":"invalid"}'; exit;
}

$body  = "Demo request from cemova.eu\n\n";
$body .= "Name:    $name\nCompany: $company\nEmail:   $email\n\n";
$body .= "Message:\n" . ($message !== '' ? $message : '(none)') . "\n\n";
$body .= "Sent: " . date('Y-m-d H:i') . "  IP: " . ($_SERVER['REMOTE_ADDR'] ?? '') . "\n";

$headers  = "From: Cemova website <noreply@cemova.eu>\r\n";
$headers .= "Reply-To: " . str_replace(["\r","\n"], '', $email) . "\r\n";
$headers .= "Content-Type: text/plain; charset=utf-8\r\n";

$sent = @mail($to, $subject, $body, $headers);
if ($sent) { echo '{"ok":true}'; } else { http_response_code(500); echo '{"ok":false,"error":"mail"}'; }
