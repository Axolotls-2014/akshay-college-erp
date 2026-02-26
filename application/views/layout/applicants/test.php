<div class="container-fluid">
      <div class="row justify-content-center">
        <div class="col-12 col-sm-12 col-md-12 col-lg-12 text-center p-4 mt-3 mb-2">
          <div class="card px-0 pt-4 pb-0 mt-3 mb-3" 
          <form id="msform" class="spaceb60 spacet40 onlineform" action="<?php echo current_url() ?>"  id="employeeform" name="employeeform" method="post" accept-charset="utf-8" enctype="multipart/form-data">
            <h2 id="heading"> Application Form for Admission </h2>
            <div class="progress-bar-container">
             <ul id="progressbar" class="d-flex justify-content-between">
                    <li  id="account"><strong class="d-none d-sm-inline">Personal Information</strong></li>
                    <li id="personal"><strong class="d-none d-sm-inline">Parent Details</strong></li>
                    <li id="payment"><strong class="d-none d-sm-inline">Address Details</strong></li>
                    <li id="educational"><strong class="d-none d-sm-inline">Educational Details</strong></li>
                    <li id="document"><strong class="d-none d-sm-inline">Document Details</strong></li>
                    <li class="active" id="manualpayment"><strong class="d-none d-sm-inline">Payment Details</strong></li>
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
                $id      = $student['id'];
                $this->db->select('*');
                $this->db->from('online_admissions');
                $this->db->where('id', $id);
                $query      = $this->db->get();
                $applicants = $query->row();
            ?>
            <fieldset></fieldset>
          <fieldset></fieldset>
          <fieldset></fieldset>
          <fieldset></fieldset>
          <fieldset></fieldset>
		  
          <fieldset>
            <div class="form-card">
              <div class="row p-2" >
                <div class="col-lg-10 col-sm-12 col-md-10">
                  <h2 class="fs-title">Payment</h2>
                </div>
                    <div class="col-lg-2 col-sm-12 col-md-2">
                  <h2 class="steps"> Step 6 - 7 </h2>
                </div>
              </div>
              
              <div class="row">
                <p class="fs-title text-center mt-3">Pay Using Razorpay</p>
                <form action="<?php echo base_url("Welcome/payment_details"); ?>" method="post" enctype="multipart/form-data">
              </div>
              <!--<br> <br>  -->
              <!--<h2 class="purple-text text-center"><strong> Payment ! </strong></h2> <br>  -->
              <!--<div class="row justify-content-center">  -->
              <!--<div class="col-3"> <img src="https://nielitaurangabad.in/17.05.2024_10.58.43_REC.png" class="fit-image"> </div>  -->
              <!--</div> <br><br>  -->
              <!--<div class="row justify-content-center">  -->
              <!--<div class="col-7 text-center">  -->
              <!--<h5 class="purple-text text-center">Submit Your Payment details</h5>  -->
              <!--</div>  -->
              <!--</div>  -->
            </div>
            <?php if($applicants->category_id =='3'|| $applicants->category_id =='4') { ?>
                   <div class="col-md-12 p-2">
            <div class="form-group">
            <label  class="text-left">Application Form Fee</label>
            <input id="amount" name="amount" type="text" class="form-control"  value="1000" readonly autocomplete="off" required />
            </div>
            </div>
            
            <div class="col-md-12 p-2">
            <div class="form-group">
            <?php if($applicants->paid_status == 1){ ?>
            <label  class="text-left">Transaction  Id</label>
            <input id="tr_id" name="tr_id" type="text" class="form-control"  value="<?php echo $applicants->tr_id ? $applicants->tr_id : '';?>"  placeholder="<?php echo empty($applicants->tr_id) ? 'Enter Transection Number' : ''; ?>" autocomplete="off" required />
            <span class="text-danger"><?php echo form_error('tr_id'); ?></span>
            <?php } ?>
            </div>
            </div>
                <!--<div class="col-md-12 px-2 py-2">-->
                <!--                        <div class="form-group">-->
                <!--                            <label class="text-left">Upload Transaction Screenshot *</label>-->
                <!--                            <?php if (!empty($applicants->payment_proof)): ?>-->
                <!--                                <div><input class="filestyle form-control" type='file' name='payment_proof' id="payment_proof" id="payment_proof"  /></div>-->
                <!--                                <img src="<?php echo base_url($applicants->payment_proof); ?>" alt="Payment Proof" width="100">-->
                <!--                            <?php else: ?>-->
                <!--                                <div><input class="filestyle form-control" type='file' id="payment_proof" name='payment_proof' id="payment_proof"  required /></div>-->
                <!--                            <?php endif; ?>-->
                <!--                            <span class="text-danger"><?php echo form_error('payment_proof'); ?></span>-->
                <!--                        </div>-->
                <!--                    </div>-->
            
            <?php } ?>
           <?php if($applicants->category_id =='5'|| $applicants->category_id =='6') { ?>

            <div class="col-md-12 p-2">
            <div class="form-group">
            <label  class="text-left">Application Form Fee</label>
            <input id="amount" name="amount" type="text" class="form-control"  
              value="0" readonly
              autocomplete="off" required />
            </div>
            </div>
            <?php } ?>
            <?php if($applicants->paid_status == 1){ ?>
            <input type="submit" class="btn btn-primary  action-buttonS" value="Save and Next" />
            <?php }else{ ?>
            <a href="<?= base_url('Welcome/payment_details2/'.$applicants->id) ?>" class="btn btn-primary  action-buttonS">Pay Now</a>
            <?php } ?>
            <input type="button" name="pre" class="pre action-button-pre" value="Previous" onclick="redirectToForm()" />
            </form>
          </fieldset>
          <fieldset></fieldset>
		        
          </form>  
        </div>
      </div>
    </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script>
    function showSweetAlert() {
        Swal.fire({
            icon: 'info',
            title: 'Payment Already Completed',
            text: 'Payment for this application has already completed.',
            confirmButtonText: 'OK'
        });
    }
</script>
<script>
    $(document).ready(function() {
        var current_fs, next_fs, pre_fs;
        var opacity;
        var current = 6; // Set current to 2 to start from the second fieldset
        var steps = $("fieldset").length;

        // Hide the first fieldset and show the second fieldset
        $("fieldset").hide();
        $("fieldset:nth-of-type(6)").show(); // Show the second fieldset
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
        window.location.href = "<?php echo base_url('Welcome/document'); ?>";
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
          $('#tenth_obtained_marks').on('input', function() {
              this.value = this.value.replace(/[^0-9.]/g, ''); // Remove non-numeric characters
          });
      });
        
      
 $(document).ready(function() {
    $('#firstname, #lastname, #middlename,#father_name,#mother_name,#country,#state,#District,#city,#per_country,#per_state,#per_District,#per_city').on('input', function() {
        this.value = this.value.replace(/[0-9]/g, ''); // Remove numeric characters
    });
});

$(document).ready(function() {
    $('#document,#student_photo,#exp_certificate,#tenth_marksheet, #twelev_marksheet, #transfer_certificate, #student_signature, #fitness_certificate, #cast_certificate, #pwd_certificate').on('change', function() {
        var fileInput = $(this);
        var filePath = fileInput.val();
        var allowedExtensions = /(\.jpg|\.pdf)$/i; 
        var maxSizeInBytes = 50 * 1024 * 1024; // 50 MB

        // Check file extension
        if (!allowedExtensions.exec(filePath)) {
            alert('Invalid file type! Please upload files with the following extensions: .jpg, .pdf');
            fileInput.val('');
            return false;
        }

        // Check file size
        var fileSize = this.files[0].size;
        if (fileSize > maxSizeInBytes) {
            alert('File size exceeds the limit of 50 MB.');
            fileInput.val('');
            return false;
        }
    });
});



$(document).ready(function() {
    // Initially hide both 12th and diploma academic details
    $('#twelev_academic_details, #diploma_academic_details').hide();

    // Show or hide academic details based on the selected radio button
    $('input[name="twelev_yes_no"]').change(function() {
        var selectedValue = $(this).val();
        if (selectedValue === 'Yes') {
            $('#twelev_academic_details').show();
            $('#diploma_academic_details').hide();
        } else if (selectedValue === 'No') {
            $('#twelev_academic_details').hide();
            $('#diploma_academic_details').show();
        } else if (selectedValue === 'Both') {
            $('#twelev_academic_details').show();
            $('#diploma_academic_details').show();
        }
    });
});
     
      
    </script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Get the result status select element
    const resultStatus = document.getElementById('twelev_result_status');
    // Get the obtained marks fields
    const physicsMarks = document.getElementById('physics').closest('.form-group');
    const chemistryMarks = document.getElementById('chemistry').closest('.form-group');
    const mathsMarks = document.getElementById('maths').closest('.form-group');
    const averageMarks = document.getElementById('avarage').closest('.form-group');
    const twelevObtainedMarks = document.getElementById('twelev_obtained_marks').closest('.form-group');

    // Function to toggle the display of obtained marks fields and remove "required" attribute if hidden
    function toggleObtainedMarksFields() {
      if (resultStatus.value === 'Awaited') {
        physicsMarks.style.display = 'none';
        chemistryMarks.style.display = 'none';
        mathsMarks.style.display = 'none';
        averageMarks.style.display = 'none';
        twelevObtainedMarks.style.display = 'none';
        twelevObtainedMarks.querySelector('input').removeAttribute('required');
      } else {
        physicsMarks.style.display = 'block';
        chemistryMarks.style.display = 'block';
        mathsMarks.style.display = 'block';
        averageMarks.style.display = 'block';
        twelevObtainedMarks.style.display = 'block';
        twelevObtainedMarks.querySelector('input').setAttribute('required', 'true');
      }
    }

    // Initial call to set the visibility and required attribute based on current selection
    toggleObtainedMarksFields();

    // Add event listener to result status field to toggle visibility and required attribute on change
    resultStatus.addEventListener('change', toggleObtainedMarksFields);
  });
</script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Get the result status select element
    const resultStatus = document.getElementById('firstyear_result_status');
    // Get the obtained marks fields
    const diploma_firstyear_per = document.getElementById('diploma_firstyear_per').closest('.form-group');
    const diploma_second_per = document.getElementById('diploma_second_per').closest('.form-group');
    const diploma_third_per = document.getElementById('diploma_third_per').closest('.form-group');
    const diploma_avg_per = document.getElementById('diploma_avg_per').closest('.form-group');
    const firstyear_obtained_marks = document.getElementById('firstyear_obtained_marks').closest('.form-group');

    // Function to toggle the display of obtained marks fields and remove "required" attribute if hidden
    function toggleObtainedMarksFields() {
      if (resultStatus.value === 'Awaited') {
        diploma_firstyear_per.style.display = 'none';
        diploma_second_per.style.display = 'none';
        diploma_third_per.style.display = 'none';
        diploma_avg_per.style.display = 'none';
        firstyear_obtained_marks.style.display = 'none';
        firstyear_obtained_marks.querySelector('input').removeAttribute('required');
        diploma_firstyear_per.querySelector('input').removeAttribute('required');
        diploma_second_per.querySelector('input').removeAttribute('required');
        diploma_third_per.querySelector('input').removeAttribute('required');
        diploma_avg_per.querySelector('input').removeAttribute('required');

      } else {
        diploma_firstyear_per.style.display = 'block';
        diploma_second_per.style.display = 'block';
        diploma_third_per.style.display = 'block';
        diploma_avg_per.style.display = 'block';
        firstyear_obtained_marks.style.display = 'block';
        firstyear_obtained_marks.querySelector('input').setAttribute('required', 'true');
        diploma_firstyear_per.querySelector('input').setAttribute('required', 'true');
        diploma_second_per.querySelector('input').setAttribute('required', 'true');
        diploma_third_per.querySelector('input').setAttribute('required', 'true');
        diploma_avg_per.querySelector('input').setAttribute('required', 'true');

      }
    }

    // Initial call to set the visibility and required attribute based on current selection
    toggleObtainedMarksFields();

    // Add event listener to result status field to toggle visibility and required attribute on change
    resultStatus.addEventListener('change', toggleObtainedMarksFields);
  });
</script>
<script>
  function toggleFatherFields() {
    const occupation = document.getElementById('father_occupation').value;
    const designationGroup = document.getElementById('father_designation_group');
    const companyNameGroup = document.getElementById('father_company_name_group');
    const father_annual_income_group = document.getElementById('father_annual_income_group');

    if (occupation === 'Farmer') {
      designationGroup.style.display = 'none';
      companyNameGroup.style.display = 'none';
      document.getElementById('father_designation').removeAttribute('required');
      document.getElementById('father_company_name').removeAttribute('required');
    } else {
      designationGroup.style.display = 'block';
      companyNameGroup.style.display = 'block';
      document.getElementById('father_designation').setAttribute('required', 'required');
      document.getElementById('father_company_name').setAttribute('required', 'required');
      document.getElementById('father_annual_income_group').setAttribute('required');

    }
  }

  document.addEventListener('DOMContentLoaded', function() {
    toggleFatherFields(); // Initial call on page load
  });
</script>
<script>
  function toggleMotherFields() {
    const occupation = document.getElementById('mother_occupation').value;
    const designationGroup = document.getElementById('mother_designation_group');
    const companyNameGroup = document.getElementById('mother_company_name_group');
    const mother_annual_income = document.getElementById('mother_annual_income');

    if (occupation === 'Homemaker') {
      designationGroup.style.display = 'none';
      companyNameGroup.style.display = 'none';
      document.getElementById('mother_designation').removeAttribute('required');
      document.getElementById('mother_company_name').removeAttribute('required');
      
    } else {
      designationGroup.style.display = 'block';
      companyNameGroup.style.display = 'block';
      document.getElementById('mother_designation').setAttribute('required', 'required');
      document.getElementById('mother_company_name').setAttribute('required', 'required');
     document.getElementById('mother_annual_income').setAttribute('required', 'required');

    }
  }

  document.addEventListener('DOMContentLoaded', function() {
    toggleMotherFields(); // Initial call on page load
  });
</script>