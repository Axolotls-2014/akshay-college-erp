<div class="container-fluid">
      <div class="row justify-content-center">
        <div class="col-12 col-sm-12 col-md-12 col-lg-12 text-center p-4 mt-3 mb-2">
          <div class="card px-0 pt-4 pb-0 mt-3 mb-3" 
          <form id="msform" class="spaceb60 spacet40 onlineform" action="<?php echo current_url() ?>"  id="employeeform" name="employeeform" method="post" accept-charset="utf-8" enctype="multipart/form-data">
            <h2 id="heading"> Application Form for Admission </h2>
            <div class="progress-bar-container">
            <ul id="progressbar" class="d-flex justify-content-between">
                    <li id="account"><strong class="d-none d-sm-inline">Personal Information</strong></li>
                    <li class="active" id="personal"><strong class="d-none d-sm-inline">Parent Details</strong></li>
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
                <?php
            $student = $this->session->userdata('student');
            $id = $student['id'];
            $this->db->select('*');
            $this->db->from('online_admissions');
            $this->db->where('id', $id);
            $query = $this->db->get();
            $applicants = $query->row();
            ?>
           <fieldset></fieldset>
          <fieldset>
            <div class="form-card m-4">
              <div class="row">
                    <div class="col-lg-10 col-sm-10 col-md-10">
                  <h2 class="fs-title"> Parent Details </h2>
                </div>
                <div class="col-lg-2 col-sm-10 col-md-2">
                  <h2 class="steps"> Step 2 - 7 </h2>
                </div>
              </div>
              <form action="<?php echo base_url("Welcome/parent_detail"); ?>" method="post">
                <div class="row">
                  <!--<h4 class="pagetitleh2"><?php echo $this->lang->line('parent_detail'); ?></h4>-->
                  <!--<div class="col-md-3">-->
                  <!--  <div class="form-group">-->
                  <!--    <label for="father_salutation">Father's Salutation<small class="req"> *</small></label>-->
                  <!--    <select id="father_salutation" name="father_salutation" class="form-control" required>-->
                  <!--      <option value="Mr" <?php echo ($applicants->marital_status == 'Mr') ? 'selected' : ''; ?>>Mr</option>-->
                  <!--      <option value="Dr" <?php echo ($applicants->marital_status == 'Dr') ? 'selected' : ''; ?>>Dr</option>-->
                  <!--      <option value="Late" <?php echo ($applicants->marital_status == 'Late') ? 'selected' : ''; ?>>Late</option>-->
                  <!--    </select>-->
                  <!--    <span class="text-danger"><?php echo form_error('father_salutation'); ?></span>-->
                  <!--  </div>-->
                  <!--</div>-->
                  <div class="col-md-3">
                    <div class="form-group">
                      <label>Guardian Name *</label>
                      <input id="father_name" name="father_name" placeholder="" value="<?php echo $applicants->father_name ? $applicants->father_name : set_value('father_name');?>" type="text" class="form-control" autocomplete="off"  required />
                      <span class="text-danger"><?php echo form_error('father_name'); ?></span>
                    </div>
                  </div>
                  
             <div class="col-md-3">
              <div class="form-group">
                <label>Guardian Email</label><small class="req"> </small>
                <input  type="email" class="form-control"  value="<?php echo $applicants->fathers_email ? $applicants->fathers_email : set_value('fathers_email');?>" id="fathers_email" name="fathers_email" autocomplete="off"/>
                <span class="text-danger"><?php echo form_error('fathers_email'); ?></span>
              </div>
            </div>
            
            <div class="col-md-3">
              <div class="form-group">
                <label>Guardian Phone *</label>
                <input id="father_phone" name="father_phone" placeholder="" type="text" class="form-control" autocomplete="off" maxlength="10" pattern="[0-9]{10}" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" value="<?php echo $applicants->father_phone ? $applicants->father_phone : set_value('father_phone');?>" required />
                <span class="text-danger"><?php echo form_error('father_phone'); ?></span>
              </div>
            </div>

            <!--     <div class="col-md-3">-->
            <!--  <div class="form-group">-->
            <!--    <label><?php echo $this->lang->line('father_occupation'); ?>*</label>-->
            <!--    <select id="father_occupation" name="father_occupation" class="form-control" required onchange="toggleFatherFields()">-->
            <!--      <option value="Business" <?php echo ($applicants->father_occupation == 'Business') ? 'selected' : ''; ?>>Business</option>-->
            <!--      <option value="Defence" <?php echo ($applicants->father_occupation == 'Defence') ? 'selected' : ''; ?>>Defence</option>-->
            <!--      <option value="Farmer" <?php echo ($applicants->father_occupation == 'Farmer') ? 'selected' : ''; ?>>Farmer</option>-->
            <!--      <option value="Government Sector" <?php echo ($applicants->father_occupation == 'Government Sector') ? 'selected' : ''; ?>>Government Sector</option>-->
            <!--      <option value="Homemaker" <?php echo ($applicants->father_occupation == 'Homemaker') ? 'selected' : ''; ?>>Homemaker</option>-->
            <!--      <option value="Private Sector" <?php echo ($applicants->father_occupation == 'Private Sector') ? 'selected' : ''; ?>>Private Sector</option>-->
            <!--      <option value="Retired" <?php echo ($applicants->father_occupation == 'Retired') ? 'selected' : ''; ?>>Retired</option>-->
            <!--    </select>-->
            <!--    <span class="text-danger"><?php echo form_error('father_occupation'); ?></span>-->
            <!--  </div>-->
            <!--</div>-->

<!--<div class="col-md-3">-->
<!--  <div class="form-group" id="father_designation_group">-->
<!--    <label>Father Designation</label>-->
<!--    <input id="father_designation" name="father_designation" placeholder="" type="text" class="form-control" value="<?php echo $applicants->father_designation ? $applicants->father_designation : set_value('father_designation');?>" autocomplete="off" />-->
<!--    <span class="text-danger"><?php echo form_error('father_designation'); ?></span>-->
<!--  </div>-->
<!--</div>-->

<!--<div class="col-md-3">-->
<!--  <div class="form-group" id="father_company_name_group">-->
<!--    <label>Father's Company Name</label>-->
<!--    <input id="father_company_name" name="father_company_name" placeholder="" type="text" class="form-control" value="<?php echo $applicants->father_company_name ? $applicants->father_company_name : set_value('father_company_name');?>" autocomplete="off" />-->
<!--    <span class="text-danger"><?php echo form_error('father_company_name'); ?></span>-->
<!--  </div>-->
<!--</div>-->

<div class="col-md-3">
  <div class="form-group" id="father_annual_income_group">
    <label>Guardian Annual Income *</label>
    <input id="father_annual_income" name="father_annual_income" placeholder="" type="text" class="form-control" value="<?php echo $applicants->father_annual_income ? $applicants->father_annual_income : set_value('father_annual_income');?>" required autocomplete="off" />
    <span class="text-danger"><?php echo form_error('father_annual_income'); ?></span>
  </div>
</div>
<!--                  <hr class="mt-4 mb-4">-->
<!--                  <div class="col-md-3">-->
<!--                    <div class="form-group">-->
<!--                      <label for="mother_salutation">Mother's Salutation<small class="req"> *</small></label>-->
<!--                      <select id="mother_salutation" name="mother_salutation" class="form-control" required>-->
<!--                        <option value="Mr" <?php echo ($applicants->marital_status == 'Mrs') ? 'selected' : ''; ?>>Mrs</option>-->
<!--                        <option value="Dr" <?php echo ($applicants->marital_status == 'Dr') ? 'selected' : ''; ?>>Dr</option>-->
<!--                        <option value="Late" <?php echo ($applicants->marital_status == 'Late') ? 'selected' : ''; ?>>Late</option>-->
<!--                      </select>-->
<!--                      <span class="text-danger"><?php echo form_error('mother_salutation'); ?></span>-->
<!--                    </div>-->
<!--                  </div>-->
<!--                  <div class="col-md-3">-->
<!--                    <div class="form-group">-->
<!--                      <label><?php echo $this->lang->line('mother_name'); ?>*</label>-->
<!--                      <input id="mother_name" name="mother_name" placeholder="" type="text" class="form-control"   value="<?php echo $applicants->mother_name ? $applicants->mother_name : set_value('mother_name');?>" autocomplete="off"/>-->
<!--                      <span class="text-danger"><?php echo form_error('mother_name'); ?></span>-->
<!--                    </div>-->
<!--                  </div>-->
                  <!--<div class="col-md-3">-->
                  <!--  <div class="form-group">-->
                  <!--    <label>Mother's Email</label><small class="req"> </small>-->
                  <!--    <input  type="email" class="form-control"  value="<?php echo $applicants->mothers_email ? $applicants->mothers_email : set_value('mothers_email');?>" id="mothers_email" name="mothers_email" autocomplete="off"/>-->
                  <!--    <span class="text-danger"><?php echo form_error('mothers_email'); ?></span>-->
                  <!--  </div>-->
                  <!--</div>-->
<!--                  <div class="col-md-3">-->
<!--                    <div class="form-group">-->
<!--                      <label><?php echo $this->lang->line('mother_phone'); ?></label>-->
<!--                      <input id="mother_phone" name="mother_phone" placeholder="" type="text" class="form-control"  maxlength="10" pattern="[0-9]{10}" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" value="<?php echo $applicants->mother_phone ? $applicants->mother_phone : set_value('mother_phone');?>" autocomplete="off"/>-->
<!--                      <span class="text-danger"><?php echo form_error('mother_phone'); ?></span>-->
<!--                    </div>-->
<!--                  </div>-->
<!--   <div class="col-md-3">-->
<!--  <div class="form-group">-->
<!--    <label><?php echo $this->lang->line('mother_occupation'); ?></label>-->
<!--    <select id="mother_occupation" name="mother_occupation" class="form-control" required onchange="toggleMotherFields()">-->
<!--      <option value="Business" <?php echo ($applicants->mother_occupation == 'Business') ? 'selected' : ''; ?>>Business</option>-->
<!--      <option value="Defence" <?php echo ($applicants->mother_occupation == 'Defence') ? 'selected' : ''; ?>>Defence</option>-->
      <!--<option value="Farmer" <?php echo ($applicants->mother_occupation == 'Farmer') ? 'selected' : ''; ?>>Farmer</option>-->
<!--      <option value="Government Sector" <?php echo ($applicants->mother_occupation == 'Government Sector') ? 'selected' : ''; ?>>Government Sector</option>-->
<!--      <option value="Homemaker" <?php echo ($applicants->mother_occupation == 'Homemaker') ? 'selected' : ''; ?>>Homemaker</option>-->
<!--      <option value="Private Sector" <?php echo ($applicants->mother_occupation == 'Private Sector') ? 'selected' : ''; ?>>Private Sector</option>-->
<!--      <option value="Retired" <?php echo ($applicants->mother_occupation == 'Retired') ? 'selected' : ''; ?>>Retired</option>-->
<!--    </select>-->
<!--    <span class="text-danger"><?php echo form_error('mother_occupation'); ?></span>-->
<!--  </div>-->
<!--</div>-->

<!--<div class="col-md-3">-->
<!--  <div class="form-group" id="mother_designation_group">-->
<!--    <label>Mother's Designation</label>-->
<!--    <input id="mother_designation" name="mother_designation" placeholder="" type="text" class="form-control" value="<?php echo $applicants->mother_designation ? $applicants->mother_designation : set_value('mother_designation');?>" autocomplete="off" />-->
<!--    <span class="text-danger"><?php echo form_error('mother_designation'); ?></span>-->
<!--  </div>-->
<!--</div>-->

<!--<div class="col-md-3">-->
<!--  <div class="form-group" id="mother_company_name_group">-->
<!--    <label>Mother's Company Name</label>-->
<!--    <input id="mother_company_name" name="mother_company_name" placeholder="" type="text" class="form-control" value="<?php echo $applicants->mother_company_name ? $applicants->mother_company_name : set_value('mother_company_name');?>" autocomplete="off" />-->
<!--    <span class="text-danger"><?php echo form_error('mother_company_name'); ?></span>-->
<!--  </div>-->
<!--</div>-->

<!--<div class="col-md-3">-->
<!--  <div class="form-group">-->
<!--    <label>Mother's Annual Income</label>-->
<!--    <input id="mother_annual_income" name="mother_annual_income" placeholder="" type="text" class="form-control" value="<?php echo $applicants->mother_annual_income ? $applicants->mother_annual_income : set_value('mother_annual_income');?>" autocomplete="off" />-->
<!--    <span class="text-danger"><?php echo form_error('mother_annual_income'); ?></span>-->
<!--  </div>-->
<!--</div>-->
                  
                </div>
            </div>
            <input type="submit" class="btn btn-primary  action-buttonS" value="Save and Next" />
<input type="button" name="pre" class="pre action-button-pre" value="Previous" onclick="redirectToForm()" />
            <!--<button type="submit" class="btn btn-primary  action-buttonS">Save and exit</button>-->
            </form>
          </fieldset>
          
          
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
        var current = 2; // Set current to 2 to start from the second fieldset
        var steps = $("fieldset").length;

        // Hide the first fieldset and show the second fieldset
        $("fieldset").hide();
        $("fieldset:nth-of-type(2)").show(); // Show the second fieldset
        setProgressBar(current); // Set the progress bar to step 2

        $(".next").click(function() {
            current_fs = $(this).parent();
            next_fs = $(this).parent().next();

            // Check if all required fields in current step are filled
            if (!validateStep(current_fs)) {
                return false; // Prevent form from proceeding
            }

            $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");
            next_fs.show();
            current_fs.animate({ opacity: 0 }, {
                step: function(now) {
                    opacity = 1 - now;
                    current_fs.css({
                        'display': 'none',
                        'position': 'relative'
                    });
                    next_fs.css({ 'opacity': opacity });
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
            redirectToForm();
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

    function redirectToForm() {
        window.location.href = "<?php echo base_url('Welcome/application_form'); ?>";
    }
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
      
              // $('.date2').datepicker({
              //     autoclose: true,
              //      format: date_format,
              //     todayHighlight: true
              // });
      
              // $('.date').datepicker({
              //     autoclose: true,
              //      format: date_format,
              //     todayHighlight: true
              // });
      
              // $('.datetime').datetimepicker({
              //  format: datetime_format + ' hh:mm a',
              //   locale:'en'
              // });
      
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
      

      $(document).ready(function() {
          $('#father_phone,#mother_phone,#father_annual_income,#mother_annual_income').on('input', function() {
              this.value = this.value.replace(/[^0-9]/g, ''); // Remove non-numeric characters
          });
      });
    
    

        
      
//  $(document).ready(function() {
//     $('#father_name,#mother_name,#country,#state,#District,#city,#per_country,#per_state,#per_District,#per_city').on('input', function() {
//         this.value = this.value.replace(/[0-9]/g, ''); // Remove numeric characters
//     });
// });

 $(document).ready(function() {
    $('#father_name').on('input', function() {
        this.value = this.value.replace(/[0-9]/g, ''); // Remove numeric characters
    });
});

      
    </script>



<script>
//   function toggleFatherFields() {
//     const occupation = document.getElementById('father_occupation').value;
//     const designationGroup = document.getElementById('father_designation_group');
//     const companyNameGroup = document.getElementById('father_company_name_group');
//     const father_annual_income_group = document.getElementById('father_annual_income_group');

//     if (occupation === 'Farmer' || occupation === 'Homemaker') {
//     designationGroup.style.display = 'none';
//       companyNameGroup.style.display = 'none';
//       document.getElementById('father_designation').removeAttribute('required');
//       document.getElementById('father_company_name').removeAttribute('required');
//     } else {
//       designationGroup.style.display = 'block';
//       companyNameGroup.style.display = 'block';
//       document.getElementById('father_designation').setAttribute('required', 'required');
//       document.getElementById('father_company_name').setAttribute('required', 'required');
//       document.getElementById('father_annual_income_group').setAttribute('required');

//     }
//   }

//   document.addEventListener('DOMContentLoaded', function() {
//     toggleFatherFields(); // Initial call on page load
//   });
// </script>
 <script>
//   function toggleMotherFields() {
//     const occupation = document.getElementById('mother_occupation').value;
//     const designationGroup = document.getElementById('mother_designation_group');
//     const companyNameGroup = document.getElementById('mother_company_name_group');
//     const mother_annual_income = document.getElementById('mother_annual_income');

//     if (occupation === 'Homemaker') {
//       designationGroup.style.display = 'none';
//       companyNameGroup.style.display = 'none';
//       document.getElementById('mother_designation').removeAttribute('required');
//       document.getElementById('mother_company_name').removeAttribute('required');
      
//     } else {
//       designationGroup.style.display = 'block';
//       companyNameGroup.style.display = 'block';
//       document.getElementById('mother_designation').setAttribute('required', 'required');
//       document.getElementById('mother_company_name').setAttribute('required', 'required');
//      document.getElementById('mother_annual_income').setAttribute('required', 'required');

//     }
//   }

//   document.addEventListener('DOMContentLoaded', function() {
//     toggleMotherFields(); // Initial call on page load
//   });
</script>