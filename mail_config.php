
<?php

$smtpUsername = getenv('SMTP_USERNAME') ?: '';
$appPassword = preg_replace('/\s+/', '', getenv('SMTP_APP_PASSWORD') ?: '');
$enquiryRecipient = getenv('ENQUIRY_RECIPIENT') ?: '';

define('SMTP_USERNAME', $smtpUsername);
define('SMTP_APP_PASSWORD', $appPassword);
define('ENQUIRY_RECIPIENT', $enquiryRecipient);

?>
