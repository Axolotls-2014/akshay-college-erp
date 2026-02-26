<!-- multistep_form.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multi-step Form</title>
    <style>
        .step {
            display: none;
        }
        .step.active {
            display: block;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-12 col-md-12 col-lg-12 text-center p-4 mt-3 mb-2">
            <div class="card px-0 pt-4 pb-0 mt-3 mb-3">
                <form id="msform" class="spaceb60 spacet40 onlineform" action="<?php echo current_url() ?>"  id="employeeform" name="employeeform" method="post" accept-charset="utf-8" enctype="multipart/form-data">
                    <h2 id="heading"> Application Form for Admission </h2>
                    <div class="progress-bar-container">
                        <ul id="progressbar">
                            <li class="active" id="account"><strong>  Personal Information</strong></li>
                            <li id="personal"><strong>Parent Details </strong></li>
                            <li id="payment"><strong> Address Details </strong></li>
                            <li id="educational"><strong> Educational Details </strong></li>
                            <li id="document"><strong> Document Details </strong></li>
                            <li id="manualpayment"><strong> Payment Details </strong></li>
                            <li id="confirm"><strong> Finish </strong></li>
                        </ul>
                    </div>
                    <div class="progress">
                        <div class="pbar pbar-striped pbar-animated" role="progressbar" aria-valuemin="0" aria-valuemax="100"> </div>
                        <span class="progress-percent">0%</span>
                    </div>
                    <br>
                    <!-- Step 1 -->
                    <fieldset class="step active" id="step1">
                        <div class="form-card m-4">
                            <div class="row">
                                <div class="col-10">
                                    <h2 class="fs-title"> Basic Details</h2>
                                </div>
                                <div class="col-2">
                                    <h2 class="steps"> Step 1 - 7</h2>
                                </div>
                            </div>
                            <form action="<?php echo base_url("Welcome/personal_details"); ?>" method="post" id="registrationForm">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Discipline</label><small class="req"> *</small>
                                            <select id="discipline" name="discipline" class="form-control">
                                                <option value="">Select Discipline</option>
                                                <option value="Formal Courses">Formal Courses</option>
                                                <!-- Other options -->
                                            </select>
                                            <span class="text-danger"><?php echo form_error('discipline'); ?></span>
                                        </div>
                                    </div>
                                    <!-- Other fields -->
                                </div>
                                <button type="submit" class="btn btn-primary ml-2 action-buttonS" >Save and exit</button>
                                <input type="button" name="next" class="next action-button" value="Next" />
                            </form>
                        </div>
                    </fieldset>

                    <!-- Step 2 -->
                    <fieldset class="step" id="step2">
                        <div class="form-card m-4">
                            <div class="row">
                                <div class="col-10">
                                    <h2 class="fs-title"> Parent Details </h2>
                                </div>
                                <div class="col-2">
                                    <h2 class="steps"> Step 2 - 7 </h2>
                                </div>
                            </div>
                            <form action="<?php echo base_url("Welcome/parent_detail"); ?>" method="post">
                                <div class="row">
                                    <!-- Parent details fields -->
                                </div>
                            </form>
                        </div>
                        <input type="button" name="next" class="next action-button" value="Next" />
                        <input type="button" name="pre" class="pre action-button-pre" value="Previous" />
                        <button type="submit" class="btn btn-primary action-buttonS">Save and exit</button>
                    </fieldset>

                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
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

        // Save form data and move to next step
        saveFormData(current_fs);
        showNextStep(current_fs, next_fs);
    });

    $(".pre").click(function() {
        current_fs = $(this).parent();
        pre_fs = $(this).parent().prev();
        showPreviousStep(current_fs, pre_fs);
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

    function saveFormData(step) {
        // Implement logic to save form data via AJAX or other method
    }

    function showNextStep(currentStep, nextStep) {
        $("#progressbar li").eq($("fieldset").index(nextStep)).addClass("active");
        nextStep.show();
        currentStep.hide();
        setProgressBar(++current);
    }

    function showPreviousStep(currentStep, previousStep) {
        $("#progressbar li").eq($("fieldset").index(currentStep)).removeClass("active");
        previousStep.show();
        currentStep.hide();
        setProgressBar(--current);
    }

    function setProgressBar(curStep) {
        var percent = parseFloat(100 / steps) * curStep;
        var roundedPercent = Math.round(percent);
        $(".pbar").css("width", roundedPercent + "%");
        $(".progress-percent").text(roundedPercent + "%"); // Update progress bar text
    }
});
</script>

</body>
</html>
