<?php
header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', 0);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$configPath = __DIR__ . '/config.php';
if (!file_exists($configPath)) {
    http_response_code(500);
    echo json_encode(['error' => 'config.php not found']);
    exit;
}

require_once $configPath;

$keyId = defined('RAZORPAY_KEY_ID') ? RAZORPAY_KEY_ID : ($razorpay_key_id ?? '');
$keySecret = defined('RAZORPAY_KEY_SECRET') ? RAZORPAY_KEY_SECRET : ($razorpay_key_secret ?? '');

if (empty($keyId) || empty($keySecret)) {
    http_response_code(500);
    echo json_encode(['error' => 'Razorpay keys missing in config.php']);
    exit;
}

$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);
if (!is_array($data)) {
    $data = $_POST;
}

$name = trim($data['name'] ?? '');
$email = trim($data['email'] ?? '');
$phone = preg_replace('/[^0-9+]/', '', trim($data['phone'] ?? ''));

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen(preg_replace('/\D/', '', $phone)) < 10) {
    http_response_code(400);
    echo json_encode(['error' => 'Please enter valid name, email, and mobile number']);
    exit;
}

$amountPaise = 29700; // ₹297.00
$currency = 'INR';
$receipt = 'hustlerai_' . time() . '_' . random_int(100, 999);

$payload = json_encode([
    'amount' => $amountPaise,
    'currency' => $currency,
    'receipt' => $receipt,
    'notes' => [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'source' => 'hustlerai.in/register.html'
    ]
]);

$ch = curl_init('https://api.razorpay.com/v1/orders');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $payload,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_USERPWD => $keyId . ':' . $keySecret,
    CURLOPT_TIMEOUT => 20
]);

$response = curl_exec($ch);
$curlErr = curl_error($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($response === false || $curlErr !== '') {
    http_response_code(502);
    echo json_encode(['error' => 'Payment gateway connection failed: ' . $curlErr]);
    exit;
}

$rzpOrder = json_decode($response, true);
if ($httpCode < 200 || $httpCode >= 300 || empty($rzpOrder['id'])) {
    $msg = $rzpOrder['error']['description'] ?? 'Failed to create Razorpay order';
    http_response_code(500);
    echo json_encode(['error' => $msg]);
    exit;
}

echo json_encode([
    'order_id' => $rzpOrder['id'],
    'key_id' => $keyId,
    'amount' => $rzpOrder['amount'],
    'currency' => $rzpOrder['currency']
]);
