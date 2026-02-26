<?php


defined('BASEPATH') OR exit('No direct script access allowed');

class Db_model extends CI_Model
{
    public function sendOtpSms($otp, $phone) {
        $fields = array(
            'variables_values' => $otp,
            'route'            => 'otp',
            'numbers'          => $phone,
        );

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL            => "https://www.fast2sms.com/dev/bulkV2",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => "",
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => "POST",
            CURLOPT_POSTFIELDS     => json_encode($fields),
            CURLOPT_HTTPHEADER     => array(
                "authorization: 0RJeTDIVGyoiZXrqSjK2d7LpUauWxFwMmkPvCtHn1hElgYbfO8LqXs3MUaogFnK1YO6DW7erxc9uhNTw",
                "accept: */*",
                "cache-control: no-cache",
                "content-type: application/json"
            ),
        ));

        $response = curl_exec($curl);
        $err      = curl_error($curl);
        curl_close($curl);

        if ($err) {
            return array('status' => 'error', 'message' => $err);
        } else {
            return array('status' => 'success', 'message' => 'OTP has been sent successfully to your mobile number.');
        }
    }
    
    public function get_all_data($table, $where = NULL,$where_condition = null) {
        if ($where){
            $this->db->where($where);
        }
        $query = $this->db->get($table);
        return $query->result();
    } 
    
    public function select_all($select, $table, $where = array()) {
        $this->db->select($select);
        $this->db->from($table);
        if (!empty($where)) {
            $this->db->where($where);
        }
        $query = $this->db->get();
        return $query->result_array(); 
    }
    
    public function select($data, $table, $where = "1=1")
    {
        $this->db->select($data)->from($table)->where($where)->limit(1);
        $result = $this->db->get()->row();

        return $result->$data;
    }

    public function select_multi($data, $table, $where = "1=1")
    {
        $this->db->select($data)->from($table)->where($where)->order_by('id', 'DESC')->limit(1);
        $result = $this->db->get()->row();

        return $result;
    }

    public function update($data, $table, $where = "1=1")
    {
        $this->db->where($where);
        $this->db->update($table, $data);

    }

    public function count_all($table, $where = "1=1")
    {
        $this->db->from($table);
        $this->db->where($where);
        return $this->db->count_all_results();
    }

    public function count_attendence($from, $to, $student, $class_id, $section_id, $subject_id)
    {
        $session   = $this->select('id', 'student_session', array('student_id' => $student, 'class_id' => $class_id, 'section_id' => $section_id));
        $total     = $this->count_all('student_attendences',array('student_session_id' => $session, 'subject_id' => $subject_id, 'date >=' => $from, 'date <=' => $to));
        $present   = $this->count_all('student_attendences',array('attendence_type_id' => 1, 'student_session_id' => $session, 'subject_id' => $subject_id, 'date >=' => $from, 'date <=' => $to));
        $absent    = $this->count_all('student_attendences',array('attendence_type_id' => 4, 'student_session_id' => $session, 'subject_id' => $subject_id, 'date >=' => $from, 'date <=' => $to));
        $this->db->where('student_session_id', $session);
        $this->db->where('subject_id', $subject_id);
        $this->db->where('date >=', $from);
        $this->db->where('date <=', $to);
        $this->db->where("attendence_type_id NOT IN (1, 4)");
        $other = $this->db->count_all_results('student_attendences');
        
        $prcnt = ($total > 0) ? ($present / $total) * 100 : 0;
        
        return array(
            'total'   => $total,
            'present' => $present,
            'absent'  => $absent,
            'other'   => $other,
            'prcnt'   => $prcnt
        );
    }

    public function count_attendence2($session, $class_id, $section_id)
    {
        $total     = $this->count_all('student_attendences',array('student_session_id' => $session));
        $present   = $this->count_all('student_attendences',array('attendence_type_id' => 1, 'student_session_id' => $session));
        $absent    = $this->count_all('student_attendences',array('attendence_type_id' => 4, 'student_session_id' => $session));
        $this->db->where('student_session_id', $session);
        $this->db->where("attendence_type_id NOT IN (1, 4)");
        $other = $this->db->count_all_results('student_attendences');
        
        $prcnt = ($total > 0) ? ($present / $total) * 100 : 0;
        
        return array(
            'total'   => $total,
            'present' => $present,
            'absent'  => $absent,
            'other'   => $other,
            'prcnt'   => $prcnt
        );
    }

    public function sum($data, $table, $where = "1=1")
    {
        $this->db->select_sum($data);
        $this->db->where($where);
        $this->db->from($table);
        $result = $this->db->get()->row();
        return $result->$data;
    }
    
    public function endpoint() {
        return 6;
    }
    
    public function getOngoingPackages() {
        $currentDate = date('Y-m-d');
        $this->db->where('start_date <=', $currentDate);
        $this->db->where('end_date >=', $currentDate);
        return $this->db->get('packages')->result();
    }

    public function getUpcomingPackages() {
        $currentDate = date('Y-m-d');
        $this->db->where('start_date >', $currentDate);
        return $this->db->get('packages')->result();
    }
}
