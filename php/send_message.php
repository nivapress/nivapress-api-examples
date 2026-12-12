<?php
$apiKey = 'YOUR_WSK_API_KEY';
$ch = curl_init('https://chat.nivapress.com/api/v1/messages');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . $apiKey,
        'Content-Type: application/json',
        'Accept: application/json',
    ],
    CURLOPT_POSTFIELDS => json_encode([
        'to' => '919876543210',
        'text' => 'Hello from NivaPress API!',
        'type' => 'text',
    ]),
]);
echo curl_exec($ch);
