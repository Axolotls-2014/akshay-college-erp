<!DOCTYPE html>
<html>
<head>
    <title>SBI Payment Form</title>
</head>
<body>

<form name="ecom" method="post" action="https://test.sbiepay.sbi/secure/AggregatorHostedListener">
    <input type="text" name="EncryptTrans" value="<?php echo $EncryptTrans; ?>">
    <input type="text" name="merchIdVal" value="<?php echo $merchIdVal; ?>">
    <input type="submit" name="submit" value="Submit">
</form>

</body>
</html>
