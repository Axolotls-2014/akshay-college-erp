<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

defined('BASEPATH') or exit('No direct script access allowed');
include(APPPATH.'libraries/razorpay-php/Razorpay.php');
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

class Welcome extends Front_Controller
{ 

    public function __construct()
    {
        parent::__construct();
        $this->load->library('media_storage');
        $this->load->config('form-builder');
        $this->load->config('app-config');
        $this->load->library(array('mailer', 'form_builder', 'mailsmsconf'));
        $this->load->model(array('frontcms_setting_model', 'complaint_Model', 'Visitors_model', 'onlinestudent_model', 'filetype_model', 'customfield_model', 'setting_model', 'examgroupstudent_model', 'examgroup_model', 'grade_model', 'marksdivision_model', 'currency_model', 'section_model'));
        $this->load->model('examstudent_model');
        $this->blood_group = $this->config->item('bloodgroup');
        $this->load->library('Ajax_pagination');
        $this->load->library('module_lib');
        $this->load->library('captchalib');
        $this->load->library('customlib');
        $this->load->helper('customfield');
        $this->load->helper('custom');

        $this->banner_content         = $this->config->item('ci_front_banner_content');
        $this->perPage                = 12;
        $ban_notice_type              = $this->config->item('ci_front_notice_content');
        $this->sch_setting_detail     = $this->setting_model->getSetting();
        $this->data['banner_notices'] = $this->cms_program_model->getByCategory($ban_notice_type, array('start' => 0, 'limit' => 5)); 
        $this->load->library(array('enc_lib', 'cart', 'auth'));
        $this->load->model('db_model');
        
    }

    public function show_404()
    {
        if ($this->session->has_userdata('admin') || $this->session->has_userdata('student')) {
            $this->load->view('errors/error_message');
        } else {
            $front_setting = $this->frontcms_setting_model->get();
            if (!$front_setting) {
                $this->load->view('errors/error_message');
            } elseif ($this->front_setting->is_active_front_cms) {
                redirect('page/404-page', 'refresh');
            } else {
                $this->load->view('errors/error_message');
            }
        }
    }

    public function index()
    {
        $menu_list                = $this->cms_menu_model->getBySlug('main-menu');
        $this->data['main_menus'] = $this->cms_menuitems_model->getMenus($menu_list['id']);

        reset($this->data['main_menus']);
        $setting_data                 = $this->setting_model->get();
        $first_key                    = key($this->data['main_menus']);
        $home_page_slug               = $this->data['main_menus'][$first_key]['page_slug'];
        $setting                      = $this->frontcms_setting_model->get();
        $this->data['active_menu']    = $home_page_slug;
        $this->data['page_side_bar']  = $setting->is_active_sidebar;
        $this->data['cookie_consent'] = $setting->cookie_consent;
        $result                       = $this->cms_program_model->getByCategory($this->banner_content);
        $this->data['page']           = $this->cms_page_model->getBySlug($home_page_slug);
        if (!empty($result)) {
            $this->data['banner_images'] = $this->cms_program_model->front_cms_program_photos($result[0]['id']);
        }
        $this->data['setting_data'] = $setting_data;
        
        if ($this->module_lib->hasModule('online_course')) {
            $this->load->model('course_model');
            $this->data['course_setting'] = $this->course_model->getOnlineCourseSettings();
        }
        
        $this->load_theme('home');
    }

    public function page($slug)
    {
        $page = $this->cms_page_model->getBySlug(urldecode($slug));
        if (!$page) {
            $this->data['page'] = $this->cms_page_model->getBySlug('404-page');
        } else {
            $this->data['page'] = $page;
        }

        if ($page['is_homepage']) {
            redirect('frontend');
        }
        $this->data['active_menu']       = $slug;
        $this->data['page_side_bar']     = $this->data['page']['sidebar'];
        $setting_data                    = $this->setting_model->get();
        $this->data['setting_data']      = $setting_data;
        
        if ($this->module_lib->hasModule('online_course')) {
            $this->load->model('course_model');
            $this->data['course_setting'] = $this->course_model->getOnlineCourseSettings();
        }
        
        $this->data['page_content_type'] = "";
        if (!empty($this->data['page']['category_content'])) {
            $content_array = $this->data['page']['category_content'];

            reset($content_array);
            $first_key = key($content_array);
            $totalRec  = $this->cms_program_model->getByCategory($content_array[$first_key],[],1);
            if (!empty($totalRec)) {
                $totalRec = count($totalRec);
            } else {
                $totalRec = 0;
            }

            $config['target']     = '#postList';
            $config['base_url']   = base_url() . 'welcome/ajaxPaginationData';
            $config['total_rows'] = $totalRec;
            $config['per_page']   = $this->perPage;
            $config['link_func']  = 'searchFilter';
            $this->ajax_pagination->initialize($config);
            //get the posts data
            $this->data['page']['category_content'][$first_key] = $this->cms_program_model->getByCategory($content_array[$first_key], array('limit' => $this->perPage),1);
            $this->data['page_content_type'] = $content_array[$first_key];
            //load the view
        }
        $this->data['page_form'] = false;

        if (strpos($page['description'], '[form-builder:') !== false) {
            $this->data['page_form'] = true;
            $start                   = '[form-builder:';
            $end                     = ']';

            $form_name = $this->customlib->getFormString($page['description'], $start, $end);
            $form = $this->config->item($form_name);

            $this->data['form_name'] = $form_name;
            $this->data['form']      = $form;

            if (!empty($form)) {
                foreach ($form as $form_key => $form_value) {

                    if (isset($form_value['validation'])) {
                        $display_string = (preg_replace('/[^A-Za-z0-9\-]/', ' ', $form_value['id']));

                        if ($form_value['id'] == "captcha") {
                            $this->form_validation->set_rules($form_value['id'], $this->lang->line($display_string), $form_value['validation']);
                        } else {
                            $this->form_validation->set_rules($form_value['id'], $this->lang->line($display_string), $form_value['validation']);
                        }
                    }
                }

                if ($this->form_validation->run() == false) {

                } else {
                    $setting = $this->frontcms_setting_model->get();
                    $response_message = $form['email_title']['mail_response'];
                    $record           = $this->input->post();
                    if ($record['form_name'] == 'contact_us') {
                        $email     = $this->input->post('email');
                        $name      = $this->input->post('name');
                        $cont_data = array(
                            'name'    => $name,
                            'source'  => 'Online',
                            'email'   => $this->input->post('email'),
                            'purpose' => $this->input->post('subject'),
                            'date'    => date('Y-m-d'),
                            'note'    => $this->input->post('description') . " (Sent from online front site)",
                        );
                        $visitor_id = $this->Visitors_model->add($cont_data);
                    }

                    if ($record['form_name'] == 'complain') {
                        $complaint_data = array(
                            'complaint_type' => 'General',
                            'source'         => 'Online',
                            'name'           => $this->input->post('name'),
                            'email'          => $this->input->post('email'),
                            'contact'        => $this->input->post('contact_no'),
                            'date'           => date('Y-m-d'),
                            'description'    => $this->input->post('description'),
                        );
                        $complaint_id = $this->complaint_Model->add($complaint_data);
                    }

                    $email_subject = $record['email_title'];
                    $mail_body     = "";
                    unset($record['email_title']);
                    unset($record['submit']);
                    foreach ($record as $fetch_k_record => $fetch_v_record) {
                        $mail_body .= ucwords($fetch_k_record) . ": " . $fetch_v_record;
                        $mail_body .= "<br/>";
                    }
                    if (!empty($setting) && $setting->contact_us_email != "") {
                        $this->mailer->send_mail($setting->contact_us_email, $email_subject, $mail_body);
                    }

                    $this->session->set_flashdata('msg', $this->lang->line('success_message'));
                    redirect('page/' . $slug, 'refresh');
                }
            }
        }

        $this->load_theme('pages/page');
    }

    public function ajaxPaginationData()
    {
        $page              = $this->input->post('page');
        $page_content_type = $this->input->post('page_content_type');
        if (!$page) {
            $offset = 0;
        } else {
            $offset = $page;
        }
        $data['page_content_type'] = $page_content_type;
        //total rows count
        $totalRec = count($this->cms_program_model->getByCategory($page_content_type));
        //pagination configuration
        $config['target']     = '#postList';
        $config['base_url']   = base_url() . 'welcome/ajaxPaginationData';
        $config['total_rows'] = $totalRec;
        $config['per_page']   = $this->perPage;
        $config['link_func']  = 'searchFilter';
        $this->ajax_pagination->initialize($config);
        //get the posts data
        $data['category_content'] = $this->cms_program_model->getByCategory($page_content_type, array('start' => $offset, 'limit' => $this->perPage));
        //load the view
        $this->load->view('themes/default/pages/ajax-pagination-data', $data, false);
    }

    public function read($slug)
    {
        $this->data['active_menu'] = 'home';
        $page                      = $this->cms_program_model->getBySlug(urldecode($slug));
        $this->data['page_side_bar']  = $page['sidebar'];
        $this->data['featured_image'] = $page['feature_image'];
        $this->data['page']           = $page;
        $setting_data                 = $this->setting_model->get();
        $this->data['setting_data']   = $setting_data;
        
        if ($this->module_lib->hasModule('online_course')) {
            $this->load->model('course_model');
            $this->data['course_setting'] = $this->course_model->getOnlineCourseSettings();
        }    
        $this->load_theme('pages/read');
    }

    public function getSections()
    {
        $class_id = $this->input->post('class_id');
        $data     = $this->section_model->getClassBySectionAll($class_id);
        echo json_encode($data);
    }

    public function admission()
    {
        if ($this->module_lib->hasActive('online_admission')) {
            $this->data['active_menu'] = 'online_admission';
            $page                      = array('title' => 'Online Admission Form', 'meta_title' => 'online admission form', 'meta_keyword' => 'online admission form', 'meta_description' => 'online admission form');
            $this->data['page_side_bar']  = false;
            $this->data['featured_image'] = false;
            $this->data['page']           = $page;
            ///============
            $this->data['form_admission'] = $this->setting_model->getOnlineAdmissionStatus();
            $genderList                   = $this->customlib->getGender();
            $this->data['genderList']     = $genderList;
            $this->data['title']          = 'Add Student';
            $this->data['title_list']     = 'Online Admission Form';
            $data["student_categorize"]   = 'class';
            $session                      = $this->setting_model->getCurrentSession();
            $class                        = $this->class_model->getAll();
            $this->data['classlist']      = $class;
            $this->data['sch_setting']    = $this->sch_setting_detail;
            $category                     = $this->category_model->get();
            $this->data['categorylist']   = $category;
            $this->data["bloodgroup"]     = $this->blood_group;
            $houses                       = $this->student_model->gethouselist();
            $this->data['houses']         = $houses;
            $reference_no                 = "";
            $refence_status               = "";
            $sch_setting                  = $this->sch_setting_detail;
            $setting_data               = $this->setting_model->get();
            
            $this->data['setting_data'] = $setting_data;
            $this->data['online_admission_instruction']      = $sch_setting->online_admission_instruction;
            $this->data['online_admission_application_form'] = $sch_setting->online_admission_application_form;
            
            if ($this->module_lib->hasModule('online_course')) {
                $this->load->model('course_model');
                $this->data['course_setting'] = $this->course_model->getOnlineCourseSettings();
            }
        
            if ($this->captchalib->is_captcha('admission')) {
                if($this->input->post('captcha')){
                    $this->form_validation->set_rules('captcha', $this->lang->line('captcha'), 'trim|required|callback_check_captcha');
                }else{
                    $this->form_validation->set_rules('captcha', $this->lang->line('captcha'), 'trim|required');
                }
            }

            if ($this->customlib->getfieldstatus('student_email')) {
                $this->form_validation->set_rules(
                    'email', $this->lang->line('email'), array(
                        'trim', 'valid_email', 'required',
                        array('check_student_email_exists', array($this->onlinestudent_model, 'check_student_email_exists')),
                    )
                );
            }

            $this->form_validation->set_rules('firstname', $this->lang->line('first_name'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('dob', $this->lang->line('date_of_birth'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('gender', $this->lang->line('gender'), 'trim|required|xss_clean');

            if ($this->customlib->getfieldstatus('if_guardian_is')) {
                $this->form_validation->set_rules('guardian_is', $this->lang->line('guardian'), 'trim|required|xss_clean');
                $this->form_validation->set_rules('guardian_name', $this->lang->line('guardian_name'), 'trim|required|xss_clean');
                $this->form_validation->set_rules('guardian_relation', $this->lang->line('guardian_relation'), 'trim|required|xss_clean'); 
            }

            if (!empty($_FILES['document']['name'])) {
                $this->form_validation->set_rules('document', $this->lang->line('documents'), 'callback_document_handle_upload[document]');
            }

            if (!empty($_FILES['father_pic']['name'])) {
                $this->form_validation->set_rules('father_pic', $this->lang->line('father_photo'), 'callback_image_handle_upload[father_pic]');
            }

            if (!empty($_FILES['mother_pic']['name'])) {
                $this->form_validation->set_rules('mother_pic', $this->lang->line('mother_photo'), 'callback_image_handle_upload[mother_pic]');
            }

            if (!empty($_FILES['file']['name'])) {
                $this->form_validation->set_rules('file', $this->lang->line('student_photo'), 'callback_image_handle_upload[file]');
            }

            if (!empty($_FILES['guardian_pic']['name'])) {
                $this->form_validation->set_rules('guardian_pic', $this->lang->line('guardian_photo'), 'callback_image_handle_upload[guardian_pic]');
            }

            $custom_fields = $this->customfield_model->getByBelong('students');
            
            foreach ($custom_fields as $custom_fields_key => $custom_fields_value) {
                if ($custom_fields_value['validation'] && $this->customlib->getfieldstatus($custom_fields_value['name'])) {
                    $custom_fields_id   = $custom_fields_value['id'];
                    $custom_fields_name = $custom_fields_value['name'];
                    $this->form_validation->set_rules("custom_fields[students][" . $custom_fields_id . "]", $custom_fields_name, 'trim|required');
                }
            }
         
            if ($this->form_validation->run() == false) {
                 
                $this->load_theme('pages/admission', $this->config->item('front_layout'));
            } else {
                //==============
                   
                $document_validate  = true;
                $custom_field_post  = $this->input->post("custom_fields[students]");
                $custom_value_array = array();
                if (!empty($custom_field_post)) {

                    foreach ($custom_field_post as $key => $value) {
                        $check_field_type = $this->input->post("custom_fields[students][" . $key . "]");
                        $field_value      = is_array($check_field_type) ? implode(",", $check_field_type) : $check_field_type;
                        $array_custom     = array(
                            'belong_table_id' => 0,
                            'custom_field_id' => $key,
                            'field_value'     => $field_value,
                        );
                        $custom_value_array[] = $array_custom;
                    }
                }

                //=====================
                if ($document_validate) {

                    $class_id   = $this->input->post('class_id');
                    $section_id = $this->input->post('section_id');

                    $data = array(
                        'firstname'        => $this->input->post('firstname'),
                        'class_section_id' => $this->input->post('section_id'),
                        'dob'              => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('dob'))),
                        'gender'           => $this->input->post('gender'),

                    );
                    // for inserting system fields

                    if ($this->customlib->getfieldstatus('if_guardian_is')) {
                        $data['guardian_is'] = $this->input->post('guardian_is');

                        $data['guardian_name']     = $this->input->post('guardian_name');
                        $data['guardian_relation'] = $this->input->post('guardian_relation');
                        $data['guardian_phone']    = $this->input->post('guardian_phone');

                        if ($this->customlib->getfieldstatus('guardian_occupation')) {
                            $data['guardian_occupation'] = $this->input->post('guardian_occupation');
                        }
                        if ($this->customlib->getfieldstatus('guardian_email')) {
                            $data['guardian_email'] = $this->input->post('guardian_email');
                        }
                        if ($this->customlib->getfieldstatus('guardian_address')) {
                            $data['guardian_address'] = $this->input->post('guardian_address');
                        }
                    }

                    $middlename       = $this->input->post('middlename');
                    $lastname         = $this->input->post('lastname');
                    $mobileno         = $this->input->post('mobileno');
                    $email            = $this->input->post('email');
                    $category_id      = $this->input->post('category_id');
                    $religion         = $this->input->post('religion');
                    $cast             = $this->input->post('cast');
                    $house            = empty2null($this->input->post('house'));
                    $blood_group      = $this->input->post('blood_group');
                    $height           = $this->input->post('height');
                    $weight           = $this->input->post('weight');
                    $measurement_date = $this->input->post('measure_date');

                    $father_name       = $this->input->post('father_name');
                    $father_phone      = $this->input->post('father_phone');
                    $father_occupation = $this->input->post('father_occupation');

                    $mother_name       = $this->input->post('mother_name');
                    $mother_phone      = $this->input->post('mother_phone');
                    $mother_occupation = $this->input->post('mother_occupation');
                    $previous_school   = $this->input->post('previous_school');
                    $note              = $this->input->post('note');

                    $current_address   = $this->input->post('current_address');
                    $permanent_address = $this->input->post('permanent_address');

                    $bank_account_no = $this->input->post('bank_account_no');
                    $bank_name       = $this->input->post('bank_name');
                    $ifsc_code       = $this->input->post('ifsc_code');
                    $adhar_no        = $this->input->post('adhar_no');
                    $samagra_id      = $this->input->post('samagra_id');
                    $rte             = $this->input->post('rte');

                    if (isset($middlename)) {
                        $data['middlename'] = $this->input->post('middlename');
                    }
                    if (isset($lastname)) {
                        $data['lastname'] = $this->input->post('lastname');
                    }
                    if (isset($mobileno)) {
                        $data['mobileno'] = $this->input->post('mobileno');
                    }
                    if (isset($email)) {
                        $data['email'] = $this->input->post('email');
                    }  
                    if ($category_id) {
                        $data['category_id'] = $this->input->post('category_id');
                    }else{
                        $data['category_id'] = NULL;
                    }
                    if (isset($religion)) {
                        $data['religion'] = $this->input->post('religion');
                    }
                    if (isset($cast)) {
                        $data['cast'] = $this->input->post('cast');
                    }
                    if (isset($house)) {
                        $data['school_house_id'] = $this->input->post('house');
                    }
                    if (isset($blood_group)) {
                        $data['blood_group'] = $this->input->post('blood_group');
                    }
                    if (isset($height)) {
                        $data['height'] = $this->input->post('height');
                    }
                    if (isset($weight)) {
                        $data['weight'] = $this->input->post('weight');
                    }
                    if (isset($weight)) {
                        $data['weight'] = $this->input->post('weight');
                    }
                    if (!empty($measurement_date)) {
                        $data['measurement_date'] = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('measure_date')));
                    }
                    if (isset($father_name)) {
                        $data['father_name'] = $this->input->post('father_name');
                    }
                    if (isset($father_phone)) {
                        $data['father_phone'] = $this->input->post('father_phone');
                    }
                    if (isset($father_occupation)) {
                        $data['father_occupation'] = $this->input->post('father_occupation');
                    }
                    if (isset($mother_name)) {
                        $data['mother_name'] = $this->input->post('mother_name');
                    }
                    if (isset($mother_phone)) {
                        $data['mother_phone'] = $this->input->post('mother_phone');
                    }
                    if (isset($mother_occupation)) {
                        $data['mother_occupation'] = $this->input->post('mother_occupation');
                    }
                    if ($current_address) {
                        $data['current_address'] = $this->input->post('current_address');
                    }
                    if ($permanent_address) {
                        $data['permanent_address'] = $this->input->post('permanent_address');
                    }
                    if (isset($bank_account_no)) {
                        $data['bank_account_no'] = $this->input->post('bank_account_no');
                    }
                    if (isset($bank_name)) {
                        $data['bank_name'] = $this->input->post('bank_name');
                    }
                    if (isset($ifsc_code)) {
                        $data['ifsc_code'] = $this->input->post('ifsc_code');
                    }
                    if (isset($adhar_no)) {
                        $data['adhar_no'] = $this->input->post('adhar_no');
                    }
                    if (isset($samagra_id)) {
                        $data['samagra_id'] = $this->input->post('samagra_id');
                    }
                    if (isset($note)) {
                        $data['note'] = $this->input->post('note');
                    }
                    if (isset($previous_school)) {
                        $data['previous_school'] = $this->input->post('previous_school');
                    }
                    if (isset($rte)) {
                        $data['rte'] = $this->input->post('rte');
                    }

                    do {
                        $reference_no   = mt_rand(100000, 999999);
                        $refence_status = $this->onlinestudent_model->checkreferenceno($reference_no);
                    } while ($refence_status);

                    $data['reference_no'] = $reference_no;

                    if (isset($_FILES["document"]) && !empty($_FILES['document']['name'])) {
                        $img_name         = $this->media_storage->fileupload("document", "./uploads/student_documents/online_admission_doc/");     
                        
                        $data['document'] = $img_name;
                    }

                    if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {
                        $img_name      = $this->media_storage->fileupload("file", "./uploads/student_images/online_admission_image/");
                        $data['image'] = 'uploads/student_images/online_admission_image/' . $img_name;
                    }

                    if (isset($_FILES["father_pic"]) && !empty($_FILES['father_pic']['name'])) {
                        $img_name           = $this->media_storage->fileupload("father_pic", "./uploads/student_images/online_admission_image/");
                        $data['father_pic'] = 'uploads/student_images/online_admission_image/' .$img_name;
                    }

                    if (isset($_FILES["mother_pic"]) && !empty($_FILES['mother_pic']['name'])) {
                        $img_name           = $this->media_storage->fileupload("mother_pic", "./uploads/student_images/online_admission_image/");
                        $data['mother_pic'] = 'uploads/student_images/online_admission_image/' .$img_name;
                    }

                    if (isset($_FILES["guardian_pic"]) && !empty($_FILES['guardian_pic']['name'])) {

                        $img_name             = $this->media_storage->fileupload("guardian_pic", "./uploads/student_images/online_admission_image/");
                        $data['guardian_pic'] = 'uploads/student_images/online_admission_image/' .$img_name;
                    }
                    $data['hostel_room_id']      = null;
                    
                    
                    $insert_id = $this->onlinestudent_model->add($data);
                    if (!empty($custom_value_array)) {
                        $this->customfield_model->onlineadmissioninsertRecord($custom_value_array, $insert_id);
                    }

                    $this->data['class_id']            = $class_id;
                    $this->data['section_id']          = $section_id;
                    $this->data['roll_no']             = $this->input->post('roll_no');
                    $this->data['mobileno']            = $this->input->post('mobileno');
                    $this->data['email']               = $this->input->post('email');
                    $this->data['firstname']           = $this->input->post('firstname');
                    $this->data['lastname']            = $this->input->post('lastname');
                    $this->data['mobileno']            = $this->input->post('mobileno');
                    $this->data['class_section_id']    = $this->input->post('section_id');
                    $this->data['guardian_is']         = $this->input->post('guardian_is');
                    $this->data['dob']                 = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('dob')));
                    $this->data['ifsc_code']           = $this->input->post('ifsc_code');
                    $this->data['bank_account_no']     = $this->input->post('bank_account_no');
                    $this->data['bank_name']           = $this->input->post('bank_name');
                    $this->data['current_address']     = $this->input->post('current_address');
                    $this->data['permanent_address']   = $this->input->post('permanent_address');
                    $this->data['father_name']         = $this->input->post('father_name');
                    $this->data['father_phone']        = $this->input->post('father_phone');
                    $this->data['father_occupation']   = $this->input->post('father_occupation');
                    $this->data['mother_name']         = $this->input->post('mother_name');
                    $this->data['mother_phone']        = $this->input->post('mother_phone');
                    $this->data['mother_occupation']   = $this->input->post('mother_occupation');
                    $this->data['guardian_occupation'] = $this->input->post('guardian_occupation');
                    $this->data['guardian_email']      = $this->input->post('guardian_email');
                    $this->data['gender']              = $this->input->post('gender');
                    $this->data['guardian_name']       = $this->input->post('guardian_name');
                    $this->data['guardian_relation']   = $this->input->post('guardian_relation');
                    $this->data['guardian_phone']      = $this->input->post('guardian_phone');
                    $this->data['guardian_address']    = $this->input->post('guardian_address');
                    $this->data['note']                = $this->input->post('note');
                    $this->data['previous_school']     = $this->input->post('previous_school');
                    $this->data['house']               = $this->input->post('house');
                    $this->data['blood_group']         = $this->input->post('blood_group');
                    $this->data['measure_date']         = $this->input->post('measure_date');
                    
                    $this->data['admission_id']        = $insert_id;
                    $this->session->set_userdata('validlogin', $reference_no);
                    $this->session->set_flashdata('msg', '<div class="alert alert-success">' . ' ' . $this->lang->line('thanks_for_registration_please_note_your_reference_number') . ' ' . $reference_no . ' ' . $this->lang->line('for_further_communication') . '</div>');
                    redirect('welcome/online_admission_review/' . $reference_no);
                }
            }
        }
    }
    
    
    
        public function admissions()
    {
        if ($this->module_lib->hasActive('online_admission')) {
            $this->data['active_menu'] = 'online_admission';
            $page                      = array('title' => 'Online Admission Form', 'meta_title' => 'online admission form', 'meta_keyword' => 'online admission form', 'meta_description' => 'online admission form');
            $this->data['page_side_bar']  = false;
            $this->data['featured_image'] = false;
            $this->data['page']           = $page;
            ///============
            $this->data['form_admission'] = $this->setting_model->getOnlineAdmissionStatus();
            $genderList                   = $this->customlib->getGender();
            $this->data['genderList']     = $genderList;
            $this->data['title']          = 'Add Student';
            $this->data['title_list']     = 'Online Admission Form';
            $data["student_categorize"]   = 'class';
            $session                      = $this->setting_model->getCurrentSession();
            $class                        = $this->class_model->getAll();
            $this->data['classlist']      = $class;
            $this->data['sch_setting']    = $this->sch_setting_detail;
            $category                     = $this->category_model->get();
            $this->data['categorylist']   = $category;
            $this->data["bloodgroup"]     = $this->blood_group;
            $houses                       = $this->student_model->gethouselist();
            $this->data['houses']         = $houses;
            $reference_no                 = "";
            $refence_status               = "";
            $sch_setting                  = $this->sch_setting_detail;
            $setting_data               = $this->setting_model->get();
            
            $this->data['setting_data'] = $setting_data;
            $this->data['online_admission_instruction']      = $sch_setting->online_admission_instruction;
            $this->data['online_admission_application_form'] = $sch_setting->online_admission_application_form;
            
            if ($this->module_lib->hasModule('online_course')) {
                $this->load->model('course_model');
                $this->data['course_setting'] = $this->course_model->getOnlineCourseSettings();
            }
        
        
            if ($this->customlib->getfieldstatus('student_email')) {
                $this->form_validation->set_rules(
                    'email', $this->lang->line('email'), array(
                        'trim', 'valid_email', 'required',
                        array('check_student_email_exists', array($this->onlinestudent_model, 'check_student_email_exists')),
                    )
                );
            }

            $this->form_validation->set_rules('firstname', $this->lang->line('first_name'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('password', $this->lang->line('password'), 'trim|required|min_length[6]|max_length[20]|xss_clean');
            $this->form_validation->set_rules('cpassword', 'Confirm Password', 'trim|required|matches[password]|xss_clean');
            $this->form_validation->set_rules('lastname', $this->lang->line('last_name'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('mobileno', $this->lang->line('mobile_number'), 'trim|required|xss_clean|numeric|min_length[10]|max_length[15]');


                $document_validate  = true;

            if ($this->form_validation->run() == false) {
                $this->load_theme('pages/admission_new', $this->config->item('front_layout'));
            } else {
             
                if ($document_validate) {
                    $class_id   = $this->input->post('class_id');
                    $section_id = $this->input->post('section_id');

                    $data = array(
                        'firstname'        => $this->input->post('firstname'),
                        'class_section_id' => $this->input->post('section_id'),

                    );

                    $lastname         = $this->input->post('lastname');
                    $mobileno         = $this->input->post('mobileno');
                    $email            = $this->input->post('email');

               
                    


                
                    if (isset($lastname)) {
                        $data['lastname'] = $this->input->post('lastname');
                    }
                    if (isset($mobileno)) {
                        $data['mobileno'] = $this->input->post('mobileno');
                    }
                    if (isset($email)) {
                        $data['email'] = $this->input->post('email');
                    }  
                  
                    do {
                        $reference_no   = mt_rand(100000, 999999);
                        $refence_status = $this->onlinestudent_model->checkreferenceno($reference_no);
                    } while ($refence_status);

                    $data['reference_no'] = $reference_no;

                    
                 
                    $data['hostel_room_id']      = null;
                    $data['password']      = $this->input->post('password');
                    
                    $insert_id = $this->onlinestudent_model->add($data);
                    if (!empty($custom_value_array)) {
                        $this->customfield_model->onlineadmissioninsertRecord($custom_value_array, $insert_id);
                    }

                    $this->data['class_id']            = $class_id;
                    $this->data['section_id']          = $section_id;
                    $this->data['roll_no']             = $this->input->post('roll_no');
                    $this->data['mobileno']            = $this->input->post('mobileno');
                    $this->data['email']               = $this->input->post('email');
                    $this->data['firstname']           = $this->input->post('firstname');
                    $this->data['lastname']            = $this->input->post('lastname');
                    $this->data['mobileno']            = $this->input->post('mobileno');
                    $this->data['class_section_id']    = $this->input->post('section_id');
                    $this->data['discipline']    = $this->input->post('discipline');
                    $this->data['specialization']    = $this->input->post('specialization');

                    $this->data['admission_id']        = $insert_id;
                    $this->session->set_userdata('validlogin', $reference_no);
                    $this->session->set_flashdata('msg', '<div class="alert alert-success">' . ' ' . $this->lang->line('thanks_for_registration_please_note_your_reference_number') . ' ' . $reference_no . ' ' . $this->lang->line('for_further_communication') . '</div>');
                    redirect('welcome/admissions/' . $reference_no);
                                   

                }
            }
        }
    }

    public function online_admission_review($reference_no=null)
    {
        $ref_status    = $this->onlinestudent_model->checkreferenceno($reference_no);
        $admin_session = $this->session->userdata('admin');

        $status = "";
        if (!empty($admin_session)) {
            $status = "admin";
        }
        if ($this->session->userdata('validlogin') != $reference_no && $status != "admin" ) {
            exit('No direct script access allowed');
        }
        $currencies = get_currency_list();
        if ($ref_status) {

            $this->data['active_menu'] = 'online_admission';
            $page                      = array('title' => 'online admission review', 'meta_title' => 'online admission review', 'meta_keyword' => 'online admission review', 'meta_description' => 'online admission review');

            $this->data['page_side_bar']  = false;
            $this->data['featured_image'] = false;
            $this->data['page']           = $page;
            $this->data['meta_title']     = 'Oline Admission Review';
            ///============
            $this->data['status']           = $status;
            $this->data['form_admission']   = $this->setting_model->getOnlineAdmissionStatus();
            $genderList                     = $this->customlib->getGender();
            $this->data['genderList']       = $genderList;
            $this->data['title']            = 'Add Student';
            $this->data['title_list']       = 'Recently Added Student';
            $data["student_categorize"]     = 'class';
            $session                        = $this->setting_model->getCurrentSession();
            $id                             = $this->onlinestudent_model->getidbyrefno($reference_no);
            $class                          = $this->class_model->getAll();
            $this->data['classlist']        = $class;
            $this->data['sch_setting']      = $this->sch_setting_detail;
            $category                       = $this->category_model->get();
            $this->data['categorylist']     = $category;
            $result                         = $this->onlinestudent_model->get($id);
            $classresult                    = $this->onlinestudent_model->getclassbyclasssectionid($result['class_section_id']);
            $class_id                       = $classresult['class_id'];
            $class_name                     = $classresult['class'];
            $this->data['class_name']       = $class_name;
            $this->data['class_section_id'] = $result['section_id'];
            $this->data['firstname']        = $result['firstname'];
            $this->data['middlename']       = $result['middlename'];
            $this->data['lastname']         = $result['lastname'];
            $this->data['gender']           = $result['gender'];
            if ($result['dob'] != null && $result['dob'] != '0000-00-00') {
                $this->data['dob'] = $result['dob'];
            } else {
                $this->data['dob'] = "";
            }
            $this->data['mobileno']    = $result['mobileno'];
            $this->data['email']       = $result['email'];
            $this->data['category_id'] = $result['category_id'];
            $this->data['category']    = $result['category'];
            $this->data['religion']    = $result['religion'];
            $this->data['cast']        = $result['cast'];
            if ($result['school_house_id'] != 0) {
                $this->data['house_name'] = $this->customlib->gethousename($result['school_house_id']);
            } else {
                $this->data['house_name'] = "";
            }
            $this->data['house_id']    = $result['school_house_id'];
            $this->data['blood_group'] = $result['blood_group'];
            $this->data['height']      = $result['height'];
            $this->data['weight']      = $result['weight'];

            if ($result['measurement_date'] != null && $result['measurement_date'] != '0000-00-00') {
                $this->data['measurement_date'] = date($this->customlib->dateformat($result['measurement_date']));
            } else {
                $this->data['measurement_date'] = "";
            }

            $this->data['application_date'] = date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat(date("Y-m-d", strtotime($result['created_at']))));

            $this->data['student_pic'] = $result['image'];

            $this->data['father_name']       = $result['father_name'];
            $this->data['father_phone']      = $result['father_phone'];
            
            $this->data['fathers_email']      = $result['fathers_email'];
            $this->data['father_annual_income']      = $result['father_annual_income'];

            $this->data['father_occupation'] = $result['father_occupation'];
            $this->data['father_pic']        = $result['father_pic'];
            $this->data['mother_name']       = $result['mother_name'];
            $this->data['mother_phone']      = $result['mother_phone'];
            $this->data['mother_occupation'] = $result['mother_occupation'];
            $this->data['mother_pic']        = $result['mother_pic'];

            $this->data['guardian_is']         = $result['guardian_is'];
            $this->data['guardian_name']       = $result['guardian_name'];
            $this->data['guardian_relation']   = $result['guardian_relation'];
            $this->data['guardian_email']      = $result['guardian_email'];
            $this->data['guardian_pic']        = $result['guardian_pic'];
            $this->data['guardian_phone']      = $result['guardian_phone'];
            $this->data['guardian_occupation'] = $result['guardian_occupation'];
            $this->data['guardian_address']    = $result['guardian_address'];

            $this->data['current_address']   = $result['current_address'];
            $this->data['permanent_address'] = $result['permanent_address'];

            $this->data['bank_account_no'] = $result['bank_account_no'];
            $this->data['bank_name']       = $result['bank_name'];
            $this->data['ifsc_code']       = $result['ifsc_code'];
            $this->data['adhar_no']        = $result['adhar_no'];
            $this->data['samagra_id']      = $result['samagra_id'];

            $this->data['previous_school'] = $result['previous_school'];
            $this->data['note']            = $result['note'];
            $this->data['rte']             = $result['rte'];
            $this->data['reference_no']    = $result['reference_no'];
            $this->data['transaction_id']  = $this->customlib->gettransactionid($result['id']);
            $this->data['transaction_paid_amount']  = $this->customlib->gettransactionpaidamount($result['id']);

            $this->data['form_status']  = $result['form_status'];
            $this->data['paid_status']  = $result['paid_status'];
            $this->data['admission_id'] = $id;
            $this->data['reference_no'] = $result['reference_no'];
            $this->data['id']           = $id;

            $this->data['online_admission_payment'] = $this->sch_setting_detail->online_admission_payment;
            $this->data['online_admission_amount']  = $this->sch_setting_detail->online_admission_amount;

            $this->data['online_admission_conditions'] = $this->sch_setting_detail->online_admission_conditions;
            $setting_data                              = $this->setting_model->get();

            $this->data['setting_data'] = $setting_data;
            $this->data['currencies'] = $currencies;
            
            if ($this->module_lib->hasModule('online_course')) {
                $this->load->model('course_model');
                $this->data['course_setting'] = $this->course_model->getOnlineCourseSettings();
            }
        
            $this->load_theme('pages/online_admission_review', $this->config->item('front_layout'));
 
        } else {
            $this->show_404();
        }
    }    
    
    
        public function online_admission_review_new($reference_no=null)
    {
        $ref_status    = $this->onlinestudent_model->checkreferenceno($reference_no);
        $admin_session = $this->session->userdata('admin');

        $status = "";
        if (!empty($admin_session)) {
            $status = "admin";
        }
        if ($this->session->userdata('validlogin') != $reference_no && $status != "admin" ) {
            exit('No direct script access allowed');
        }
        $currencies = get_currency_list();
        if ($ref_status) {

            $this->data['active_menu'] = 'online_admission';
            $page                      = array('title' => 'online admission review', 'meta_title' => 'online admission review', 'meta_keyword' => 'online admission review', 'meta_description' => 'online admission review');

            $this->data['page_side_bar']  = false;
            $this->data['featured_image'] = false;
            $this->data['page']           = $page;
            $this->data['meta_title']     = 'Oline Admission Review';
            ///============
            $this->data['status']           = $status;
            $this->data['form_admission']   = $this->setting_model->getOnlineAdmissionStatus();
            $genderList                     = $this->customlib->getGender();
            $this->data['genderList']       = $genderList;
            $this->data['title']            = 'Add Student';
            $this->data['title_list']       = 'Recently Added Student';
            $data["student_categorize"]     = 'class';
            $session                        = $this->setting_model->getCurrentSession();
            $id                             = $this->onlinestudent_model->getidbyrefno($reference_no);
            $class                          = $this->class_model->getAll();
            $this->data['classlist']        = $class;
            $this->data['sch_setting']      = $this->sch_setting_detail;
            $category                       = $this->category_model->get();
            $this->data['categorylist']     = $category;
            $result                         = $this->onlinestudent_model->get($id);
            $classresult                    = $this->onlinestudent_model->getclassbyclasssectionid($result['class_section_id']);
            $class_id                       = $classresult['class_id'];
            $class_name                     = $classresult['class'];
            $this->data['class_name']       = $class_name;
            $this->data['class_section_id'] = $result['section_id'];
            $this->data['tit_student']           = $result['tit_student'];

            $this->data['firstname']        = $result['firstname'];
            $this->data['middlename']       = $result['middlename'];
            $this->data['lastname']         = $result['lastname'];
            $this->data['gender']           = $result['gender'];
            if ($result['dob'] != null && $result['dob'] != '0000-00-00') {
                $this->data['dob'] = $result['dob'];
            } else {
                $this->data['dob'] = "";
            }
            $this->data['mobileno']    = $result['mobileno'];
            $this->data['email']       = $result['email'];
            $this->data['category_id'] = $result['category_id'];
            $this->data['category']    = $result['category'];
            $this->data['religion']    = $result['religion'];
            $this->data['cast']        = $result['cast'];
            if ($result['school_house_id'] != 0) {
                $this->data['house_name'] = $this->customlib->gethousename($result['school_house_id']);
            } else {
                $this->data['house_name'] = "";
            }
            $this->data['house_id']    = $result['school_house_id'];
            $this->data['blood_group'] = $result['blood_group'];
            $this->data['height']      = $result['height'];
            $this->data['weight']      = $result['weight'];

            if ($result['measurement_date'] != null && $result['measurement_date'] != '0000-00-00') {
                $this->data['measurement_date'] = date($this->customlib->dateformat($result['measurement_date']));
            } else {
                $this->data['measurement_date'] = "";
            }

            $this->data['application_date'] = date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat(date("Y-m-d", strtotime($result['created_at']))));

            $this->data['student_pic'] = $result['image'];

            $this->data['father_name']       = $result['father_name'];
            $this->data['father_phone']      = $result['father_phone'];
            $this->data['father_occupation'] = $result['father_occupation'];
            $this->data['father_pic']        = $result['father_pic'];
            $this->data['mother_name']       = $result['mother_name'];
            $this->data['mother_phone']      = $result['mother_phone'];
            $this->data['mother_occupation'] = $result['mother_occupation'];
            $this->data['mother_pic']        = $result['mother_pic'];

            $this->data['guardian_is']         = $result['guardian_is'];
            $this->data['guardian_name']       = $result['guardian_name'];
            $this->data['guardian_relation']   = $result['guardian_relation'];
            $this->data['guardian_email']      = $result['guardian_email'];
            $this->data['guardian_pic']        = $result['guardian_pic'];
            $this->data['guardian_phone']      = $result['guardian_phone'];
            $this->data['guardian_occupation'] = $result['guardian_occupation'];
            $this->data['guardian_address']    = $result['guardian_address'];

            $this->data['current_address']   = $result['current_address'];
            $this->data['permanent_address'] = $result['permanent_address'];

            $this->data['bank_account_no'] = $result['bank_account_no'];
            $this->data['bank_name']       = $result['bank_name'];
            $this->data['ifsc_code']       = $result['ifsc_code'];
            $this->data['adhar_no']        = $result['adhar_no'];
            $this->data['samagra_id']      = $result['samagra_id'];

            $this->data['previous_school'] = $result['previous_school'];
            $this->data['note']            = $result['note'];
            $this->data['rte']             = $result['rte'];
            $this->data['reference_no']    = $result['reference_no'];
            $this->data['transaction_id']  = $this->customlib->gettransactionid($result['id']);
            $this->data['transaction_paid_amount']  = $this->customlib->gettransactionpaidamount($result['id']);

            $this->data['form_status']  = $result['form_status'];
            $this->data['paid_status']  = $result['paid_status'];
            $this->data['admission_id'] = $id;
            $this->data['reference_no'] = $result['reference_no'];
            $this->data['id']           = $id;

            $this->data['online_admission_payment'] = $this->sch_setting_detail->online_admission_payment;
            $this->data['online_admission_amount']  = $this->sch_setting_detail->online_admission_amount;

            $this->data['online_admission_conditions'] = $this->sch_setting_detail->online_admission_conditions;
            $setting_data                              = $this->setting_model->get();

            $this->data['setting_data'] = $setting_data;
            $this->data['currencies'] = $currencies;
            
            if ($this->module_lib->hasModule('online_course')) {
                $this->load->model('course_model');
                $this->data['course_setting'] = $this->course_model->getOnlineCourseSettings();
            }
        
            $this->load_theme('pages/online_admission_review_new', $this->config->item('front_layout'));
 
        } else {
            $this->show_404();
        }
    }    

    public function editonlineadmission($reference_no)
    {
        $ref_status = $this->onlinestudent_model->checkreferenceno($reference_no);
        
        if ($this->module_lib->hasModule('online_course')) {
            $this->load->model('course_model');
            $this->data['course_setting'] = $this->course_model->getOnlineCourseSettings();
        }
        
        
        if ($ref_status) {
             
            $this->data['active_menu'] = 'online_admission';
            $page                      = array('title' => 'Online Admission Form', 'meta_title' => 'online admission form', 'meta_keyword' => 'online admission form', 'meta_description' => 'online admission form');

            $this->data['page_side_bar']  = false;
            $this->data['featured_image'] = false;
            $this->data['page']           = $page;
            ///============
            $this->data['form_admission'] = $this->setting_model->getOnlineAdmissionStatus();
            $genderList                   = $this->customlib->getGender();
            $this->data['genderList']     = $genderList;
            $this->data['title']          = 'Add Student';
            $this->data['title_list']     = 'Recently Added Student';
            $data["student_categorize"]   = 'class';
            $session                      = $this->setting_model->getCurrentSession();
            $class                        = $this->class_model->getAll();
            $this->data['classlist']      = $class;
            $this->data['sch_setting']    = $this->sch_setting_detail;
            $category                     = $this->category_model->get();
            $this->data['categorylist']   = $category;
            $class_id                     = $this->input->post('class_id');
            $section_id                   = $this->input->post('section_id');
            $this->data['form_admission'] = $this->setting_model->getOnlineAdmissionStatus();
            $genderList                   = $this->customlib->getGender();
            $this->data['genderList']     = $genderList;
            $this->data['title']          = 'Add Student';
            $this->data['title_list']     = 'Recently Added Student';
            $data["student_categorize"]   = 'class';
            $session                      = $this->setting_model->getCurrentSession();
            $class                        = $this->class_model->getAll();
            $this->data['classlist']      = $class;
            $this->data['sch_setting']    = $this->sch_setting_detail;
            $id                           = $this->onlinestudent_model->getidbyrefno($reference_no);
            $category                     = $this->category_model->get();
            $this->data['categorylist']   = $category;
            $this->data["bloodgroup"]     = $this->blood_group;
            $houses                       = $this->student_model->gethouselist();
            $this->data['houses']         = $houses;
            $result                       = $this->onlinestudent_model->get($id);
            $classresult                  = $this->onlinestudent_model->getclassbyclasssectionid($result['class_section_id']);
            $class_section_id             = $classresult['class_id'];
            $class                        = $classresult['class'];
            $custom_fields                = $this->customfield_model->getByBelong('students');
            //-------------------------------------
            $this->data['class_id'] = $class_section_id;

            $this->data['class_section_id'] = $result['section_id'];
            $this->data['class_name']       = $class;
            $this->data['section_id']       = $section_id;

            $this->data['firstname']  = $result['firstname'];
            $this->data['middlename'] = $result['middlename'];
            $this->data['lastname']   = $result['lastname'];
            $this->data['gender']     = $result['gender'];
            if ($result['dob'] != null && $result['dob'] != '0000-00-00') {
                $this->data['dob'] = date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($result['dob']));
            } else {
                $this->data['dob'] = "";
            }
            $this->data['mobileno']    = $result['mobileno'];
            $this->data['email']       = $result['email'];
            $this->data['category_id'] = $result['category_id'];
            $this->data['religion']    = $result['religion'];
            $this->data['cast']        = $result['cast'];
            $this->data['house_id']    = $result['school_house_id'];
            $this->data['blood_group'] = $result['blood_group'];
            $this->data['height']      = $result['height'];
            $this->data['weight']      = $result['weight'];
            if ($result['measurement_date'] != null && $result['measurement_date'] != '0000-00-00' && $result['measurement_date'] != '1970-01-01') {
                $this->data['measurement_date'] = date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($result['measurement_date']));
            } else {
                $this->data['measurement_date'] = "";
            }

            $this->data['father_name']       = $result['father_name'];
            $this->data['father_phone']      = $result['father_phone'];
            $this->data['father_occupation'] = $result['father_occupation'];

            $this->data['mother_name']       = $result['mother_name'];
            $this->data['mother_phone']      = $result['mother_phone'];
            $this->data['mother_occupation'] = $result['mother_occupation'];

            $this->data['guardian_is']         = $result['guardian_is'];
            $this->data['guardian_name']       = $result['guardian_name'];
            $this->data['guardian_relation']   = $result['guardian_relation'];
            $this->data['guardian_email']      = $result['guardian_email'];
            $this->data['guardian_phone']      = $result['guardian_phone'];
            $this->data['guardian_occupation'] = $result['guardian_occupation'];
            $this->data['guardian_address']    = $result['guardian_address'];

            $this->data['current_address']   = $result['current_address'];
            $this->data['permanent_address'] = $result['permanent_address'];

            $this->data['ifsc_code']               = $result['ifsc_code'];
            $this->data['bank_account_no']         = $result['bank_account_no'];
            $this->data['bank_name']               = $result['bank_name'];
            $this->data['adhar_no']                = $result['adhar_no'];
            $this->data['samagra_id']              = $result['samagra_id'];
            $this->data['previous_school']         = $result['previous_school'];
            $this->data['note']                    = $result['note'];
            $this->data['rte']                     = $result['rte'];
            $this->data['reference_no']            = $result['reference_no'];
            $this->data['online_admission_amount'] = $this->sch_setting_detail->online_admission_amount;
            $this->data['id']                      = $id;
            $setting_data                          = $this->setting_model->get();
            $this->data['setting_data']            = $setting_data;            
        
            if (!empty($this->input->post('admission_id'))) {
                $this->form_validation->set_rules('firstname', $this->lang->line('first_name'), 'trim|required|xss_clean');
                $this->form_validation->set_rules('gender', $this->lang->line('gender'), 'trim|required|xss_clean');
                $this->form_validation->set_rules('dob', $this->lang->line('date_of_birth'), 'trim|required|xss_clean');
                $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
                $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');

                if ($this->customlib->getfieldstatus('if_guardian_is')) {
                    $this->form_validation->set_rules('guardian_is', $this->lang->line('guardian'), 'trim|required|xss_clean');
                    $this->form_validation->set_rules('guardian_name', $this->lang->line('guardian_name'), 'trim|required|xss_clean');
                    $this->form_validation->set_rules('guardian_relation', $this->lang->line('guardian_relation'), 'trim|required|xss_clean'); 
                }
                if ($this->customlib->getfieldstatus('student_email')) {
                    $this->form_validation->set_rules(
                        'email', $this->lang->line('email'), array(
                            'trim', 'valid_email', 'required',
                            array('check_student_email_exists', array($this->onlinestudent_model, 'check_student_email_exists')),
                        )
                    );
                }

                foreach ($custom_fields as $custom_fields_key => $custom_fields_value) {
                    if ($custom_fields_value['validation'] && $this->customlib->getfieldstatus($custom_fields_value['name'])) {
                        $custom_fields_id   = $custom_fields_value['id'];
                        $custom_fields_name = $custom_fields_value['name'];
                        $this->form_validation->set_rules("custom_fields[students][" . $custom_fields_id . "]", $custom_fields_name, 'trim|required');
                    }
                }

                if (!empty($_FILES['document']['name'])) {
                    $this->form_validation->set_rules('document', $this->lang->line('documents'), 'callback_document_handle_upload[document]');
                }

                if (!empty($_FILES['father_pic']['name'])) {
                    $this->form_validation->set_rules('father_pic', $this->lang->line('father_photo'), 'callback_image_handle_upload[father_pic]');
                }
                if (!empty($_FILES['mother_pic']['name'])) {
                    $this->form_validation->set_rules('mother_pic', $this->lang->line('mother_photo'), 'callback_image_handle_upload[mother_pic]');
                }

                if (!empty($_FILES['file']['name'])) {
                    $this->form_validation->set_rules('file', $this->lang->line('student_photo'), 'callback_image_handle_upload[file]');
                }
                if (!empty($_FILES['guardian_pic']['name'])) {
                    $this->form_validation->set_rules('guardian_pic', $this->lang->line('guardian_photo'), 'callback_image_handle_upload[guardian_pic]');
                }

                if ($this->form_validation->run() == false) {
                    $this->load_theme('pages/editadmission', $this->config->item('front_layout'));
                } else {
                    $document_validate = true;
                    $custom_field_post = $this->input->post("custom_fields[students]");
                    if (isset($custom_field_post)) {
                        $custom_value_array = array();
                        foreach ($custom_field_post as $key => $value) {
                            $check_field_type = $this->input->post("custom_fields[students][" . $key . "]");
                            $field_value      = is_array($check_field_type) ? implode(",", $check_field_type) : $check_field_type;
                            $array_custom     = array(
                                'belong_table_id' => $id,
                                'custom_field_id' => $key,
                                'field_value'     => $field_value,
                            );
                            $custom_value_array[] = $array_custom;
                        }
                        $this->customfield_model->onlineadmissionupdateRecord($custom_value_array, $id, 'students');
                    }
                    if ($document_validate) {

                        $class_id   = $this->input->post('class_id');
                        $section_id = $this->input->post('section_id');

                        $data = array(
                            'id'               => $id,
                            'firstname'        => $this->input->post('firstname'),
                            'class_section_id' => $this->input->post('section_id'),
                            'dob'              => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('dob'))),
                            'gender'           => $this->input->post('gender'),
                        );

                        if ($this->customlib->getfieldstatus('if_guardian_is')) {
                            $data['guardian_is'] = $this->input->post('guardian_is');

                            $data['guardian_name']     = $this->input->post('guardian_name');
                            $data['guardian_relation'] = $this->input->post('guardian_relation');
                            $data['guardian_phone']    = $this->input->post('guardian_phone');

                            if ($this->customlib->getfieldstatus('guardian_occupation')) {
                                $data['guardian_occupation'] = $this->input->post('guardian_occupation');
                            }
                            if ($this->customlib->getfieldstatus('guardian_email')) {
                                $data['guardian_email'] = $this->input->post('guardian_email');
                            }
                            if ($this->customlib->getfieldstatus('guardian_address')) {
                                $data['guardian_address'] = $this->input->post('guardian_address');
                            }
                        }
                        
                        if($this->input->post('category_id')){
                            $category_id = $this->input->post('category_id');
                        }else{
                            $category_id = NULL;
                        }
                        
                        $middlename       = $this->input->post('middlename');
                        $lastname         = $this->input->post('lastname');
                        $mobileno         = $this->input->post('mobileno');
                        $email            = $this->input->post('email');
                        $category_id      = $category_id;
                        $religion         = $this->input->post('religion');
                        $cast             = $this->input->post('cast');
                        $house            = empty2null($this->input->post('house'));
                        $blood_group      = $this->input->post('blood_group');
                        $height           = $this->input->post('height');
                        $weight           = $this->input->post('weight');
                        $measurement_date = $this->input->post('measure_date');

                        $father_name       = $this->input->post('father_name');
                        $father_phone      = $this->input->post('father_phone');
                        $father_occupation = $this->input->post('father_occupation');
                        $mother_name       = $this->input->post('mother_name');
                        $mother_phone      = $this->input->post('mother_phone');
                        $mother_occupation = $this->input->post('mother_occupation');

                        $bank_account_no   = $this->input->post('bank_account_no');
                        $ifsc_code         = $this->input->post('ifsc_code');
                        $bank_name         = $this->input->post('bank_name');
                        $current_address   = $this->input->post('current_address');
                        $permanent_address = $this->input->post('permanent_address');
                        $previous_school   = $this->input->post('previous_school');
                        $note              = $this->input->post('note');
                        $rte               = $this->input->post('rte');
                        
                        $adhar_no          = $this->input->post('adhar_no');
                        $samagra_id        = $this->input->post('samagra_id');

                        if (isset($adhar_no)) {
                            $data['adhar_no'] = $this->input->post('adhar_no');
                        }                        
                        if (isset($samagra_id)) {
                            $data['samagra_id'] = $this->input->post('samagra_id');
                        }                        
                        if (isset($middlename)) {
                            $data['middlename'] = $this->input->post('middlename');
                        }
                        if (isset($lastname)) {
                            $data['lastname'] = $this->input->post('lastname');
                        }
                        if (isset($mobile_no)) {
                            $data['mobileno'] = $this->input->post('mobileno');
                        }
                        if (isset($email)) {
                            $data['email'] = $this->input->post('email');
                        }
                        if (isset($category_id)) {
                            $data['category_id'] = $this->input->post('category_id');
                        }
                        if (isset($religion)) {
                            $data['religion'] = $this->input->post('religion');
                        }
                        if (isset($cast)) {
                            $data['cast'] = $this->input->post('cast');
                        } 
                        if (isset($house)) {
                            $data['school_house_id'] = $this->input->post('house');
                        }
                        if (isset($blood_group)) {
                            $data['blood_group'] = $this->input->post('blood_group');
                        }
                        if (isset($height)) {
                            $data['height'] = $this->input->post('height');
                        }
                        if (isset($weight)) {
                            $data['weight'] = $this->input->post('weight');
                        }
                        
                        if ($measurement_date) {
                            $data['measurement_date'] = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('measure_date')));
                        }else{
                            $data['measurement_date'] = NULL ;
                        }
                        
                        if (isset($father_name)) {
                            $data['father_name'] = $this->input->post('father_name');
                        }
                        if (isset($father_phone)) {
                            $data['father_phone'] = $this->input->post('father_phone');
                        }
                        if (isset($father_occupation)) {
                            $data['father_occupation'] = $this->input->post('father_occupation');
                        }
                        if (isset($mother_name)) {
                            $data['mother_name'] = $this->input->post('mother_name');
                        }
                        if (isset($mother_phone)) {
                            $data['mother_phone'] = $this->input->post('mother_phone');
                        }
                        if (isset($mother_occupation)) {
                            $data['mother_occupation'] = $this->input->post('mother_occupation');
                        }
                        if (isset($current_address)) {
                            $data['current_address'] = $this->input->post('current_address');
                        }
                        if (isset($permanent_address)) {
                            $data['permanent_address'] = $this->input->post('permanent_address');
                        }
                        if (isset($bank_account_no)) {
                            $data['bank_account_no'] = $this->input->post('bank_account_no');
                        }
                        if (isset($ifsc_code)) {
                            $data['ifsc_code'] = $this->input->post('ifsc_code');
                        }
                        if (isset($bank_name)) {
                            $data['bank_name'] = $this->input->post('bank_name');
                        }
                        if (isset($previous_school)) {
                            $data['previous_school'] = $this->input->post('previous_school');
                        }
                        if (isset($note)) {
                            $data['note'] = $this->input->post('note');
                        }
                        if (isset($rte)) {
                            $data['rte'] = $this->input->post('rte');
                        }
                        if (isset($_FILES["document"]) && !empty($_FILES['document']['name'])) {
                            $img_name         = $this->media_storage->fileupload("document", "./uploads/student_documents/online_admission_doc/");
                            $data['document'] = $img_name;
                        }
                        if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {
                            $img_name      = $this->media_storage->fileupload("file", "./uploads/student_images/online_admission_image/");
                            $data['image'] = 'uploads/student_images/online_admission_image/' .$img_name;
                        }
                        if (isset($_FILES["father_pic"]) && !empty($_FILES['father_pic']['name'])) {
                            $img_name           = $this->media_storage->fileupload("father_pic", "./uploads/student_images/online_admission_image/");
                            $data['father_pic'] = 'uploads/student_images/online_admission_image/' .$img_name;
                        }
                        if (isset($_FILES["mother_pic"]) && !empty($_FILES['mother_pic']['name'])) {
                            $img_name           = $this->media_storage->fileupload("mother_pic", "./uploads/student_images/online_admission_image/");
                            $data['mother_pic'] = 'uploads/student_images/online_admission_image/' .$img_name;
                        }
                        if (isset($_FILES["guardian_pic"]) && !empty($_FILES['guardian_pic']['name'])) {

                            $img_name             = $this->media_storage->fileupload("guardian_pic", "./uploads/student_images/online_admission_image/");
                            $data['guardian_pic'] = 'uploads/student_images/online_admission_image/' .$img_name;
                        }

                        $this->onlinestudent_model->edit($data);
                        $sch_setting = $this->sch_setting_detail;

                        $this->session->set_flashdata('msg', '<div class="alert alert-success">' . $this->lang->line("update_message") . '</div>');

                        redirect('welcome/online_admission_review/' . $reference_no);
                    }
                }
            } else {
                $this->load_theme('pages/editadmission', $this->config->item('front_layout'));
            }
        } else {
            $this->show_404();
        }
    }

    public function image_handle_upload($str, $var)
    {         
        $result         = $this->filetype_model->get();

        if (isset($_FILES[$var]) && !empty($_FILES[$var]['name'])) {

            $file_type = $_FILES[$var]['type'];
            $file_size = $_FILES[$var]["size"];  
            $file_name = $_FILES[$var]["name"];

            $allowed_extension = array_map('trim', array_map('strtolower', explode(',', $result->image_extension)));
            $allowed_mime_type = array_map('trim', array_map('strtolower', explode(',', $result->image_mime)));
            $ext               = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mtype = finfo_file($finfo, $_FILES[$var]['tmp_name']);

            if (!in_array($mtype, $allowed_mime_type)) {
                $this->form_validation->set_message('image_handle_upload', $this->lang->line('file_type_not_allowed'));
                return false;
            }

            if (!in_array($ext, $allowed_extension) || !in_array($file_type, $allowed_mime_type)) {
                $this->form_validation->set_message('image_handle_upload', $this->lang->line('extension_not_allowed'));
                return false;
            }

            if ($file_size > $result->file_size) {
                $this->form_validation->set_message('image_handle_upload', $this->lang->line('file_size_shoud_be_less_than') . number_format($result->file_size / 1048576, 2) . " MB");
                return false;
            }
            return true;
        }
        return true;
    }
    
    public function document_handle_upload($str, $var)
    {        
        $result         = $this->filetype_model->get();

        if (isset($_FILES[$var]) && !empty($_FILES[$var]['name'])) {

            $file_type = $_FILES[$var]['type'];
            $file_size = $_FILES[$var]["size"];
            $file_name = $_FILES[$var]["name"];

            $allowed_extension = array_map('trim', array_map('strtolower', explode(',', $result->file_extension)));
            $allowed_mime_type = array_map('trim', array_map('strtolower', explode(',', $result->file_mime)));
            $ext               = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mtype = finfo_file($finfo, $_FILES[$var]['tmp_name']);

            if (!in_array($mtype, $allowed_mime_type)) {
                $this->form_validation->set_message('document_handle_upload', $this->lang->line('file_type_not_allowed'));
                return false;
            }

            if (!in_array($ext, $allowed_extension) || !in_array($file_type, $allowed_mime_type)) {
                $this->form_validation->set_message('document_handle_upload', $this->lang->line('extension_not_allowed'));
                return false;
            }

            if ($file_size > $result->file_size) {
                $this->form_validation->set_message('document_handle_upload', $this->lang->line('file_size_shoud_be_less_than') . number_format($result->file_size / 1048576, 2) . " MB");
                return false;
            }
            return true;
        }
        return true;
    }

    public function check_captcha($captcha)
    {
        if ($captcha != $this->session->userdata('captchaCode')):
            $this->form_validation->set_message('check_captcha', $this->lang->line('incorrect_captcha'));
            return false;
        else:
            return true;
        endif;
    }

    public function setsitecookies()
    {
        $cookie_name  = "sitecookies";
        $cookie_value = "1";
        setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/");
    }

    public function checkadmissionstatus()
    {
        $this->form_validation->set_rules('refno', $this->lang->line('reference_no'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('student_dob', $this->lang->line('date_of_birth'), 'trim|required|xss_clean');
        if ($this->form_validation->run() == false) {

            $msg = array(
                'refno' => form_error('refno'),
                'dob'   => form_error('student_dob'),
            );
            $array = array('status' => '0', 'error' => $msg, 'msg' => $this->lang->line('something_went_wrong'));
        } else {

            $refno  = $this->input->post('refno');
            $dob    = $this->customlib->dateFormatToYYYYMMDD($this->input->post('student_dob'));
            $status = $this->onlinestudent_model->checkadmissionstatus($refno, $dob);

            if ($status == 0) {
                $array = array('status' => '2', 'error' => $this->lang->line('invalid_reference_number_or_date_of_birth'), 'msg' => '', 'refno' => $refno);
            } else {

                $is_enroll = $this->customlib->checkisenroll($refno);
                if ($is_enroll == 0) {
                    if (!empty($this->session->userdata('validlogin'))) {
                        $this->session->unset_userdata('validlogin');
                    }
                    $this->session->set_userdata('validlogin', $refno
                    );
                    $array = array('status' => '1', 'error' => '', 'msg' => '', 'id' => $status, 'refno' => $refno);
                } else {
                    $array = array('status' => '2', 'error' => $this->lang->line('you_enrollment_has_been_done_please_contact_to_school_administrator'), 'msg' => '', 'refno' => $refno);
                }

            }

        }

        echo json_encode($array);

    }

    public function submitadmission()
    {
        $this->form_validation->set_rules('checkterm', $this->lang->line('terms_conditions'), 'trim|required|xss_clean');
        $admission_id = $this->input->post('admission_id');

        if ($this->form_validation->run() == true) {
            $date = date('Y-m-d');

            $data = array('id' => $admission_id, 'form_status' => 1, 'submit_date' => $date);

            $this->onlinestudent_model->edit($data);
            $result = $this->onlinestudent_model->get($admission_id);

            $firstname    = $result['firstname'];
            $lastname     = $result['lastname'];
            $date         = date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($date));
            $reference_no = $result['reference_no'];
            $mobileno     = $result['mobileno'];
            $email        = $result['email'];

            $sender_details = array('firstname' => $firstname, 'lastname' => $lastname, 'email' => $email, 'date' => $date, 'reference_no' => $reference_no, 'mobileno' => $mobileno, 'guardian_email' => $result['guardian_email'], 'guardian_phone' => $result['guardian_phone']);

            $this->mailsmsconf->mailsms('online_admission_form_submission', $sender_details);

            $array = array('status' => '1', 'error' => '', 'id' => $admission_id, 'msg' => '', 'reference_no' => $reference_no);

        } else {
            $array = array('status' => '0', 'error' => form_error('checkterm'), 'msg' => '');
        }
        echo json_encode($array);
    }

    public function checktermcondition()
    {
        $this->form_validation->set_rules('checkterm', $this->lang->line('terms_conditions'), 'trim|required|xss_clean');
        $admission_id = $this->input->post('admission_id');

        if ($this->form_validation->run() == true) {
            $array = array('status' => '1', 'error' => '');
        } else {
            $array = array('status' => '0', 'error' => form_error('checkterm'));
            echo json_encode($array);
        }
    }

    public function examresult()
    {
        $this->data['active_menu']    = 'examresult';
        $this->data['is_exam_result'] = $this->setting_model->getexamresultstatus();
        $page                         = array('title' => 'Student Exam Result', 'meta_title' => 'student exam result', 'meta_keyword' => 'student exam result', 'meta_description' => 'student exam result');
        $setting_data                 = $this->setting_model->get();
        $this->data['setting_data']   = $setting_data;
        if ($this->module_lib->hasModule('online_course')) {
            $this->load->model('course_model');
            $this->data['course_setting'] = $this->course_model->getOnlineCourseSettings();
        }
        
        $marks_division               = $this->marksdivision_model->get();
        $this->data['marks_division'] = $marks_division;

        $this->data['page_side_bar']  = false;
        $this->data['featured_image'] = false;
        $this->data['page']           = $page;
        $this->data['exam_id']        = "";
        $this->data['exam_result']    = array();
        ///============

        $this->form_validation->set_rules('admission_no', $this->lang->line('admission_no'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('exam_id', $this->lang->line('exam'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            $this->load_theme('pages/examresult', $this->config->item('front_layout'));
        } else {
            $admission_no                  = $this->input->post('admission_no');
            $this->data['student_details'] = $this->examstudent_model->getstudentexam($admission_no);
            $exam_id                       = $_REQUEST['exam_id'];
            $student_session_id            = $this->examstudent_model->getstudentsessionidbyadmissionno($admission_no);

            $data['exam_grade']        = $this->grade_model->getGradeDetails();
            $this->data['exam_id']     = $exam_id;
            $this->data['exam_result'] = $this->examgroupstudent_model->getexamresult($student_session_id, $exam_id, true, true);
            $this->data['exam_grade']  = $this->grade_model->getGradeDetails();

            if (empty($this->data['exam_result'])) {
                $this->session->set_flashdata('msg', '<div class="alert alert-danger">' . $this->lang->line("no_record_found") . '</div>');
            }

            $this->load_theme('pages/examresult', $this->config->item('front_layout'));
        }
    }

    public function getstudentexam()
    {
        $admission_no = $_REQUEST['admission_no'];
        $result       = $this->examstudent_model->getstudentexam($admission_no);
        echo json_encode($result);
    }
    
    public function download($id)
    {
        $settinglist = $this->setting_model->get($id);         
        $this->media_storage->filedownload($settinglist['online_admission_application_form'], "./uploads/admission_form");
    }
    
    public function loadCaptcha()
    {
        $data['login_type'] = $_POST['login_type'];

        $data['is_captcha']    = $this->captchalib->is_captcha('guest_login_signup');
        $captcha               = $this->captchalib->generate_captcha();
        $data['captcha_image'] = isset($captcha['image']) ? $captcha['image'] : "";

        $this->load->view('themes/_loadcaptcha', $data, false);
    }
    
    public function changeCurrencyFormat()
    {

        $currency_id = $this->input->post('currency_id');
        //================
        $currency = $this->currency_model->get($currency_id);

        if ($this->session->has_userdata('student')) {
            $logged_session = $this->session->userdata('student');
            if ($logged_session['role'] == "guest") {
                $user_id = $this->customlib->getUsersID();
                $this->load->model('guest_model');
                $update_data = array('id' => $user_id, 'currency_id' => $currency_id);
                $this->guest_model->add($update_data);

            } else {

                $user_id     = $this->customlib->getUsersID();
                $update_data = array('id' => $user_id, 'currency_id' => $currency_id);
                $this->user_model->add($update_data);
            }

            $this->session->userdata['student']['currency_base_price'] = $currency->base_price;
            $this->session->userdata['student']['currency_symbol']     = $currency->symbol;
            $this->session->userdata['student']['currency']            = $currency_id;
        } else {

            $this->session->userdata['front_site']['currency_base_price'] = $currency->base_price;
            $this->session->userdata['front_site']['currency_symbol']     = $currency->symbol;
            $this->session->userdata['front_site']['currency']            = $currency_id;
        }

        echo json_encode(['status' => 1, 'message' => $this->lang->line('currency_changed_successfully')]);

    }
    
    public function cbseexam()
    {
        $this->load->model(array('cbseexam/cbseexam_exam_model',"cbseexam/cbseexam_assessment_model"));
        $this->form_validation->set_rules('exam_id', $this->lang->line('exam'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('roll_no', $this->lang->line('admission_no'), 'trim|required|xss_clean');         
        $page = array('title' => 'CBSE Examination', 'meta_title' => 'CBSE Examination', 'meta_keyword' => 'CBSE Examination', 'meta_description' => 'CBSE Examination');
        $this->data['exams'] = $this->cbseexam_exam_model->getPublishexams();
        $this->data['page_side_bar']  = false;
        $this->data['featured_image'] = false;
        $this->data['active_menu'] = 'cbseexam';       
        $this->data['page']           = $page;      
        $setting_data                 = $this->setting_model->get();
        $this->data['setting_data']     = $setting_data;
        if ($this->module_lib->hasModule('online_course')) {
            $this->load->model('course_model');
            $this->data['course_setting'] = $this->course_model->getOnlineCourseSettings();
        }
        if ($this->form_validation->run() == true) {
            $exam_id          = $this->input->post('exam_id');
            $roll_no          = $this->input->post('roll_no');               
            $subjects         = $this->cbseexam_exam_model->getexamsubjects($exam_id);
            $exam             = $this->cbseexam_exam_model->getExamWithGrade($exam_id);
             $exam_assessments = $this->cbseexam_assessment_model->getWithAssessmentTypeByAssessmentID($exam->cbse_exam_assessment_id);    
            $cbse_exam_result = $this->cbseexam_exam_model->getStudentExamResultByExamIdAndAdmissionNo($exam_id,$roll_no);

            $subject_assessments = $this->cbseexam_assessment_model->getSubjectAssessmentsByExam($subjects);
            
            $this->data['exam']             = $exam;
            $this->data['subjects']         = $subjects;
            $this->data['subject_assessments'] = $subject_assessments;
            $this->data['exam_assessments'] = $exam_assessments;
    
            $student_result = [];
            $student_session_id=0;
            if (!empty($cbse_exam_result)) {
    
                foreach ($cbse_exam_result as $student_key => $student_value) {
                    $student_session_id=$student_value->student_session_id;
                    $exam_assessments[$student_value->cbse_exam_assessment_type_id] = $student_value->cbse_exam_assessment_type_id;
    
                    if (!empty($student_result)) {
    
                        if (!array_key_exists($student_value->subject_id, $student_result['subjects'])) {
    
                            $new_subject = [
                                'subject_id'       => $student_value->subject_id,
                                'subject_name'     => $student_value->subject_name,
                                'subject_code'     => $student_value->subject_code,
                                'exam_assessments' => [
                                    $student_value->cbse_exam_assessment_type_id => [
                                        'cbse_exam_assessment_type_name' => $student_value->cbse_exam_assessment_type_name,
                                        'cbse_exam_assessment_type_id'   => $student_value->cbse_exam_assessment_type_id,
                                        'cbse_exam_assessment_type_code' => $student_value->cbse_exam_assessment_type_code,
                                        'maximum_marks'                  => $student_value->maximum_marks,
                                        'cbse_student_subject_marks_id'  => $student_value->cbse_student_subject_marks_id,
                                        'marks'                          => $student_value->marks,
                                        'note'                           => $student_value->note,
                                        'is_absent'                      => $student_value->is_absent,
                                    ],
                                ],
                            ];
    
                            $student_result['subjects'][$student_value->subject_id] = $new_subject;
    
                        } elseif (!array_key_exists($student_value->cbse_exam_assessment_type_id, $student_result['subjects'][$student_value->subject_id]['exam_assessments'])) {
    
                            $new_assesment = [
                                'cbse_exam_assessment_type_name' => $student_value->cbse_exam_assessment_type_name,
                                'cbse_exam_assessment_type_id'   => $student_value->cbse_exam_assessment_type_id,
                                'cbse_exam_assessment_type_code' => $student_value->cbse_exam_assessment_type_code,
                                'maximum_marks'                  => $student_value->maximum_marks,
                                'cbse_student_subject_marks_id'  => $student_value->cbse_student_subject_marks_id,
                                'marks'                          => $student_value->marks,
                                'note'                           => $student_value->note,
                                'is_absent'                      => $student_value->is_absent,
                            ];
    
                            $student_result['subjects'][$student_value->subject_id]['exam_assessments'][$student_value->cbse_exam_assessment_type_id] = $new_assesment;
    
                        }
    
                    } else {
    
                        $student_result = [
                            'student_id'         => $student_value->student_id,
                            'student_session_id' => $student_value->student_session_id,
                            'firstname'          => $student_value->firstname,
                            'middlename'         => $student_value->middlename,
                            'lastname'           => $student_value->lastname,
                            'mobileno'           => $student_value->mobileno,
                            'email'              => $student_value->email,
                            'religion'           => $student_value->religion,
                            'guardian_name'      => $student_value->guardian_name,
                            'guardian_phone'     => $student_value->guardian_phone,
                            'dob'                => $student_value->dob,
                            'remark'             => $student_value->remark,
                            'admission_no'       => $student_value->admission_no,
                            'father_name'        => $student_value->father_name,
                            'mother_name'        => $student_value->mother_name,
                            'class_id'           => $student_value->class_id,
                            'class'              => $student_value->class,
                            'section_id'         => $student_value->section_id,
                            'section'            => $student_value->section,
                            'roll_no'            => $student_value->roll_no,
                            'student_image'      => $student_value->image,
                            'gender'             => $student_value->gender,
                            'total_present_days' => $student_value->total_present_days,
                            'total_working_days' => $student_value->total_working_days,
                            'rank' => $student_value->rank,
                            'subjects'           => [
                                $student_value->subject_id => [
                                    'subject_id'       => $student_value->subject_id,
                                    'subject_name'     => $student_value->subject_name,
                                    'subject_code'     => $student_value->subject_code,
                                    'exam_assessments' => [
                                        $student_value->cbse_exam_assessment_type_id => [
                                            'cbse_exam_assessment_type_name' => $student_value->cbse_exam_assessment_type_name,
                                            'cbse_exam_assessment_type_id'   => $student_value->cbse_exam_assessment_type_id,
                                            'cbse_exam_assessment_type_code' => $student_value->cbse_exam_assessment_type_code,
                                            'maximum_marks'                  => $student_value->maximum_marks,
                                            'cbse_student_subject_marks_id'  => $student_value->cbse_student_subject_marks_id,
                                            'marks'                          => $student_value->marks,
                                            'note'                           => $student_value->note,
                                            'is_absent'                      => $student_value->is_absent,
    
                                        ],
    
                                    ],
                                ],
    
                            ],
    
                        ];
    
                    }
                }
                $this->data['student']=$this->student_model->getByStudentSession($student_session_id);
            }
   
            $this->data['student_result'] = $student_result;

        }       
    
        $this->load_theme('pages/cbseexam', $this->config->item('front_layout'));

    }
    
public function applicant_dashboard()
{
    $student = $this->session->userdata('student');
   
    
    if ($student !== null) {
        $data = array();
        $this->load->view('layout/applicants/header');
        $this->load->view('layout/applicants/dashboard', $data);
        // $this->load->view('layout/student/footer');
    } else {
        redirect(base_url('admission'));
    }
}



    Public function application_form()
{

        
                if ($this->module_lib->hasActive('online_admission')) {
            $this->data['active_menu'] = 'online_admission';
            $page                      = array('title' => 'Online Admission Form', 'meta_title' => 'online admission form', 'meta_keyword' => 'online admission form', 'meta_description' => 'online admission form');
            $this->data['page_side_bar']  = false;
            $this->data['featured_image'] = false;
            $this->data['page']           = $page;
            ///============
            $this->data['form_admission'] = $this->setting_model->getOnlineAdmissionStatus();
            $genderList                   = $this->customlib->getGender();
            $this->data['genderList']     = $genderList;
            $this->data['title']          = 'Add Student';
            $this->data['title_list']     = 'Online Admission Form';
            $data["student_categorize"]   = 'class';
            $session                      = $this->setting_model->getCurrentSession();
            $class                        = $this->class_model->getAll();
            $this->data['classlist']      = $class;
            $this->data['sch_setting']    = $this->sch_setting_detail;
            $category                     = $this->category_model->get();
            $this->data['categorylist']   = $category;
            $this->data["bloodgroup"]     = $this->blood_group;
            $houses                       = $this->student_model->gethouselist();
            $this->data['houses']         = $houses;
            $reference_no                 = "";
            $refence_status               = "";
            $sch_setting                  = $this->sch_setting_detail;
            $setting_data               = $this->setting_model->get();
            
            $this->data['setting_data'] = $setting_data;
            $this->data['online_admission_instruction']      = $sch_setting->online_admission_instruction;
            $this->data['online_admission_application_form'] = $sch_setting->online_admission_application_form;
            
            if ($this->module_lib->hasModule('online_course')) {
                $this->load->model('course_model');
                $this->data['course_setting'] = $this->course_model->getOnlineCourseSettings();
            }
        
            if ($this->captchalib->is_captcha('admission')) {
                if($this->input->post('captcha')){
                    $this->form_validation->set_rules('captcha', $this->lang->line('captcha'), 'trim|required|callback_check_captcha');
                }else{
                    $this->form_validation->set_rules('captcha', $this->lang->line('captcha'), 'trim|required');
                }
            }

            if ($this->customlib->getfieldstatus('student_email')) {
                $this->form_validation->set_rules(
                    'email', $this->lang->line('email'), array(
                        'trim', 'valid_email', 'required',
                        array('check_student_email_exists', array($this->onlinestudent_model, 'check_student_email_exists')),
                    )
                );
            }

            $this->form_validation->set_rules('firstname', $this->lang->line('first_name'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('dob', $this->lang->line('date_of_birth'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
            $this->form_validation->set_rules('gender', $this->lang->line('gender'), 'trim|required|xss_clean');

            if ($this->customlib->getfieldstatus('if_guardian_is')) {
                $this->form_validation->set_rules('guardian_is', $this->lang->line('guardian'), 'trim|required|xss_clean');
                $this->form_validation->set_rules('guardian_name', $this->lang->line('guardian_name'), 'trim|required|xss_clean');
                $this->form_validation->set_rules('guardian_relation', $this->lang->line('guardian_relation'), 'trim|required|xss_clean'); 
            }

            if (!empty($_FILES['document']['name'])) {
                $this->form_validation->set_rules('document', $this->lang->line('documents'), 'callback_document_handle_upload[document]');
            }

            if (!empty($_FILES['father_pic']['name'])) {
                $this->form_validation->set_rules('father_pic', $this->lang->line('father_photo'), 'callback_image_handle_upload[father_pic]');
            }

            if (!empty($_FILES['mother_pic']['name'])) {
                $this->form_validation->set_rules('mother_pic', $this->lang->line('mother_photo'), 'callback_image_handle_upload[mother_pic]');
            }

            if (!empty($_FILES['file']['name'])) {
                $this->form_validation->set_rules('file', $this->lang->line('student_photo'), 'callback_image_handle_upload[file]');
            }

            if (!empty($_FILES['guardian_pic']['name'])) {
                $this->form_validation->set_rules('guardian_pic', $this->lang->line('guardian_photo'), 'callback_image_handle_upload[guardian_pic]');
            }

            $custom_fields = $this->customfield_model->getByBelong('students');
            
            foreach ($custom_fields as $custom_fields_key => $custom_fields_value) {
                if ($custom_fields_value['validation'] && $this->customlib->getfieldstatus($custom_fields_value['name'])) {
                    $custom_fields_id   = $custom_fields_value['id'];
                    $custom_fields_name = $custom_fields_value['name'];
                    $this->form_validation->set_rules("custom_fields[students][" . $custom_fields_id . "]", $custom_fields_name, 'trim|required');
                }
            }
         
            if ($this->form_validation->run() == false) {
              $this->load->view('layout/applicants/header');
         $this->load->view('layout/applicants/admission_form', $this->data);
            } else {
                //==============
                   
                $document_validate  = true;
                $custom_field_post  = $this->input->post("custom_fields[students]");
                $custom_value_array = array();
                if (!empty($custom_field_post)) {

                    foreach ($custom_field_post as $key => $value) {
                        $check_field_type = $this->input->post("custom_fields[students][" . $key . "]");
                        $field_value      = is_array($check_field_type) ? implode(",", $check_field_type) : $check_field_type;
                        $array_custom     = array(
                            'belong_table_id' => 0,
                            'custom_field_id' => $key,
                            'field_value'     => $field_value,
                        );
                        $custom_value_array[] = $array_custom;
                    }
                }

                //=====================
                if ($document_validate) {

                    $class_id   = $this->input->post('class_id');
                    $section_id = $this->input->post('section_id');

                    $data = array(
                        'firstname'        => $this->input->post('firstname'),
                        'class_section_id' => $this->input->post('section_id'),
                        'dob'              => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('dob'))),
                        'gender'           => $this->input->post('gender'),

                    );
                    // for inserting system fields

                    if ($this->customlib->getfieldstatus('if_guardian_is')) {
                        $data['guardian_is'] = $this->input->post('guardian_is');

                        $data['guardian_name']     = $this->input->post('guardian_name');
                        $data['guardian_relation'] = $this->input->post('guardian_relation');
                        $data['guardian_phone']    = $this->input->post('guardian_phone');

                        if ($this->customlib->getfieldstatus('guardian_occupation')) {
                            $data['guardian_occupation'] = $this->input->post('guardian_occupation');
                        }
                        if ($this->customlib->getfieldstatus('guardian_email')) {
                            $data['guardian_email'] = $this->input->post('guardian_email');
                        }
                        if ($this->customlib->getfieldstatus('guardian_address')) {
                            $data['guardian_address'] = $this->input->post('guardian_address');
                        }
                    }

                    $middlename       = $this->input->post('middlename');
                    $lastname         = $this->input->post('lastname');
                    $mobileno         = $this->input->post('mobileno');
                    $email            = $this->input->post('email');
                    $category_id      = $this->input->post('category_id');
                    $religion         = $this->input->post('religion');
                    $cast             = $this->input->post('cast');
                    $house            = empty2null($this->input->post('house'));
                    $blood_group      = $this->input->post('blood_group');
                    $height           = $this->input->post('height');
                    $weight           = $this->input->post('weight');
                    $measurement_date = $this->input->post('measure_date');

                    $father_name       = $this->input->post('father_name');
                    $father_phone      = $this->input->post('father_phone');
                    $father_occupation = $this->input->post('father_occupation');

                    $mother_name       = $this->input->post('mother_name');
                    $mother_phone      = $this->input->post('mother_phone');
                    $mother_occupation = $this->input->post('mother_occupation');
                    $previous_school   = $this->input->post('previous_school');
                    $note              = $this->input->post('note');

                    $current_address   = $this->input->post('current_address');
                    $permanent_address = $this->input->post('permanent_address');

                    $bank_account_no = $this->input->post('bank_account_no');
                    $bank_name       = $this->input->post('bank_name');
                    $ifsc_code       = $this->input->post('ifsc_code');
                    $adhar_no        = $this->input->post('adhar_no');
                    $samagra_id      = $this->input->post('samagra_id');
                    $rte             = $this->input->post('rte');

                    if (isset($middlename)) {
                        $data['middlename'] = $this->input->post('middlename');
                    }
                    if (isset($lastname)) {
                        $data['lastname'] = $this->input->post('lastname');
                    }
                    if (isset($mobileno)) {
                        $data['mobileno'] = $this->input->post('mobileno');
                    }
                    if (isset($email)) {
                        $data['email'] = $this->input->post('email');
                    }  
                    if ($category_id) {
                        $data['category_id'] = $this->input->post('category_id');
                    }else{
                        $data['category_id'] = NULL;
                    }
                    if (isset($religion)) {
                        $data['religion'] = $this->input->post('religion');
                    }
                    if (isset($cast)) {
                        $data['cast'] = $this->input->post('cast');
                    }
                    if (isset($house)) {
                        $data['school_house_id'] = $this->input->post('house');
                    }
                    if (isset($blood_group)) {
                        $data['blood_group'] = $this->input->post('blood_group');
                    }
                    if (isset($height)) {
                        $data['height'] = $this->input->post('height');
                    }
                    if (isset($weight)) {
                        $data['weight'] = $this->input->post('weight');
                    }
                    if (isset($weight)) {
                        $data['weight'] = $this->input->post('weight');
                    }
                    if (!empty($measurement_date)) {
                        $data['measurement_date'] = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('measure_date')));
                    }
                    if (isset($father_name)) {
                        $data['father_name'] = $this->input->post('father_name');
                    }
                    if (isset($father_phone)) {
                        $data['father_phone'] = $this->input->post('father_phone');
                    }
                    if (isset($father_occupation)) {
                        $data['father_occupation'] = $this->input->post('father_occupation');
                    }
                    if (isset($mother_name)) {
                        $data['mother_name'] = $this->input->post('mother_name');
                    }
                    if (isset($mother_phone)) {
                        $data['mother_phone'] = $this->input->post('mother_phone');
                    }
                    if (isset($mother_occupation)) {
                        $data['mother_occupation'] = $this->input->post('mother_occupation');
                    }
                    if ($current_address) {
                        $data['current_address'] = $this->input->post('current_address');
                    }
                    if ($permanent_address) {
                        $data['permanent_address'] = $this->input->post('permanent_address');
                    }
                    if (isset($bank_account_no)) {
                        $data['bank_account_no'] = $this->input->post('bank_account_no');
                    }
                    if (isset($bank_name)) {
                        $data['bank_name'] = $this->input->post('bank_name');
                    }
                    if (isset($ifsc_code)) {
                        $data['ifsc_code'] = $this->input->post('ifsc_code');
                    }
                    if (isset($adhar_no)) {
                        $data['adhar_no'] = $this->input->post('adhar_no');
                    }
                    if (isset($samagra_id)) {
                        $data['samagra_id'] = $this->input->post('samagra_id');
                    }
                    if (isset($note)) {
                        $data['note'] = $this->input->post('note');
                    }
                    if (isset($previous_school)) {
                        $data['previous_school'] = $this->input->post('previous_school');
                    }
                    if (isset($rte)) {
                        $data['rte'] = $this->input->post('rte');
                    }

                    do {
                        $reference_no   = mt_rand(100000, 999999);
                        $refence_status = $this->onlinestudent_model->checkreferenceno($reference_no);
                    } while ($refence_status);

                    $data['reference_no'] = $reference_no;

                    if (isset($_FILES["document"]) && !empty($_FILES['document']['name'])) {
                        $img_name         = $this->media_storage->fileupload("document", "./uploads/student_documents/online_admission_doc/");     
                        
                        $data['document'] = $img_name;
                    }

                    if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {
                        $img_name      = $this->media_storage->fileupload("file", "./uploads/student_images/online_admission_image/");
                        $data['image'] = 'uploads/student_images/online_admission_image/' . $img_name;
                    }

                    if (isset($_FILES["father_pic"]) && !empty($_FILES['father_pic']['name'])) {
                        $img_name           = $this->media_storage->fileupload("father_pic", "./uploads/student_images/online_admission_image/");
                        $data['father_pic'] = 'uploads/student_images/online_admission_image/' .$img_name;
                    }

                    if (isset($_FILES["mother_pic"]) && !empty($_FILES['mother_pic']['name'])) {
                        $img_name           = $this->media_storage->fileupload("mother_pic", "./uploads/student_images/online_admission_image/");
                        $data['mother_pic'] = 'uploads/student_images/online_admission_image/' .$img_name;
                    }

                    if (isset($_FILES["guardian_pic"]) && !empty($_FILES['guardian_pic']['name'])) {

                        $img_name             = $this->media_storage->fileupload("guardian_pic", "./uploads/student_images/online_admission_image/");
                        $data['guardian_pic'] = 'uploads/student_images/online_admission_image/' .$img_name;
                    }
                    $data['hostel_room_id']      = null;
                    
                    //   $student = $this->session->userdata('student');
                     $data['id'] = $student['id'];
                //  $insert_id = $this->onlinestudent_model->add($data);
                    $insert_id = $this->onlinestudent_model->edit($data);

                    if (!empty($custom_value_array)) {
                        $this->customfield_model->onlineadmissioninsertRecord($custom_value_array, $insert_id);
                    }

                    $this->data['class_id']            = $class_id;
                    $this->data['section_id']          = $section_id;
                    $this->data['roll_no']             = $this->input->post('roll_no');
                    $this->data['mobileno']            = $this->input->post('mobileno');
                    $this->data['email']               = $this->input->post('email');
                    $this->data['firstname']           = $this->input->post('firstname');
                    $this->data['lastname']            = $this->input->post('lastname');
                    $this->data['mobileno']            = $this->input->post('mobileno');
                    $this->data['class_section_id']    = $this->input->post('section_id');
                    $this->data['guardian_is']         = $this->input->post('guardian_is');
                    $this->data['dob']                 = date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('dob')));
                    $this->data['ifsc_code']           = $this->input->post('ifsc_code');
                    $this->data['bank_account_no']     = $this->input->post('bank_account_no');
                    $this->data['bank_name']           = $this->input->post('bank_name');
                    $this->data['current_address']     = $this->input->post('current_address');
                    $this->data['permanent_address']   = $this->input->post('permanent_address');
                    $this->data['father_name']         = $this->input->post('father_name');
                    $this->data['father_phone']        = $this->input->post('father_phone');
                    $this->data['father_occupation']   = $this->input->post('father_occupation');
                    $this->data['mother_name']         = $this->input->post('mother_name');
                    $this->data['mother_phone']        = $this->input->post('mother_phone');
                    $this->data['mother_occupation']   = $this->input->post('mother_occupation');
                    $this->data['guardian_occupation'] = $this->input->post('guardian_occupation');
                    $this->data['guardian_email']      = $this->input->post('guardian_email');
                    $this->data['gender']              = $this->input->post('gender');
                    $this->data['guardian_name']       = $this->input->post('guardian_name');
                    $this->data['guardian_relation']   = $this->input->post('guardian_relation');
                    $this->data['guardian_phone']      = $this->input->post('guardian_phone');
                    $this->data['guardian_address']    = $this->input->post('guardian_address');
                    $this->data['note']                = $this->input->post('note');
                    $this->data['previous_school']     = $this->input->post('previous_school');
                    $this->data['house']               = $this->input->post('house');
                    $this->data['blood_group']         = $this->input->post('blood_group');
                    $this->data['measure_date']         = $this->input->post('measure_date');
                    
                    $this->data['admission_id']        = $insert_id;
                    $this->session->set_userdata('validlogin', $reference_no);
                    $this->session->set_flashdata('msg', '<div class="alert alert-success">' . ' ' . $this->lang->line('thanks_for_registration_please_note_your_reference_number') . ' ' . $reference_no . ' ' . $this->lang->line('for_further_communication') . '</div>');
                    redirect('welcome/online_admission_review/' . $reference_no);
                }
            }
        }
}

    
public function applicant_profile()
{
    $student = $this->session->userdata('student');
    $genderList = $this->customlib->getGender();
    $this->data['genderList'] = $genderList;

    if ($student !== null) {
        if ($this->input->post()) {
            $this->form_validation->set_rules('firstname', 'First Name', 'required');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');

            if ($this->form_validation->run() == true) {
                $updateData = array(
                    'firstname' => $this->input->post('firstname'),
                    'email' => $this->input->post('email')
                );
                $this->db->where('id',  $student['id']);
                $this->db->update('online_admissions', $updateData);
$this->session->set_flashdata('msg', '<div class="alert alert-success">Profile Updated Sucessfully..!</div>');
            }
        }

        // Load the view
        $this->load->view('layout/applicants/header');
        $this->load->view('layout/applicants/profile', $this->data);
        // $this->load->view('layout/student/footer');
    } else {
        redirect(base_url('admission'));
    }
}


public function view_form()
{
    $student = $this->session->userdata('student');
    $genderList = $this->customlib->getGender();
    $this->data['genderList'] = $genderList;

    if ($student !== null) {
        if ($this->input->post()) {
            $this->form_validation->set_rules('firstname', 'First Name', 'required');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');

            if ($this->form_validation->run() == true) {
                $updateData = array(
                    'firstname' => $this->input->post('firstname'),
                    'email' => $this->input->post('email')
                );
                $this->db->where('id',  $student['id']);
                $this->db->update('online_admissions', $updateData);
$this->session->set_flashdata('msg', '<div class="alert alert-success">Profile Updated Sucessfully..!</div>');
            }
        }

        // Load the view
        $this->load->view('layout/applicants/header');
        $this->load->view('layout/applicants/view_form', $this->data);
        // $this->load->view('layout/student/footer');
    } else {
        redirect(base_url('admission'));
    }
}


public function personal_details()
{
    

    $student = $this->session->userdata('student');
        if ($student == null) {
        redirect(base_url('admission'));
        }
    $id = $student['id'];
    $existing_form_percentage = $this->db->get_where('online_admissions', array('id' => $id))->row()->form_percentage;
    $new_form_percentage=16;    
            
    $data = array(
        'title' => $this->input->post('title'),
        'firstname' => $this->input->post('firstname'),
        'middlename' => $this->input->post('middlename'),
        'lastname' => $this->input->post('lastname'),
        'mobileno' => $this->input->post('mobileno'),
        'email' => $this->input->post('email'),
        'gender' => $this->input->post('gender'),
        'dob' => $this->input->post('dob'),
        'religion' => $this->input->post('religion'),
        'adhar_no' => $this->input->post('adhar_no'),
        'blood_group' => $this->input->post('blood_group'),
        'category_id' => $this->input->post('category_id'),
        'marital_status' => $this->input->post('marital_status'),
        // 'class_id' => $this->input->post('class_id'),
        // 'class_section_id' => $this->input->post('section_id')
        'adhar_no' => $this->input->post('adhar_no'),
        'discipline' => $this->input->post('discipline'),
        'specialization' => $this->input->post('specialization'),
        'disabled' => $this->input->post('disabled'),
        'nationality' => $this->input->post('nationality')


    );
    


    
if ($new_form_percentage > $existing_form_percentage) {
    $data['form_percentage'] = $new_form_percentage;
}

    $this->db->where('id', $id);
    $this->db->update('online_admissions', $data);


// // Check if there was an error
// if ($this->db->affected_rows() == -1) {
//     // There was an error
//     $error = $this->db->error();
//     // Handle the error, you can log it or display it as per your requirement
//     echo "Database Error: " . $error['message'];
// } else {
//     // No error, update successful
//     echo "Record updated successfully!";
// }
//     // Optionally, you can print the generated SQL query for debugging
//       echo $this->db->set($data)->get_compiled_update('online_admissions');

     redirect(base_url('Welcome/parent_detail'));
}


public function parent_detail()
{
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

        $student = $this->session->userdata('student');
         if ($student == null) {
        redirect(base_url('admission'));
        }
        $id = $student['id'];
       
    if ($this->input->server('REQUEST_METHOD') == 'POST') {
        $student = $this->session->userdata('student');
        $id = $student['id'];
        $existing_form_percentage = $this->db->get_where('online_admissions', array('id' => $id))->row()->form_percentage;
        $new_form_percentage = 29;
        $data = array(
            // 'father_salutation' => $this->input->post('father_salutation'),
            'fathers_email' => $this->input->post('fathers_email'),
            'father_name' => $this->input->post('father_name'),
            'father_phone' => $this->input->post('father_phone'),
            // 'father_occupation' => $this->input->post('father_occupation'),
            // 'father_designation' => $this->input->post('father_designation'),
            // 'father_company_name' => $this->input->post('father_company_name'),
            'father_annual_income' => $this->input->post('father_annual_income'),

            // 'mother_salutation' => $this->input->post('mother_salutation'),
            // 'mothers_email' => $this->input->post('mothers_email'),
            // 'mother_name' => $this->input->post('mother_name'),
            // 'mother_phone' => $this->input->post('mother_phone'),
            // 'mother_occupation' => $this->input->post('mother_occupation'),
            // 'mother_designation' => $this->input->post('mother_designation'),
            // 'mother_company_name' => $this->input->post('mother_company_name'),
            // 'mother_annual_income' => $this->input->post('mother_annual_income')
            
        );

        if ($new_form_percentage > $existing_form_percentage) {
            $data['form_percentage'] = $new_form_percentage;
        }

        $this->db->where('id', $id);
        $this->db->update('online_admissions', $data);

        if ($this->db->affected_rows() == -1) {
            // Handle the error
            $error = $this->db->error();
            // Display the error message
            echo "Database Error: " . $error['message'];
        } else {
            // Successfully updated
            redirect(base_url('Welcome/student_address_details'));
        }
    } else {
        // Load the form for GET requests
        $this->data['form_admission'] = $this->setting_model->getOnlineAdmissionStatus();
        $genderList = $this->customlib->getGender();
        $this->data['genderList'] = $genderList;
        $this->data['title'] = 'Add Student';
        $this->data['title_list'] = 'Online Admission Form';
        $this->data["student_categorize"] = 'class';
        $session = $this->setting_model->getCurrentSession();
        $class = $this->class_model->getAll();
        $this->data['classlist'] = $class;
        $this->data['sch_setting'] = $this->sch_setting_detail;
        $category = $this->category_model->get();
        $this->data['categorylist'] = $category;
        $this->data["bloodgroup"] = $this->blood_group;
        $houses = $this->student_model->gethouselist();
        $this->data['houses'] = $houses;
        $reference_no = "";
        $refence_status = "";
        $sch_setting = $this->sch_setting_detail;
        $setting_data = $this->setting_model->get();
        
        $this->data['setting_data'] = $setting_data;
        $this->data['online_admission_instruction'] = $sch_setting->online_admission_instruction;
        $this->data['online_admission_application_form'] = $sch_setting->online_admission_application_form;
        
        $this->load->view('layout/applicants/header');
        $this->load->view('layout/applicants/parent_details'); // Ensure this is the correct view path
    }
}


public function student_address_details()
{
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
        $student = $this->session->userdata('student');
        if ($student == null) {
        redirect(base_url('admission'));
        }
    if ($this->input->server('REQUEST_METHOD') == 'POST') {
        $id = $student['id'];
        
          
         $existing_form_percentage = $this->db->get_where('online_admissions', array('id' => $id))->row()->form_percentage;
    $new_form_percentage=43;        
   $data= array(
        // 'country' =>  $this->input->post('country'),
        'state' => $this->input->post('state'),
        'District' => $this->input->post('District'),
        // 'city' => $this->input->post('city'),
        'address_line_1' =>  $this->input->post('address_line_1'),
        'address_line_2' => $this->input->post('address_line_2'),
        'pincode' => $this->input->post('pincode'),
        // 'per_country' =>  $this->input->post('per_country'),
        'per_state' => $this->input->post('per_state'),
        'per_District' => $this->input->post('per_District'),
        // 'per_city' => $this->input->post('per_city'),
        'per_address_line_1' =>  $this->input->post('per_address_line_1'),
        'per_address_line_2' => $this->input->post('per_address_line_2'),
        'per_pincode' => $this->input->post('per_pincode'),
        'is_peradd_same' => $this->input->post('is_peradd_same')
            );

        if ($new_form_percentage > $existing_form_percentage) {
                $data['form_percentage'] = $new_form_percentage;
        }

    $this->db->where('id', $id);
    $this->db->update('online_admissions', $data);
        if ($this->db->affected_rows() == -1) {
            // There was an error
            $error = $this->db->error();
            // Handle the error, you can log it or display it as per your requirement
            echo "Database Error: " . $error['message'];
        } else {
           $this->data['form_admission'] = $this->setting_model->getOnlineAdmissionStatus();
            $genderList                   = $this->customlib->getGender();
            $this->data['genderList']     = $genderList;
            $this->data['title']          = 'Add Student';
            $this->data['title_list']     = 'Online Admission Form';
            $data["student_categorize"]   = 'class';
            $session                      = $this->setting_model->getCurrentSession();
            $class                        = $this->class_model->getAll();
            $this->data['classlist']      = $class;
            $this->data['sch_setting']    = $this->sch_setting_detail;
            $category                     = $this->category_model->get();
            $this->data['categorylist']   = $category;
            $this->data["bloodgroup"]     = $this->blood_group;
            $houses                       = $this->student_model->gethouselist();
            $this->data['houses']         = $houses;
            $reference_no                 = "";
            $refence_status               = "";
            $sch_setting                  = $this->sch_setting_detail;
            $setting_data               = $this->setting_model->get();
            
            $this->data['setting_data'] = $setting_data;
            $this->data['online_admission_instruction']      = $sch_setting->online_admission_instruction;
            $this->data['online_admission_application_form'] = $sch_setting->online_admission_application_form;                      $this->load->view('layout/applicants/header');

        $this->load->view('layout/applicants/student_address_details'); // Replace 'parent_detail_form' with your actual view name
        }

        redirect(base_url('Welcome/educational_details'));
    } else {
 $this->data['form_admission'] = $this->setting_model->getOnlineAdmissionStatus();
            $genderList                   = $this->customlib->getGender();
            $this->data['genderList']     = $genderList;
            $this->data['title']          = 'Add Student';
            $this->data['title_list']     = 'Online Admission Form';
            $data["student_categorize"]   = 'class';
            $session                      = $this->setting_model->getCurrentSession();
            $class                        = $this->class_model->getAll();
            $this->data['classlist']      = $class;
            $this->data['sch_setting']    = $this->sch_setting_detail;
            $category                     = $this->category_model->get();
            $this->data['categorylist']   = $category;
            $this->data["bloodgroup"]     = $this->blood_group;
            $houses                       = $this->student_model->gethouselist();
            $this->data['houses']         = $houses;
            $reference_no                 = "";
            $refence_status               = "";
            $sch_setting                  = $this->sch_setting_detail;
            $setting_data               = $this->setting_model->get();
            
            $this->data['setting_data'] = $setting_data;
            $this->data['online_admission_instruction']      = $sch_setting->online_admission_instruction;
            $this->data['online_admission_application_form'] = $sch_setting->online_admission_application_form;                      $this->load->view('layout/applicants/header');

        $this->load->view('layout/applicants/student_address_details'); // Replace 'parent_detail_form' with your actual view name
    }
}



public function document()
{
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
        $student = $this->session->userdata('student');
        if ($student == null) {
        redirect(base_url('admission'));
        }
    if ($this->input->server('REQUEST_METHOD') == 'POST') {
        $id = $student['id'];
           
        $existing_form_percentage = $this->db->get_where('online_admissions', array('id' => $id))->row()->form_percentage;
        $new_form_percentage = 71;

        if (isset($_FILES["image"]) && !empty($_FILES['image']['name'])) {
            $img_name = $this->media_storage->fileupload("image", "./uploads/student_images/online_admission_image/");
            $data['image'] = 'uploads/student_images/online_admission_image/' . $img_name;
        }

        if (isset($_FILES["document"]) && !empty($_FILES['document']['name'])) {
            $img_name = $this->media_storage->fileupload("document", "./uploads/student_documents/online_admission_doc/");
            $data['document'] = 'uploads/student_documents/online_admission_doc/' . $img_name;
        }

        if (isset($_FILES["tenth_marksheet"]) && !empty($_FILES['tenth_marksheet']['name'])) {
            $img_name = $this->media_storage->fileupload("tenth_marksheet", "./uploads/student_documents/online_admission_doc/");
            $data['tenth_marksheet'] = 'uploads/student_documents/online_admission_doc/' . $img_name;
        }

        if (isset($_FILES["twelev_marksheet"]) && !empty($_FILES['twelev_marksheet']['name'])) {
            $img_name = $this->media_storage->fileupload("twelev_marksheet", "./uploads/student_documents/online_admission_doc/");
            $data['twelev_marksheet'] = 'uploads/student_documents/online_admission_doc/' . $img_name;
        }

        // if (isset($_FILES["transfer_certificate"]) && !empty($_FILES['transfer_certificate']['name'])) {
        //     $img_name = $this->media_storage->fileupload("transfer_certificate", "./uploads/student_documents/online_admission_doc/");
        //     $data['transfer_certificate'] =  'uploads/student_documents/online_admission_doc/' . $img_name;
        // }

        if (isset($_FILES["cast_certificate"]) && !empty($_FILES['cast_certificate']['name'])) {
            $img_name = $this->media_storage->fileupload("cast_certificate", "./uploads/student_documents/online_admission_doc/");
            $data['cast_certificate'] =  'uploads/student_documents/online_admission_doc/' . $img_name;
        }

        if (isset($_FILES["fitness_certificate"]) && !empty($_FILES['fitness_certificate']['name'])) {
            $img_name = $this->media_storage->fileupload("fitness_certificate", "./uploads/student_documents/online_admission_doc/");
            $data['fitness_certificate'] =  'uploads/student_documents/online_admission_doc/' . $img_name;
        }

        if (isset($_FILES["student_signature"]) && !empty($_FILES['student_signature']['name'])) {
            $img_name = $this->media_storage->fileupload("student_signature", "./uploads/student_documents/online_admission_doc/");
            $data['student_signature'] =  'uploads/student_documents/online_admission_doc/' . $img_name;
        }

        if (isset($_FILES["pwd_certificate"]) && !empty($_FILES['pwd_certificate']['name'])) {
            $img_name = $this->media_storage->fileupload("pwd_certificate", "./uploads/student_documents/online_admission_doc/");
            $data['pwd_certificate'] =  'uploads/student_documents/online_admission_doc/' . $img_name;
        }

        if (isset($_FILES["experience_certificate"]) && !empty($_FILES['experience_certificate']['name'])) {
            $img_name = $this->media_storage->fileupload("experience_certificate", "./uploads/student_documents/online_admission_doc/");
            $data['experience_certificate'] =  'uploads/student_documents/online_admission_doc/' . $img_name;
        }

        $date = date('Y-m-d');
        $data['submit_date'] = $date;

        if ($new_form_percentage > $existing_form_percentage) {
            $data['form_percentage'] = $new_form_percentage;
        }

        $this->db->where('id', $id);
        $this->db->update('online_admissions', $data);

        if ($this->db->affected_rows() == -1) {
            // There was an error
            $error = $this->db->error();
            echo "Database Error: " . $error['message'];
        } else {
            $this->data['form_admission'] = $this->setting_model->getOnlineAdmissionStatus();
            $genderList = $this->customlib->getGender();
            $this->data['genderList'] = $genderList;
            $this->data['title'] = 'Add Student';
            $this->data['title_list'] = 'Online Admission Form';
            $data["student_categorize"] = 'class';
            $session = $this->setting_model->getCurrentSession();
            $class = $this->class_model->getAll();
            $this->data['classlist'] = $class;
            $this->data['sch_setting'] = $this->sch_setting_detail;
            $category = $this->category_model->get();
            $this->data['categorylist'] = $category;
            $this->data["bloodgroup"] = $this->blood_group;
            $houses = $this->student_model->gethouselist();
            $this->data['houses'] = $houses;
            $reference_no = "";
            $refence_status = "";
            $sch_setting = $this->sch_setting_detail;
            $setting_data = $this->setting_model->get();

            $this->data['setting_data'] = $setting_data;
            $this->data['online_admission_instruction'] = $sch_setting->online_admission_instruction;
            $this->data['online_admission_application_form'] = $sch_setting->online_admission_application_form;
            $this->load->view('layout/applicants/header');
            $this->load->view('layout/applicants/document'); 
        }

        redirect(base_url('Welcome/payment_details'));
    } else {
        $this->data['form_admission'] = $this->setting_model->getOnlineAdmissionStatus();
        $genderList = $this->customlib->getGender();
        $this->data['genderList'] = $genderList;
        $this->data['title'] = 'Add Student';
        $this->data['title_list'] = 'Online Admission Form';
        $data["student_categorize"] = 'class';
        $session = $this->setting_model->getCurrentSession();
        $class = $this->class_model->getAll();
        $this->data['classlist'] = $class;
        $this->data['sch_setting'] = $this->sch_setting_detail;
        $category = $this->category_model->get();
        $this->data['categorylist'] = $category;
        $this->data["bloodgroup"] = $this->blood_group;
        $houses = $this->student_model->gethouselist();
        $this->data['houses'] = $houses;
        $reference_no = "";
        $refence_status = "";
        $sch_setting = $this->sch_setting_detail;
        $setting_data = $this->setting_model->get();

        $this->data['setting_data'] = $setting_data;
        $this->data['online_admission_instruction'] = $sch_setting->online_admission_instruction;
        $this->data['online_admission_application_form'] = $sch_setting->online_admission_application_form;
        $this->load->view('layout/applicants/header');
        $this->load->view('layout/applicants/document'); 
    }
}



public function educational_details()
{

   error_reporting(E_ALL);
    ini_set('display_errors', 1);
        $student = $this->session->userdata('student');
         if ($student == null) {
                redirect(base_url('admission'));
                }
    if ($this->input->server('REQUEST_METHOD') == 'POST') {
        $id = $student['id'];
           
         $existing_form_percentage = $this->db->get_where('online_admissions', array('id' => $id))->row()->form_percentage;
    $new_form_percentage=57;        
   $data= array(
        
        'institute_name' => $this->input->post('institute_name'),
        'tenth_board' => $this->input->post('tenth_board'),
        'tenth_year_passing' => $this->input->post('tenth_year_passing'),
        'tenth_marking_scheme' =>  $this->input->post('tenth_marking_scheme'),
        'tenth_obtained_marks' => $this->input->post('tenth_obtained_marks'),
        
        'twelev_institute_name' => $this->input->post('twelev_institute_name'),
        'twelev_board' =>  $this->input->post('twelev_board'),
        'twelev_stream' =>  $this->input->post('twelev_stream'),
        'twelev_year_passing' => $this->input->post('twelev_year_passing'),
        'twelev_marking_scheme' => $this->input->post('twelev_marking_scheme'),
        'twelev_result_status' => $this->input->post('twelev_result_status'),
        'twelev_obtained_marks' => $this->input->post('twelev_obtained_marks'),
        
        'graduation_institute_name' =>  $this->input->post('graduation_institute_name'),
        'graduation_board' => $this->input->post('graduation_board'),
        'graduation_year_passing' => $this->input->post('graduation_year_passing'),
        'graduation_marking_scheme' => $this->input->post('graduation_marking_scheme'),
        'graduation_obtained_marks' => $this->input->post('graduation_obtained_marks'),
        'graduation_stream' => $this->input->post('graduation_stream'),
        'graduation_result_status' => $this->input->post('graduation_result_status'),
        
        'diploma_firstyear_per' => $this->input->post('diploma_firstyear_per'),
        'diploma_second_per' => $this->input->post('diploma_second_per'),
        'diploma_third_per' => $this->input->post('diploma_third_per'),
        'diploma_avg_per' => $this->input->post('diploma_avg_per'),

        'physics' => $this->input->post('physics'),
        'chemistry' => $this->input->post('chemistry'),
        'maths' => $this->input->post('maths'),
        'avarage' => $this->input->post('avarage'),
        'twelev_yes_no' => $this->input->post('twelev_yes_no'),

        'firstyear_institute_name' =>  $this->input->post('firstyear_institute_name'),
        'firstyear_board' => $this->input->post('firstyear_board'),
        'first_year_passing' => $this->input->post('first_year_passing'),
        'firstyear_marking_scheme' => $this->input->post('firstyear_marking_scheme'),
        'firstyear_stream' => $this->input->post('firstyear_stream'),
        'firstyear_result_status' => $this->input->post('firstyear_result_status'),
        'firstyear_obtained_marks' => $this->input->post('firstyear_obtained_marks'),


        'secondyear_institute_name' =>  $this->input->post('secondyear_institute_name'),
        'secondyear_board' => $this->input->post('secondyear_board'),
        'second_year_passing' => $this->input->post('second_year_passing'),
        'secondyear_marking_scheme' => $this->input->post('secondyear_marking_scheme'),
        'secondyear_stream' => $this->input->post('secondyear_stream'),
        'secondyear_result_status' => $this->input->post('secondyear_result_status'),
        'secondyear_obtained_marks' => $this->input->post('secondyear_obtained_marks'),

        'btech_institute_name' =>  $this->input->post('btech_institute_name'),
        'btech_board' => $this->input->post('btech_board'),
        'btech_passing' => $this->input->post('btech_passing'),
        'btech_marking_scheme' => $this->input->post('btech_marking_scheme'),
        'btech_stream' => $this->input->post('btech_stream'),
        'btech_result_status' => $this->input->post('btech_result_status'),
        'btech_obtained_marks' => $this->input->post('btech_obtained_marks'),
        'gate_score'=> $this->input->post('gate_score'),
        
        'mtech_institute_name' =>  $this->input->post('mtech_institute_name'),
        'mtech_board' => $this->input->post('mtech_board'),
        'mtech_passing' => $this->input->post('mtech_passing'),
        'mtech_marking_scheme' => $this->input->post('mtech_marking_scheme'),
        'mtech_stream' => $this->input->post('mtech_stream'),
        'mtech_result_status' => $this->input->post('mtech_result_status'),
        'mtech_obtained_marks' => $this->input->post('mtech_obtained_marks'),
        
        
        'wp_company_name' =>  $this->input->post('wp_company_name'),
        'wp_company_address' => $this->input->post('wp_company_address'),
        'wp_designation' => $this->input->post('wp_designation'),
        'wp_department' => $this->input->post('wp_department'),
        'wp_experience' => $this->input->post('wp_experience'),
        'wp_salary' => $this->input->post('wp_salary'),
        'wp_jobtype' => $this->input->post('wp_jobtype'),
        
        'select_informal_courses' => $this->input->post('select_informal_courses'),

        );

        if ($new_form_percentage > $existing_form_percentage) {
                $data['form_percentage'] = $new_form_percentage;
        }

    $this->db->where('id', $id);
    $this->db->update('online_admissions', $data);

    if ($this->db->affected_rows() == -1) {
            // There was an error
            $error = $this->db->error();
            // Handle the error, you can log it or display it as per your requirement
            echo "Database Error: " . $error['message'];
        } else {
           $this->data['form_admission'] = $this->setting_model->getOnlineAdmissionStatus();
            $genderList                   = $this->customlib->getGender();
            $this->data['genderList']     = $genderList;
            $this->data['title']          = 'Add Student';
            $this->data['title_list']     = 'Online Admission Form';
            $data["student_categorize"]   = 'class';
            $session                      = $this->setting_model->getCurrentSession();
            $class                        = $this->class_model->getAll();
            $this->data['classlist']      = $class;
            $this->data['sch_setting']    = $this->sch_setting_detail;
            $category                     = $this->category_model->get();
            $this->data['categorylist']   = $category;
            $this->data["bloodgroup"]     = $this->blood_group;
            $houses                       = $this->student_model->gethouselist();
            $this->data['houses']         = $houses;
            $reference_no                 = "";
            $refence_status               = "";
            $sch_setting                  = $this->sch_setting_detail;
            $setting_data               = $this->setting_model->get();
            
            $this->data['setting_data'] = $setting_data;
            $this->data['online_admission_instruction']      = $sch_setting->online_admission_instruction;
            $this->data['online_admission_application_form'] = $sch_setting->online_admission_application_form;                      $this->load->view('layout/applicants/header');

        $this->load->view('layout/applicants/educational_details'); // Replace 'parent_detail_form' with your actual view name
        }

        redirect(base_url('Welcome/document'));
    } else {
 $this->data['form_admission'] = $this->setting_model->getOnlineAdmissionStatus();
            $genderList                   = $this->customlib->getGender();
            $this->data['genderList']     = $genderList;
            $this->data['title']          = 'Add Student';
            $this->data['title_list']     = 'Online Admission Form';
            $data["student_categorize"]   = 'class';
            $session                      = $this->setting_model->getCurrentSession();
            $class                        = $this->class_model->getAll();
            $this->data['classlist']      = $class;
            $this->data['sch_setting']    = $this->sch_setting_detail;
            $category                     = $this->category_model->get();
            $this->data['categorylist']   = $category;
            $this->data["bloodgroup"]     = $this->blood_group;
            $houses                       = $this->student_model->gethouselist();
            $this->data['houses']         = $houses;
            $reference_no                 = "";
            $refence_status               = "";
            $sch_setting                  = $this->sch_setting_detail;
            $setting_data               = $this->setting_model->get();
            
            $this->data['setting_data'] = $setting_data;
            $this->data['online_admission_instruction']      = $sch_setting->online_admission_instruction;
            $this->data['online_admission_application_form'] = $sch_setting->online_admission_application_form;                      $this->load->view('layout/applicants/header');

        $this->load->view('layout/applicants/educational_details'); // Replace 'parent_detail_form' with your actual view name
    }
}

public function payment_details()
{

   error_reporting(E_ALL);
    ini_set('display_errors', 1);
        $student = $this->session->userdata('student');
         if ($student == null) {
        redirect(base_url('admission'));
        }
    if ($this->input->server('REQUEST_METHOD') == 'POST') {
        $id = $student['id'];
         $existing_form_percentage = $this->db->get_where('online_admissions', array('id' => $id))->row()->form_percentage;
    $new_form_percentage=100;        
   $data= array(
       'tr_id' => $this->input->post('tr_id'),
       'paid_status '=>'1'
            );

        if ($new_form_percentage > $existing_form_percentage) {
                $data['form_percentage'] = $new_form_percentage;
        }
        
          if (isset($_FILES["payment_proof"]) && !empty($_FILES['payment_proof']['name'])) 
  {
        $img_name      = $this->media_storage->fileupload("payment_proof", "./uploads/student_images/online_admission_image/");
        $data['payment_proof'] = 'uploads/student_images/online_admission_image/' . $img_name;
    }


    $this->db->where('id', $id);
    $this->db->update('online_admissions', $data);

    if ($this->db->affected_rows() == -1) {
            // There was an error
            $error = $this->db->error();
            // Handle the error, you can log it or display it as per your requirement
            echo "Database Error: " . $error['message'];
        } else {
           $this->data['form_admission'] = $this->setting_model->getOnlineAdmissionStatus();
            $genderList                   = $this->customlib->getGender();
            $this->data['genderList']     = $genderList;
            $this->data['title']          = 'Add Student';
            $this->data['title_list']     = 'Online Admission Form';
            $data["student_categorize"]   = 'class';
            $session                      = $this->setting_model->getCurrentSession();
            $class                        = $this->class_model->getAll();
            $this->data['classlist']      = $class;
            $this->data['sch_setting']    = $this->sch_setting_detail;
            $category                     = $this->category_model->get();
            $this->data['categorylist']   = $category;
            $this->data["bloodgroup"]     = $this->blood_group;
            $houses                       = $this->student_model->gethouselist();
            $this->data['houses']         = $houses;
            $reference_no                 = "";
            $refence_status               = "";
            $sch_setting                  = $this->sch_setting_detail;
            $setting_data               = $this->setting_model->get();
            
            $this->data['setting_data'] = $setting_data;
            $this->data['online_admission_instruction']      = $sch_setting->online_admission_instruction;
            $this->data['online_admission_application_form'] = $sch_setting->online_admission_application_form;                      $this->load->view('layout/applicants/header');

        $this->load->view('layout/applicants/test'); // Replace 'parent_detail_form' with your actual view name
        }

        redirect(base_url('Welcome/finish'));
    } else {
 $this->data['form_admission'] = $this->setting_model->getOnlineAdmissionStatus();
            $genderList                   = $this->customlib->getGender();
            $this->data['genderList']     = $genderList;
            $this->data['title']          = 'Add Student';
            $this->data['title_list']     = 'Online Admission Form';
            $data["student_categorize"]   = 'class';
            $session                      = $this->setting_model->getCurrentSession();
            $class                        = $this->class_model->getAll();
            $this->data['classlist']      = $class;
            $this->data['sch_setting']    = $this->sch_setting_detail;
            $category                     = $this->category_model->get();
            $this->data['categorylist']   = $category;
            $this->data["bloodgroup"]     = $this->blood_group;
            $houses                       = $this->student_model->gethouselist();
            $this->data['houses']         = $houses;
            $reference_no                 = "";
            $refence_status               = "";
            $sch_setting                  = $this->sch_setting_detail;
            $setting_data               = $this->setting_model->get();
            
            $this->data['setting_data'] = $setting_data;
            $this->data['online_admission_instruction']      = $sch_setting->online_admission_instruction;
            $this->data['online_admission_application_form'] = $sch_setting->online_admission_application_form;                      
            $this->load->view('layout/applicants/header');

        $this->load->view('layout/applicants/test');
    }
}

public function payment_details3()
{

   error_reporting(E_ALL);
    ini_set('display_errors', 1);
        $student = $this->session->userdata('student');
         if ($student == null) {
        redirect(base_url('admission'));
        }
    if ($this->input->server('REQUEST_METHOD') == 'POST') {
        $id = $student['id'];
         $existing_form_percentage = $this->db->get_where('online_admissions', array('id' => $id))->row()->form_percentage;
    $new_form_percentage=100;        
   $data= array(
       'tr_id' => $this->input->post('tr_id'),
       'paid_status '=>'1'
            );

        if ($new_form_percentage > $existing_form_percentage) {
                $data['form_percentage'] = $new_form_percentage;
        }
        
          if (isset($_FILES["payment_proof"]) && !empty($_FILES['payment_proof']['name'])) 
  {
        $img_name      = $this->media_storage->fileupload("payment_proof", "./uploads/student_images/online_admission_image/");
        $data['payment_proof'] = 'uploads/student_images/online_admission_image/' . $img_name;
    }


    $this->db->where('id', $id);
    $this->db->update('online_admissions', $data);

    if ($this->db->affected_rows() == -1) {
            // There was an error
            $error = $this->db->error();
            // Handle the error, you can log it or display it as per your requirement
            echo "Database Error: " . $error['message'];
        } else {
           $this->data['form_admission'] = $this->setting_model->getOnlineAdmissionStatus();
            $genderList                   = $this->customlib->getGender();
            $this->data['genderList']     = $genderList;
            $this->data['title']          = 'Add Student';
            $this->data['title_list']     = 'Online Admission Form';
            $data["student_categorize"]   = 'class';
            $session                      = $this->setting_model->getCurrentSession();
            $class                        = $this->class_model->getAll();
            $this->data['classlist']      = $class;
            $this->data['sch_setting']    = $this->sch_setting_detail;
            $category                     = $this->category_model->get();
            $this->data['categorylist']   = $category;
            $this->data["bloodgroup"]     = $this->blood_group;
            $houses                       = $this->student_model->gethouselist();
            $this->data['houses']         = $houses;
            $reference_no                 = "";
            $refence_status               = "";
            $sch_setting                  = $this->sch_setting_detail;
            $setting_data               = $this->setting_model->get();
            
            $this->data['setting_data'] = $setting_data;
            $this->data['online_admission_instruction']      = $sch_setting->online_admission_instruction;
            $this->data['online_admission_application_form'] = $sch_setting->online_admission_application_form;                      $this->load->view('layout/applicants/header');

        $this->load->view('layout/applicants/test'); // Replace 'parent_detail_form' with your actual view name
        }

        redirect(base_url('Welcome/finish'));
    } else {
 $this->data['form_admission'] = $this->setting_model->getOnlineAdmissionStatus();
            $genderList                   = $this->customlib->getGender();
            $this->data['genderList']     = $genderList;
            $this->data['title']          = 'Add Student';
            $this->data['title_list']     = 'Online Admission Form';
            $data["student_categorize"]   = 'class';
            $session                      = $this->setting_model->getCurrentSession();
            $class                        = $this->class_model->getAll();
            $this->data['classlist']      = $class;
            $this->data['sch_setting']    = $this->sch_setting_detail;
            $category                     = $this->category_model->get();
            $this->data['categorylist']   = $category;
            $this->data["bloodgroup"]     = $this->blood_group;
            $houses                       = $this->student_model->gethouselist();
            $this->data['houses']         = $houses;
            $reference_no                 = "";
            $refence_status               = "";
            $sch_setting                  = $this->sch_setting_detail;
            $setting_data               = $this->setting_model->get();
            
            $this->data['setting_data'] = $setting_data;
            $this->data['online_admission_instruction']      = $sch_setting->online_admission_instruction;
            $this->data['online_admission_application_form'] = $sch_setting->online_admission_application_form;                      
            $this->load->view('layout/applicants/header');

        $this->load->view('layout/applicants/test');
    }
}







public function finish()
{
     $student = $this->session->userdata('student');
            if ($student == null) {
        redirect(base_url('admission'));
        }
     $this->data['form_admission'] = $this->setting_model->getOnlineAdmissionStatus();
            $genderList                   = $this->customlib->getGender();
            $this->data['genderList']     = $genderList;
            $this->data['title']          = 'Add Student';
            $this->data['title_list']     = 'Online Admission Form';
            $data["student_categorize"]   = 'class';
            $session                      = $this->setting_model->getCurrentSession();
            $class                        = $this->class_model->getAll();
            $this->data['classlist']      = $class;
            $this->data['sch_setting']    = $this->sch_setting_detail;
            $category                     = $this->category_model->get();
            $this->data['categorylist']   = $category;
            $this->data["bloodgroup"]     = $this->blood_group;
            $houses                       = $this->student_model->gethouselist();
            $this->data['houses']         = $houses;
            $reference_no                 = "";
            $refence_status               = "";
            $sch_setting                  = $this->sch_setting_detail;
            $setting_data               = $this->setting_model->get();
            
            $this->data['setting_data'] = $setting_data;
            $this->data['online_admission_instruction']      = $sch_setting->online_admission_instruction;
            $this->data['online_admission_application_form'] = $sch_setting->online_admission_application_form; 
                    $this->load->view('layout/applicants/header');

            $this->load->view('layout/applicants/finish');

}
    public function logout()
    {
        $this->session->unset_userdata('student');
        $this->session->sess_destroy();
        redirect('admission');
    }


// testtt
public function payment_details2($id)
{
    $u_data = $this->db_model->select_multi('*','online_admissions',array('id' => $id));
    if($u_data->paid_status == 1){
        $this->session->set_flashdata('common_flash', '<div class="alert alert-success">Already submitted</div>');
		redirect('Welcome/payment_details');
    } elseif($u_data->category_id == 5 || $u_data->category_id == 6){
        $update_data = array(
            'paid_status'      => 1,
            'tr_id'            => 'free_addmission',
            'form_percentage'  => '100',
        );
        $this->db->where('id', $id);
        $this->db->update('online_admissions', $update_data);
        $this->session->set_flashdata('common_flash', '<div class="alert alert-success">Your payment was successful</div>');
		redirect('Welcome/finish');
    } else{
        $data['amount'] = 1000;
        $data['shopping_order_id'] = 'OD'.$id;
        $data['pay_method'] = 'Razorpay';
        $student = $this->session->userdata('student');
        $id = $student['id'];
        $this->razorpayPaymentProcess($id, $data['shopping_order_id'], $data);
    }
}


     public function razorpayPaymentProcess($id, $o_id ='d',$postData) {
        $am  = $postData['amount'];
        $x   = str_replace( ',', '', $am);
          if( is_numeric($x))
        {
          $x."\n";
        }
		$this->load->library('razorpay');
		$userinfo                     = $this->db_model->select_multi('firstname,mobileno,email', 'online_admissions', array('id' => $id));
		$orderData                    = array();
		$orderData['receipt']         = $o_id;
		$orderData['amount']          = $x ? $x : 0;
		$orderData['prefill_name']    = isset($userinfo->firstname)    ? $userinfo->firstname   : '';
		$orderData['prefill_email']   = isset($userinfo->email)   ? $userinfo->email  : '';
		$orderData['prefill_contact'] = isset($userinfo->mobileno)   ? $userinfo->mobileno  : '';
		$orderData['notes_address']   = isset($userinfo->address) ? $userinfo->address: '';
		$data['payment_sataus']       = 'failed';
		$this->session->set_userdata('_user_name_', $userinfo->firstname);
		$this->session->set_userdata('_phone_', $userinfo->mobileno);
		$this->session->set_userdata('_price_', $postData['amount']);
		$data['payment_method'] = 'Razorpay';
		$data['payment_sataus'] = 'failed';
		$data['amount']         = $x;
		$data['orderid']        = $o_id;
        $saleIds = $this->paymentAndSales($data, $id);
        // var_dump($saleIds);die();
		$orderData['shopping_order_id'] = implode(",",$saleIds);
		$this->razorpay->processPayment($orderData);
	 }


	public function paymentAndSales($data, $id) {
	    $saleIds = array();
        $array   = array(
            'userid'         => $id,
            'amount'         => $data['amount'],
            'oid'            => $data['orderid'],
			'status'         => $data['payment_sataus']
        );
        $this->db->insert('razorpay_requests', $array);
        $saleIds[] = $this->db->insert_id();
        $this->session->unset_userdata('_user_id_');
        return $saleIds;        
	}
	
	public function razorpayverify()
    {
		$this->config->load('pg');
		$keyId     = config_item('RAZOR_KEY_ID');
        $keySecret = config_item('RAZOR_KEY_SECRET'); 
		$success   = true;
// 		var_dump($_POST);die();
		$error     = "Payment Failed";
		if (empty($_POST['razorpay_payment_id']) === false)
		{
			$api = new Api($keyId, $keySecret);
			try
			{
				$attributes = array(
					'razorpay_order_id'   => $_SESSION['razorpay_order_id'],
					'razorpay_payment_id' => $_POST['razorpay_payment_id'],
					'razorpay_signature'  => $_POST['razorpay_signature']
				);
				$api->utility->verifyPaymentSignature($attributes);
			}
			catch(SignatureVerificationError $e)
			{
				$success = false;
				$error = 'Razorpay Error : ' . $e->getMessage();
			}
		}
        
		if ($success === true)
		{
			$html = "<p>Your payment was successful</p>
			<p>Payment ID: {$_POST['razorpay_payment_id']}</p>";
			$data['razorpay_payment_id'] = $_POST['razorpay_payment_id'];
			$data['razorpay_order_id']   = $_POST['razorpay_order_id'];
			$data['sale_ids']            = $_POST['shopping_order_id'];
			$data['payment_sataus']      = 'success';
			$this->updatePaymentStatus($data);			  
			$this->session->set_flashdata('common_flash', '<div class="alert alert-success">'.$html.'</div>');
			redirect('Welcome/finish');
		}
		else
		{
		    $html = "<p>Your payment failed</p>
			<p>{$error}</p>";
			$this->session->set_flashdata('common_flash', '<div class="alert alert-success">'.$html.'</div>');
			redirect('Welcome/payment_details');
		}
    }	
	
    public function updatePaymentStatus($data) {
        $sale_ids            = isset($data['sale_ids']) ? explode(',', $data['sale_ids']) : '';
        $payment_status      = isset($data['payment_sataus']) ? $data['payment_sataus'] : '';
        $razorpay_payment_id = isset($data['razorpay_payment_id']) ? $data['razorpay_payment_id'] : '';
        $razorpay_order_id   = isset($data['razorpay_order_id']) ? $data['razorpay_order_id'] : '';
        $this->db->trans_start();
        foreach ($sale_ids as $saleId) {
            $update_data = array(
                'status'             => $payment_status,
                'razorpay_payment_id'=> $razorpay_payment_id,
                'razorpay_order_id'  => $razorpay_order_id,
            );
            $this->db->where('id', $saleId);
            $this->db->update('razorpay_requests', $update_data);
            
            $admision_str  = $this->db_model->select('oid','razorpay_requests',array('id' => $saleId));
            $numeric_part  = preg_replace('/[^0-9]/', '', $admision_str);
            $admision_id   = intval($numeric_part);
            $update_data = array(
                'paid_status'      => 1,
                'tr_id'            => $razorpay_payment_id,
                'form_percentage'  => '100',
            );
            $this->db->where('id', $admision_id);
            $this->db->update('online_admissions', $update_data);
            
        }
        $this->db->trans_complete();
        return $this->db->trans_status() && ! $this->db->trans_rollback();
    }

}
