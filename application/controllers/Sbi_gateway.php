<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Sbi_gateway extends MY_Controller
{
    public function index(){
        echo 1;
    }
    

// Controller method to initiate payment
public function initiate_payment() {
    // Initialize cURL session
    $ch = curl_init();
    
    // Set up SBI API endpoint and credentials
    $api_url = 'https://api.sbipayments.com/payment/initiate';
    $merchant_id = '1000605';
    $merchant_key = 'pWhMnIEMc4q6hKdi2Fx50Ii8CKAoSIqv9ScSpwuMHM4=';
    
    // Prepare payment data
    $amount = 1;
    $customer_name = 'Akshay';
    // Add more payment data as required
    
    // Construct request payload
    $payload = array(
        'merchant_id' => $merchant_id,
        'amount' => $amount,
        'customer_name' => $customer_name,
        // Add more parameters as required by SBI API
    );
    
    // Set headers and authentication
    $headers = array(
        'Content-Type: application/json',
        'Authorization: Basic ' . base64_encode($merchant_id . ':' . $merchant_key)
    );

    // Set cURL options
    curl_setopt($ch, CURLOPT_URL, $api_url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    // Execute cURL request
    $response = curl_exec($ch);

    // Close cURL session
    curl_close($ch);
    
    // Process response
    $response_data = json_decode($response, true);
    if ($response_data['status'] == 'success') {
        // Payment initiated successfully, redirect user to payment page
        // redirect($response_data['payment_url']);
        echo "Payment initiation success: ";
    } else {
        // Payment initiation failed, handle error
        echo "Payment initiation failed: " . $response_data['error_message'];
    }
}


    
}