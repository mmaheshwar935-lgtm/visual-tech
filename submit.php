
<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/db.php';
require __DIR__ . '/mail_config.php';

require __DIR__ . '/PHPMailer/Exception.php';
require __DIR__ . '/PHPMailer/PHPMailer.php';
require __DIR__ . '/PHPMailer/SMTP.php';

header('Content-Type: text/html; charset=UTF-8');

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Invalid request.");
}

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$service = trim($_POST["service"] ?? "");
$details = trim($_POST["details"] ?? "");
$ip = $_SERVER["REMOTE_ADDR"] ?? null;

if (
    $name === "" ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    $service === "" ||
    $details === ""
) {
    http_response_code(400);
    exit("Please fill in all fields correctly.");
}

// Save enquiry in database
$stmt = $conn->prepare(
    "INSERT INTO enquiries
    (name, email, service, details, ip)
    VALUES (?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "sssss",
    $name,
    $email,
    $service,
    $details,
    $ip
);

if (!$stmt->execute()) {
    http_response_code(500);
    exit("Unable to save your enquiry.");
}

$stmt->close();
$conn->close();

// Send email notification
try {

    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;

    $mail->Username = SMTP_USERNAME;
    $mail->Password = SMTP_APP_PASSWORD;

    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom(SMTP_USERNAME, 'Maheshwar Vidya');
    $mail->addAddress(ENQUIRY_RECIPIENT);
    $mail->addReplyTo($email, $name);

    $mail->isHTML(false);
    $mail->Subject = 'New Visual Tech Enquiry - ' . $service;

    $mail->Body =
        "New enquiry received from Visual Tech website.\n\n" .
        "Name: $name\n" .
        "Email: $email\n" .
        "Service: $service\n\n" .
        "Message:\n$details\n\n" .
        "IP Address: $ip";

    $mail->send();
    header('Location: thank%20u.html');
    exit;

} catch (Exception $e) {
    http_response_code(502);
    echo "<h2>Your enquiry was saved!</h2>";
    echo "<p>The enquiry was saved, but the email notification could not be sent.</p>";
    error_log("Visual Tech mail error: " . $mail->ErrorInfo);
    echo '<a href="index.html#contact">Back to Visual Tech</a>';

}

?>
