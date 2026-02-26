<div class="container-fluid" style="margin-top: 60px;">
    <h3>Application Form</h3>
    <p>Kindly verify the eligibility of the program from the university website before taking admission.</p>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Application Form</th>
                    <th>Application No.</th>
                    <th>Application Fees</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $student = $this->session->userdata('student');
                $id = $student['id'];
                $this->db->select('*');
                $this->db->from('online_admissions');
                $this->db->where('id', $id);
                $query = $this->db->get();
                $applicants = $query->row();
                $reference_no = $applicants->reference_no;
                $form_percentage= $applicants->form_percentage;
                ?>
                <tr>
                    <td>Application Form for Admission</td>
                    <td><?php echo $reference_no ? $reference_no : ""; ?></td>
                    <td>
                        <?php 
                        if ($applicants->category_id == '5' || $applicants->category_id == '6') {
                            echo "0.00";
                        } else {
                            echo "1000.00";
                        }
                        ?>
                    </td>
                    <td>
                        <span class="complete">Application is <?php echo $form_percentage; ?>% Complete</span><br>
                        <?php if($form_percentage != "100"){ ?>
                        <a href="<?php echo base_url("Welcome/application_form"); ?>" class="action-btn">
                            <?php echo $reference_no ? "Continue" : "Apply Now"; ?>
                            <?php } else{ ?>
                          <a href="<?php echo base_url("Welcome/finish"); ?>" class="action-btn">
                            <?php echo $reference_no ? "Download Form" : "Apply Now"; ?>  
                             <?php } ?>

                        </a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<style>

</style>
