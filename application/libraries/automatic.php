<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Razorpay Payment</title>
    <style>
        body {
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            position: relative;
        }
        .center-content {
            text-align: center;
            position: relative;
            z-index: 1;
        }
        input[type="submit"] {
            display: none;
        }
        #background-image {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            object-fit: 100% 100%;
        }
    </style>
</head>
<body>
    <div class="center-content">
        <form name="razorpayform" action="<?php echo site_url('Welcome/razorpayverify'); ?>" method="POST">
            <script src="https://checkout.razorpay.com/v1/checkout.js"
                    data-key="<?php echo $data['key']?>"
                    data-amount="<?php echo $data['amount']?>"
                    data-currency="INR"
                    data-name="<?php echo $data['name']?>"
                    data-image="https://nielitaurangabad.in/uploads/school_content/logo/1711019561-170602601765fc162997f15!NIELIT_logo.jpg"
                    data-description="<?php echo $data['description']?>"
                    data-prefill.name="<?php echo $data['prefill']['name']?>"
                    data-prefill.email="<?php echo $data['prefill']['email']?>"
                    data-prefill.contact="<?php echo $data['prefill']['contact']?>"
                    data-notes.shopping_order_id="<?php echo $data['shopping_order_id']?>"
                    data-order_id="<?php echo $data['order_id']?>"
                    <?php if ($displayCurrency !== 'INR') { ?> data-display_amount="<?php echo $data['display_amount']?>" <?php } ?>
                    <?php if ($displayCurrency !== 'INR') { ?> data-display_currency="<?php echo $data['display_currency']?>" <?php } ?>
            ></script>
            <input type="hidden" name="shopping_order_id" value="<?php echo $data['shopping_order_id']?>">
            <a href="<?= base_url('Welcome/payment_details3') ?>"><img src="https://play777.app/game/uploads/payment.png" id="background-image" alt="Background Image"></a>
        </form>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(window).on('load', function() {
            console.log('Window loaded, clicking the payment button.');
            $('.razorpay-payment-button').click();
        });
    </script>
</body>
</html>
