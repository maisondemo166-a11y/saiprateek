<?php
declare(strict_types=1);

header('X-Content-Type-Options: nosniff');

$wantsJson = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');

function respond(int $status, string $message, bool $asJson): never
{
    http_response_code($status);

    if ($asJson) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $status < 400, 'message' => $message], JSON_UNESCAPED_SLASHES);
        exit;
    }

    header('Content-Type: text/plain; charset=utf-8');
    echo $message;
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    respond(405, 'Invalid request.', $wantsJson);
}

if (trim((string) ($_POST['website'] ?? '')) !== '') {
    respond(200, 'Thank you! Your enquiry has been submitted successfully.', $wantsJson);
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
    respond(400, 'Please complete all required fields.', $wantsJson);
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(400, 'Please enter a valid email address.', $wantsJson);
}

// Validate phone number
if (!preg_match('/^[0-9+\-\s]{7,20}$/', $mobile)) {
    respond(400, 'Please enter a valid phone number.', $wantsJson);
}

// Validate field lengths
if (
    strlen($name) > 150 ||
    strlen($email) > 150 ||
    strlen($message) > 10000
) {
    respond(400, 'One or more fields exceed the allowed length.', $wantsJson);
}

// Validate selected service
$allowed_services = [
    '',
    'Design',
    'Construction',
    'After Care'
];

if (!in_array($service, $allowed_services, true)) {
    respond(400, 'Please select a valid service.', $wantsJson);
}

try {
    require __DIR__ . '/../config/connection.php';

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

    respond(200, 'Thank you! Your enquiry has been submitted successfully.', $wantsJson);

} catch (mysqli_sql_exception $e) {

    error_log($e->getMessage());

    respond(500, 'We could not save your enquiry. Please call or email us instead.', $wantsJson);

}
