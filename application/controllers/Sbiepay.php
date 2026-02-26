<?php
    defined('BASEPATH') OR exit('No direct script access allowed');
    
    class Sbiepay extends MY_Controller {
        
        public function __construct() {
            parent::__construct();
            $this->load->model('Sbiepay_model');
        }
    
        public function index() {
            $orderid          = $this->Sbiepay_model->generate_order_id();
            $amount           = 100;
            $note             = 'Other';
            $SuccessUrl       = "https://nielitaurangabad.in/Sbiepay/process_request";
            $FailUrl          = "https://nielitaurangabad.in/Sbiepay/process_request";
            $requestParameter = "1000112|DOM|IN|INR|$amount|$note|$SuccessUrl|$FailUrl|SBIEPAY|$orderid|2|NB|ONLINE|ONLINE";
            $EncryptTrans     = $this->Sbiepay_model->encrypt($requestParameter);
    
            $data = [
                'EncryptTrans' => $EncryptTrans,
                'merchIdVal'   => '1000112'
            ];
            $this->Sbiepay_model->insert_data($orderid, $amount, $note);
            $this->load->view('sbi/payment_form', $data);
        }
    
        public function process_request() {
            $requestData   = $this->input->post();
            if (isset($requestData['encData']) && !empty($requestData['encData'])) {
                $encData   = $this->Sbiepay_model->decrypt($requestData['encData']);
                $dataParts = explode('|', $encData);
                $my_data   = array(
                    'tid'           => $dataParts[1],
                    'status'        => $dataParts[2],
                    'pay_mode'      => $dataParts[5],
                    'trans_date'    => $dataParts[10],
                    'bank_code'     => $dataParts[8],
                    'bank_ref'      => $dataParts[9],
                    'fee'           => $dataParts[14],
                );
                $this->Sbiepay_model->update_data($dataParts[0], $my_data);
                
                print_r($requestData['encData']);
                echo '<br>';
                print_r($encData);
                // redirect('Sbiepay');
            } else {
                die("Please try again...");
            }
        }
        
        public function push_url(){
            $requestData   = $this->input->post();
            if($requestData){
                var_dump($requestData);
            }else{
                echo 'Invalid request';
            }
        }
    }
?>
