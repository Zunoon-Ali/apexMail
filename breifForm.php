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
$client_name        = trim($data['client_name'] ?? '');
$client_email       = trim($data['client_email'] ?? '');
$client_phone       = trim($data['client_phone'] ?? '');
$business_name      = trim($data['business_name'] ?? '');
$website_type       = trim($data['website_type'] ?? '');
$business_industry  = trim($data['business_industry'] ?? '');
$target_audience    = trim($data['target_audience'] ?? '');
$business_description = trim($data['business_description'] ?? '');
$vibes              = trim($data['vibes'] ?? '');
$competitors        = trim($data['competitors'] ?? '');
$domain_name        = trim($data['domain_name'] ?? '');
$pages_count        = trim($data['pages_count'] ?? '');
$pages_list         = trim($data['pages_list'] ?? '');
$selected_features  = trim($data['selected_features'] ?? '');

// Boolean fields
$has_domain         = !empty($data['has_domain']) ? 'Yes' : 'No';
$has_logo           = !empty($data['has_logo']) ? 'Yes' : 'No';
$revamp_logo        = !empty($data['revamp_logo']) ? 'Yes' : 'No';
$need_hosting       = !empty($data['need_hosting']) ? 'Yes' : 'No';
$responsive_website = !empty($data['responsive_website']) ? 'Yes' : 'No';

// =========================
// VALIDATION
// =========================
if (!$client_name || !$client_email || !$business_name || !$website_type) {
    http_response_code(422);
    echo json_encode([
        "success" => false,
        "message" => "Required fields missing"
    ]);
    exit;
}

if (!filter_var($client_email, FILTER_VALIDATE_EMAIL)) {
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
<title>Website Brief Submission</title>
</head>
<body>

<h2>New Website Brief Submission</h2>

<h3>Client Details</h3>
<p><strong>Name:</strong> '.$client_name.'</p>
<p><strong>Email:</strong> '.$client_email.'</p>
<p><strong>Phone:</strong> '.$client_phone.'</p>

<h3>Business Information</h3>
<p><strong>Business Name:</strong> '.$business_name.'</p>
<p><strong>Website Type:</strong> '.$website_type.'</p>
<p><strong>Industry:</strong> '.$business_industry.'</p>
<p><strong>Target Audience:</strong> '.$target_audience.'</p>
<p><strong>Description:</strong> '.$business_description.'</p>

<h3>Design Preferences</h3>
<p><strong>Vibes:</strong> '.$vibes.'</p>
<p><strong>Competitors:</strong> '.$competitors.'</p>

<h3>Domain Information</h3>
<p><strong>Has Domain:</strong> '.$has_domain.'</p>
<p><strong>Domain Name:</strong> '.$domain_name.'</p>

<h3>Website Structure</h3>
<p><strong>Pages Count:</strong> '.$pages_count.'</p>
<p><strong>Pages List:</strong> '.$pages_list.'</p>

<h3>Additional Requirements</h3>
<p><strong>Has Logo:</strong> '.$has_logo.'</p>
<p><strong>Revamp Logo:</strong> '.$revamp_logo.'</p>
<p><strong>Need Hosting:</strong> '.$need_hosting.'</p>
<p><strong>Responsive Website:</strong> '.$responsive_website.'</p>
<p><strong>Selected Features:</strong> '.$selected_features.'</p>

</body>
</html>
';

// =========================
// EMAIL SETTINGS
// =========================

$to = "info@apexcreativedesigns.com";
$subject = "New Website Brief Submission";

$headers = [];
$headers[] = "MIME-Version: 1.0";
$headers[] = "Content-Type: text/html; charset=UTF-8";
$headers[] = "From: Apex Creative Design <noreply@apexcreativedesigns.com>";
$headers[] = "Reply-To: {$client_email}";

// =========================
// SEND EMAIL
// =========================

if (mail($to, $subject, $emailBody, implode("\r\n", $headers))) {

    echo json_encode([
        "success" => true,
        "message" => "Brief submitted successfully"
    ]);

} else {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Mail function failed"
    ]);
}