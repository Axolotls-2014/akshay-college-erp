<?php
defined('BASEPATH') or exit('No direct script access allowed');

// Include Razorpay SDK
include(APPPATH.'libraries/razorpay-php/Razorpay.php');

// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Create the Razorpay Order
use Razorpay\Api\Api;

class Razorpay
{
    private $CI;

    public function __construct()
    {
        $this->CI =& get_instance();
    }

    public function processPayment($orderDataReceived)
    {
        $this->CI->config->load('pg');
        $keyId           = config_item('RAZOR_KEY_ID');
        $keySecret       = config_item('RAZOR_KEY_SECRET'); 
        $displayCurrency = 'INR';
        
        // Initialize Razorpay API
        $api = new Api($keyId, $keySecret);
        
        // Prepare order data
        $orderData = [
            'receipt'         => $orderDataReceived['receipt'],
            'amount'          => $orderDataReceived['amount'] * 100, // Amount should be in paise
            'currency'        => 'INR',
            'payment_capture' => 1 
        ];

        // Create Razorpay order
        $razorpayOrder = $api->order->create($orderData);
        $razorpayOrderId = $razorpayOrder['id'];
        $_SESSION['razorpay_order_id'] = $razorpayOrderId;

        // Prepare data for checkout
        $data = [
            "key"                => $keyId,
            "shopping_order_id"  => $orderDataReceived['shopping_order_id'],
            "amount"             => $orderDataReceived['amount'],
            "name"               => "Nielitaurangabad",
            "description"        => "Online admission fee for nielitaurangabad",
            "prefill"            => [
                "name"           => $orderDataReceived['prefill_name'],
                "email"          => $orderDataReceived['prefill_email'],
                "contact"        => $orderDataReceived['prefill_contact'],
            ],
            "notes"         => [
                "address"           => $orderDataReceived['notes_address'],
                "merchant_order_id" => $orderDataReceived['receipt']
            ],
            "theme"         => [
                "color"     => "#F37254"
            ],
            "order_id"      => $razorpayOrderId,
        ];

        // Check if currency is not INR
        if ($displayCurrency !== 'INR') {
            // Convert amount to display currency
            $url = "https://api.fixer.io/latest?symbols=$displayCurrency&base=INR";
            $exchange = json_decode(file_get_contents($url), true);
            $displayAmount = $exchange['rates'][$displayCurrency] * $orderDataReceived['amount'] / 100;
            
            $data['display_currency']  = $displayCurrency;
            $data['display_amount']    = $displayAmount;
        }

        // Check if status is set to automatic1 or automatic
        $checkout = 'automatic';

        // Encode data as JSON
        $json = json_encode($data);

        // Include appropriate checkout file
        require("{$checkout}.php");
    }
}
