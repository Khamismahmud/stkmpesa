<?php
require 'config.php';


$credentials = base64_encode(CONSUMER_KEY.':'.CONSUMER_SECRET);


$ch = curl_init(BASE_URL.'/oauth/v1/generate?grant_type=client_credentials');
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Basic '.$credentials]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);


$response = curl_exec($ch);
curl_close($ch);


$data = json_decode($response);
echo $data->access_token;
?>