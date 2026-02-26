<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-12 col-md-12 col-lg-12 text-center p-4 mt-3 mb-2">
            <div class="card px-0 pt-4 pb-0 mt-3 mb-3">
                <form id="msform" class="spaceb60 spacet40 onlineform" action="<?php echo current_url() ?>" id="employeeform" name="employeeform" method="post" accept-charset="utf-8" enctype="multipart/form-data">
                    <h2 id="heading"> Application Form for Admission </h2>
                    <div class="progress-bar-container">
                        <ul id="progressbar" class="d-flex justify-content-between">
                            <li id="account"><strong class="d-none d-sm-inline">Personal Information</strong></li>
                            <li id="personal"><strong class="d-none d-sm-inline">Parent Details</strong></li>
                            <li id="payment"><strong class="d-none d-sm-inline">Address Details</strong></li>
                            <li id="educational"><strong class="d-none d-sm-inline">Educational Details</strong></li>
                            <li id="document" class="active"><strong class="d-none d-sm-inline">Document Details</strong></li>
                            <li id="manualpayment"><strong class="d-none d-sm-inline">Payment Details</strong></li>
                            <li id="confirm"><strong class="d-none d-sm-inline">Finish</strong></li>
                        </ul>
                    </div>
                    <div class="progress">
                        <div class="pbar pbar-striped pbar-animated" role="progressbar" aria-valuemin="0" aria-valuemax="100"></div>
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
                    <fieldset></fieldset>
                    <fieldset></fieldset>
                    <fieldset>
                        <div class="row p-2">
                            <div class="col-lg-10 col-sm-10 col-md-10">
                                <h2 class="fs-title"><?php echo $this->lang->line('upload_documents'); ?></h2>
                            </div>
                            <div class="col-lg-2 col-sm-10 col-md-2">
                                <h2 class="steps"> Step 5 - 7 </h2>
                            </div>
                        </div>
                        <div class="row m-auto">
                            <form action="<?php echo base_url("Welcome/document"); ?>" method="post" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-md-6 p-2">
                                        <div class="form-group">
                                            <label><?php echo $this->lang->line('student_photo'); ?>(Max Allowed Size 50KB)*</label>
                                            <?php if (!empty($applicants->image)): ?>
                                                <div><input class="filestyle form-control" type='file' name='image' id="image" id="image" size='20' /></div>
                                                <img src="<?php echo base_url($applicants->image); ?>" alt="Student Photo" width="100">
                                            <?php else: ?>
                                                <div><input class="filestyle form-control" type='file' id="image" name='image' id="image"  required /></div>
                                            <?php endif; ?>
                                            <span class="text-danger"><?php echo form_error('image'); ?></span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 p-2">
                                        <div class="form-group">
                                            <label>Student’s Aadhaar Card(Max Allowed Size 200KB)*</label>
                                            <?php if ($applicants->document): ?>
                                                <input id="document" name="document" type="file" class="form-control filestyle" />
                                                <img src="<?php echo base_url($applicants->document); ?>" alt="Student’s Aadhaar Card" width="100">
                                            <?php else: ?>
                                                <input id="document" name="document" type="file" class="form-control filestyle" required />
                                            <?php endif; ?>
                                            <span class="text-danger"><?php echo form_error('document'); ?></span>
                                        </div>
                                    </div>
                                    <!--<div class="col-md-6 p-2">-->
                                    <!--    <div class="form-group">-->
                                    <!--        <label>Upload Your 10th Marksheet*</label>-->
                                    <!--        <?php if (!empty($applicants->tenth_marksheet)): ?>-->
                                    <!--            <input id="tenth_marksheet" name="tenth_marksheet" type="file" class="form-control filestyle" />-->
                                    <!--            <img src="<?php echo base_url($applicants->tenth_marksheet); ?>" alt="10th Marksheet" width="100">-->
                                    <!--        <?php else: ?>-->
                                    <!--            <input id="tenth_marksheet" name="tenth_marksheet" type="file" class="form-control filestyle" required />-->
                                    <!--        <?php endif; ?>-->
                                    <!--        <span class="text-danger"><?php echo form_error('tenth_marksheet'); ?></span>-->
                                    <!--    </div>-->
                                    <!--</div>-->
                                    
                                    
                               <div class="col-md-6 p-2">
    <div class="form-group">
        <label>Upload Your 10th Marksheet(Max Allowed Size 1MB)*</label>
        <?php if (!empty($applicants->tenth_marksheet)): ?>
            <?php if (pathinfo($applicants->tenth_marksheet, PATHINFO_EXTENSION) === 'pdf'): ?>
        <input id="tenth_marksheet" name="tenth_marksheet" type="file" class="form-control filestyle"  />
                <a href="<?php echo base_url($applicants->tenth_marksheet); ?>" target="_blank">View PDF</a>
            <?php else: ?>
        <input id="tenth_marksheet" name="tenth_marksheet" type="file" class="form-control filestyle"  />
                <img src="<?php echo base_url($applicants->tenth_marksheet); ?>" alt="10th Marksheet" width="100">
            <?php endif; ?>
                    <?php else: ?>
                  <input id="tenth_marksheet" name="tenth_marksheet" type="file" class="form-control filestyle" required />
          
        <?php endif; ?>

        <span class="text-danger"><?php echo form_error('tenth_marksheet'); ?></span>
    </div>
</div>



		                    <?php if ( ($applicants->twelev_yes_no =='Yes' || $applicants->twelev_yes_no =='Both') &&($applicants->specialization == 'Diploma in Electronics Production & Maintenance (Lateral Entry)' || $applicants->specialization == 'B.Tech (Electronic Engineering)' || $applicants->specialization == 'B.Tech (Electronic Engineering)-Lateral Entry' || $applicants->specialization == 'M.Tech (Electronics Design and Technology)' || $applicants->specialization == 'M.Tech (Electronics Design and Technology)-Part Time'|| $applicants->specialization == 'PhD (Electronics Engineering)' || $applicants->specialization == 'PG Diploma in VLSI and Embedded Systems'  || $applicants->specialization == 'PG Diploma in System on Chip Design and Verification')) : ?>
                                        <!--<div class="col-md-6 p-2">-->
                                        <!--    <div class="form-group">-->
                                        <!--        <label>Upload Your 12th Marksheet*</label>-->
                                        <!--        <?php if (!empty($applicants->twelev_marksheet)): ?>-->
                                        <!--            <input id="twelev_marksheet" name="twelev_marksheet" type="file" class="form-control filestyle" />-->
                                        <!--            <img src="<?php echo base_url($applicants->twelev_marksheet); ?>" alt="12th Marksheet" width="100">-->
                                        <!--        <?php else: ?>-->
                                        <!--            <input id="twelev_marksheet" name="twelev_marksheet" type="file" class="form-control filestyle" required />-->
                                        <!--        <?php endif; ?>-->
                                        <!--        <span class="text-danger"><?php echo form_error('twelev_marksheet'); ?></span>-->
                                        <!--    </div>-->
                                        <!--</div>-->

                             <div class="col-md-6 p-2">
                                <div class="form-group">
                                    <label>Upload Your 12th Marksheet(Max Allowed Size 1MB)*</label>
                                    <?php if (!empty($applicants->twelev_marksheet)): ?>
                                        <?php if (pathinfo($applicants->twelev_marksheet, PATHINFO_EXTENSION) === 'pdf'): ?>
                                        <input id="twelev_marksheet" name="twelev_marksheet" type="file" class="form-control filestyle" />
                                            <a href="<?php echo base_url($applicants->twelev_marksheet); ?>" target="_blank">View PDF</a>
                                        <?php else: ?>
                                        <input id="twelev_marksheet" name="twelev_marksheet" type="file" class="form-control filestyle" />
                                            <img src="<?php echo base_url($applicants->twelev_marksheet); ?>" alt="12th Marksheet" width="100">
                                        <?php endif; ?>
                                        <?php else: ?>
                                         <input id="twelev_marksheet" name="twelev_marksheet" type="file" class="form-control filestyle" required />
                                    <?php endif; ?>
                                    <span class="text-danger"><?php echo form_error('twelev_marksheet'); ?></span>
                                </div>
                            </div>

                    
                                    <?php endif; ?>
                                    
                                    <!--<div class="col-md-6 p-2">-->
                                    <!--    <div class="form-group">-->
                                    <!--        <label>Transfer Certificate</label>-->
                                    <!--        <?php if (!empty($applicants->transfer_certificate)): ?>-->
                                    <!--            <input id="transfer_certificate" name="transfer_certificate" type="file" class="form-control filestyle" />-->
                                    <!--            <img src="<?php echo base_url($applicants->transfer_certificate); ?>" alt="Transfer Certificate" width="100">-->
                                    <!--        <?php else: ?>-->
                                    <!--            <input id="transfer_certificate" name="transfer_certificate" type="file" class="form-control filestyle" />-->
                                    <!--        <?php endif; ?>-->
                                    <!--        <span class="text-danger"><?php echo form_error('transfer_certificate'); ?></span>-->
                                    <!--    </div>-->
                                    <!--</div>-->

                                    <div class="col-md-6 p-2">
                                        <div class="form-group">
                                            <label>Student Signature(Max Allowed Size 1MB)*</label>
                                            <?php if (!empty($applicants->student_signature)): ?>
                                                <input id="student_signature" name="student_signature" type="file" class="form-control filestyle" />
                                                <img src="<?php echo base_url($applicants->student_signature); ?>" alt="Student Signature" width="100">
                                            <?php else: ?>
                                                <input id="student_signature" name="student_signature" type="file" class="form-control filestyle" required />
                                            <?php endif; ?>
                                            <span class="text-danger"><?php echo form_error('student_signature'); ?></span>
                                        </div>
                                    </div>

                                    <!--<div class="col-md-6 p-2">-->
                                    <!--    <div class="form-group">-->
                                    <!--        <label>Physical Fitness certificate </label>-->
                                    <!--        <?php if (!empty($applicants->fitness_certificate)): ?>-->
                                    <!--            <input id="fitness_certificate" name="fitness_certificate" type="file" class="form-control filestyle" />-->
                                    <!--            <img src="<?php echo base_url($applicants->fitness_certificate); ?>" alt=">Physical Certificate" width="100">-->
                                    <!--        <?php else: ?>-->
                                    <!--            <input id="fitness_certificate" name="fitness_certificate" type="file" class="form-control filestyle" />-->
                                    <!--        <?php endif; ?>-->
                                    <!--        <span class="text-danger"><?php echo form_error('fitness_certificate'); ?></span>-->
                                    <!--    </div>-->
                                    <!--</div>-->
                                    
                                <div class="col-md-6 p-2">
                                <div class="form-group">
                                    <label>Physical Fitness certificate(Max Allowed Size 1MB)</label>
                                    <?php if (!empty($applicants->fitness_certificate)): ?>
                            
                                        <?php if (pathinfo($applicants->fitness_certificate, PATHINFO_EXTENSION) === 'pdf'): ?>
                                    <input id="fitness_certificate" name="fitness_certificate" type="file" class="form-control filestyle" />
                                            <a href="<?php echo base_url($applicants->fitness_certificate); ?>" target="_blank">View PDF</a>
                                        <?php else: ?>
                                    <input id="fitness_certificate" name="fitness_certificate" type="file" class="form-control filestyle" />
                                    <img src="<?php echo base_url($applicants->fitness_certificate); ?>" alt="Physical Certificate" width="100">
                                        <?php endif; ?>
                                        <?php else: ?>
                                    <input id="fitness_certificate" name="fitness_certificate" type="file" class="form-control filestyle" />
                                    <?php endif; ?>
                                    <span class="text-danger"><?php echo form_error('fitness_certificate'); ?></span>
                                </div>
                            </div>

                                    <?php if ($applicants->category_id != 3): ?>
                                    <!--<div class="col-md-6 p-2">-->
                                    <!--    <div class="form-group">-->
                                    <!--        <label>Caste Certificate *</label>-->
                                    <!--        <?php if (!empty($applicants->cast_certificate)): ?>-->
                                    <!--            <input id="cast_certificate" name="cast_certificate" type="file" class="form-control filestyle" />-->
                                    <!--            <img src="<?php echo base_url($applicants->cast_certificate); ?>" alt="Cast Certificate" width="100">-->
                                    <!--        <?php else: ?>-->
                                    <!--            <input id="cast_certificate" name="cast_certificate" type="file" class="form-control filestyle" required />-->
                                    <!--        <?php endif; ?>-->
                                    <!--        <span class="text-danger"><?php echo form_error('cast_certificate'); ?></span>-->
                                    <!--    </div>-->
                                    <!--</div>-->
                                    
                                    
                                <div class="col-md-6 p-2">
                                <div class="form-group">
                                            <label>Caste Certificate(Max Allowed Size 1MB)*</label>
                                    <?php if (!empty($applicants->cast_certificate)): ?>
                                        <?php if (pathinfo($applicants->cast_certificate, PATHINFO_EXTENSION) === 'pdf'): ?>
                                        <input id="cast_certificate" name="cast_certificate" type="file" class="form-control filestyle" accept="application/pdf"  />
                                            <a href="<?php echo base_url($applicants->cast_certificate); ?>" target="_blank">View PDF</a>
                                        <?php else: ?>
                                        <input id="cast_certificate" name="cast_certificate" type="file" class="form-control filestyle" accept="application/pdf"  />
                                            <img src="<?php echo base_url($applicants->cast_certificate); ?>" alt="Cast Certificate" width="100">
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <input id="cast_certificate" name="cast_certificate" type="file" class="form-control filestyle" accept="application/pdf" required />
                                    <?php endif; ?>
                                    <span class="text-danger"><?php echo form_error('cast_certificate'); ?></span>
                                </div>
                            </div>
                                <?php endif; ?>

                                    
                                    <?php if ($applicants->disabled == 'Yes'): ?>
                                        <!--<div class="col-md-6 p-2">-->
                                        <!--    <div class="form-group">-->
                                        <!--        <label>PWD Certificate</label>-->
                                        <!--        <?php if (!empty($applicants->pwd_certificate)): ?>-->
                                        <!--            <input id="pwd_certificate" name="pwd_certificate" type="file" class="form-control filestyle" />-->
                                        <!--            <img src="<?php echo base_url($applicants->pwd_certificate); ?>" alt=">PWD Certificate" width="100">-->
                                        <!--        <?php else: ?>-->
                                        <!--            <input id="pwd_certificate" name="pwd_certificate" type="file" class="form-control filestyle" />-->
                                        <!--        <?php endif; ?>-->
                                        <!--        <span class="text-danger"><?php echo form_error('pwd_certificate'); ?></span>-->
                                        <!--    </div>-->
                                        <!--</div>-->
                                        
                                         <div class="col-md-6 p-2">
                                <div class="form-group">
                                    <label>PWD Certificate(Max Allowed Size 1MB)</label>
                                    <?php if (!empty($applicants->pwd_certificate)): ?>
                            
                                        <?php if (pathinfo($applicants->pwd_certificate, PATHINFO_EXTENSION) === 'pdf'): ?>
                                        <input id="pwd_certificate" name="pwd_certificate" type="file" class="form-control filestyle" accept="application/pdf"  />
                                            <a href="<?php echo base_url($applicants->pwd_certificate); ?>" target="_blank">View PDF</a>
                                        <?php else: ?>
                                        <input id="pwd_certificate" name="pwd_certificate" type="file" class="form-control filestyle" accept="application/pdf"  />
                                            <img src="<?php echo base_url($applicants->pwd_certificate); ?>" alt=">PWD Certificate" width="100">
                                        <?php endif; ?>
                                    <?php else: ?>
                                 <input id="pwd_certificate" name="pwd_certificate" type="file" class="form-control filestyle" accept="application/pdf"  />
                                    <?php endif; ?>
                                    <span class="text-danger"><?php echo form_error('pwd_certificate'); ?></span>
                                </div>
                            </div>

                                    <?php endif; ?>

                                    <?php if ($applicants->specialization == 'PhD (Electronics Engineering)' || $applicants->specialization == 'M.Tech (Electronics Design and Technology)-Part Time' || $applicants->specialization == 'PG Diploma in VLSI and Embedded Systems'  || $applicants->specialization == 'PG Diploma in System on Chip Design and Verification'): ?>
                                        <!--<div class="col-md-6 p-2">-->
                                        <!--    <div class="form-group">-->
                                        <!--        <label>Experience Certificate </label>-->
                                        <!--        <input id="experience_certificate" name="experience_certificate" type="file" class="form-control filestyle" />-->
                                        <!--        <?php if (!empty($applicants->experience_certificate)): ?>-->
                                        <!--            <img src="<?php echo base_url($applicants->experience_certificate); ?>" alt="Experience Certificate" width="100">-->
                                        <!--        <?php endif; ?>-->
                                        <!--    </div>-->
                                        <!--</div>-->
                                        
                                <div class="col-md-6 p-2">
                                <div class="form-group">
                                                <label>Experience Certificate </label>
                                    <?php if (!empty($applicants->experience_certificate)): ?>
                            
                                        <?php if (pathinfo($applicants->experience_certificate, PATHINFO_EXTENSION) === 'pdf'): ?>
                                        <input id="experience_certificate" name="experience_certificate" type="file" class="form-control filestyle" accept="application/pdf" required />
                                            <a href="<?php echo base_url($applicants->experience_certificate); ?>" target="_blank">View PDF</a>
                                        <?php else: ?>
                                        <input id="experience_certificate" name="experience_certificate" type="file" class="form-control filestyle" accept="application/pdf" required />
                                            <img src="<?php echo base_url($applicants->experience_certificate); ?>" alt="Experience Certificate" width="100">
                                        <?php endif; ?>
                                    <?php else: ?>
                           <input id="experience_certificate" name="experience_certificate" type="file" class="form-control filestyle" accept="application/pdf"  />
                                    <?php endif; ?>
                                    <span class="text-danger"><?php echo form_error('experience_certificate'); ?></span>
                                </div>
                            </div>
                                    <?php endif; ?>

                                   <h4 style="text-align: left;"> Declaration</h4>
                                    <p style="text-align: left;">
                                        I certify that the information submitted by me in support of this application, is true to the best of knowledge and belief. I understand that in the event of any information being found false or incorrect, my admission is liable to be rejected / cancelled at any stage of the program. I undertake to abide by the disciplinary rules and regulations of the institute.
                                    </p>
                                    <label style="text-align: left;">
                                        <input type="checkbox" id="declarationCheckbox" required checked> I agree to the above declaration
                                    </label>

                                    <div class="col-md-6 p-2">
                                        <div class="form-group">
                                            <label>Applicant Name</label>
                                            <input id="firstname" name="firstname" placeholder="" type="text" class="form-control" value="<?php echo $applicants->firstname ? $applicants->firstname : set_value('firstname'); ?>" autocomplete="off" readonly />
                                            <span class="text-danger"><?php echo form_error('firstname'); ?></span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 p-2">
                                        <div class="form-group">
                                            <label><?php echo $this->lang->line('father_name'); ?></label>
                                            <input id="father_name" name="father_name" placeholder="" type="text" class="form-control" value="<?php echo $applicants->father_name ? $applicants->father_name : set_value('father_name'); ?>" autocomplete="off" readonly />
                                            <span class="text-danger"><?php echo form_error('father_name'); ?></span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 p-2">
                                        <div class="form-group">
                                            <label><?php echo $this->lang->line('submit_date'); ?></label>
                                            <input id="submit_date" name="submit_date" placeholder="" type="text" class="form-control" value="<?php echo $applicants->submit_date ? $applicants->submit_date : date('Y-m-d'); ?>" autocomplete="off" readonly />
                                            <span class="text-danger"><?php echo form_error('submit_date'); ?></span>
                                        </div>
                                    </div>
                                </div>
                        </div>
                        <input type="submit" class="btn btn-primary action-buttonS" value="Save and Next" />
                        <input type="button" name="pre" class="pre action-button-pre" value="Previous" onclick="redirectToForm()" />
                        </form>
                    </fieldset>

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
        var current = 5; // Set current to 2 to start from the second fieldset
        var steps = $("fieldset").length;

        // Hide the first fieldset and show the second fieldset
        $("fieldset").hide();
        $("fieldset:nth-of-type(5)").show(); // Show the second fieldset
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
        window.location.href = "<?php echo base_url('Welcome/educational_details'); ?>";
    }
</script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>
<script>
    $(document).ready(function() {
        $('#document,#image,#exp_certificate,#tenth_marksheet, #twelev_marksheet, #transfer_certificate, #student_signature, #fitness_certificate, #cast_certificate, #pwd_certificate').on('change', function() {
            var fileInput = $(this);
            var filePath = fileInput.val();
            var allowedExtensions;
            var maxSizeInBytes;
            var allowedExtString;

            // Determine allowed extensions and maximum size based on file type
            if (fileInput.attr('id') === 'image') {
                allowedExtensions = /(\.jpg)$/i; // Only allow .jpg for images
                allowedExtString = ".jpg";
                maxSizeInBytes = 50 * 1024; // 50 KB for image
            } else if (fileInput.attr('id') === 'document') {
                allowedExtensions = /(\.jpg|\.pdf)$/i; // Allow .jpg and .pdf for documents
                allowedExtString = ".jpg, .pdf";
                maxSizeInBytes = 200 * 1024; // 200 KB for document
            } else {
                allowedExtensions = /(\.jpg|\.pdf)$/i; // Allow .jpg and .pdf for other files
                allowedExtString = ".jpg, .pdf";
                maxSizeInBytes = 1024 * 1024; // 1 MB for certificates
            }

            // Check file extension
            if (!allowedExtensions.exec(filePath)) {
                swal("Invalid file type!", "Please upload files with the following extensions: " + allowedExtString, "error");
                fileInput.val('');
                return false;
            }

            // Check file size
            var fileSize = this.files[0].size;
            if (fileSize > maxSizeInBytes) {
                var sizeLimit = (maxSizeInBytes === 200 * 1024) ? "200 KB" :
                                (maxSizeInBytes === 50 * 1024) ? "50 KB" : "1 MB";
                swal("File size exceeds the limit!", "The maximum allowed size is " + sizeLimit + ".", "error");
                fileInput.val('');
                return false;
            }
        });
    });
</script>



<!--<script>-->
<!--    $(document).ready(function() {-->
<!--        $('#document,#image,#exp_certificate,#tenth_marksheet, #twelev_marksheet, #transfer_certificate, #student_signature, #fitness_certificate, #cast_certificate, #pwd_certificate').on('change', function() {-->
<!--            var fileInput = $(this);-->
<!--            var filePath = fileInput.val();-->
<!--            var allowedExtensions = /(\.jpg|\.pdf)$/i;-->
<!--            var maxSizeInBytes;-->

            // Determine maximum size based on file type
<!--            if (fileInput.attr('id') === 'document') {-->
                maxSizeInBytes = 200 * 1024; // 200 KB for photo and signature
<!--            } -->
<!--            else if(fileInput.attr('id') === 'image') {-->
            maxSizeInBytes = 50 * 1024; // 50 KB for photo and signature
<!--            }-->
<!--            else {-->
                maxSizeInBytes = 1024 * 1024; // 1 MB for certificates
<!--            }-->

            // Check file extension
<!--            if (!allowedExtensions.exec(filePath)) {-->
<!--                alert('Invalid file type! Please upload files with the following extensions: .jpg, .pdf');-->
<!--                fileInput.val('');-->
<!--                return false;-->
<!--            }-->

            // Check file size
<!--            var fileSize = this.files[0].size;-->
<!--            if (fileSize > maxSizeInBytes) {-->
<!--                if (maxSizeInBytes === 100 * 1024) {-->
<!--                    alert('File size exceeds the limit.');-->
<!--                } else {-->
<!--                    alert('File size exceeds the limit.');-->
<!--                }-->
<!--                fileInput.val('');-->
<!--                return false;-->
<!--            }-->
<!--        });-->
<!--    });-->
<!--</script>-->