<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><?php echo $title; ?></h3>
                    </div>
                    <div class="box-body">
                    <form action="<?php echo site_url('student/tc/' . $student_id); ?>" method="post">
                        <div class="row">
                            <div class="col-md-6 form-group">
                              <label>Registration No.</label>
                              <input type="text" name="registration_no" class="form-control" placeholder="Enter Registration No" value="<?= $students->admission_no ?>" required>
                            </div>
                            <div class="col-md-6 form-group">
                              <label>Issue Sr. No.</label>
                              <input type="text" name="issue_sr_no" class="form-control" placeholder="Enter Issue Sr. No" required>
                            </div>
                            <div class="col-md-6 form-group">
                              <label>Student Name</label>
                              <input type="text" name="student_name" class="form-control" placeholder="Enter Student Name" value="<?= $students->firstname.' '.$students->father_name.' '.$students->lastname ?>" required>
                            </div>
                            <div class="col-md-6 form-group">
                              <label>Mother's Name</label>
                              <input type="text" name="mother_name" class="form-control" placeholder="Enter Mother's Name" value="<?= $students->mother_name ?>" required>
                            </div>
                            <div class="col-md-6 form-group">
                              <label>Father's Name</label>
                              <input type="text" name="father_name" class="form-control" placeholder="Enter Father's Name" value="<?= $students->father_name.' '.$students->lastname ?>" required>
                            </div>
                            <div class="col-md-6 form-group">
                              <label>Caste / Sub-caste</label>
                              <input type="text" name="caste" class="form-control" placeholder="Enter Caste" value="<?= $students->cast ?>" required>
                              <input type="hidden" name="nationality" class="form-control" placeholder="Enter Nationality" value="INDIAN" required>
                            </div>
                            <div class="col-md-6 form-group">
                              <label>Place of Birth</label>
                              <input type="text" name="place_of_birth" class="form-control" placeholder="Enter Place of Birth" required>
                            </div>
                            <div class="col-md-6 form-group">
                              <label>Date of Birth</label>
                              <input type="date" name="dob" value="<?= $students->dob ?>" class="form-control" required>
                            </div>
                            <div class="col-md-6 form-group">
                              <label>Last School/College Attended</label>
                              <input type="text" name="last_school" class="form-control" placeholder="Enter Last School/College" required>
                            </div>
                            <div class="col-md-6 form-group">
                              <label>Date of Admission</label>
                              <input type="date" name="date_of_admission" class="form-control" value="<?= $students->admission_date ?>" required>
                            </div>
                            <div class="col-md-6 form-group">
                              <label>Progress</label>
                              <input type="text" name="progress" class="form-control" placeholder="e.g. GOOD" required>
                            </div>
                            <div class="col-md-6 form-group">
                              <label>Conduct</label>
                              <input type="text" name="conduct" class="form-control" placeholder="e.g. GOOD" required>
                            </div>
                            <div class="col-md-6 form-group">
                              <label>Date of Leaving</label>
                              <input type="date" name="date_of_leaving" class="form-control" required>
                            </div>
                            <div class="col-md-6 form-group">
                              <label>Course Studied</label>
                              <input type="text" name="course_studied" class="form-control" placeholder="Enter Course Studied Details" required>
                            </div>
                            <div class="col-md-12 form-group">
                              <label>Reason of Leaving</label>
                              <input type="text" name="reason_of_leaving" class="form-control" placeholder="Enter Reason of Leaving" required>
                            </div>
                            <div class="col-md-6 form-group">
                              <label>Remarks</label>
                              <input type="text" name="remarks" class="form-control" placeholder="Enter Remarks" required>
                            </div>
                            <div class="col-md-6 form-group">
                              <label>Date of Issue</label>
                              <input type="date" name="issue_date" class="form-control" required>
                            </div>
                        </div>
                      <button type="submit" class="btn btn-primary">Save & View</button>
                    </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
