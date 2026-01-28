<?php
require 'config.php';


$phone = $_POST['phone'];
$amount = $_POST['amount'];
$desc = $_POST['desc'];


// Get token
$credentials = base64_encode(CONSUMER_KEY.':'.CONSUMER_SECRET);
$ch = curl_init(BASE_URL.'/oauth/v1/generate?grant_type=client_credentials');
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Basic '.$credentials]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);
$token = json_decode($response)->access_token;


$timestamp = date('YmdHis');
$password = base64_encode(SHORTCODE.PASSKEY.$timestamp);


$payload = [
'BusinessShortCode' => SHORTCODE,
'Password' => $password,
'Timestamp' => $timestamp,
'TransactionType' => 'CustomerPayBillOnline',
'Amount' => $amount,
'PartyA' => $phone,
'PartyB' => SHORTCODE,
'PhoneNumber' => $phone,
'CallBackURL' => CALLBACK_URL,
'AccountReference' => 'REPAIR_SERVICE',
'TransactionDesc' => $desc
];


$ch = curl_init(BASE_URL.'/mpesa/stkpush/v1/processrequest');
curl_setopt($ch, CURLOPT_HTTPHEADER, [
'Content-Type: application/json',
'Authorization: Bearer '.$token
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));


$response = curl_exec($ch);
curl_close($ch);


echo $response;
?>