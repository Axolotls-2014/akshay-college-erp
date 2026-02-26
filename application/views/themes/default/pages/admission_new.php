<link rel="stylesheet" href="<?php echo base_url(); ?>backend/datepicker/css/bootstrap-datetimepicker.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?php echo base_url(); ?>backend/datepicker/js/bootstrap-datetimepicker.js"></script>
<?php
   error_reporting(E_ALL);
   ini_set('display_errors', 1);
   
   ?>
<?php
   if (!$form_admission) {
       ?>
<!--<div class="alert alert-danger">-->
<!--    <?php echo $this->lang->line('admission_form_disable_please_contact_to_administrator'); ?>-->
<!--</div>-->
<?php
   return;
   }
   ?>
<style>
   .button {
   width: 100%; /* Set the width to 100% for responsiveness */
   max-width: 600px; /* Set a maximum width to maintain consistency */
   background-color: #1da0e0;
   border: none;
   color: white;
   padding: 6px 12px;
   text-align: center;
   text-decoration: none;
   display: inline-block;
   font-size: 16px;
   margin: 4px 2px;
   cursor: pointer;
   border-radius: 5px;
   color: white !important;
   }
   .nav-tabs .nav-link {
   border-bottom: 2px solid transparent; /* Add bottom border to each tab */
   transition: border-color 0.3s; /* Add transition effect */
   }
   .nav-tabs .nav-link.active {
   border-color: #f9f9fa; /* Change border color for active tab */
   border-bottom: 2px solid #007bff; /* Only show bottom border for active tab */
   }
   .panel-login {
   border-color: #ccc;
   -webkit-box-shadow: 0px 2px 3px 0px rgba(0,0,0,0.2);
   -moz-box-shadow: 0px 2px 3px 0px rgba(0,0,0,0.2);
   box-shadow: 0px 2px 3px 0px rgba(0,0,0,0.2);
   }
   .panel-login>.panel-heading {
   color: #00415d;
   background-color: #fff;
   border-color: #fff;
   text-align:center;
   margin:5px !important;
   }
   .panel-login>.panel-heading a{
   text-decoration: none;
   color: #666;
   font-weight: bold;
   font-size: 15px;
   -webkit-transition: all 0.1s linear;
   -moz-transition: all 0.1s linear;
   transition: all 0.1s linear;
   }
   .panel-login>.panel-heading a.active{
   color: #fff !important;
   /*font-size: 18px;*/
   }
   }
   .panel-login>.panel-heading hr{
   margin-top: 10px;
   margin-bottom: 0px;
   clear: both;
   border: 0;
   height: 1px;
   background-image: -webkit-linear-gradient(left,rgba(0, 0, 0, 0),rgba(0, 0, 0, 0.15),rgba(0, 0, 0, 0));
   background-image: -moz-linear-gradient(left,rgba(0,0,0,0),rgba(0,0,0,0.15),rgba(0,0,0,0));
   background-image: -ms-linear-gradient(left,rgba(0,0,0,0),rgba(0,0,0,0.15),rgba(0,0,0,0));
   background-image: -o-linear-gradient(left,rgba(0,0,0,0),rgba(0,0,0,0.15),rgba(0,0,0,0));
   }
   .login-container {
   background: white;
   padding: 30px;
   /*border-radius: 10px;*/
   /*box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);*/
   }
   .instructions {
   margin-bottom: 20px;
   border-radius: 10px;
   border: 1px solid #e3d9d9;
   }
   .login-form {
   padding-top: 20px;
   }
   h4 {
   color:#004085;
   }
   li {
   color:#004085;
   }
   /*.accordion {*/
   /*  background-color: #eee;*/
   /*  color: #444;*/
   /*  cursor: pointer;*/
   /*  padding: 18px;*/
   /*  width: 100%;*/
   /*  border: none;*/
   /*  text-align: left;*/
   /*  outline: none;*/
   /*  font-size: 15px;*/
   /*  transition: 0.4s;*/
   /*}*/
   /*.active, .accordion:hover {*/
   /*  background-color: #ccc;*/
   /*}*/
   /*.accordion:after {*/
   /*  content: '\002B';*/
   /*  color: #777;*/
   /*  font-weight: bold;*/
   /*  float: right;*/
   /*  margin-left: 5px;*/
   /*}*/
   /*.active:after {*/
   /*  content: "\2212";*/
   /*}*/
   /*.panel1 {*/
   /*padding: 0 18px;*/
   /*  background-color: white;*/
   /*  max-height: 0;*/
   /*  overflow: hidden;*/
   /*  transition: max-1height 0.2s ease-out;*/
   /*}*/
   :host([direction="up"]), :host([direction="down"]) {
   overflow: initial;
   overflow-y: hidden;
   white-space: initial;
   }
   .pos-absolute {
   position: absolute;
   }
</style>
<script>
   var acc = document.getElementsByClassName("accordion");
   var i;
   
   for (i = 0; i < acc.length; i++) {
     acc[i].addEventListener("click", function() {
       this.classList.toggle("active");
       var panel1 = this.nextElementSibling;
       if (panel1.style.maxHeight) {
         panel1.style.maxHeight = null;
       } else {
         panel1.style.maxHeight = panel.scrollHeight + "px";
       } 
     });
   }
</script>
<div class="container" style="padding-bottom: 30px;" >
   <div class="row">
      <div class="col-md-6 col-lg-5 col-sm-5">
         <div class="d-flex justify-content-center text-bg-primary">
            <div class="col-12 col-xl-9">
               <br>
               <br>
               <div class="marker marker-ribbon marker-primary pos-absolute align_centre" style="box-shadow: 1px 1px 1px rgba(28, 39, 60, 0.16);padding: 0px 20px; margin-top: -26px; background-color: #1da0e0;">
                  <h5 style="color:white">Information Bulletin</h5>
               </div>
               <br>
               
               <div width="450px" height="250px"   style="padding: 10px; border:1px solid #ddd; box-shadow: 5px 5px 5px rgba(0,0,0,.2)">
                  
                <!--<div width="450px" height="250px"   style="padding: 10px; border:1px solid #ddd; box-shadow: 5px 5px 5px rgba(0,0,0,.2)">-->
                  <a href="" download style="margin-top: 1em; text-align: center; color: #000; font-weight:800;">B Tech Admission   <img src="backend/images/blinking_new.gif" style="height: 25px;">
                  </a><br>
B. Tech ( First year, Electronic Engineering) admission process  will start from 10th August, 2024<br><br>

B.Tech ( Lateral Entry, Electronic Engineering) is currently going on, visit the campus for more details.
<br><br>

<h5 style="color:black">Advertisement of admission for  B.Tech Computer Science</h5>
                  <a href="https://nielitaurangabad.in/advertisement (4).pdf" download style="margin-top: 1em; text-align: center; color: blue; text-decoration: underline; margin-top:1em">
                      Advertisement of admission for  B.Tech Computer Science</a>
                  <br><br>

<h5 style="color:black">SPOT Round Admission</h5>
                  <a href="https://nielitaurangabad.in/CSE_SPOT admission 2024_website information (3).docx" download style="margin-top: 1em; text-align: center; color: blue; text-decoration: underline; margin-top:1em">SPOT Round Admission</a>
                  <br><br>

                  <a href="https://nielitaurangabad.in/bulletin.pdf" download style="margin-top: 1em; text-align: center; color: blue; text-decoration: underline; margin-top:1em">Admissions 2024-25 (Advertisement)        <img src="backend/images/blinking_new.gif" style="height: 25px;">
                  </a><br>
                  <h5 style="color:black">Application Date Extended Till 28 July</h5>
                  <a href="https://nielitaurangabad.in/Revised_information_Brochure.pdf" download style="margin-top: 1em; text-align: center; color: blue; text-decoration: underline; margin-top:1em">Information Brochure</a>
                  <br>
                  <h5 style="color:black">Institute Profile</h5>
                  <a href="https://nielitaurangabad.in/Institute_Profile.pdf" download style="margin-top: 1em; text-align: center; color: blue; text-decoration: underline; margin-top:1em">Institute Profile</a>
                  <br>
                  
                   </div>
            </div>
         </div>
         <div class="login-container">
            <div class="row">
               <div class="col-12 instructions">
                  <br>
                  <h4 class="text-center">Instructions</h4>
                  <br>
                  <ul>
                      <li>Do not open this website in multiple tabs in the same browser to avoid account difficulties.</li>
                      <li>Do not create a new account if you have already created one in a previous session.</li>
                      <li>Only one account per student is allowed.</li>
                      <li>Use your valid Aadhaar Number, Email ID, and Mobile Number for account creation.</li>
                      <li>If any problem occurs, try using an incognito or private window, or try deleting cookies.</li>
                  </ul>
               </div>
            </div>
         </div>
      </div>
      <div class="col-md-6" >
         <div class="panel panel-login">
            <div class="panel-heading">
               <div class="row">
                  <div class="col-lg-12">
                     <!--<div class="col-xs-6 col-lg-6" style="padding-right:2px !important">-->
                     <!--   <a href="#" id="register-form-link"  class="active button" >Register</a>-->
                     <!--</div>-->
                     <div class="col-xs-12 col-lg-12" style="padding-left:2px; !important">
                        <a href="#"id="login-form-link" class="button">Login</a>
                     </div>
                  </div>
               </div>
               <?php if ($this->session->flashdata('error_message')): ?>
               <div class="alert alert-danger">
                  <?php echo $this->session->flashdata('error_message'); ?>
               </div>
               <?php endif; ?>
               <hr style="margin-bottom: 0; !important;margin-top:12px !important">
            </div>
            <div class="panel-body" style="margin: 0; !important; padding-bottom:0px !important;padding-top:0px !important">
               <div class="row">
                  <div class="col-lg-12">
                     <form id="login-form" action="<?php echo site_url('site/userlogin') ?>"  method="post" role="form" style="display: none;" >
                        <?php echo $this->customlib->getCSRF(); ?>
                        <div class="form-group has-feedback">
                           <label class="sr-only" for="form-username">
                           <?php echo $this->lang->line('username'); ?></label>
                           <input type="text" required name="username" value="<?php echo set_value("username"); ?>" placeholder="<?php echo $this->lang->line('email'); ?>" class="form-username form-control" id="email">
                           <span class="text-danger"><?php echo form_error('username'); ?></span>
                        </div>
                        <div class="form-group has-feedback">
                           <input type="password" required name="password" value="<?php echo set_value("password"); ?>" placeholder="<?php echo $this->lang->line('password'); ?>" class="form-password form-control" id="password">
                           <span class="text-danger"><?php echo form_error('password'); ?></span>
                        </div>
                        <?php if ($is_captcha) {?>
                        <div class="form-group has-feedback row">
                           <div class='col-lg-7 col-md-12 col-sm-6'>
                              <span id="captcha_image"><?php echo $captcha_image; ?></span>
                              <span class="fa fa-refresh catpcha" title='<?php echo $this->lang->line("refresh_captcha") ?>' onclick="refreshCaptcha()"></span>
                           </div>
                           <div class='col-lg-5 col-md-12 col-sm-6'>
                              <input type="text" name="captcha" placeholder="<?php echo $this->lang->line('captcha'); ?>" autocomplete="off" class=" form-control" id="captcha">
                              <span class="text-danger"><?php echo form_error('captcha'); ?></span>
                           </div>
                        </div>
                        <?php }?>
                        <div class='col-lg-3 col-md-12 col-sm-6'>
                           <button type="submit"  class="onlineformbtn mt10">
                           <?php echo $this->lang->line('sign_in'); ?></button>
                        </div>
                        <div class='col-lg-5 col-md-12 col-sm-6'>
                           <br>
                           <p>
                              <a href="#" id="forgot-password-link">Forgot Password?</a>
                              <!--<a href="<?php echo site_url('site/ufpassword') ?>" class="forgot"> <i class="fa fa-key"></i> <?php echo $this->lang->line('forgot_password'); ?></a> -->
                           </p>
                        </div>
                     </form>
                     <!--<form id="" action="https://phpoll.com/register/process" method="post" role="form" >-->
                     <form id="register-form"  action="<?php echo current_url() ?>"  id="employeeform" name="employeeform" method="post" accept-charset="utf-8" enctype="multipart/form-data" style="display: block;">
                        <?php
                           if ($this->session->flashdata('msg')) {
                               $message = $this->session->flashdata('msg');
                               echo $message;
                               $this->session->unset_userdata('msg');
                           }
                           ?>
                        <div class="col-md-12">
                           <div class="form-group">
                              <!--<label><?php echo $this->lang->line('first_name'); ?></label><small class="req"> *</small>-->
                              <input id="firstname" name="firstname" placeholder="<?php echo $this->lang->line('first_name'); ?>" type="text" class="form-control"  value="<?php echo set_value('firstname'); ?>" autocomplete="off" />
                              <span class="text-danger"><?php echo form_error('firstname'); ?></span>
                           </div>
                        </div>
                        <?php if ($this->customlib->getfieldstatus('middlename')) {?>
                        <div class="col-md-3">
                           <div class="form-group">
                              <!--<label><?php echo $this->lang->line('middle_name'); ?></label>-->
                              <input id="middlename" name="middlename" placeholder="<?php echo $this->lang->line('middle_name'); ?>" type="text" class="form-control"  value="<?php echo set_value('middlename'); ?>" autocomplete="off" />
                           </div>
                        </div>
                        <?php }?>
                        <?php if ($this->customlib->getfieldstatus('lastname')) {?>
                        <div class="col-md-12">
                           <div class="form-group">
                              <!--<label><?php echo $this->lang->line('last_name'); ?></label>-->
                              <input id="lastname" name="lastname" placeholder="<?php echo $this->lang->line('last_name'); ?>" type="text" class="form-control"  value="<?php echo set_value('lastname'); ?>" autocomplete="off" />
                              <span class="text-danger"><?php echo form_error('lastname'); ?></span>
                           </div>
                        </div>
                        <?php }?>
                        <?php if ($this->customlib->getfieldstatus('student_email')) {?>
                        <div class="col-md-12">
                           <div class="form-group">
                              <!--<label><?php echo $this->lang->line('email'); ?></label><small class="req"> *</small>-->
                              <input  type="text" class="form-control"  value="<?php echo set_value('email'); ?>" placeholder="<?php echo $this->lang->line('email'); ?>" id="email" name="email" autocomplete="off"/>
                              <span class="text-danger"><?php echo form_error('email'); ?></span>
                           </div>
                        </div>
                        <?php }?>
                        <?php if ($this->customlib->getfieldstatus('mobile_no')) {?>
                        <div class="col-md-12">
                           <div class="form-group">
                              <!--<label><?php echo $this->lang->line('mobile_number'); ?></label>-->
                              <input  type="number" class="form-control"  placeholder="<?php echo $this->lang->line('mobile_number'); ?>" value="<?php echo set_value('mobileno'); ?>" id="mobileno" name="mobileno" autocomplete="off"/>
                              <span class="text-danger"><?php echo form_error('mobileno'); ?></span>
                           </div>
                        </div>
                        <?php }?>
                        <div class="col-md-12">
                           <div class="form-group">
                              <!--<label><?php echo $this->lang->line('password'); ?></label>-->
                              <input  type="password" class="form-control" placeholder="<?php echo $this->lang->line('password'); ?>" value="<?php echo set_value('password'); ?>" id="password" name="password" autocomplete="off"/>
                              <span class="text-danger"><?php echo form_error('password'); ?></span>
                           </div>
                        </div>
                        <div class="col-md-12">
                           <div class="form-group">
                              <!--<label>Confirm Password</label>-->
                              <input  type="password" class="form-control" placeholder="Confirm Password" value="<?php echo set_value('cpassword'); ?>" id="cpassword" name="cpassword" autocomplete="off"/>
                              <span class="text-danger"><?php echo form_error('cpassword'); ?></span>
                           </div>
                        </div>
                        <select id="class_id" name="class_id" class="form-control" style="display:none">
                           <option value="">Select Discipline *</option>
                           <?php
                              foreach ($classlist as $class) {
                                  ?>
                           <option value="<?php echo $class['id'] ?>" <?php echo (set_value('class_id') == $class['id'] || $class['id'] == 1) ? "selected" : ""; ?>>
                              <?php echo $class['class'] ?>
                           </option>
                           <?php
                              }
                              ?>
                        </select>
                        <div class="col-md-12" >
                           <div class="form-group">
                              <select  id="discipline" name="discipline" class="form-control"  >
                                 <option value="">Select Discipline</option>
                                 <option value="Formal Courses">Formal Courses</option>
                                 <option value="PG Diploma Courses">PG Diploma Courses</option>
                                 <option value="Non-Formal Courses" disabled>Non-Formal Courses</option>
                                 <option value="Courses Under FutureSkills PRIME Project" disabled>Courses Under FutureSkills PRIME Project</option>
                                 <option value="NSQF Aligned Short-Term Courses (Electronics)" disabled>NSQF Aligned Short-Term Courses (Electronics)</option>
                                 <option value="NSQF Aligned Short-Term Courses (IT)" disabled>NSQF Aligned Short-Term Courses (IT)</option>
                              </select>
                              <span class="text-danger"><?php echo form_error('discipline'); ?></span>
                           </div>
                        </div>
                        <div class="col-md-12" id="specializatio">
                           <div class="form-group">
                              <select id="specialization" name="specialization" class="form-control">
                                 <option value="">Select Specialization</option>
                                 <option value="Diploma in Electronics Production & Maintenance">Diploma in Electronics Production & Maintenance </option>
                                 <option value="B.Tech (Electronic Engineering)">B.Tech (Electronic Engineering)</option>
                                 <option value="M.Tech (Electronics Design and Technology)">M.Tech (Electronics Design and Technology)</option>
                                 <option value="PhD (Electronics Engineering)">PhD (Electronics Engineering)</option>
                              </select>
                              <span class="text-danger"><?php echo form_error('specialization'); ?></span>
                           </div>
                        </div>
                        <div class="col-md-12" style="display:none">
                           <div class="form-group">
                              <!--<label><?php echo $this->lang->line('section'); ?></label><small class="req"> *</small>-->
                              <select  id="section_id" name="section_id" class="form-control" >
                                 <option value="">select Specialization *</option>
                              </select>
                              <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                           </div>
                        </div>
                        <?php 
                           //   if ($is_captcha) {
                              ?>
                        <div class="col-lg-4 col-md-5 col-sm-7" style="margin-bottom:12px;">
                           <div class="d-flex align-items-center">
                              <span id="captcha_image"><?php echo $this->captchalib->generate_captcha()['image']; ?></span>
                              <span class="fa fa-refresh capture-icon" title='Refresh Catpcha' onclick="refreshCaptcha()"></span>
                              <input type="text" name="captcha" placeholder="<?php echo $this->lang->line('captcha'); ?>" class=" form-control width-auto" id="captcha"  autocomplete="off">
                           </div>
                        </div>
                        <?php 
                           // }
                           ?>
                        <div class="col-md-12" >
                           <div class="form-group <?php if ($is_captcha) {echo 'btnMD';}?> ">
                              <button type="submit" class="btn btn-primary btn-lg btn-block mt10 button" style="background-color: #1da0e0; color: white;"><?php echo $this->lang->line('submit'); ?></button>
                           </div>
                        </div>
                     </form>
                     <form class="" action="<?php echo site_url('site/ufpassword2') ?>" method="post" id="forgot-password-form" style="display: none;">
                        <?php echo $this->customlib->getCSRF(); ?>
                        <div class="form-group has-feedback">
                           <label class="sr-only" for="form-username"><?php echo $this->lang->line('username'); ?></label>
                           <input type="text" name="username" placeholder="<?php echo $this->lang->line('email'); ?>" class="form-username form-control" id="form-username">
                           <span class="text-danger"><?php echo form_error('username'); ?></span>
                        </div>
                        <div class="form-group" >
                           <!--<label class="radio-inline">-->
                           <input name="user[]" type="hidden" value="applicant" <?php echo set_radio('user[]', 'applicant', TRUE); ?>>
                           <!--<?php echo $this->lang->line('student'); ?>-->
                           <!--</label>-->
                           <!--<label class="radio-inline">-->
                           <!--    <input  name="user[]" type="radio" value="parent" <?php echo set_radio('user[]', 'parent'); ?>>-->
                           <!--    <?php echo $this->lang->line('parent'); ?>-->
                           <!--</label>-->
                           <!--<span class="text-danger"><?php echo form_error('user[]'); ?></span>-->
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg btn-block mt10 button" style="background-color: #1da0e0; color: white;"><?php echo $this->lang->line('submit'); ?></button>
                     </form>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<script>
   $(document).ready(function() {
       $('#login-form2').submit(function(e) {
           e.preventDefault();
           $.ajax({
               type: 'POST',
               url: $(this).attr('action'),
               data: $(this).serialize(),
               dataType: 'json',
               success: function(response) {
                   if (response.status == 'success') {
                       Swal.fire({
                           icon: 'success',
                           title: 'Success',
                           text: response.message,
                           confirmButtonText: 'OK'
                       }).then((result) => {
                           if (result.isConfirmed) {
                               window.location.href = 'https://nielitaurangabad.in/Welcome/applicant_dashboard';
                           }
                       });
                   } else {
                       Swal.fire({
                           icon: 'error',
                           title: 'Error',
                           text: response.message,
                           confirmButtonText: 'OK'
                       });
                   }
               },
               error: function(xhr, status, error) {
                   console.error(xhr.responseText);
                   Swal.fire({
                       icon: 'error',
                       title: 'Error',
                       text: 'An error occurred while processing your request. Please try again later.',
                       confirmButtonText: 'OK'
                   });
               }
           });
       });
   });
</script>
<script>
   $(document).ready(function() {
       $('#forgot-password-form').submit(function(e) {
           e.preventDefault();
           $.ajax({
               type: 'POST',
               url: $(this).attr('action'),
               data: $(this).serialize(),
               dataType: 'json',
               success: function(response) {
                   if (response.status == 'success') {
                       Swal.fire({
                           icon: 'success',
                           title: 'Success',
                           text: response.message,
                           confirmButtonText: 'OK'
                       }).then((result) => {
                           if (result.isConfirmed) {
                               window.location.href = 'https://nielitaurangabad.in/admission';
                           }
                       });
                   } else {
                       Swal.fire({
                           icon: 'error',
                           title: 'Error',
                           text: response.message,
                           confirmButtonText: 'OK'
                       });
                   }
               }
           });
       });
   });
   
</script>
<script type="text/javascript">
   var date_format = '<?php echo $result     = strtr($this->customlib->getSchoolDateFormat(), ['d' => 'dd', 'm' => 'mm', 'Y' => 'yyyy']) ?>';
   var datetime_format = '<?php echo $result = strtr($this->customlib->getSchoolDateFormat(), ['d' => 'DD', 'm' => 'MM', 'M' => 'MMM', 'Y' => 'YYYY']) ?>';
$(function() {
    // Ensure login form is shown by default
    $("#login-form").show();
    $("#register-form, #forgot-password-form").hide();
    $('#login-form-link').addClass('active');
    $('#register-form-link, #forgot-password-link').removeClass('active');

    $('#login-form-link').click(function(e) {
        $("#login-form").delay(100).fadeIn(100);
        $("#register-form, #forgot-password-form").fadeOut(100);
        $('#register-form-link, #forgot-password-link').removeClass('active');
        $(this).addClass('active');
        e.preventDefault();
    });

    $('#register-form-link').click(function(e) {
        $("#register-form").delay(100).fadeIn(100);
        $("#login-form, #forgot-password-form").fadeOut(100);
        $('#login-form-link, #forgot-password-link').removeClass('active');
        $(this).addClass('active');
        e.preventDefault();
    });

    $('#forgot-password-link').click(function(e) {
        $("#forgot-password-form").delay(100).fadeIn(100);
        $("#login-form, #register-form").fadeOut(100);
        $('#login-form-link, #register-form-link').removeClass('active');
        $(this).addClass('active');
        e.preventDefault();
    });
});

   
       $(document).ready(function () {
           var class_id = $('#class_id').val();
           var section_id = '<?php echo set_value('section_id', 0) ?>';
   
           getSectionByClass(class_id, section_id);
   
           $(document).on('change', '#class_id', function (e) {
               $('#section_id').html("");
               var class_id = $(this).val();
               getSectionByClass(class_id, 0);
           });
   
           $('.date2').datepicker({
               autoclose: true,
                format: date_format,
               todayHighlight: true
           });
   
           $('.date').datepicker({
               autoclose: true,
                format: date_format,
               todayHighlight: true
           });
   
           $('.datetime').datetimepicker({
            format: datetime_format + ' hh:mm a',
             locale:'en'
           });
   
           function getSectionByClass(class_id, section_id) {
               if (class_id !== "") {
                   $('#section_id').html("");
   
                   var div_data = '';
                   var url = "";
   
                   $.ajax({
                       type: "POST",
                       url: base_url + "welcome/getSections",
                       data: {'class_id': class_id},
                       dataType: "json",
                       beforeSend: function () {
                           $('#section_id').addClass('dropdownloading');
                       },
                       success: function (data) {
                           $.each(data, function (i, obj)
                           {
                               var sel = "";
                               if (section_id === obj.section_id) {
                                   sel = "selected";
                               }
                               div_data += "<option value=" + obj.id + " " + sel + ">" + obj.section + "</option>";
                           });
                           $('#section_id').append(div_data);
                       },
                       complete: function () {
                           $('#section_id').removeClass('dropdownloading');
                       }
                   });
               }
           }
       });
       
          $(document).ready(function () {
           $('#login-tab').click(function () {
               window.location.href = 'https://nielitaurangabad.in/site/userlogin';
           });
       });
   
</script>
<script type="text/javascript">
   $(document).ready(function () {
       $('.login-form input[type="text"], .login-form input[type="password"], .login-form textarea').on('focus', function () {
           $(this).removeClass('input-error');
       });
       
       $('.login-form').on('submit', function (e) {
           $(this).find('input[type="text"], input[type="password"], textarea').each(function () {
               if ($(this).val() == "") {
                   e.preventDefault();
                   $(this).addClass('input-error');
               } else {
                   $(this).removeClass('input-error');
               }
           });
       });
   });
</script>
<script type="text/javascript">
   function refreshCaptcha(){
       $.ajax({
           type: "POST",
           url: "<?php echo base_url('site/refreshCaptcha'); ?>",
           data: {},
           success: function(captcha){
               $("#captcha_image").html(captcha);
           }
       });
   }
</script>
<script>
   function copy(email, password)
   {
       document.getElementById("email").value = email;
       document.getElementById("password").value = password;
   }
   
   
   $(document).ready(function(){
   // Hide the Specialization dropdown on page load
   $('#specialization').hide();
   $('#specializatio').hide();
   
   // Define a map of disciplines to their respective specializations
   var specializationMap = {
       "Formal Courses": ["B Tech Computer Science Engineering","Diploma in Electronics Production & Maintenance","Diploma in Electronics Production & Maintenance (Lateral Entry)","B.Tech (Electronic Engineering)","B.Tech (Electronic Engineering)-Lateral Entry","M.Tech (Electronics Design and Technology)","M.Tech (Electronics Design and Technology)-Part Time","PhD (Electronics Engineering)"],
       "Non-Formal Courses": ["NIELIT O Level (IT)","NIELIT A Level (IT)","Advance Diploma in Computer Application, Accounting &Publishing"],
       "Courses Under FutureSkills PRIME Project": ["Blockchain Technology","BigData Analytics","3D-Printing / Addaptive Manufacturing","Robotics Process Automation","IoT","Digital Marketing","Social Media Analytics"],
       "PG Diploma Courses": ["PG Diploma in VLSI and Embedded Systems","PG Diploma in System on Chip Design and Verification"],
       "PG Programme": ["PG Diploma in VLSI and Embedded Systems","PG Diploma in System on Chip Design and Verification"],
       "NSQF Aligned Short-Term Courses (Electronics)": [
       "Additive Manufacturing 3D Printing",
       "Arduino based Embedded System Design",
       "Automation Technology-Basic Level",
       "Automation Technology-Advanced Level",
       "Solar-LED Lamp Production",
       "Certificate Course in Solar Power Installation, Operation and Maintenance",
       "PCB Designing",
       "Certificate Course in Embedded System Design using ARM Cortex Microcontroller",
       "Certificate course in Embedded System Design using 8-bit Microcontrollers",
       "Certified VLSI Design Engineer",
       "Foundation course in Embedded System",
       "Foundation course in Internet of Things (IoT)",
       "Foundation course in VLSI Design"],
       
        "NSQF Aligned Short-Term Courses (IT)": [
       "AI Development Associate",
       "Artificial Intelligence Application Developer",
       "CCC (Course on Computer Concepts)",
       "Certified System and Networking Specialist",
       "Certified Web Developer",
       "Cyber Security and Social Media Analyst",
       "Junior Data Analyst",
       "Certified Multimedia Developer",
       "Data Analysis with Python and SQL",
       "Foundation course in Machine Learning using Python",
       "Foundation course in Information Security",
       "Foundation course in Artificial Intelligence Applications"
   ]
       
       
   };
   
   // When the Discipline dropdown changes
   $('#discipline').change(function(){
       var selectedDiscipline = $(this).val();
       // If selected discipline exists in the map
       if (selectedDiscipline in specializationMap) {
           // Populate the Specialization dropdown with options from the map
           var options = specializationMap[selectedDiscipline];
           $('#specialization').empty(); // Clear existing options
           $.each(options, function(index, value) {
               $('#specialization').append($('<option>').text(value).attr('value', value));
           });
           // Show the Specialization dropdown
           $('#specialization').show();
                           $('#specializatio').show();
   
       } else {
           // Otherwise, hide the Specialization dropdown
           $('#specialization').hide();
           $('#specializatio').hide();
   
           // Also, reset the Specialization dropdown to its default value
           $('#specialization').val("");
       }
   });
   });
   
   
   $(document).ready(function() {
   $('#mobileno').on('input', function() {
   this.value = this.value.replace(/[^0-9]/g, ''); // Remove non-numeric characters
   });
   });
   
</script>