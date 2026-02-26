<?php
error_reporting(0);
print_r($_REQUEST);

include('AES128_php.php');

$AESobj = new AESEncDec();

$key = "A7C9F96EEE0602A61F184F4F1B92F0566B9E61D98059729EAD3229F882E81C3A";



echo "<pre>"; print_r($_REQUEST); echo "</pre>";







if($_REQUEST['encData'] && $_REQUEST['encData']!="")
{


echo "Transactions Fetched Successfully";
echo "<br>";

echo "<br> Encrypted data = ".$_REQUEST['encData'];

echo "<br> Decrypted data = ". $encData = $AESobj->decrypt($_REQUEST['encData'], $key);
include('DV.php');

}
else
{
die("Please try again...");
}






?>



<!DOCTYPE html>
<html>
<head>
<title>Success Page</title>
</head>
<body>

<h1 style="color: green;">Transaction Success</h1>


</body>
</html>
