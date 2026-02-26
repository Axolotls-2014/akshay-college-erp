<?php
$student = $this->session->userdata('student');
$id = $student['id'];
$this->db->select('*');
$this->db->from('online_admissions');
$this->db->where('id', $id);
$query = $this->db->get();
$applicants = $query->row();


$category_map = [
    3 => 'General',
    4 => 'OBC',
    5 => 'SC',
    6 => 'ST',
];
?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.4/jspdf.min.js"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>

<div class="download-button-container">
    <button class="download-button" id="downloadBtn">Download as PDF</button>
</div>
<div  id="printcontent">
<div class="container">
          <div >
            <div class="pt-2 pb-4 d-flex justify-content-between">
                <div>
                    <img src="https://nielitaurangabad.in/uploads/school_content/logo/1711019561-170602601765fc162997f15!NIELIT_logo.jpg" height="50px"/>
                </div>
                <div>
                    <img src="https://nielitaurangabad.in/logo.png" height="50px" style="width:100px"/>
                </div>
            </div>
<div>
    <p class="custom-p">NIELIT Aurangabad, Maharashtra (India)</p><hr>
    <p class="custom-p"><?php echo $applicants->specialization; ?> Application form 2024-25</p><hr>
</div>
            <div class="row"> 
            
            
              <h4 class="pagetitleh2"><?php echo $this->lang->line('basic_details'); ?></h4>
              <div class="col-md-4 col-lg-4 col-sm-4">
                  <div class="form-group">
                    <label><b>Application No.</b></label>
                    <p><?php echo $applicants->reference_no; ?></p>
                  </div>
              </div>
              
              <div class="col-md-4 col-lg-4 col-sm-4">
                  <div class="form-group">
                    <label><b>Discipline</b></label>
                    <p><?php echo $applicants->discipline; ?></p>
                  </div>
              </div>
              
              <div class="col-md-4 col-lg-4 col-sm-4">
                  <div class="form-group">
                    <label><b>Specialization</b></label>
                    <p><?php echo $applicants->specialization; ?></p>
                  </div>
              </div>
              
      <div class="col-md-3 col-lg-3 col-sm-3">
                  <div class="form-group">
                      <label><b>Title</b></label>
                      <p><?php echo $applicants->title; ?></p>
                  </div>
              </div>
              
              <div class="col-md-3 col-lg-3 col-sm-3">
                  <div class="form-group">
                      <label><b><?php echo $this->lang->line('first_name'); ?></b></label>
                      <p><?php echo $applicants->firstname; ?></p>
                  </div>
              </div>
             <div class="col-md-3 col-lg-3 col-sm-3">
                <div class="form-group">
                  <label><b><?php echo $this->lang->line('middle_name'); ?></b></label>
                  <p><?php if ($applicants->middlename != "") {echo $applicants->middlename;} else {echo "--";}?></p>
                </div>
            </div>
             <div class="col-md-3 col-lg-3 col-sm-3">
                <div class="form-group">
                  <label><b><?php echo $this->lang->line('last_name'); ?></b></label>
                  <p><?php if ($applicants->lastname != "") {echo $applicants->lastname;} else {echo "--";}?></p>
                </div>
            </div>
        </div>
      <div class="row">
              <div class="col-md-3 col-lg-3 col-sm-3">
              <div class="form-group">
                  <label><b><?php echo $this->lang->line('mobile_number'); ?></b></label>
                  <p><?php if ($applicants->mobileno != "") {echo $applicants->mobileno;} else {echo "--";}?></p>
              </div>
            </div>
            
            <div class="col-md-3 col-lg-3 col-sm-3">
                <div class="form-group">
                  <label><b><?php echo $this->lang->line('email'); ?></b></label>
                  <p><?php echo $applicants->email; ?></p>
                </div>
            </div>
            
        <div class="col-md-3 col-lg-3 col-sm-3">
              <div class="form-group">
                <label><b><?php echo $this->lang->line('gender'); ?></b></label>
                <p><?php echo $applicants->gender; ?></p>
              </div>
            </div>
             <div class="col-md-3 col-lg-3 col-sm-3">
                <div class="form-group">

                  <label><b><?php echo $this->lang->line('date_of_birth'); ?></b></label>
                  <p><?php echo $applicants->dob; ?></p>
                </div>
            </div>
        
             
      </div>
      <div class="row">
          
                  <div class="col-md-3 col-lg-3 col-sm-3">
            <div class="form-group">
              <label><b>Nationality</b></label>
              <p><?php if ($applicants->nationality != "") {echo $applicants->nationality;} else {echo "--";}?></p>
            </div>
        </div>
         <div class="col-md-3 col-lg-3 col-sm-3">
            <div class="form-group">
              <label><b>Religion</b></label>
              <p><?php if ($applicants->religion != "") {echo $applicants->religion;} else {echo "--";}?></p>
            </div>
        </div>
           <div class="col-md-3 col-lg-3 col-sm-3">
            <div class="form-group">
            <label><b>Adhar No.</b></label>
            <p><?php if ($applicants->adhar_no != "") {echo $applicants->adhar_no;} else {echo "--";}?></p>
        </div>
        </div>
        <div class="col-md-3 col-lg-3 col-sm-3">
            <div class="form-group">
            <label><b><?php echo $this->lang->line('blood_group'); ?></b></label>
            <p><?php if ($applicants->blood_group != "") {echo $applicants->blood_group;} else {echo "--";}?></p>
        </div>
        </div>
          <div class="col-md-3 col-lg-3 col-sm-3">
            <div class="form-group">
              <label><b><?php 
              echo $this->lang->line('category'); ?></b></label>
              <p>
            <?php
                // Assuming $category contains the category ID
                echo isset($category_map[$applicants->category_id]) ? $category_map[$applicants->category_id] : "--";
                ?>
              
              </p>
            </div>
        </div>
            
                <div class="col-md-3 col-lg-3 col-sm-3">
            <div class="form-group">
            <label><b><?php echo $this->lang->line('marital_status'); ?></b></label>
            <p><?php if ($applicants->marital_status != "") {echo $applicants->marital_status;} else {echo "--";}?></p>
        </div>
        </div>
        
                <div class="col-md-3 col-lg-3 col-sm-3">
            <div class="form-group">
            <label><b>Disabled</b></label>
            <p><?php if ($applicants->disabled != "") {echo $applicants->disabled;} else {echo "--";}?></p>
        </div>
        </div>
      </div>
      </div>
</div>



<div class="container">

          <div >
            
      <div class="row">
                        <h4 class="pagetitleh2">Parents Details</h4>

             <div class="col-md-4 col-lg-4 col-sm-4">
                <div class="form-group">

                  <label><b>Guardian Name </b></label>
                  <p><?php echo $applicants->father_name; ?></p>
                </div>
            </div>
            <div class="col-md-4 col-lg-4 col-sm-4">
              <div class="form-group">
                  <label><b>Guardian Email</b></label>
                  <p><?php if ($applicants->fathers_email != "") {echo $applicants->fathers_email;} else {echo "--";}?></p>
              </div>
            </div>
             <div class="col-md-4 col-lg-4 col-sm-4">
                <div class="form-group">
                  <label><b>Guardian Phone</b></label>
                  <p><?php if ($applicants->father_phone != "") {echo $applicants->father_phone;} else {echo "--";}?></p>
                </div>
            </div>
      
           
             <div class="col-md-4 col-lg-4 col-sm-4">
                <div class="form-group">
                  <label><b>Guardian Annual Income</b></label>
                  <p><?php if ($applicants->father_annual_income != "") {echo $applicants->father_annual_income;} else {echo "--";}?></p>
                </div>
            </div>
          
              
        </div>


 

      </div>
</div>

<div class="container">

          <div >
            
      <div class="row">
                        <h4 class="pagetitleh2">Student Address Details</h4>

             <div class="col-md-3 col-lg-3 col-sm-3">
                <div class="form-group">

                  <label><b>State</b></label>
                  <p><?php echo $applicants->state; ?></p>
                </div>
            </div>
            <div class="col-md-3 col-lg-3 col-sm-3">
              <div class="form-group">
                  <label><b>District</b></label>
                  <p><?php if ($applicants->District != "") {echo $applicants->District;} else {echo "--";}?></p>
              </div>
            </div>
       
              <div class="col-md-3 col-lg-3 col-sm-3">
                  <div class="form-group">
                      <label><b>Address Line 1</b></label>
                      <p><?php echo $applicants->address_line_1; ?></p>
                  </div>
              </div>
      
              
              <div class="col-md-3 col-lg-3 col-sm-3">
                  <div class="form-group">
                      <label><b>Address Line 2</b></label>
                      <p><?php echo $applicants->address_line_2; ?></p>
                  </div>
              </div>
             <div class="col-md-3 col-lg-3 col-sm-3">
                <div class="form-group">
                  <label><b>pincode</b></label>
                  <p><?php if ($applicants->pincode != "") {echo $applicants->pincode;} else {echo "--";}?></p>
                </div>
            </div>
             <div class="col-md-12 col-lg-12 col-sm-12">
                <div class="form-group">
                  <label><b>Is Permanent Address Same As Address For Correspondence?</b></label>
                  <p><?php if ($applicants->is_peradd_same != "") {echo $applicants->is_peradd_same;} else {echo "--";}?></p>
                </div>
            </div>
            
              
        </div>

<?php if ($applicants->is_peradd_same != "No"){ ?>
       <div class="row">


             <div class="col-md-3 col-lg-3 col-sm-3">
                <div class="form-group">

                  <label><b>State</b></label>
                  <p><?php echo $applicants->per_state; ?></p>
                </div>
            </div>
            <div class="col-md-3 col-lg-3 col-sm-3">
              <div class="form-group">
                  <label><b>District</b></label>
                  <p><?php if ($applicants->per_District != "") {echo $applicants->per_District;} else {echo "--";}?></p>
              </div>
            </div>
          
  
              <div class="col-md-3 col-lg-3 col-sm-3">
                  <div class="form-group">
                      <label><b>Address Line 1</b></label>
                      <p><?php echo $applicants->per_address_line_1; ?></p>
                  </div>
              </div>
      
              
              <div class="col-md-3 col-lg-3 col-sm-3">
                  <div class="form-group">
                      <label><b>Address Line 2</b></label>
                      <p><?php echo $applicants->per_address_line_2; ?></p>
                  </div>
              </div>
             <div class="col-md-3 col-lg-3 col-sm-3">
                <div class="form-group">
                  <label><b>pincode</b></label>
                  <p><?php if ($applicants->per_pincode != "") {echo $applicants->per_pincode;} else {echo "--";}?></p>
                </div>
            </div>
  
              
        </div>
      
<?php } ?>



      </div>
</div>

<div class="container">

          <div >
            <div class="row">
              <h4 class="pagetitleh2">Educational Details</h4>
                   <h6 class="pagetitleh2">• 10th Academic Details</h6>

    <div class="col-md-2 col-lg-2 col-sm-2">
                  <div class="form-group">
                      <label><b>10TH</b></label>
                  </div>
              </div>
              
              <div class="col-md-2 col-lg-2 col-sm-2">
                  <div class="form-group">
                      <label><b>Institute Name</b></label>
                      <p><?php echo $applicants->institute_name; ?></p>
                  </div>
              </div>
             <div class="col-md-2 col-lg-2 col-sm-2">
                <div class="form-group">
                  <label><b>Board</b></label>
                  <p><?php if ($applicants->tenth_board != "") {echo $applicants->tenth_board;} else {echo "--";}?></p>
                </div>
            </div>
             <div class="col-md-2 col-lg-2 col-sm-2">
                <div class="form-group">
                  <label><b>Passing Year</b></label>
                  <p><?php if ($applicants->tenth_year_passing != "") {echo $applicants->tenth_year_passing;} else {echo "--";}?></p>
                </div>
            </div>
               <div class="col-md-2 col-lg-2 col-sm-2">
                  <div class="form-group">
                      <label><b>Marking Scheme</b></label>
                      <p><?php echo $applicants->tenth_marking_scheme; ?></p>
                  </div>
              </div>
                  <div class="col-md-2 col-lg-2 col-sm-2">
                  <div class="form-group">
                      <label><b>Obtained Marks</b></label>
                      <p><?php echo $applicants->tenth_obtained_marks; ?></p>
                  </div>
              </div>
        </div>
        <div class="row">
            <div class="col-md-12 col-lg-12 col-sm-12">
                  <div class="form-group">
                      <label><b>Have You Done 12th</b></label>
                      <p><?php echo $applicants->twelev_yes_no; ?></p>
                  </div>
              </div>
              
        </div>
  <div class="row">
                   <h6 class="pagetitleh2">• 12th Academic Details</h6>

    <div class="col-md-2 col-lg-2 col-sm-2">
                  <div class="form-group">
                      <label><b>12TH</b></label>
                  </div>
              </div>
              
              <div class="col-md-2 col-lg-2 col-sm-2">
                  <div class="form-group">
                      <label><b>Institute Name</b></label>
                      <p><?php echo $applicants->twelev_institute_name; ?></p>
                  </div>
              </div>
             <div class="col-md-2 col-lg-2 col-sm-2">
                <div class="form-group">
                  <label><b>Board</b></label>
                  <p><?php if ($applicants->twelev_board != "") {echo $applicants->twelev_board;} else {echo "--";}?></p>
                </div>
            </div>
             <div class="col-md-2 col-lg-2 col-sm-2">
                <div class="form-group">
                  <label><b>Passing Year</b></label>
                  <p><?php if ($applicants->twelev_year_passing != "") {echo $applicants->twelev_year_passing;} else {echo "--";}?></p>
                </div>
            </div>
               <div class="col-md-2 col-lg-2 col-sm-2">
                  <div class="form-group">
                      <label><b>Marking Scheme</b></label>
                      <p><?php echo $applicants->twelev_marking_scheme; ?></p>
                  </div>
              </div>
                  <div class="col-md-2 col-lg-2 col-sm-2">
                  <div class="form-group">
                      <label><b>Obtained Marks</b></label>
                      <p><?php echo $applicants->twelev_obtained_marks; ?></p>
                  </div>
              </div>
        </div>
      </div>
</div>


<div class="container">

          <div >
            <div class="row">
              <h4 class="pagetitleh2">Documents Details</h4>

                  <div class="col-md-6 p-2">
                    <div class="form-group">
                      <label><?php echo $this->lang->line('student_photo'); ?>*</label>
                      <?php if (!empty($applicants->image)): ?>   
                      <br>
                      <img src="<?php echo base_url($applicants->image); ?>" alt="Student Photo" width="100">
                      <?php else: ?>
                      <div><input class="filestyle form-control" type='file' name='image' id="image" size='20' required /></div>
                      <?php endif; ?>
                      <span class="text-danger"><?php echo form_error('image'); ?></span>
                    </div>
                  </div>
                  
                  <!--<div class="col-md-6 p-2">-->
                  <!--  <div class="form-group">-->
                  <!--    <label>Student’s Aadhaar Card*</label>-->
                  <!--    <?php if ($applicants->document): ?>-->
                  <!--                          <br>-->

                  <!--    <img src="<?php echo base_url($applicants->document); ?>" alt="Student’s Aadhaar Card" width="100">-->
                  <!--    <?php else: ?>-->
                  <!--    <input id="document" name="document" type="file" class="form-control filestyle" required />-->
                  <!--    <?php endif; ?>-->
                  <!--    <span class="text-danger"><?php echo form_error('document'); ?></span>-->
                  <!--  </div>-->
                  <!--</div>-->
                  
                  
                  
                      <div class="col-md-6 p-2">
    <div class="form-group">
        <label><b>Student’s Aadhaar Card*</b></label>
        <br>
        <?php if (!empty($applicants->document)): ?>
            <?php $extension = pathinfo($applicants->document, PATHINFO_EXTENSION); ?>
            <?php if (strtolower($extension) === 'pdf'): ?>
                <a href="<?php echo base_url($applicants->document); ?>" download>Download Adhar card</a>
            <?php else: ?>
                <img src="<?php echo base_url($applicants->document); ?>" alt="Adhar card Not Uploded" width="100">
            <?php endif; ?>
        <?php else: ?>
            <p>10th Marksheet Not Uploaded</p>
        <?php endif; ?>
    </div>
</div> 
                  
                  
                  
                  
                      <div class="col-md-6 p-2">
    <div class="form-group">
        <label><b>10th Marksheet*</b></label>
        <br>
        <?php if (!empty($applicants->tenth_marksheet)): ?>
            <?php $extension = pathinfo($applicants->tenth_marksheet, PATHINFO_EXTENSION); ?>
            <?php if (strtolower($extension) === 'pdf'): ?>
                <a href="<?php echo base_url($applicants->tenth_marksheet); ?>" download>Download 10th Marksheet</a>
            <?php else: ?>
                <img src="<?php echo base_url($applicants->tenth_marksheet); ?>" alt="10th Marksheet Not Uploded" width="100">
            <?php endif; ?>
        <?php else: ?>
            <p>10th Marksheet Not Uploaded</p>
        <?php endif; ?>
    </div>
</div>    
                  
                  
                  
         <div class="col-md-6">
    <div class="form-group">
        <label><b>12th Marksheet*</b></label>
        <br>
        <?php if (!empty($applicants->twelev_marksheet)): ?>
            <?php $extension = pathinfo($applicants->twelev_marksheet, PATHINFO_EXTENSION); ?>
            <?php if (strtolower($extension) === 'pdf'): ?>
                <a href="<?php echo base_url($applicants->twelev_marksheet); ?>" download>Download 12th Marksheet</a>
            <?php else: ?>
                <img src="<?php echo base_url($applicants->twelev_marksheet); ?>" alt="12th Marksheet" width="100">
            <?php endif; ?>
        <?php else: ?>
            <p>12th Marksheet Not Uploaded</p>
        <?php endif; ?>
        <span class="text-danger"><?php echo form_error('twelev_marksheet'); ?></span>
    </div>
</div>
                  
                 <div class="col-md-6 p-2">
    <div class="form-group">
        <label><b>Student Signature</b></label>
        <br>
        <?php if (!empty($applicants->student_signature)): ?>
            <?php $extension = pathinfo($applicants->student_signature, PATHINFO_EXTENSION); ?>
            <?php if (strtolower($extension) === 'pdf'): ?>
                <a href="<?php echo base_url($applicants->student_signature); ?>" download>Download Student Signature</a>
            <?php else: ?>
                <img src="<?php echo base_url($applicants->student_signature); ?>" alt="12th Marksheet" width="100">
            <?php endif; ?>
        <?php else: ?>
            <p>Student Signature Not Uploaded</p>
        <?php endif; ?>
    </div>
</div>


    <div class="col-md-6 p-2">
    <div class="form-group">
        <label><b>Physical Fitness certificate</b></label>
        <br>
        <?php if (!empty($applicants->fitness_certificate)): ?>
            <?php $extension = pathinfo($applicants->fitness_certificate, PATHINFO_EXTENSION); ?>
            <?php if (strtolower($extension) === 'pdf'): ?>
                <a href="<?php echo base_url($applicants->fitness_certificate); ?>" download>Download Physical Fitness certificate</a>
            <?php else: ?>
                <img src="<?php echo base_url($applicants->fitness_certificate); ?>" alt="Physical Fitness certificate Not Uploded" width="100">
            <?php endif; ?>
        <?php else: ?>
            <p>Physical Fitness certificate Not Uploaded</p>
        <?php endif; ?>
    </div>
</div>

        <?php if($applicants->category_id !=3){ ?>

           <div class="col-md-6 p-2">
    <div class="form-group">
        <label><b>Caste Certificate*</b></label>
        <br>
        <?php if (!empty($applicants->cast_certificate)): ?>
            <?php $extension = pathinfo($applicants->cast_certificate, PATHINFO_EXTENSION); ?>
            <?php if (strtolower($extension) === 'pdf'): ?>
                <a href="<?php echo base_url($applicants->cast_certificate); ?>" download>Download Caste Certificate</a>
            <?php else: ?>
                <img src="<?php echo base_url($applicants->cast_certificate); ?>" alt="Caste Certificate Not Uploded" width="100">
            <?php endif; ?>
        <?php else: ?>
            <p>Caste Certificate Not Uploaded</p>
        <?php endif; ?>
    </div>
</div>
<?php } ?>
                   
                   
<?php if($applicants->disabled =='Yes'){ ?>
           <div class="col-md-6 p-2">
    <div class="form-group">
        <label><b>PWD Certificate *</b></label>
        <br>
        <?php if (!empty($applicants->pwd_certificate)): ?>
            <?php $extension = pathinfo($applicants->pwd_certificate, PATHINFO_EXTENSION); ?>
            <?php if (strtolower($extension) === 'pdf'): ?>
                <a href="<?php echo base_url($applicants->pwd_certificate); ?>" download>Download PWD Certificate</a>
            <?php else: ?>
                <img src="<?php echo base_url($applicants->pwd_certificate); ?>" alt="PWD Certificate Not Uploded" width="100">
            <?php endif; ?>
        <?php else: ?>
            <p>PWD Certificate Not Uploaded</p>
        <?php endif; ?>
    </div>
</div>
<?php } ?>  
                  
                  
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
                      <input id="firstname" name="firstname" placeholder="" type="text" class="form-control"  
                        value="<?php echo $applicants->firstname ? $applicants->firstname : set_value('firstname');?>" 
                        autocomplete="off" readonly />
                      <span class="text-danger"><?php echo form_error('firstname'); ?></span>
                    </div>
                  </div>
                  <div class="col-md-6 p-2">
                    <div class="form-group">
                      <label><?php echo $this->lang->line('father_name'); ?></label>
                      <input id="father_name" name="father_name" placeholder="" type="text" class="form-control"  
                        value="<?php echo $applicants->father_name ? $applicants->father_name : set_value('father_name');?>" 
                        autocomplete="off" readonly />
                      <span class="text-danger"><?php echo form_error('father_name'); ?></span>
                    </div>
                  </div>

                  <div class="col-md-6 p-2">
                    <div class="form-group">
                      <label><?php echo $this->lang->line('submit_date'); ?></label>
                      <input id="submit_date" name="submit_date" placeholder="" type="text" class="form-control"  
                        value="<?php echo $applicants->submit_date ? $applicants->submit_date : date('Y-m-d');?>" 
                        autocomplete="off" readonly />
                      <span class="text-danger"><?php echo form_error('submit_date'); ?></span>
                    </div>
                  </div>
                </div>
            </div>
      </div>
      </div>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>

          <script>
// function downloadPDF() {
//     var element = document.getElementById('printcontent');
//     html2canvas(element, {
//         onrendered: function(canvas) {
//             var imgData = canvas.toDataURL('image/png');
//             var pdf = new jsPDF('p', 'mm', 'a4');

//             // Adjust the margins and image scaling
//             var imgWidth = 210; // Width of A4 in mm
//             var pageHeight = 295; // Height of A4 in mm
//             var imgHeight = canvas.height * imgWidth / canvas.width;
//             var heightLeft = imgHeight;

//             var position = 0;

//             pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
//             heightLeft -= pageHeight;

//             while (heightLeft >= 0) {
//                 position = heightLeft - imgHeight;
//                 pdf.addPage();
//                 pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
//                 heightLeft -= pageHeight;
//             }
//             pdf.save('application-form.pdf');
//         }
//     });
// }

document.addEventListener("DOMContentLoaded", function() {
    document.getElementById('downloadBtn').addEventListener('click', function() {
        var element = document.getElementById('printcontent');

        html2pdf()
            .from(element)
            .save('application_form.pdf');
    });
});
    </script>
    
      
