<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><?php echo $this->lang->line('student_profile_update'); ?></h3>
                    </div>
                    <div class="box-body">
                        <form action="<?php echo site_url('student/certificate/'.$student_id) ?>" method="post" accept-charset="utf-8">
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label>Certificate No</label>
                                    <input type="text" name="certificate_no" class="form-control" placeholder="Enter Certificate No" required>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label>Regn. No.</label>
                                    <input type="text" name="regn_no" class="form-control" placeholder="Enter Registration No." value="<?= $students->admission_no ?>" required>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label>Student Name</label>
                                    <input type="text" name="student_name" class="form-control" placeholder="Enter Student Name" value="<?= $students->firstname.'  '.$students->lastname ?>" required>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label>Academic Years</label>
                                    <input type="text" name="academic_years" class="form-control" placeholder="e.g. 2020 - 2024" required>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label>Course</label>
                                    <input type="text" name="course" class="form-control" placeholder="e.g. BACHELOR OF TECHNOLOGY" required>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label>Specialization</label>
                                    <input type="text" name="specialization" class="form-control" placeholder="e.g. Electronics System Engineering" required>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label>Passing Title In Short</label>
                                    <input type="text" name="passing_title" class="form-control" placeholder="B.TECH. (ESE)" required>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label>Passing Month & Year</label>
                                    <input type="text" name="passing_month_year" class="form-control" placeholder="e.g. May - 2024" required>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label>CGPA</label>
                                    <input type="text" name="cgpa" class="form-control" placeholder="Enter CGPA" required>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label>Date of Issue</label>
                                    <input type="date" name="issue_date" class="form-control" required>
                                </div>
                            </div>

                            <div class="box-footer">
                                <button type="submit" class="btn btn-primary">Generate Certificate</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
