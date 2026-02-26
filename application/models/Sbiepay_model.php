<?php
    defined('BASEPATH') OR exit('No direct script access allowed');
    
    class Sbiepay_model extends CI_Model {
    
        private $key = "A7C9F96EEE0602A61F184F4F1B92F0566B9E61D98059729EAD3229F882E81C3A";
    
        public function generate_order_id() {
            $orderid = "OD" . rand(10000, 90000);
            for ($i  = 0; $i < 10; $i++) {
                $d   = rand(1, 30) % 2;
                $d   = $d ? chr(rand(65, 90)) : chr(rand(48, 57));
                $orderid = $orderid . $d;
            }
            return $orderid;
        }
    
        public function insert_data($id, $amount, $note) {
            $data = array(
                'userid'         => 1,
                'application_id' => 1001,
                'orderid'        => $id,
                'amount'         => $amount,
                'note'           => $note,
            );
            $this->db->insert('sbi_epay', $data);
            return true;
        }
    
        public function update_data($orderid, $my_data) {
            $this->db->where('orderid', $orderid);
            $this->db->update('sbi_epay', $my_data);
        }
    
        public function encrypt($data) {
            $algo = 'aes-128-cbc';
            $iv   = substr($this->key, 0, 16);
            $cipherText = openssl_encrypt(
                $data,
                $algo,
                $this->key,
                OPENSSL_RAW_DATA,
                $iv
            );
            return base64_encode($cipherText);
        }
    
        public function decrypt($cipherText) {
            $algo       = 'aes-128-cbc';
            $iv         = substr($this->key, 0, 16);
            $cipherText = base64_decode($cipherText);
            return openssl_decrypt(
                $cipherText,
                $algo,
                $this->key,
                OPENSSL_RAW_DATA,
                $iv
            );
        }
    }
?>
