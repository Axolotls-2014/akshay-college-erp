  <div class="container-fluid">
        <div class="row justify-content-center">
          <div class="col-12 col-sm-12 col-md-12 col-lg-12 text-center p-4 mt-3 mb-2">
            <div class="card px-0 pt-4 pb-0 mt-3 mb-3" 
            <form id="msform" class="spaceb60 spacet40 onlineform" action="<?php echo current_url() ?>"  id="employeeform" name="employeeform" method="post" accept-charset="utf-8" enctype="multipart/form-data">
              <h2 id="heading"> Application Form for Admission </h2>
               <div class="progress-bar-container">
                  <ul id="progressbar" class="d-flex justify-content-between">
                    <li class="active" id="account"><strong class="d-none d-sm-inline">Personal Information</strong></li>
                    <li id="personal"><strong class="d-none d-sm-inline">Parent Details</strong></li>
                    <li id="payment"><strong class="d-none d-sm-inline">Address Details</strong></li>
                    <li id="educational"><strong class="d-none d-sm-inline">Educational Details</strong></li>
                    <li id="document"><strong class="d-none d-sm-inline">Document Details</strong></li>
                    <li id="manualpayment"><strong class="d-none d-sm-inline">Payment Details</strong></li>
                    <li id="confirm"><strong class="d-none d-sm-inline">Finish</strong></li>
                </ul>
            </div>
              <div class="progress">
                <div class="pbar pbar-striped pbar-animated" role="progressbar" aria-valuemin="0" aria-valuemax="100"> </div>
                <span class="progress-percent">0%</span>
              </div>
              <br>   
              <fieldset>
                <div class="form-card m-4">
                  <div class="row">
                    <div class="col-lg-10 col-sm-10 col-md-10">
                      <h2 class="fs-title"> Basic Details</h2>
                    </div>
                    <div class="col-lg-2 col-sm-10 col-md-2">
                      <h2 class="steps" > Step 1 - 7</h2>
                    </div>
                  </div>
            <form action="<?php echo base_url("Welcome/personal_details"); ?>" method="post" id="registrationForm">
            <?php
              $student = $this->session->userdata('student');
              $id = $student['id'];
              $this->db->select('*');
              $this->db->from('online_admissions');
              $this->db->where('id', $id);
              $query = $this->db->get();
              $applicants = $query->row();
              ?>
            <div class="row">
            <div class="col-md-3">
            <div class="form-group">
            <label>Discipline</label><small class="req"> *</small>
            <select id="discipline" name="discipline" class="form-control">
            <option value="">Select Discipline</option>
            <option value="Formal Courses" <?php echo ($applicants->discipline == 'Formal Courses') ? 'selected' : ''; ?>>Formal Courses</option>
            <option value="PG Diploma Courses"  <?php echo ($applicants->discipline == 'PG Diploma Courses') ? 'selected' : ''; ?>>PG Diploma Courses</option>
            <option value="Non-Formal Courses" disabled <?php echo ($applicants->discipline == 'Non-Formal Courses') ? 'selected' : ''; ?>>Non-Formal Courses</option>
            <option value="Courses Under FutureSkills PRIME Project" disabled <?php echo ($applicants->discipline == 'Courses Under FutureSkills PRIME Project') ? 'selected' : ''; ?>>Courses Under FutureSkills PRIME Project</option>
            <option value="NSQF Aligned Short-Term Courses (Electronics)" disabled <?php echo ($applicants->discipline == 'NSQF Aligned Short-Term Courses (Electronics)') ? 'selected' : ''; ?>>NSQF Aligned Short-Term Courses (Electronics)</option>
            <option value="NSQF Aligned Short-Term Courses (IT)" disabled <?php echo ($applicants->discipline == 'NSQF Aligned Short-Term Courses (IT)') ? 'selected' : ''; ?>>NSQF Aligned Short-Term Courses (IT)</option>
            </select>
            <span class="text-danger"><?php echo form_error('discipline'); ?></span>
            </div>
            </div>
            <div class="col-md-3">
            <div class="form-group">
            <label>Specialization</label><small class="req"> *</small>
            <select id="specialization" name="specialization" class="form-control">
            <option value="">Select Specialization</option>
            <option value="Diploma in Electronics Production & Maintenance" <?php echo ($applicants->specialization == 'Diploma in Electronics Production & Maintenance') ? 'selected' : ''; ?>>Diploma in Electronics Production & Maintenance</option>
            <option value="Diploma in Electronics Production & Maintenance (Lateral Entry)" <?php echo ($applicants->specialization == 'Diploma in Electronics Production & Maintenance (Lateral Entry)') ? 'selected' : ''; ?>>Diploma in Electronics Production & Maintenance (Lateral Entry)</option>
            <option value="B.Tech (Electronic Engineering)" <?php echo ($applicants->specialization == 'B.Tech (Electronic Engineering)') ? 'selected' : ''; ?>>B.Tech (Electronic Engineering)</option>
            <!--<option value="UG Programme (Lateral Entry)" <?php echo ($applicants->specialization == 'UG Programme (Lateral Entry)') ? 'selected' : ''; ?>>UG Programme (Lateral Entry)</option>-->
            <option value="B.Tech (Electronic Engineering)-Lateral Entry" <?php echo ($applicants->specialization == 'B.Tech (Electronic Engineering)-Lateral Entry') ? 'selected' : ''; ?>>B.Tech (Electronic Engineering)-Lateral Entry</option>
            <option value="M.Tech (Electronics Design and Technology)" <?php echo ($applicants->specialization == 'M.Tech (Electronics Design and Technology)') ? 'selected' : ''; ?>>M.Tech (Electronics Design and Technology)</option>
            <option value="M.Tech (Electronics Design and Technology)-Part Time" <?php echo ($applicants->specialization == 'M.Tech (Electronics Design and Technology)-Part Time') ? 'selected' : ''; ?>>M.Tech (Electronics Design and Technology)-Part Time</option>
            <option value="PhD (Electronics Engineering)" <?php echo ($applicants->specialization == 'PhD (Electronics Engineering)') ? 'selected' : ''; ?>>PhD (Electronics Engineering)</option>
            <option value="PG Diploma in VLSI and Embedded Systems" <?php echo ($applicants->specialization == 'PG Diploma in VLSI and Embedded Systems') ? 'selected' : ''; ?>>PG Diploma in VLSI and Embedded Systems</option>
            <option value="PG Diploma in System on Chip Design and Verification" <?php echo ($applicants->specialization == 'PG Diploma in System on Chip Design and Verification') ? 'selected' : ''; ?>>PG Diploma in System on Chip Design and Verification</option>
            <!--<option value="NIELIT O Level (IT)" <?php echo ($applicants->specialization == 'NIELIT O Level (IT)') ? 'selected' : ''; ?>>NIELIT O Level (IT)</option>-->
            <!--<option value="NIELIT A Level (IT)" <?php echo ($applicants->specialization == 'NIELIT A Level (IT)') ? 'selected' : ''; ?>>NIELIT A Level (IT)</option>-->
            <!--<option value="Advance Diploma in Computer Application, Accounting &Publishing" <?php echo ($applicants->specialization == 'Advance Diploma in Computer Application, Accounting &Publishing') ? 'selected' : ''; ?>>Advance Diploma in Computer Application, Accounting &Publishing</option>-->
            <!--<option value="Blockchain Technology" <?php echo ($applicants->specialization == 'Blockchain Technology') ? 'selected' : ''; ?>>Blockchain Technology</option>-->
            <!--<option value="BigData Analytics" <?php echo ($applicants->specialization == 'BigData Analytics') ? 'selected' : ''; ?>>BigData Analytics</option>-->
            <!--<option value="3D-Printing / Addaptive Manufacturing" <?php echo ($applicants->specialization == '3D-Printing / Addaptive Manufacturing') ? 'selected' : ''; ?>>3D-Printing / Addaptive Manufacturing</option>-->
            <!--<option value="Robotics Process Automation" <?php echo ($applicants->specialization == 'Robotics Process Automation') ? 'selected' : ''; ?>>Robotics Process Automation</option>-->
            <!--<option value="IoT" <?php echo ($applicants->specialization == 'IoT') ? 'selected' : ''; ?>>IoT</option>-->
            <!--<option value="Digital Marketing" <?php echo ($applicants->specialization == 'Digital Marketing') ? 'selected' : ''; ?>>Digital Marketing</option>-->
            <!--<option value="Social Media Analytics" <?php echo ($applicants->specialization == 'Social Media Analytics') ? 'selected' : ''; ?>>Social Media Analytics</option>-->
            <!--<option value="B.Tech (Electronic Engineering)" <?php echo ($applicants->specialization == 'B.Tech (Electronic Engineering)') ? 'selected' : ''; ?>>B.Tech (Electronic Engineering)</option>-->
            <!--<option value="Additive Manufacturing 3D Printing" <?php echo ($applicants->specialization == 'Additive Manufacturing 3D Printing') ? 'selected' : ''; ?>>Additive Manufacturing 3D Printing</option>-->
            <!--<option value="Arduino based Embedded System Design" <?php echo ($applicants->specialization == 'Arduino based Embedded System Design') ? 'selected' : ''; ?>>Arduino based Embedded System Design</option>-->
            <!--<option value="Automation Technology-Basic Level" <?php echo ($applicants->specialization == 'Automation Technology-Basic Level') ? 'selected' : ''; ?>>Automation Technology-Basic Level</option>-->
            <!--<option value="AI Development Associate" <?php echo ($applicants->specialization == 'AI Development Associate') ? 'selected' : ''; ?>>AI Development Associate</option>-->
            <!--<option value="Artificial Intelligence Application Developer" <?php echo ($applicants->specialization == 'Artificial Intelligence Application Developer') ? 'selected' : ''; ?>>Artificial Intelligence Application Developer</option>-->
            </select>
            <span class="text-danger"><?php echo form_error('specialization'); ?></span>
            </div>
            </div>
            </div> 
            <hr style="border-top: 2px dotted #000;">
            <div class="row">
            <!--<h4 class="pagetitleh2"><?php echo $this->lang->line('basic_details'); ?></h4>-->
            <div class="col-md-3">
            <div class="form-group">
            <label><?php echo $this->lang->line('title'); ?></label><small class="req"> *</small>
            <select id="title" name="title" class="form-control" required  value="<?php echo $applicants->firstname; ?>">
            <option value="">Select</option>
            <option value="miss" <?php echo ($applicants->title == 'miss') ? 'selected' : ''; ?>>Miss</option>
            <option value="mr" <?php echo ($applicants->title == 'mr') ? 'selected' : ''; ?>>Mr</option>
            <option value="mrs" <?php echo ($applicants->title == 'mrs') ? 'selected' : ''; ?>>Mrs</option>
            </select>
            <span class="text-danger"><?php echo form_error('title'); ?></span>
            </div>
            </div>
            <div class="col-md-3">
            <div class="form-group">
            <label><?php echo $this->lang->line('first_name'); ?></label><small class="req"> *</small>
            <input id="firstname" name="firstname" placeholder="" type="text" class="form-control"  
              value="<?php echo $applicants->firstname ? $applicants->firstname : set_value('firstname');?>"
              autocomplete="off" required />
            <span class="text-danger"><?php echo form_error('firstname'); ?></span>
            <span id="firstnameError" class="text-danger"></span>
            </div>
            </div>
            <div class="col-md-3">
            <div class="form-group">
            <label><?php echo $this->lang->line('middle_name'); ?></label>
            <input id="middlename" name="middlename" placeholder="" type="text" class="form-control"  
              value="<?php echo $applicants->middlename ? $applicants->middlename : set_value('middlename');?>"
              autocomplete="off"  />
            <span id="middlenameError" class="text-danger"></span>
            </div>
            </div>
            <div class="col-md-3">
            <div class="form-group">
            <label><?php echo $this->lang->line('last_name'); ?>*</label>
            <input id="lastname" name="lastname" placeholder="" type="text" class="form-control"  
              value="<?php echo $applicants->lastname ? $applicants->lastname : set_value('lastname');?>" 
              autocomplete="off"required  />
            <span class="text-danger"><?php echo form_error('lastname'); ?></span>
            <span id="lastnameError" class="text-danger"></span>
            </div>
            </div>
            <div class="col-md-3">
            <div class="form-group">
            <label>Mobile No.*</label>
            <input  type="text" class="form-control" maxlength="10" pattern="[0-9]{10}" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
              value="<?php echo $applicants->mobileno ? $applicants->mobileno : set_value('mobileno');?>" 
              id="mobileno" name="mobileno" autocomplete="off" required/>
            <span class="text-danger"><?php echo form_error('mobileno'); ?></span>
            <span id="mobileNoError" class="text-danger"></span>
            </div>
            </div>
            <div class="col-md-3">
            <div class="form-group">
            <label><?php echo $this->lang->line('email'); ?></label><small class="req"> *</small>
            <input  type="email" class="form-control"  
              value="<?php echo $applicants->email ? $applicants->email : set_value('email');?>" 
              id="email" name="email" autocomplete="off" required/>
            <span class="text-danger"><?php echo form_error('email'); ?></span>
            </div>
            </div>
            <div class="col-md-3">
            <div class="form-group">
            <label><?php echo $this->lang->line('gender'); ?></label><small class="req"> *</small>
            <select class="form-control" name="gender" required>
            <option value="">Select</option>
            <option value="Male"  <?php echo ($applicants->gender == 'Male') ? 'selected' : ''; ?>>Male</option>
            <option value="Female"  <?php echo ($applicants->gender == 'Female') ? 'selected' : ''; ?>>Female</option>
            <option value="Other"  <?php echo ($applicants->gender == 'Other') ? 'selected' : ''; ?>>Other</option>
            ?>
            </select>
            <span class="text-danger"><?php echo form_error('gender'); ?></span>
            </div>
            </div>
            <div class="col-md-3">
            <div class="form-group">
            <label>Date Of Birth</label><small class="req"> *</small>
            <input  type="date" class="form-control"  value="<?php echo $applicants->dob ? $applicants->dob : set_value('dob');?>" id="dob" name="dob" required />
            <span class="text-danger"><?php echo form_error('dob'); ?></span>
            </div>
            </div>
            
            <div class="col-md-3">
            <div class="form-group">
            <label>Nationality</label><small class="req"> *</small>
            <select class="form-control" name="nationality" required>
            <option value="Indian"  <?php echo ($applicants->nationality == 'Indian') ? 'selected' : ''; ?>>Indian</option>
            <option value="Other"  <?php echo ($applicants->nationality == 'Other') ? 'selected' : ''; ?>>Other</option>
            ?>
            </select>
            <span class="text-danger"><?php echo form_error('nationality'); ?></span>
            </div>
            </div>


            <div class="col-md-3">
            <div class="form-group">
            <label>Religion </label><small class="req"> *</small>
            <select id="title" name="religion" class="form-control" required>
            <option value="">Select</option>
            <option value="Hinduism"  <?php echo ($applicants->religion == 'Hinduism') ? 'selected' : ''; ?>>Hinduism</option>
            <option value="Christianity"  <?php echo ($applicants->religion == 'Christianity') ? 'selected' : ''; ?>>Christianity</option>
            <option value="Buddhism"  <?php echo ($applicants->religion == 'Buddhism') ? 'selected' : ''; ?>>Buddhism</option>
            <option value="Jainism"  <?php echo ($applicants->religion == 'Jainism') ? 'selected' : ''; ?>>Jainism</option>
            <option value="Other"  <?php echo ($applicants->religion == 'Other') ? 'selected' : ''; ?>>Other</option>
            </select>
            <span class="text-danger"><?php echo form_error('religion'); ?></span>
            </div>
            </div>
            <div class="col-md-3">
            <div class="form-group">
            <label>Aadhaar No.*</label>
            <input id="adhar_no" name="adhar_no" placeholder="" type="number" class="form-control"  maxlength="12" pattern="[0-9]{12}" title="Aadhaar number must be exactly 12 digits" value="<?php echo $applicants->adhar_no ? $applicants->adhar_no : set_value('adhar_no');?>" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" required autocomplete="off"/>
            <span class="text-danger"><?php echo form_error('adhar_no'); ?></span>
            </div>
            </div>
            <div class="col-md-3 col-xs-12">
            <div class="form-group">
            <label><?php echo $this->lang->line('blood_group'); ?></label>
            <select class="form-control" rows="3" placeholder="" name="blood_group"required>
            <option value=""><?php echo $this->lang->line('select') ?></option>
            <option value="A+"  <?php echo ($applicants->blood_group == 'A+') ? 'selected' : ''; ?>>A+</option>
            <option value="A-"  <?php echo ($applicants->blood_group == 'A-') ? 'selected' : ''; ?>>A-</option>
            <option value="B+"  <?php echo ($applicants->blood_group == 'B+') ? 'selected' : ''; ?>>B+</option>
            <option value="B-"  <?php echo ($applicants->blood_group == 'B-') ? 'selected' : ''; ?>>B-</option>
            <option value="O+"  <?php echo ($applicants->blood_group == 'O+') ? 'selected' : ''; ?>>O+</option>
            <option value="O-"  <?php echo ($applicants->blood_group == 'O-') ? 'selected' : ''; ?>>O-</option>
            <option value="AB+"  <?php echo ($applicants->blood_group == 'AB+') ? 'selected' : ''; ?>>AB+</option>
            <option value="AB-"  <?php echo ($applicants->blood_group == 'AB-') ? 'selected' : ''; ?>>AB-</option>
            </select>
            <span class="text-danger"><?php echo form_error('blood_group'); ?></span>
            </div>
            </div>
            <div class="col-md-3">
            <div class="form-group">
            <label>Caste Category*</label>
            <select id="category_id" name="category_id" class="form-control" required>
            <option value=""><?php echo $this->lang->line('select'); ?></option>
            <?php foreach ($categorylist as $category) {?>
            <option value="<?php echo $category['id'] ?>" <?php echo ($category['id'] == $applicants->category_id) ? 'selected="selected"' : ''; ?>>
            <?php echo $category['category'] ?>
            </option>
            <?php } ?>
            </select>
            </div>
            </div>
            <div class="col-md-3">
            <div class="form-group">
            <label>Marital Status</label><small class="req"> *</small>
            <select id="marital_status" name="marital_status" class="form-control" required>
            <option value=""><?php echo $this->lang->line('select'); ?></option>
            <option value="Single"  <?php echo ($applicants->marital_status == 'Single') ? 'selected' : ''; ?>>Single</option>
            <option value="Married"  <?php echo ($applicants->marital_status == 'Married') ? 'selected' : ''; ?>>Married</option>
            <option value="Seprated"   <?php echo ($applicants->marital_status == 'Seprated') ? 'selected' : ''; ?>>Seprated</option>
            <option value="Divocered"  <?php echo ($applicants->marital_status == 'Divocered') ? 'selected' : ''; ?>>Divocered</option>
            <option value="Widow"  <?php echo ($applicants->marital_status == 'Widow') ? 'selected' : ''; ?>>Widow</option>
            </select>
            <span class="text-danger"><?php echo form_error('marital_status'); ?></span>
            </div>
            </div>
            <div class="col-md-3">
            <div class="form-group">
            <label>Physically Disabled*</label>
            <select  id="disabled" name="disabled" class="form-control"  required>
            <option value="">Select</option>
            <option value="Yes" <?php echo ($applicants->disabled == 'Yes') ? 'selected' : ''; ?>>Yes</option>
            <option value="No" <?php echo ($applicants->disabled == 'No') ? 'selected' : ''; ?>>No</option>
            </select>
            </div>
            </div>
            </div><!--./row-->
            </div>
            <button type="submit " class="btn btn-primary ml-2 action-buttonS" >Save and Next</button>
            </form>
            </fieldset>  
            <fieldset></fieldset>
            <fieldset></fieldset>
            <fieldset></fieldset>
            <fieldset></fieldset>
  		  <fieldset></fieldset>
            <fieldset></fieldset>
            </form>  
          </div>
        </div>
      </div>
      </div>

      
      <script>  
        $(document).ready(function() {  
            var current_fs, next_fs, pre_fs;   
            var opacity;  
            var current = 1;  
            var steps = $("fieldset").length;  
            setProgressBar(current);  
        
        $(".next").click(function() {
            current_fs = $(this).parent();
            next_fs = $(this).parent().next();
        
            // Check if all required fields in current step are filled
            if (!validateStep(current_fs)) {
                return false; // Prevent form from proceeding
            }
        
            $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");
            next_fs.show();
            current_fs.animate({opacity: 0}, {
                step: function(now) {
                    opacity = 1 - now;
                    current_fs.css({
                        'display': 'none',
                        'position': 'relative'
                    });
                    next_fs.css({'opacity': opacity});
                },
                duration: 500
            });
            setProgressBar(++current);
        });
        
        function validateStep(step) {
            var isValid = true;
            step.find('input, select').each(function() {
                if ($(this).prop('required') && $(this).val().trim() === '') {
                    isValid = false;
                    $(this).addClass('is-invalid'); // Add a visual indicator for the user
                    $(this).next('.text-danger').text('This field is required.'); // Display error message
                } else {
                    $(this).removeClass('is-invalid');
                    $(this).next('.text-danger').text('');
                }
            });
            return isValid;
        }
        
        
            $(".pre").click(function() {  
                current_fs = $(this).parent();  
                pre_fs = $(this).parent().prev();  
                $("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("active");  
                pre_fs.show();  
                current_fs.animate({opacity: 0}, {  
                    step: function(now) {  
                        opacity = 1 - now;  
                        current_fs.css({  
                            'display': 'none',  
                            'position': 'relative'  
                        });  
                        pre_fs.css({'opacity': opacity});  
                    },  
                    duration: 500  
                });  
                setProgressBar(--current);  
            });  
        
        
        function setProgressBar(curStep) {
            var percent = parseFloat(100 / steps) * curStep;
            var roundedPercent = Math.round(percent);
            $(".pbar").css("width", roundedPercent + "%");
            $(".progress-percent").text(roundedPercent + "%"); // Update progress bar text
        }
        
            $(".submit").click(function() {  
                return false;  
            })  
        });  
      </script>
      <script type="text/javascript">
        var date_format = '<?php echo $result     = strtr($this->customlib->getSchoolDateFormat(), ['d' => 'dd', 'm' => 'mm', 'Y' => 'yyyy']) ?>';
        var datetime_format = '<?php echo $result = strtr($this->customlib->getSchoolDateFormat(), ['d' => 'DD', 'm' => 'MM', 'M' => 'MMM', 'Y' => 'YYYY']) ?>';
        
            $(document).ready(function () {
                var class_id = $('#class_id').val();
                var section_id = '<?php echo set_value('section_id', 0) ?>';
        
                getSectionByClass(class_id, section_id);
        
                $(document).on('change', '#class_id', function (e) {
                    $('#section_id').html("");
                    var class_id = $(this).val();
                    getSectionByClass(class_id, 0);
                });
        
             
                       function getSectionByClass(class_id, section_id) {
                    if (class_id !== "") {
                        $('#section_id').html("");
        
                        var div_data = '';
                        var url = "";
        
                        $.ajax({
                            type: "POST",
                            url:"<?php echo base_url('welcome/getSections'); ?>",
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
            
            function auto_fill_guardian_address() {
                if ($("#autofill_current_address").is(':checked'))
                {
                    $('#current_address').val($('#guardian_address').val());
                }
            }
        
            function auto_fill_address() {
                if ($("#autofill_address").is(':checked'))
                {
                    $('#permanent_address').val($('#current_address').val());
                }
            }
        
      </script>
      <script type="text/javascript">
        $(document).ready(function(){
        $(document).on('submit','#checkstatusform',function(e){
           e.preventDefault(); // avoid to execute the actual submit of the form.
            var form = $(this);
            var url = form.attr('action');
            var form_data = form.serializeArray();
        
            $.ajax({
                   url: url,
                   type: "POST",
                   dataType:'JSON',
                   data: form_data, // serializes the form's elements.
                      beforeSend: function () {
        
                       },
                      success: function(response) { // your success handler
                        if(response.status==0){
        
                            $.each(response.error, function(key, value) {
        
                            $('#error_status_' + key).html(value);
                            });
                        }else if(response.status==2){
        
                            $('#error_status_dob').html("");
                            $('#error_status_refno').html("");
                            $('#invaliderror').html(response.error);
                        } else{
                            var refno =response.refno ;
                            window.location.href="<?php echo base_url() . 'welcome/online_admission_review/' ?>"+refno ;
                        }
                      },
                     error: function() { // your error handler
        
                     },
                     complete: function() {
        
                     }
                 });
        });
        });
      </script>
      <script>
        function openStatusFormmodal(){
          $('#error_status_dob' ).html("");
          $('#error_status_refno' ).html("");
          $('#invaliderror').html("");
          $('#student_dob').val("");
          $('#student_dob').html("");
          $('#refno' ).val("");
          $(':input').val('');
        }
        
        function auto_fill_guardian_address() {
            if ($("#autofill_current_address").is(':checked'))
            {
                $('#current_address').val($('#guardian_address').val());
            }
        }
        
        function auto_fill_address() {
            if ($("#autofill_address").is(':checked'))
            {
                $('#permanent_address').val($('#current_address').val());
            }
        }
      </script>
      <script>
        $(function(){
            $('#checkOnlineAdmissionStatus').modal({
                 backdrop: 'static',
                 keyboard: false,
                 show: false
            });
        });
        
        function validateStep1() {
            var mobileNo = document.getElementById('mobileno').value;
            var mobileNoError = document.getElementById('mobileNoError');
        
            if (mobileNo === '') {
                mobileNoError.textContent = 'Mobile No. is required';
                return false; // Prevent form submission
            }
        
            // Add similar checks for other required fields...
        
            return true; // Proceed to the next step
        }
        
        
        $(document).ready(function(){
            // Initially hide the fields if "No" is selected
            if($('input[name="is_peradd_same"]:checked').val() == "No"){
                $('#guardianFields').hide();
            }
        
            // Handle radio button change event
            $('input[name="is_peradd_same"]').change(function(){
                if($(this).val() == "Yes"){
                    $('#guardianFields').hide(); // Show the fields if "Yes" is selected
                } else {
                    $('#guardianFields').show(); // Hide the fields if "No" is selected
                }
            });
                $('input[name="is_peradd_same"]:checked').trigger('change');
        
        });
        
        $(document).ready(function(){
            // Hide the Specialization dropdown on page load
            $('#specialization').show();
        
            // Define a map of disciplines to their respective specializations
            var specializationMap = {
                "Formal Courses": ["Diploma in Electronics Production & Maintenance","Diploma in Electronics Production & Maintenance (Lateral Entry)","B.Tech (Electronic Engineering)","B.Tech (Electronic Engineering)-Lateral Entry","M.Tech (Electronics Design and Technology)","M.Tech (Electronics Design and Technology)-Part Time","PhD (Electronics Engineering)"],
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
                console.log('Selected Discipline:', selectedDiscipline);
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
                } else {
                    // Otherwise, hide the Specialization dropdown
                    $('#specialization').hide();
                    // Also, reset the Specialization dropdown to its default value
                    $('#specialization').val("");
                }
            });
        });
        
        $(document).ready(function() {
            $('#mobileno, #adhar_no,#father_phone,#mother_phone,#father_annual_income,#mother_annual_income,#pincode,#per_pincode,#tenth_year_passing,#twelev_year_passing,#tenth_obtained_marks,#physics,#chemistry,#maths').on('input', function() {
                this.value = this.value.replace(/[^0-9]/g, ''); // Remove non-numeric characters
            });
        });
      
   
   $(document).ready(function() {
      $('#firstname, #lastname, #middlename,#father_name,#mother_name,#country,#state,#District,#city,#per_country,#per_state,#per_District,#per_city').on('input', function() {
          this.value = this.value.replace(/[0-9]/g, ''); // Remove numeric characters
      });
  });
   
</script>
  <script>
      document.addEventListener("DOMContentLoaded", function() {
          document.getElementById("email").addEventListener("blur", function() {
              var emailInput = this.value.trim();
              var emailError = document.getElementById("email-error");
              
              // Regular expression to check if email is valid
              var emailRegex = /^[a-zA-Z]+[a-zA-Z0-9._%+-]*@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
              
              if (emailInput === "") {
                  emailError.textContent = "Email is required.";
              } else if (!emailRegex.test(emailInput)) {
                  emailError.textContent = "Email is invalid.";
              } else {
                  emailError.textContent = ""; // Clear error message if validation passes
              }
          });
      });
  </script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <!-- Select2 -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script>
    <script>
    <script>
    $(document).ready(function() {
        $('#nationality').select2();
    });
</script>
