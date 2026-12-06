
<?php
session_start();

if (empty($_SESSION['hustlerai_paid'])) {
    http_response_code(403);
    exit('Payment confirmation is not available. Please contact support if money was deducted.');
}

$pid = htmlspecialchars(
    $_SESSION['hustlerai_payment_id'] ?? '',
    ENT_QUOTES,
    'UTF-8'
);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Payment Successful | HustlerAI</title>
</head>
<body style="margin:0;background:#eef3fb;font-family:Arial,sans-serif;display:grid;min-height:100vh;place-items:center">
<main style="background:white;padding:40px;border-radius:18px;max-width:520px;text-align:center;box-shadow:0 15px 50px #0001">
<div style="font-size:52px;color:#16a36a">✓</div>
<h1>Payment Successful!</h1>
<p>Your HustlerAI Workshop registration payment has been verified.</p>
<p style="color:#65738a">Payment ID: <b><?= $pid ?></b></p>
<p>Keep this Payment ID for your records.</p>
<a href="/" style="display:inline-block;background:#0878f9;color:white;padding:13px 24px;border-radius:9px;text-decoration:none">Back to website</a>
</main>
</body>
</html>
