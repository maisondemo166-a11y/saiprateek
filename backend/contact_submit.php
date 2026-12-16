<?php

require_once __DIR__ . '/../config/connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Invalid request.');
}

// Receive form data
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$mobile = trim($_POST['mobile'] ?? '');
$service = trim($_POST['service'] ?? '');
$message = trim($_POST['message'] ?? '');
$consent = isset($_POST['consent']) ? 1 : 0;

// Validate required fields
if (
    empty($name) ||
    empty($email) ||
    empty($mobile) ||
    $consent !== 1
) {
    http_response_code(400);
    exit('Please complete all required fields.');
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    exit('Invalid email address.');
}

// Validate phone number
if (!preg_match('/^[0-9+\-\s]{7,20}$/', $mobile)) {
    http_response_code(400);
    exit('Invalid phone number.');
}

// Validate field lengths
if (
    strlen($name) > 150 ||
    strlen($email) > 150 ||
    strlen($message) > 10000
) {
    http_response_code(400);
    exit('Input exceeds the allowed length.');
}

// Validate selected service
$allowed_services = [
    '',
    'Design',
    'Construction',
    'After Care'
];

if (!in_array($service, $allowed_services, true)) {
    http_response_code(400);
    exit('Invalid service selected.');
}

try {

    $stmt = $conn->prepare(
        "INSERT INTO contact_leads
        (name, email, mobile, service, message, consent)
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sssssi",
        $name,
        $email,
        $mobile,
        $service,
        $message,
        $consent
    );

    $stmt->execute();

    $stmt->close();
    $conn->close();

    echo "Thank you! Your enquiry has been submitted successfully.";

} catch (mysqli_sql_exception $e) {

    error_log($e->getMessage());

    http_response_code(500);
    echo "Something went wrong. Please try again.";

}