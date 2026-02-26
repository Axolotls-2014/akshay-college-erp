<!DOCTYPE html>
<html>
<head>
    <title>Success Page</title>
</head>
<body>

<h1 style="color: green;">Transaction Success</h1>

<?php if (isset($orderId)): ?>
    <p><strong>Order ID:</strong> <?php echo $orderId; ?></p>
    <p><strong>Transaction ID:</strong> <?php echo $transactionId; ?></p>
    <p><strong>Status:</strong> <?php echo $status; ?></p>
    <p><strong>Amount:</strong> <?php echo $amount; ?></p>
    <p><strong>Payment Mode:</strong> <?php echo $paymentMode; ?></p>
    <p><strong>Bank Code:</strong> <?php echo $bankCode; ?></p>
    <p><strong>Bank Reference Number:</strong> <?php echo $bankReferenceNumber; ?></p>
    <p><strong>Transaction Date:</strong> <?php echo $transactionDate; ?></p>
    <p><strong>Merchant ID:</strong> <?php echo $merchantId; ?></p>
    <p><strong>Fee:</strong> <?php echo $fee; ?></p>
<?php else: ?>
    <p>Decryption failed or data is missing.</p>
<?php endif; ?>

</body>
</html>
