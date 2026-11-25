<?php
/**
 * config.php — HustlerAi payment settings
 *
 * Load it from your PHP files with:   require_once __DIR__ . '/config.php';
 *
 * !! KEEP THIS FILE PRIVATE !!
 *  - It holds your Razorpay SECRET. Never put it on GitHub, never paste it in a
 *    chat/email, never put it inside register.html or any browser-side file.
 *  - Best: upload it ABOVE public_html (Hostinger File Manager -> the folder
 *    that contains public_html) and require it with  __DIR__ . '/../config.php'
 *  - If it must stay inside public_html, block direct access (see bottom).
 */

declare(strict_types=1);

// Refuse to run if someone opens this file directly in the browser
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    http_response_code(403);
    exit('Forbidden');
}

/* ---------------- Razorpay ---------------- */

// Key ID (public part). Safe to be seen by the browser.
define('RAZORPAY_KEY_ID', getenv('RAZORPAY_KEY_ID') ?: 'rzp_live_TyXeGaP5V5IFxz');

// Key SECRET — get it from Razorpay Dashboard -> Account & Settings -> API Keys.
// Paste it between the quotes below, on the server only.
define('RAZORPAY_KEY_SECRET', getenv('RAZORPAY_KEY_SECRET') ?: 'PASTE_YOUR_RAZORPAY_SECRET_HERE');

// Optional: Webhook secret (Dashboard -> Webhooks), used to confirm payments server-to-server.
define('RAZORPAY_WEBHOOK_SECRET', getenv('RAZORPAY_WEBHOOK_SECRET') ?: '');

/* ---------------- Price & order ---------------- */

define('PAYMENT_AMOUNT_INR', 297);                          // price in rupees (keep same as the "Just ₹297" on the page)
define('PAYMENT_AMOUNT_PAISE', PAYMENT_AMOUNT_INR * 100);   // Razorpay needs paise
define('PAYMENT_CURRENCY', 'INR');
define('PAYMENT_NAME', 'HustlerAI Workshop');
define('PAYMENT_DESCRIPTION', 'HustlerAI Live Workshop Registration');
define('PAYMENT_THEME_COLOR', '#3b5bdb');

/* ---------------- Site ---------------- */

define('SITE_URL', 'https://hustlerai.in');
define('SUCCESS_PAGE', 'payment-success.php');

/* ---------------- Email notifications ---------------- */

// Customer details are emailed here
define('NOTIFY_EMAIL', 'helloabhishekkunwar@gmail.com');
// Sender: must be an address on YOUR domain (create it in hPanel -> Emails), not a Gmail address
define('MAIL_FROM', 'noreply@hustlerai.in');

/* ---------------- Database (optional) ---------------- */
// Fill from Hostinger hPanel -> Databases -> MySQL. Leave SAVE_TO_DB false to skip.

define('SAVE_TO_DB', false);
define('DB_HOST', 'localhost');
define('DB_NAME', '');
define('DB_USER', '');
define('DB_PASS', '');

/* ---------------- Safety check ---------------- */

function razorpayConfigured(): bool
{
    return RAZORPAY_KEY_ID !== ''
        && RAZORPAY_KEY_SECRET !== ''
        && RAZORPAY_KEY_SECRET !== 'PASTE_YOUR_RAZORPAY_SECRET_HERE';
}

/*
 * ---- If config.php must stay inside public_html ----
 * Create/append a file named .htaccess in the same folder with:
 *
 *   <Files "config.php">
 *       Require all denied
 *   </Files>
 *
 * ---- If you use GitHub ----
 * Add this line to a file named .gitignore so config.php is never uploaded:
 *
 *   config.php
 */
