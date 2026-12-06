
<?php
declare(strict_types=1);

if (
    isset($_SERVER['SCRIPT_FILENAME']) &&
    realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__
) {
    http_response_code(403);
    exit('Forbidden');
}

// Razorpay LIVE credentials
define('RAZORPAY_KEY_ID', 'rzp_live_TyXeGaP5V5IFxz');

// Paste the key_secret from your uploaded CSV here.
// Do not add spaces before or after it.
define('RAZORPAY_KEY_SECRET', 'PASTE_YOUR_EXISTING_CSV_SECRET_HERE');

// Fixed workshop price
define('PAYMENT_AMOUNT_INR', 297);
define('PAYMENT_AMOUNT_PAISE', 29700);
define('PAYMENT_CURRENCY', 'INR');

define('PAYMENT_NAME', 'HustlerAI Workshop');
define('PAYMENT_DESCRIPTION', 'HustlerAI Live Workshop Registration');

define('SITE_URL', 'https://hustlerai.in');
define('SUCCESS_PAGE', 'payment-success.php');

function razorpayConfigured(): bool
{
    return
        str_starts_with(RAZORPAY_KEY_ID, 'rzp_live_') &&
        RAZORPAY_KEY_SECRET !== '' &&
        RAZORPAY_KEY_SECRET !== 'PASTE_YOUR_EXISTING_CSV_SECRET_HERE';
}
<Files "config.php">
    Require all denied
</Files>
