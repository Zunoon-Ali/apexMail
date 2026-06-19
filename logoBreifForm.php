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
$contactName          = trim($data['contactName'] ?? '');
$email                = trim($data['email'] ?? '');
$logoName             = trim($data['logoName'] ?? '');
$companySlogan        = trim($data['companySlogan'] ?? '');
$phone                = trim($data['phone'] ?? '');
$industry             = trim($data['industry'] ?? '');
$businessDescription  = trim($data['businessDescription'] ?? '');
$logoRequirements     = trim($data['logoRequirements'] ?? '');
$competitorsReference = trim($data['competitorsReference'] ?? '');
$logoStyle            = trim($data['logoStyle'] ?? '');
$selectedFonts        = trim($data['selectedFonts'] ?? '');
$selectedColors       = trim($data['selectedColors'] ?? '');

// =========================
// VALIDATION
// =========================
if (!$contactName || !$email || !$logoName || !$industry) {
    http_response_code(422);
    echo json_encode([
        "success" => false,
        "message" => "Required fields missing"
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
<title>Logo Brief Submission</title>
</head>
<body>

<h2>New Logo Brief Submission</h2>

<h3>Contact Details</h3>
<p><strong>Name:</strong> '.$contactName.'</p>
<p><strong>Email:</strong> '.$email.'</p>
<p><strong>Phone:</strong> '.$phone.'</p>

<h3>Brand Information</h3>
<p><strong>Logo Name:</strong> '.$logoName.'</p>
<p><strong>Company Slogan:</strong> '.$companySlogan.'</p>
<p><strong>Industry:</strong> '.$industry.'</p>
<p><strong>Business Description:</strong> '.$businessDescription.'</p>

<h3>Logo Requirements</h3>
<p><strong>Requirements:</strong> '.$logoRequirements.'</p>
<p><strong>Logo Style:</strong> '.$logoStyle.'</p>
<p><strong>Competitors / References:</strong> '.$competitorsReference.'</p>

<h3>Design Preferences</h3>
<p><strong>Selected Fonts:</strong> '.$selectedFonts.'</p>
<p><strong>Selected Colors:</strong> '.$selectedColors.'</p>

</body>
</html>
';

// =========================
// EMAIL SETTINGS
// =========================

$to = "info@apexcreativedesigns.com";
$subject = "New Logo Brief Submission";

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
        "message" => "Logo brief submitted successfully"
    ]);

} else {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Mail function failed"
    ]);
}
?>
