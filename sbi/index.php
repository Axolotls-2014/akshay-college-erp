<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$orderid = "OD" . rand(10000, 90000);
/*
	Sample SBI EPay 
*/
//echo "<b><center>Payment Model</center></b><br/><br/>";
include('AES128_php.php');

for ($i=0; $i<10; $i++)
{
		$d=rand(1,30)%2;
		$d=$d ? chr(rand(65,90)) : chr(rand(48,57));
		$orderid=$orderid.$d;
}
//encryption key

$key = "A7C9F96EEE0602A61F184F4F1B92F0566B9E61D98059729EAD3229F882E81C3A";


$SuccessUrl = "https://nielitaurangabad.in/sbi/success";

$FailUrl    = "https://nielitaurangabad.in/sbi/failed";


//requestparameter 
$requestParameter  = "1000112|DOM|IN|INR|1|Other|$SuccessUrl|$FailUrl|SBIEPAY|$orderid|2|NB|ONLINE|ONLINE";

// echo '<b>Requestparameter:-</b> '.$requestParameter.'<br/><br/>';



 $AESobj = new AESEncDec();
//$aes->set_key(base64_decode($key));
//$aes->require_pkcs5();

$EncryptTrans = $AESobj->encrypt($requestParameter,$key);
// echo $orderid;


// echo '<b>Encrypted EncryptTrans:-</b>'.$EncryptTrans.'<br/><br/>';




?>


<form name="ecom" method="post" action="https://test.sbiepay.sbi/secure/AggregatorHostedListener">
<input type="text" name="EncryptTrans" value="<?php echo $EncryptTrans; ?>">
<input type="text" name="merchIdVal" value ="1000112"/>
<input type="submit" name="submit" value="Submit">
</form>





