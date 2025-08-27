<?php
if (!isset($_GET['refno'])) {
    die("⚠ Missing Reference Number");
}

$refno = urlencode($_GET['refno']);
$url = "https://bill.pitc.com.pk/iescobill/general?refno=" . $refno;

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 10.0; Win64; x64)");
$response = curl_exec($ch);
curl_close($ch);

echo $response;
?>
