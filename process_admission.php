<?php
require_once 'includes/config.php';

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admissions.php');
    exit;
}

// CSRF check
if (!validateCSRF($_POST['csrf_token'] ?? '')) {
    flashSet('error', 'Security token mismatch. Please refresh the page and try again.');
    header('Location: admissions.php');
    exit;
}

// ── Collect & sanitize inputs ─────────────────────────────────
$childName        = sanitize($_POST['child_name']        ?? '');
$childDob         = sanitize($_POST['child_dob']         ?? '');
$gender           = sanitize($_POST['gender']            ?? '');
$bloodGroup       = sanitize($_POST['blood_group']       ?? '');
$classApplying    = sanitize($_POST['class_applying']    ?? '');
$medicalCondition = sanitize($_POST['medical_condition'] ?? '');
$fatherName       = sanitize($_POST['father_name']       ?? '');
$motherName       = sanitize($_POST['mother_name']       ?? '');
$contactPhone     = sanitize($_POST['contact_phone']     ?? '');
$contactEmail     = sanitize($_POST['contact_email']     ?? '');
$whatsapp         = sanitize($_POST['whatsapp']          ?? '');
$fatherOcc        = sanitize($_POST['father_occupation'] ?? '');
$address          = sanitize($_POST['address']           ?? '');
$city             = sanitize($_POST['city']              ?? '');
$pincode          = sanitize($_POST['pincode']           ?? '');
$aadhar           = sanitize($_POST['aadhar']            ?? '');
$prevSchool       = sanitize($_POST['prev_school']       ?? '');
$source           = sanitize($_POST['source']            ?? '');
$message          = sanitize($_POST['message']           ?? '');
$declaration      = !empty($_POST['declaration']);

// ── Validation ────────────────────────────────────────────────
$errors = [];
if (strlen($childName) < 2)      $errors[] = 'Child\'s name is required.';
if (empty($childDob))            $errors[] = 'Date of birth is required.';
if (empty($gender))              $errors[] = 'Gender is required.';
if (empty($classApplying))       $errors[] = 'Class applying for is required.';
if (strlen($fatherName) < 2)     $errors[] = 'Father\'s name is required.';
if (empty($contactPhone))        $errors[] = 'Contact phone number is required.';
if (!filter_var($contactEmail, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email address is required.';
if (strlen($address) < 5)        $errors[] = 'Home address is required.';
if (!$declaration)               $errors[] = 'You must agree to the declaration.';

if (!empty($errors)) {
    flashSet('error', 'Please correct the following: ' . implode(' | ', $errors));
    header('Location: admissions.php');
    exit;
}

// ── Build email body ──────────────────────────────────────────
$now        = date('d M Y, h:i A');
$session    = CURRENT_SESSION;
$siteName   = SITE_NAME;

$emailBody = "
<!DOCTYPE html>
<html>
<head>
<meta charset='UTF-8'>
<style>
  body { font-family: Arial, sans-serif; font-size: 14px; color: #333; margin: 0; padding: 0; }
  .header { background: linear-gradient(135deg, #E91E8C, #7B1FA2); padding: 24px; text-align: center; color: #fff; }
  .header h2 { margin: 0; font-size: 20px; }
  .header p  { margin: 6px 0 0; opacity: 0.85; font-size: 13px; }
  .body   { padding: 24px 28px; }
  .section-title { font-size: 13px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; color: #E91E8C; border-bottom: 2px solid #FCE4EC; padding-bottom: 6px; margin: 20px 0 12px; }
  table   { width: 100%; border-collapse: collapse; }
  td      { padding: 8px 10px; border: 1px solid #eee; font-size: 13px; }
  td:first-child { background: #f9f9f9; font-weight: bold; width: 35%; color: #555; }
  .footer { background: #f4f4f4; padding: 16px 24px; text-align: center; font-size: 12px; color: #888; }
</style>
</head>
<body>
<div class='header'>
  <h2>🎓 New Admission Enquiry</h2>
  <p>{$siteName} &bull; Session {$session} &bull; Received: {$now}</p>
</div>
<div class='body'>

  <div class='section-title'>Child's Details</div>
  <table>
    <tr><td>Child's Name</td><td><strong>{$childName}</strong></td></tr>
    <tr><td>Date of Birth</td><td>{$childDob}</td></tr>
    <tr><td>Gender</td><td>{$gender}</td></tr>
    <tr><td>Blood Group</td><td>{$bloodGroup}</td></tr>
    <tr><td>Class Applying For</td><td><strong>{$classApplying}</strong></td></tr>
    <tr><td>Medical / Allergy</td><td>" . ($medicalCondition ?: 'None') . "</td></tr>
  </table>

  <div class='section-title'>Parent / Guardian Details</div>
  <table>
    <tr><td>Father's Name</td><td>{$fatherName}</td></tr>
    <tr><td>Mother's Name</td><td>" . ($motherName ?: '—') . "</td></tr>
    <tr><td>Contact Phone</td><td>{$contactPhone}</td></tr>
    <tr><td>Email Address</td><td>{$contactEmail}</td></tr>
    <tr><td>WhatsApp</td><td>" . ($whatsapp ?: '—') . "</td></tr>
    <tr><td>Father's Occupation</td><td>" . ($fatherOcc ?: '—') . "</td></tr>
    <tr><td>Address</td><td>{$address}</td></tr>
    <tr><td>City / Pincode</td><td>{$city} &nbsp; {$pincode}</td></tr>
    <tr><td>Aadhar (Child)</td><td>" . ($aadhar ?: '—') . "</td></tr>
  </table>

  <div class='section-title'>Additional Information</div>
  <table>
    <tr><td>Previous School</td><td>" . ($prevSchool ?: 'None') . "</td></tr>
    <tr><td>Source / Referred By</td><td>" . ($source ?: '—') . "</td></tr>
    <tr><td>Message</td><td>" . ($message ?: '—') . "</td></tr>
  </table>

</div>
<div class='footer'>
  This enquiry was submitted via the {$siteName} website. Please follow up within 24 hours.<br>
  &copy; " . date('Y') . " {$siteName}, Anand, Gujarat.
</div>
</body>
</html>
";

// ── Send emails ───────────────────────────────────────────────
$subject     = "New Admission Enquiry — {$classApplying} | {$childName} | {$siteName}";
$adminSent   = sendMail(ADMIN_EMAIL, $subject, $emailBody, $contactEmail);

// Acknowledgement to parent
$ackBody = "
<!DOCTYPE html><html><head><meta charset='UTF-8'>
<style>body{font-family:Arial,sans-serif;font-size:14px;color:#333;}.header{background:linear-gradient(135deg,#E91E8C,#7B1FA2);padding:24px;text-align:center;color:#fff;}.header h2{margin:0;font-size:20px;}.body{padding:24px 28px;}.footer{background:#f4f4f4;padding:16px;text-align:center;font-size:12px;color:#888;}</style>
</head><body>
<div class='header'><h2>🎉 Thank You for Your Enquiry!</h2><p>{$siteName} &bull; Session {$session}</p></div>
<div class='body'>
<p>Dear <strong>{$fatherName}</strong>,</p>
<p>Thank you for your admission enquiry for <strong>{$childName}</strong> at <strong>{$siteName}</strong> for the {$session} academic session.</p>
<p>We have received your enquiry for <strong>{$classApplying}</strong> and our admissions team will contact you within <strong>24 hours</strong>.</p>
<p><strong>What's Next?</strong></p>
<ul>
  <li>Our team will call/WhatsApp you at: <strong>{$contactPhone}</strong></li>
  <li>Admissions forms are available from: <strong>" . ADMISSION_START_DATE . "</strong></li>
  <li>Please visit our school between 9:00 AM – 1:00 PM</li>
</ul>
<p><strong>School Address:</strong><br>" . ADDRESS_LINE1 . "<br>" . ADDRESS_LINE2 . "<br>" . ADDRESS_CITY . "</p>
<p>For immediate assistance:<br>📞 <strong>" . CONTACT_PHONE_DISPLAY . "</strong><br>💬 <a href='https://wa.me/" . WHATSAPP_NUMBER . "'>WhatsApp Us</a></p>
<p>With warm regards,<br><strong>" . PRINCIPAL_NAME . "</strong><br>Principal, {$siteName}</p>
</div>
<div class='footer'>&copy; " . date('Y') . " {$siteName}, Anand, Gujarat. &bull; " . CONTACT_EMAIL . "</div>
</body></html>
";
sendMail($contactEmail, "Admission Enquiry Received — {$siteName}", $ackBody);

// ── Done ──────────────────────────────────────────────────────
if ($adminSent) {
    flashSet('success', "Thank you, {$fatherName}! Your admission enquiry for {$childName} ({$classApplying}) has been submitted successfully. Our team will contact you at {$contactPhone} within 24 hours. An acknowledgement has been sent to {$contactEmail}.");
} else {
    // Still show success to user even if mail fails (log on server)
    error_log("Admission enquiry mail failed for {$contactEmail} at " . date('Y-m-d H:i:s'));
    flashSet('success', "Thank you! Your admission enquiry has been received. We will contact you at {$contactPhone} within 24 hours.");
}

header('Location: admissions.php');
exit;
?>
