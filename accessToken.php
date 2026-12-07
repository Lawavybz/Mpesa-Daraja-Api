<?php
// Replace these with your Sandbox app credentials from the Daraja Developer Portal
$consumerKey = "KBiZAODrP1lREh3nBl8gAnacaqDZc2TAPNJuGYzUrAQAz7An";
$consumerSecret = "FFiyVWavi6X9wFvraQbEBvVNDeMUswvDSMhFC4BXj4SGEe7nd4G8A4Y7pPbRXZv3";

// ACCESS TOKEN URL
$access_token_url = 'https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials';
$headers = ['Content-Type:application/json; charset=utf8'];

$curl = curl_init($access_token_url);
curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
curl_setopt($curl, CURLOPT_HEADER, FALSE);
curl_setopt($curl, CURLOPT_USERPWD, $consumerKey . ':' . $consumerSecret);

$result = curl_exec($curl);
$status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
$result = json_decode($result);

$access_token = $result->access_token;
echo $access_token;

curl_close($curl);
?>