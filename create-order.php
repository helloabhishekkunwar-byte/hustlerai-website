
<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/config.php';

function sendResponse(int $status, array $data): void {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(405, ['error' => 'Method not allowed']);
}

if (!razorpayConfigured()) {
    sendResponse(500, ['error' => 'Razorpay configuration is incomplete']);
}

if (!function_exists('curl_init')) {
    sendResponse(500, ['error' => 'PHP cURL is not enabled']);
}

$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    sendResponse(400, ['error' => 'Invalid request']);
}

$name = trim($input['name'] ?? '');
$email = trim($input['email'] ?? '');
$phone = preg_replace('/\D/', '', $input['phone'] ?? '');

if (
    $name === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !preg_match('/^[6-9][0-9]{9}$/', $phone)
) {
    sendResponse(422, [
        'error' => 'Please enter valid name, email and mobile number.'
    ]);
}

$payload = [
    'amount' => PAYMENT_AMOUNT_PAISE,
    'currency' => PAYMENT_CURRENCY,
    'receipt' => 'hustlerai_' . bin2hex(random_bytes(8)),
    'notes' => [
        'customer_name' => substr($name, 0, 100),
        'customer_email' => substr($email, 0, 120),
        'customer_phone' => $phone,
        'workshop' => PAYMENT_NAME
    ]
];

$ch = curl_init('https://api.razorpay.com/v1/orders');

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_USERPWD =>
        RAZORPAY_KEY_ID . ':' . RAZORPAY_KEY_SECRET,
    CURLOPT_HTTPAUTH => CURLAUTH_BASIC,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_POSTFIELDS => json_encode($payload),
    CURLOPT_TIMEOUT => 30
]);

$raw = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($raw === false) {
    sendResponse(502, ['error' => 'Could not connect to Razorpay']);
}

$order = json_decode($raw, true);

if (
    $status < 200 ||
    $status >= 300 ||
    empty($order['id'])
) {
    sendResponse(502, [
        'error' => 'Razorpay order creation failed. Check API settings.'
    ]);
}

$_SESSION['hustlerai_order_id'] = $order['id'];

$_SESSION['hustlerai_customer'] = [
    'name' => $name,
    'email' => $email,
    'phone' => $phone
];

$_SESSION['hustlerai_paid'] = false;

sendResponse(200, [
    'order_id' => $order['id'],
    'amount' => PAYMENT_AMOUNT_PAISE,
    'currency' => PAYMENT_CURRENCY,
    'key_id' => RAZORPAY_KEY_ID
]);
