<?php
// Load Razorpay key from config (not hardcoded here).
// See config/config.example.php for setup instructions.
require_once '../config/dbconn.php';

$apiKey = defined('RAZORPAY_KEY_ID') ? RAZORPAY_KEY_ID : '';

if (empty($apiKey)) {
    die("Payment gateway is not configured. Please set RAZORPAY_KEY_ID in config/config.php.");
}

$name   = htmlspecialchars($_POST['name']   ?? '');
$email  = htmlspecialchars($_POST['email']  ?? '');
$mobile = htmlspecialchars($_POST['mobile'] ?? '');
$amount = intval($_POST['amount'] ?? 0);

if ($amount <= 0) {
    die("Invalid donation amount.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beyond Kind - Processing Payment</title>
    <link rel="stylesheet" href="payment.css">
</head>
<body>
<form action="success.php" method="POST">
    <script
        src="https://checkout.razorpay.com/v1/checkout.js"
        data-key="<?php echo $apiKey; ?>"
        data-amount="<?php echo $amount * 100; ?>"
        data-currency="INR"
        data-order_id="<?php echo 'OID' . rand(100, 9999) . 'END'; ?>"
        data-buttontext="Donate with Razorpay"
        data-name="Beyond Kind"
        data-description="Donation"
        data-prefill.name="<?php echo $name; ?>"
        data-prefill.email="<?php echo $email; ?>"
        data-prefill.contact="<?php echo $mobile; ?>"
        data-theme.color="#009970">
    </script>
    <input type="hidden" name="amount" value="<?php echo $amount; ?>">
    <input type="hidden" name="name"   value="<?php echo $name; ?>">
</form>
</body>
</html>
