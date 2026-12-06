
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
    sendResponse(405, ['verified' => false]);
}

if (!razorpayConfigured()) {
    sendResponse(500, [
        'verified' => false,
        'error' => 'Payment configuration error'
    ]);
}

$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    sendResponse(400, ['verified' => false]);
}

$paymentId = $input['razorpay_payment_id'] ?? '';
$orderId = $input['razorpay_order_id'] ?? '';
$signature = $input['razorpay_signature'] ?? '';

$savedOrder = $_SESSION['hustlerai_order_id'] ?? '';

if (
    !$savedOrder ||
    !$paymentId ||
    !$orderId ||
    !$signature ||
    !hash_equals($savedOrder, $orderId)
) {
    sendResponse(400, [
        'verified' => false,
        'error' => 'Payment details do not match this checkout.'
    ]);
}

// Verify payment signature
$expected = hash_hmac(
    'sha256',
    $savedOrder . '|' . $paymentId,
    RAZORPAY_KEY_SECRET
);

if (!hash_equals($expected, $signature)) {
    sendResponse(400, [
        'verified' => false,
        'error' => 'Payment signature verification failed.'
    ]);
}

// Fetch payment directly from Razorpay
$ch = curl_init(
    'https://api.razorpay.com/v1/payments/' .
    rawurlencode($paymentId)
);

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_USERPWD =>
        RAZORPAY_KEY_ID . ':' . RAZORPAY_KEY_SECRET,
    CURLOPT_HTTPAUTH => CURLAUTH_BASIC,
    CURLOPT_TIMEOUT => 25
]);

$raw = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($raw === false) {
    sendResponse(502, [
        'verified' => false,
        'error' => 'Unable to contact Razorpay.'
    ]);
}

$payment = json_decode($raw, true);

if (
    $status < 200 ||
    $status >= 300 ||
    !is_array($payment) ||
    ($payment['order_id'] ?? '') !== $savedOrder ||
    ($payment['status'] ?? '') !== 'captured' ||
    (int)($payment['amount'] ?? 0) !== PAYMENT_AMOUNT_PAISE ||
    ($payment['currency'] ?? '') !== PAYMENT_CURRENCY
) {
    sendResponse(202, [
        'verified' => false,
        'error' => 'Payment is not yet captured. Please contact support if money was deducted.'
    ]);
}

$_SESSION['hustlerai_paid'] = true;
$_SESSION['hustlerai_payment_id'] = $paymentId;

unset($_SESSION['hustlerai_order_id']);

sendResponse(200, ['verified' => true]);
