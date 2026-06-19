<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// =========================
// GET INPUT
// =========================
$data = json_decode(file_get_contents("php://input"), true);

// Fields
$firstName = trim($data['firstName'] ?? '');
$lastName  = trim($data['lastName'] ?? '');
$email     = trim($data['email'] ?? '');
$phone     = trim($data['phone'] ?? '');
$service   = trim($data['service'] ?? '');
$budget    = trim($data['budget'] ?? '');
$project   = trim($data['project'] ?? '');

// =========================
// VALIDATION
// =========================
if (!$firstName || !$lastName || !$email || !$service || !$budget || !$project) {
    http_response_code(422);
    echo json_encode([
        "success" => false,
        "message" => "All required fields must be filled"
    ]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode([
        "success" => false,
        "message" => "Invalid email format"
    ]);
    exit;
}

// =========================
// EMAIL TEMPLATE
// =========================
$emailBody = '
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Contact Form Submission</title>
</head>
<body>

<h2>New Contact Form Submission</h2>

<h3>Client Details</h3>
<p><strong>Name:</strong> '.$firstName.' '.$lastName.'</p>
<p><strong>Email:</strong> '.$email.'</p>
<p><strong>Phone:</strong> '.$phone.'</p>

<h3>Project Details</h3>
<p><strong>Service:</strong> '.$service.'</p>
<p><strong>Budget:</strong> '.$budget.'</p>
<p><strong>Project:</strong> '.$project.'</p>

</body>
</html>
';

// =========================
// EMAIL SETTINGS
// =========================

$to = "info@apexcreativedesigns.com";
$subject = "New Contact Form Submission";

$headers = [];
$headers[] = "MIME-Version: 1.0";
$headers[] = "Content-Type: text/html; charset=UTF-8";
$headers[] = "From: Apex Creative Design <noreply@apexcreativedesigns.com>";
$headers[] = "Reply-To: {$email}";

// =========================
// SEND EMAIL
// =========================

if (mail($to, $subject, $emailBody, implode("\r\n", $headers))) {

    echo json_encode([
        "success" => true,
        "message" => "Contact form submitted successfully"
    ]);

} else {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Mail function failed"
    ]);
}
?>
