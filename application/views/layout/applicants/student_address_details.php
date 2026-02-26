  <div class="container-fluid">
        <div class="row justify-content-center">
          <div class="col-12 col-sm-12 col-md-12 col-lg-12 text-center p-4 mt-3 mb-2">
            <div class="card px-0 pt-4 pb-0 mt-3 mb-3" 
            <form id="msform" class="spaceb60 spacet40 onlineform" action="<?php echo current_url() ?>"  id="employeeform" name="employeeform" method="post" accept-charset="utf-8" enctype="multipart/form-data">
              <h2 id="heading"> Application Form for Admission </h2>
              <div class="progress-bar-container">
               <ul id="progressbar" class="d-flex justify-content-between">
                      <li id="account"><strong class="d-none d-sm-inline">Personal Information</strong></li>
                      <li id="personal"><strong class="d-none d-sm-inline">Parent Details</strong></li>
                      <li class="active" id="payment"><strong class="d-none d-sm-inline">Address Details</strong></li>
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
            <fieldset></fieldset>
            <fieldset>
              <div class="form-card">
                <div class="row">
                      <div class="col-lg-10 col-sm-10 col-md-10">
                    <h2 class="fs-title">Student Address Details</h2>
                  </div>
                      <div class="col-lg-2 col-sm-10 col-md-2">
                    <h2 class="steps"> Step 3 - 7 </h2>
                  </div>
                </div>
                
                
                <form action="<?php echo base_url("Welcome/student_address_details"); ?>" method="post">
                  <div class="row p-4">
                    <!--<div class="col-md-3">-->
                    <!--  <div class="form-group">-->
                    <!--    <label>Country*</label>-->
                    <!--    <input id="country" name="country" placeholder="" type="text" class="form-control"  value="<?php echo $applicants->country ? $applicants->country : set_value('country');?>" required autocomplete="off"/>-->
                    <!--    <span class="text-danger"><?php echo form_error('country'); ?></span>-->
                    <!--  </div>-->
                    <!--</div>-->
                    <div class="col-md-3">
                      <div class="form-group">
                        <label>State*</label>
                        <input id="state" name="state" placeholder="" type="text" class="form-control"   value="<?php echo $applicants->state ? $applicants->state : set_value('state');?>" required autocomplete="off"/>
                        <span class="text-danger"><?php echo form_error('state'); ?></span>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                        <label>District*</label><small class="req"></small>
                        <input  type="text" class="form-control"  value="<?php echo $applicants->District ? $applicants->District : set_value('District');?>" id="District" name="District" required autocomplete="off"/>
                        <span class="text-danger"><?php echo form_error('District'); ?></span>
                      </div>
                    </div>
                    <!--<div class="col-md-3">-->
                    <!--  <div class="form-group">-->
                    <!--    <label>City*</label>-->
                    <!--    <input id="city" name="city" placeholder="" type="text" class="form-control"  value="<?php echo $applicants->city ? $applicants->city : set_value('city');?>" required autocomplete="off"/>-->
                    <!--    <span class="text-danger"><?php echo form_error('city'); ?></span>-->
                    <!--  </div>-->
                    <!--</div>-->
                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Address Line 1 *</label>
                        <input id="address_line_1" name="address_line_1" placeholder="" type="text" class="form-control"  value="<?php echo $applicants->address_line_1 ? $applicants->address_line_1 : set_value('address_line_1');?>" required autocomplete="off"/>
                        <span class="text-danger"><?php echo form_error('address_line_1'); ?></span>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Address Line 2 </label>
                        <input id="address_line_2" name="address_line_2" placeholder="" type="text" class="form-control" value="<?php echo $applicants->address_line_2 ? $applicants->address_line_2 : set_value('address_line_2');?>"  autocomplete="off"/>
                        <span class="text-danger"><?php echo form_error('address_line_2'); ?></span>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Pincode *</label>
                        <input id="pincode" name="pincode" placeholder="" type="text" class="form-control" value="<?php echo $applicants->pincode ? $applicants->pincode : set_value('pincode');?>" required autocomplete="off"/>
                        <span class="text-danger"><?php echo form_error('pincode'); ?></span>
                      </div>
                    </div>
                    <div class="form-group col-md-12 m-2">
                      <label>Is Permanent Address Same As Address For Correspondence?*</label>
                      <br>
                      <label class="radio-inline">
                      <input type="radio" name="is_peradd_same" <?php echo ($applicants->is_peradd_same == "Yes") ? "checked" : ""; ?> value="Yes"> Yes
                      </label>
                      <label class="radio-inline">
                      <input type="radio" name="is_peradd_same" <?php echo ($applicants->is_peradd_same == "No") ? "checked" : ""; ?> value="No"> No
                      </label>
                      <span class="text-danger"><?php echo form_error('is_peradd_same'); ?></span>
                    </div>
                    <div class="row" id="guardianFields" style="display: none;">
                      <!--<div class="col-md-3">-->
                      <!--  <div class="form-group">-->
                      <!--    <label>Country</label>-->
                      <!--    <input id="per_country" name="per_country" placeholder="" type="text" class="form-control"  value="<?php echo $applicants->per_country ? $applicants->per_country : set_value('per_country');?>"  autocomplete="off"/>-->
                      <!--    <span class="text-danger"><?php echo form_error('per_country'); ?></span>-->
                      <!--  </div>-->
                      <!--</div>-->
                      <div class="col-md-3">
                        <div class="form-group">
                          <label>State*</label>
                          <input id="per_state" name="per_state" placeholder="" type="text" class="form-control"   value="<?php echo $applicants->per_state ? $applicants->state : set_value('per_state');?>"  autocomplete="off"/>
                          <span class="text-danger"><?php echo form_error('"per_state'); ?></span>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="form-group">
                          <label>District</label><small class="req"> *</small>
                          <input  type="text" class="form-control"  value="<?php echo $applicants->per_District ? $applicants->per_District : set_value('per_District');?>" id="per_District" name="per_District"  autocomplete="off"/>
                          <span class="text-danger"><?php echo form_error('per_District'); ?></span>
                        </div>
                      </div>
                      <!--<div class="col-md-3">-->
                      <!--  <div class="form-group">-->
                      <!--    <label>City</label>-->
                      <!--    <input id="per_city" name="per_city" placeholder="" type="text" class="form-control"  value="<?php echo $applicants->per_city ? $applicants->per_city : set_value('per_city');?>" autocomplete="off"/>-->
                      <!--    <span class="text-danger"><?php echo form_error('per_city'); ?></span>-->
                      <!--  </div>-->
                      <!--</div>-->
                      <div class="col-md-3">
                        <div class="form-group">
                          <label>Address Line 1*</label>
                          <input id="per_address_line_1" name="per_address_line_1" placeholder="" type="text" class="form-control"  value="<?php echo $applicants->per_address_line_1 ? $applicants->per_address_line_1 : set_value('per_address_line_1');?>"   autocomplete="off"/>
                          <span class="text-danger"><?php echo form_error('per_address_line_1'); ?></span>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="form-group">
                          <label>Address Line 2 </label>
                          <input id="per_address_line_2" name="per_address_line_2" placeholder="" type="text" class="form-control" value="<?php echo $applicants->per_address_line_2 ? $applicants->per_address_line_2 : set_value('per_address_line_2');?>"  autocomplete="off"/>
                          <span class="text-danger"><?php echo form_error('per_address_line_2'); ?></span>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="form-group">
                          <label>Pincode*</label>
                          <input id="per_pincode" name="per_pincode" placeholder="" type="text" class="form-control" value="<?php echo $applicants->per_pincode ? $applicants->per_pincode : set_value('per_pincode');?>"  autocomplete="off"/>
                          <span class="text-danger"><?php echo form_error('per_pincode'); ?></span>
                        </div>
                      </div>
                    </div>
                  </div>
              </div>
              <button type="submit" class="btn btn-primary action-buttonS">Save and Next</button>
  <input type="button" name="pre" class="pre action-button-pre" value="Previous" onclick="redirectToForm()" />
              </form>
            </fieldset>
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
          var current = 3; // Set current to 2 to start from the second fieldset
          var steps = $("fieldset").length;

          // Hide the first fieldset and show the second fieldset
          $("fieldset").hide();
          $("fieldset:nth-of-type(3)").show(); // Show the second fieldset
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
          window.location.href = "<?php echo base_url('Welcome/parent_detail'); ?>";
      }
  </script>
<script>

        // $(document).ready(function(){
        //     // Initially hide the fields if "No" is selected

        //     if($('input[name="is_peradd_same"]:checked').val() == "No"){
        //         $('#guardianFields').hide();
        //     }
        
        //     // Handle radio button change event
        //     $('input[name="is_peradd_same"]').change(function(){
        //         if($(this).val() == "Yes"){
        //             $('#guardianFields').hide(); // Show the fields if "Yes" is selected
        //         } else {
        //             $('#guardianFields').show(); // Hide the fields if "No" is selected

        //         }
        //     });
        //         $('input[name="is_peradd_same"]:checked').trigger('change');
        
        // });
        
$(document).ready(function(){
  const guardianFields = $('#guardianFields');
  const requiredFields = guardianFields.find('input').not('#per_address_line_2'); // Exclude Address Line 2

  // Initially hide the fields if "No" is not selected
  if($('input[name="is_peradd_same"]:checked').val() !== "No"){
    guardianFields.hide();
    requiredFields.removeAttr('required');
  } else {
    guardianFields.show();
    requiredFields.attr('required', 'true');
  }

  // Handle radio button change event
  $('input[name="is_peradd_same"]').change(function(){
    if($(this).val() === "Yes"){
      guardianFields.hide();
      requiredFields.removeAttr('required');
    } else {
      guardianFields.show();
      requiredFields.attr('required', 'true');
    }
  });

  // Trigger change event to set the initial state
  $('input[name="is_peradd_same"]:checked').trigger('change');
});

        
      
        $(document).ready(function() {
            $('#pincode,#per_pincode').on('input', function() {
                this.value = this.value.replace(/[^0-9]/g, ''); // Remove non-numeric characters
            });
        });
  
  
       $(document).ready(function() {
          $('#country,#state,#District,#city,#per_country,#per_state,#per_District,#per_city').on('input', function() {
              this.value = this.value.replace(/[0-9]/g, ''); // Remove numeric characters
          });
      });

      </script>


