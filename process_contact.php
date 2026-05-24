<?php
require_once 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php');
    exit;
}

if (!validateCSRF($_POST['csrf_token'] ?? '')) {
    flashSet('error', 'Security token mismatch. Please refresh and try again.');
    header('Location: contact.php');
    exit;
}

$name    = sanitize($_POST['name']    ?? '');
$phone   = sanitize($_POST['phone']   ?? '');
$email   = sanitize($_POST['email']   ?? '');
$subject = sanitize($_POST['subject'] ?? 'General Enquiry');
$message = sanitize($_POST['message'] ?? '');
$agree   = !empty($_POST['agree']);

$errors = [];
if (strlen($name) < 2)                               $errors[] = 'Name is required.';
if (empty($phone))                                   $errors[] = 'Phone number is required.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL))      $errors[] = 'Valid email is required.';
if (strlen($message) < 10)                           $errors[] = 'Message must be at least 10 characters.';
if (!$agree)                                         $errors[] = 'You must agree to the consent.';

if (!empty($errors)) {
    flashSet('error', implode(' | ', $errors));
    header('Location: contact.php');
    exit;
}

$now      = date('d M Y, h:i A');
$siteName = SITE_NAME;

$emailBody = "
<!DOCTYPE html><html><head><meta charset='UTF-8'>
<style>body{font-family:Arial,sans-serif;font-size:14px;color:#333;}.header{background:linear-gradient(135deg,#1565C0,#7B1FA2);padding:24px;text-align:center;color:#fff;}.header h2{margin:0;font-size:20px;}.body{padding:24px 28px;}.footer{background:#f4f4f4;padding:16px;text-align:center;font-size:12px;color:#888;}table{width:100%;border-collapse:collapse;}td{padding:8px 10px;border:1px solid #eee;font-size:13px;}td:first-child{background:#f9f9f9;font-weight:bold;width:30%;color:#555;}</style>
</head><body>
<div class='header'><h2>📬 New Contact Message</h2><p>{$siteName} &bull; {$now}</p></div>
<div class='body'>
<table>
<tr><td>Name</td><td><strong>{$name}</strong></td></tr>
<tr><td>Phone</td><td>{$phone}</td></tr>
<tr><td>Email</td><td>{$email}</td></tr>
<tr><td>Subject</td><td><strong>{$subject}</strong></td></tr>
<tr><td>Message</td><td>" . nl2br($message) . "</td></tr>
</table>
</div>
<div class='footer'>Submitted via contact form on {$siteName} website &bull; Received: {$now}</div>
</body></html>
";

$sent = sendMail(ADMIN_EMAIL, "Contact Message: {$subject} — {$name}", $emailBody, $email);

// Acknowledgement
$ackBody = "
<!DOCTYPE html><html><head><meta charset='UTF-8'>
<style>body{font-family:Arial,sans-serif;font-size:14px;color:#333;}.header{background:linear-gradient(135deg,#1565C0,#7B1FA2);padding:24px;text-align:center;color:#fff;}.header h2{margin:0;font-size:20px;}.body{padding:24px 28px;}.footer{background:#f4f4f4;padding:16px;text-align:center;font-size:12px;color:#888;}</style>
</head><body>
<div class='header'><h2>✉️ Message Received!</h2><p>{$siteName}</p></div>
<div class='body'>
<p>Dear <strong>{$name}</strong>,</p>
<p>Thank you for reaching out to <strong>{$siteName}</strong>. We have received your message regarding <strong>{$subject}</strong>.</p>
<p>Our team will get back to you at <strong>{$phone}</strong> or <strong>{$email}</strong> within <strong>24 hours</strong>.</p>
<p>If urgent, please call us directly:<br>📞 <strong>" . CONTACT_PHONE_DISPLAY . "</strong><br>💬 <a href='https://wa.me/" . WHATSAPP_NUMBER . "'>WhatsApp Us</a></p>
<p>With warm regards,<br><strong>" . PRINCIPAL_NAME . "</strong><br>Principal, {$siteName}</p>
</div>
<div class='footer'>&copy; " . date('Y') . " {$siteName}, Anand, Gujarat.</div>
</body></html>
";
sendMail($email, "We received your message — {$siteName}", $ackBody);

if ($sent) {
    flashSet('success', "Thank you, {$name}! Your message has been sent. We'll get back to you within 24 hours.");
} else {
    error_log("Contact form mail failed for {$email} at " . date('Y-m-d H:i:s'));
    flashSet('success', "Thank you! Your message has been received. We'll contact you at {$phone} within 24 hours.");
}

header('Location: contact.php');
exit;
?>
