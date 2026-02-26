<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Test extends CI_Controller
{

            public function index()
    {
            $post_exam_id            = $this->input->post('post_exam_id');
            $post_exam_group_id      = $this->input->post('post_exam_group_id');
            $students_array          = $this->input->post('exam_group_class_batch_exam_student_id');
            $exam                    = $this->examgroup_model->getExamByID($post_exam_id);
            $data['exam']            = $exam;
            // $exam_grades             = $this->grade_model->getByExamType($exam->exam_group_type);
            // $data['exam_grades']     = $exam_grades;
            // $data['admitcard']       = $this->admitcard_model->get($this->input->post('admitcard_template'));
            // $data['exam_subjects']   = $this->batchsubject_model->getExamSubjects($post_exam_id);
            // $data['student_details'] = $this->examstudent_model->getStudentsAdmitCardByExamAndStudentID($students_array, $post_exam_id);
            // $data['sch_setting']     = $this->sch_setting_detail;
            // $student_admit_cards     = $this->load->view('user/exam_schedule/_printadmitcard', $data, true);
            $array                   = array('status' => '1', 'error' => '', 'page' => $data);
            echo json_encode($array);
    }
}