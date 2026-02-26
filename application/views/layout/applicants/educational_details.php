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
                    <li class="active" id="educational"><strong class="d-none d-sm-inline">Educational Details</strong></li>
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
           
          </fieldset>
           <fieldset>
		            <div class="form-card  m-2">
		              <div class="row p-2" >
                    <div class="col-lg-10 col-sm-10 col-md-10">
		                  <h2 class="fs-title">Educational Details</h2>
		                </div>
                    <div class="col-lg-2 col-sm-10 col-md-2">
		                  <h2 class="steps"> Step 4 - 7 </h2>
		                </div>
		              </div>
		              <form action="<?php echo base_url("Welcome/educational_details"); ?>" method="post">
		                <div class="row  p-4">
		              <?php if ($applicants->specialization != 'PG Diploma in VLSI and Embedded Systems'  && $applicants->specialization != 'PG Diploma in System on Chip Design and Verification') { ?>
		                <span style="font-size: 15px !important; font-weight: bold; !important">&#8226; 10th Academic Details</span>
		                
		                <div class="table-responsive mt-2">
  <table class="table table-bordered">
    <thead>
      <tr>
        <th></th>
        <th>School/Institute Name</th>
        <th>Board/University</th>
        <th>Year of Passing</th>
        <th>Marking Scheme</th>
        <th>Obtained CGPA / Percentage</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>10th*</td>
        <td>
          <div class="form-group">
            <input id="institute_name" name="institute_name" placeholder="" type="text" class="form-control" value="<?php echo $applicants->institute_name ? $applicants->institute_name : set_value('institute_name');?>" required autocomplete="off"/>
            <span class="text-danger"><?php echo form_error('institute_name'); ?></span>
          </div>
        </td>
        <td>
          <div class="form-group">
            <input id="tenth_board" name="tenth_board" placeholder="" type="text" class="form-control" value="<?php echo $applicants->tenth_board ? $applicants->tenth_board : set_value('tenth_board');?>" required autocomplete="off"/>
            <span class="text-danger"><?php echo form_error('tenth_board'); ?></span>
          </div>
        </td>
        <td>
          <div class="form-group">
            <input id="tenth_year_passing" name="tenth_year_passing" placeholder="" type="text" class="form-control" value="<?php echo $applicants->tenth_year_passing ? $applicants->tenth_year_passing : set_value('tenth_year_passing');?>" required autocomplete="off"/>
            <span class="text-danger"><?php echo form_error('tenth_year_passing'); ?></span>
          </div>
        </td>
        <td>
          <div class="form-group">
            <select id="tenth_marking_scheme" name="tenth_marking_scheme" class="form-control" required>
              <option value="Percentage" <?php echo ($applicants->tenth_marking_scheme== 'Percentage') ? 'selected' : ''; ?>>Percentage</option>
              <option value="CGPA" <?php echo ($applicants->tenth_marking_scheme == 'Dr') ? 'selected' : ''; ?>>CGPA</option>
            </select>
            <span class="text-danger"><?php echo form_error('tenth_marking_scheme'); ?></span>
          </div>
        </td>
        <td>
          <div class="form-group">
            <input id="tenth_obtained_marks" name="tenth_obtained_marks" placeholder="" type="text" class="form-control" value="<?php echo $applicants->tenth_obtained_marks ? $applicants->tenth_obtained_marks : set_value('tenth_obtained_marks');?>" required autocomplete="off"/>
            <span class="text-danger"><?php echo form_error('tenth_obtained_marks'); ?></span>
          </div>
        </td>
      </tr>
    </tbody>
  </table>
</div>
		                  <?php } ?>
		                  
		                    <?php if ($applicants->specialization != 'PG Diploma in VLSI and Embedded Systems'  && $applicants->specialization != 'PG Diploma in System on Chip Design and Verification') { ?>
		                    <?php if (($applicants->specialization == 'Diploma in Electronics Production & Maintenance (Lateral Entry)' || $applicants->specialization == 'B.Tech (Electronic Engineering)' || $applicants->specialization == 'B.Tech (Electronic Engineering)-Lateral Entry' || $applicants->specialization == 'M.Tech (Electronics Design and Technology)' || $applicants->specialization == 'M.Tech (Electronics Design and Technology)-Part Time'|| $applicants->specialization == 'PhD (Electronics Engineering)')) { ?>
		                  <!--<div class="form-group col-md-12 m-2">-->
		                    <label style="font-size: 15px !important; font-weight: bold; !important" class="mt-4">&#8226; After 10th Qualification? *</label>
		                   <div class="radio-group">
		  <label class="radio-inline">
		    <input type="radio" name="twelev_yes_no" <?php echo ($applicants->twelev_yes_no == "Yes") ? "checked" : ""; ?> value="Yes"> 12th
		  </label>
		  <label class="radio-inline">
		    <input type="radio" name="twelev_yes_no" <?php echo ($applicants->twelev_yes_no == "No") ? "checked" : ""; ?> value="No"> Diploma
		  </label>
		  <label class="radio-inline">
		    <input type="radio" name="twelev_yes_no" <?php echo ($applicants->twelev_yes_no == "Both") ? "checked" : ""; ?> value="Both"> Both
		  </label>
		  <span class="text-danger"><?php echo form_error('twelev_yes_no'); ?></span>
		</div>

		                  <!--</div>-->
		                  <div id="twelev_academic_details">
		                  <span style="font-size: 15px bold !important; font-weight: bold; !important" class="mt-4">&#8226; 12th Academic Details</span>
		                  		                <div class="table-responsive mt-2">

  <table class="table table-bordered">
		                    <thead>
		                      <tr>
		                        <th></th>
		                        <th>School/Institute Name</th>
		                        <th>Board/University</th>                        
		                        <th>Stream</th>
		                        <th>Year of Passing</th>
		                        <th>Marking Scheme</th>
		                        <th>Result Status</th>
		                        <th>Obtained CGPA / Percentage</th>
		                      </tr>
		                    </thead>
		                    <tbody>
		                      <tr>
		                        <td> 12th*</td>
		                        <td>
		                          <div class="form-group">
		                            <input id="twelev_institute_name" name="twelev_institute_name" placeholder="" type="text" class="form-control" value="<?php echo $applicants->twelev_institute_name ? $applicants->institute_name : set_value('twelev_institute_name');?>"  autocomplete="off"/>
		                            <span class="text-danger"><?php echo form_error('twelev_institute_name'); ?></span>
		                          </div>
		                        </td>
		                        <td>
		                          <div class="form-group">
		                            <input id="twelev_board" name="twelev_board" placeholder="" type="text" class="form-control" value="<?php echo $applicants->twelev_board ? $applicants->twelev_board : set_value('twelev_board');?>"  autocomplete="off"/>
		                            <span class="text-danger"><?php echo form_error('twelev_board'); ?></span>
		                          </div>
		                        </td>
		                        <td>
		                          <div class="form-group">
		                            <select id="twelev_stream" name="twelev_stream" class="form-control">
		                              <option value="" selected disabled>Select</option> 
		                              <option value="Arts" <?php echo ($applicants->twelev_stream == 'Arts') ? 'selected' : ''; ?>>Arts</option>
		                              <option value="Commerce" <?php echo ($applicants->twelev_stream == 'Commerce') ? 'selected' : ''; ?>>Commerce</option>
		                              <option value="Science" <?php echo ($applicants->twelev_stream == 'Science') ? 'selected' : ''; ?>>Science</option>
		                            <option value="Other" <?php echo ($applicants->twelev_stream == 'Other') ? 'selected' : ''; ?>>Other</option>

		                            </select>
		                            <span class="text-danger"><?php echo form_error('twelev_stream'); ?></span>
		                          </div>
		                        </td>
		                        <td>
		                          <div class="form-group">
		                            <input id="twelev_year_passing" name="twelev_year_passing" placeholder="" type="number" class="form-control" value="<?php echo $applicants->tenth_year_passing ? $applicants->twelev_year_passing : set_value('twelev_year_passing');?>"  autocomplete="off"/>
		                            <span class="text-danger"><?php echo form_error('twelev_year_passing'); ?></span>
		                          </div>
		                        </td>
		                        <td>
		                          <div class="form-group">
		                            <select id="twelev_marking_scheme" name="twelev_marking_scheme" class="form-control" >
		                              <option value="Percentage" <?php echo ($applicants->twelev_marking_scheme == 'Percentage') ? 'selected' : ''; ?>>Percentage</option>
		                              <option value="CGPA" <?php echo ($applicants->twelev_marking_scheme == 'Dr') ? 'selected' : ''; ?>>CGPA</option>
		                            </select>
		                            <span class="text-danger"><?php echo form_error('twelev_marking_scheme'); ?></span>
		                          </div>
		                        </td>
		                             <td>
		                          <div class="form-group">
		                            <select id="twelev_result_status" name="twelev_result_status" class="form-control" >
		                              <option value="" selected disabled>Select</option> 
		                              <option value="Awaited" <?php echo ($applicants->twelev_result_status == 'Awaited') ? 'selected' : ''; ?>>Awaited</option>
		                              <option value="Declared" <?php echo ($applicants->twelev_result_status == 'Declared') ? 'selected' : ''; ?>>Declared</option>

		                            </select>
		                            <span class="text-danger"><?php echo form_error('twelev_result_status'); ?></span>
		                          </div>
		                        </td>
		                        <td>
		                          <div class="form-group">
		                            <input id="twelev_obtained_marks" name="twelev_obtained_marks" placeholder="" type="text" class="form-control" value="<?php echo $applicants->twelev_obtained_marks ? $applicants->twelev_obtained_marks : set_value('twelev_obtained_marks');?>"  autocomplete="off"/>
		                            <span class="text-danger"><?php echo form_error('twelev_obtained_marks'); ?></span>
		                          </div>
		                        </td>
		                      </tr>
		                      <!-- Additional rows as needed -->
		                    </tbody>
		                  </table>
		                  </div>
                        		      <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Physics% *</label>
                                    <input id="physics" name="physics" placeholder="" type="number" class="form-control" value="<?php echo $applicants->physics ? $applicants->physics : set_value('physics');?>"  autocomplete="off" onchange="calculateAverage()"/>
                                    <span class="text-danger"><?php echo form_error('physics'); ?></span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Chemistry% *</label>
                                    <input id="chemistry" name="chemistry" placeholder="" type="number" class="form-control" value="<?php echo $applicants->chemistry ? $applicants->chemistry : set_value('chemistry');?>"  autocomplete="off" onchange="calculateAverage()"/>
                                    <span class="text-danger"><?php echo form_error('chemistry'); ?></span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Mathematics% *</label>
                                    <input id="maths" name="maths" placeholder="" type="number" class="form-control" value="<?php echo $applicants->maths ? $applicants->maths : set_value('maths');?>"  autocomplete="off" onchange="calculateAverage()"/>
                                    <span class="text-danger"><?php echo form_error('maths'); ?></span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Average% *</label>
                                    <input id="avarage" name="avarage" placeholder="" type="number" class="form-control" value="<?php echo $applicants->avarage ? $applicants->avarage : set_value('avarage');?>" autocomplete="off" readonly/>
                                    <span class="text-danger"><?php echo form_error('avarage'); ?></span>
                                </div>
                            </div>
                        </div>
		                                    </div>

		                  <?php } ?>
		                  
		                  
		          <?php if ($applicants->specialization == 'B.Tech (Electronic Engineering)' ||$applicants->specialization == 'Diploma in Electronics Production & Maintenance (Lateral Entry)'||$applicants->specialization == 'B.Tech (Electronic Engineering)-Lateral Entry' || $applicants->specialization == 'PhD (Electronics Engineering)'|| $applicants->specialization == 'M.Tech (Electronics Design and Technology)' || $applicants->specialization == 'M.Tech (Electronics Design and Technology)-Part Time' || $applicants->specialization == 'PhD (Electronics Engineering)' ) { ?>
      <div id="diploma_academic_details">                             

    <span style="font-size: 15px bold !important; font-weight: bold; !important" class="mt-4">&#8226; Diploma Academic Details</span>
    <table class="table mt-2" border="1">
    <thead>
        <tr>
            <th></th>
            <th>Institute Name</th>
            <th>Board/University</th>
            <th>Branch</th>
            <th>Year of Passing</th>
            <th>Marking Scheme</th>
            <th>Result Status</th>
            <th>Obtained CGPA / Percentage</th>
        </tr>
    </thead>
    <tbody>
        <!-- Row for each educational record -->
         <tr>
                        <td></td>
                        <td>
                          <div class="form-group">
                            <input id="firstyear_institute_name" name="firstyear_institute_name" placeholder="" type="text" class="form-control" value="<?php echo $applicants->firstyear_institute_name ? $applicants->firstyear_institute_name : set_value('graduation_institute_name');?>" autocomplete="off"/>
                            <span class="text-danger"><?php echo form_error('firstyear_institute_name'); ?></span>
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <input id="firstyear_board" name="firstyear_board" placeholder="" type="text" class="form-control" value="<?php echo $applicants->firstyear_board ? $applicants->firstyear_board : set_value('firstyear_board');?>" autocomplete="off"/>
                            <span class="text-danger"><?php echo form_error('firstyear_board'); ?></span>
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <input id="firstyear_stream" name="firstyear_stream" placeholder="" type="text" class="form-control" value="<?php echo $applicants->firstyear_stream ? $applicants->firstyear_stream : set_value('firstyear_stream');?>" autocomplete="off"/>
                            <span class="text-danger"><?php echo form_error('firstyear_stream'); ?></span>
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <input id="first_year_passing" name="first_year_passing" placeholder="" type="text" class="form-control" value="<?php echo $applicants->first_year_passing ? $applicants->first_year_passing : set_value('first_year_passing');?>" autocomplete="off"/>
                            <span class="text-danger"><?php echo form_error('first_year_passing'); ?></span>
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <select id="firstyear_marking_scheme" name="firstyear_marking_scheme" class="form-control" >
                              <option value="Percentage" <?php echo ($applicants->firstyear_marking_scheme == 'Percentage') ? 'selected' : ''; ?>>Percentage</option>
                              <option value="CGPA" <?php echo ($applicants->firstyear_marking_scheme == 'CGPA') ? 'selected' : ''; ?>>CGPA</option>
                            </select>
                            <span class="text-danger"><?php echo form_error('firstyear_marking_scheme'); ?></span>
                          </div>
                        </td>
                               <td>
                          <div class="form-group">
                            <select id="firstyear_result_status" name="firstyear_result_status" class="form-control" >
                              <option value="" selected>Select</option> 
                              <option value="Awaited" <?php echo ($applicants->firstyear_result_status == 'Awaited') ? 'selected' : ''; ?>>Awaited</option>
                              <option value="Declared" <?php echo ($applicants->firstyear_result_status == 'Declared') ? 'selected' : ''; ?>>Declared</option>

                            </select>
                            <span class="text-danger"><?php echo form_error('firstyear_result_status'); ?></span>
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <input id="firstyear_obtained_marks" name="firstyear_obtained_marks" placeholder="" type="text" class="form-control" value="<?php echo $applicants->firstyear_obtained_marks ? $applicants->firstyear_obtained_marks : set_value('firstyear_obtained_marks');?>" autocomplete="off"/>
                            <span class="text-danger"><?php echo form_error('firstyear_obtained_marks'); ?></span>
                          </div>
                        </td>
                      </tr>
    </tbody>
</table>

  <div class="row">
    <div class="col-md-3">
        <div class="form-group">
            <label>1st Year % *</label>
            <input id="diploma_firstyear_per" name="diploma_firstyear_per" placeholder="" type="number" class="form-control" value="<?php echo $applicants->diploma_firstyear_per ? $applicants->diploma_firstyear_per : set_value('diploma_firstyear_per');?>"  autocomplete="off" onchange="calculateDiplomaAverage()"/>
            <span class="text-danger"><?php echo form_error('diploma_firstyear_per'); ?></span>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>2nd Year % *</label>
            <input id="diploma_second_per" name="diploma_second_per" placeholder="" type="number" class="form-control" value="<?php echo $applicants->diploma_second_per ? $applicants->diploma_second_per : set_value('diploma_second_per');?>"  autocomplete="off" onchange="calculateDiplomaAverage()"/>
            <span class="text-danger"><?php echo form_error('diploma_second_per'); ?></span>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>3rd Year % *</label>
            <input id="diploma_third_per" name="diploma_third_per" placeholder="" type="number" class="form-control" value="<?php echo $applicants->diploma_third_per ? $applicants->diploma_third_per : set_value('diploma_third_per');?>"  autocomplete="off" onchange="calculateDiplomaAverage()"/>
            <span class="text-danger"><?php echo form_error('diploma_third_per'); ?></span>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>Average % *</label>
            <input id="diploma_avg_per" name="diploma_avg_per" placeholder="" type="number" class="form-control" value="<?php echo $applicants->diploma_avg_per ? $applicants->diploma_avg_per : set_value('diploma_avg_per');?>"  autocomplete="off" readonly/>
            <span class="text-danger"><?php echo form_error('diploma_avg_per'); ?></span>
        </div>
    </div>
</div>

</div>
<?php } ?>      
<?php } ?>      
                  
		     		              <?php if ($applicants->specialization != 'PG Diploma in VLSI and Embedded Systems'  && $applicants->specialization != 'PG Diploma in System on Chip Design and Verification') { ?>

                  <?php if ($applicants->specialization == 'M.Tech (Electronics Design and Technology)' || $applicants->specialization == 'M.Tech (Electronics Design and Technology)-Part Time' || $applicants->specialization == 'PhD (Electronics Engineering)' 
                  || $applicants->specialization == 'PG Diploma in VLSI and Embedded Systems'  || $applicants->specialization == 'PG Diploma in System on Chip Design and Verification') { ?>

                  <span class="mt-4" style="font-size: 15px bold !important; font-weight: bold; !important">&#8226; B.E/B.Tech Academic Details</span>
                  <table class="table mt-2" border="1">
                    <thead>
                      <tr>
                        <th></th>
                        <th>Institute Name</th>
                        <th>Board/University</th>
                        <th>Branch</th>
                        <th>Year of Passing</th>
                        <th>Marking Scheme</th>
                        <th>Obtained CGPA / Percentage</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>B.E/B.Tech</td>
                        <td>
                          <div class="form-group">
                            <input id="btech_institute_name" name="btech_institute_name" placeholder="" type="text" class="form-control" value="<?php echo $applicants->btech_institute_name ? $applicants->btech_institute_name : set_value('btech_institute_name');?>" autocomplete="off"/>
                            <span class="text-danger"><?php echo form_error('btech_institute_name'); ?></span>
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <input id="btech_board" name="btech_board" placeholder="" type="text" class="form-control" value="<?php echo $applicants->btech_board ? $applicants->btech_board : set_value('btech_board');?>" autocomplete="off"/>
                            <span class="text-danger"><?php echo form_error('btech_board'); ?></span>
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <input id="btech_stream" name="btech_stream" placeholder="" type="text" class="form-control" value="<?php echo $applicants->btech_stream ? $applicants->btech_stream : set_value('btech_stream');?>" autocomplete="off"/>
                            <span class="text-danger"><?php echo form_error('btech_stream'); ?></span>
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <input id="btech_passing" name="btech_passing" placeholder="" type="number" class="form-control" value="<?php echo $applicants->btech_passing ? $applicants->btech_passing : set_value('btech_passing');?>" autocomplete="off"/>
                            <span class="text-danger"><?php echo form_error('btech_passing'); ?></span>
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <select id="btech_marking_scheme" name="btech_marking_scheme" class="form-control" required>
                              <option value="Percentage" <?php echo ($applicants->btech_marking_scheme == 'Percentage') ? 'selected' : ''; ?>>Percentage</option>
                              <option value="CGPA" <?php echo ($applicants->btech_marking_scheme == 'CGPA') ? 'selected' : ''; ?>>CGPA</option>
                            </select>
                            <span class="text-danger"><?php echo form_error('btech_marking_scheme'); ?></span>
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <input id="btech_obtained_marks" name="btech_obtained_marks" placeholder="" type="text" class="form-control" value="<?php echo $applicants->btech_obtained_marks ? $applicants->btech_obtained_marks : set_value('btech_obtained_marks');?>" autocomplete="off"/>
                            <span class="text-danger"><?php echo form_error('btech_obtained_marks'); ?></span>
                          </div>
                        </td>
                      </tr>
                
                    </tbody>
                  </table>
 
                <?php if ($applicants->specialization == 'M.Tech (Electronics Design and Technology)' || $applicants->specialization == 'PhD (Electronics Engineering)' || $applicants->specialization == 'PG Diploma in VLSI and Embedded Systems'  || $applicants->specialization == 'PG Diploma in System on Chip Design and Verification')  { ?>

                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Gate Score </label>
                        <input id="gate_score" name="" placeholder="" type="number" class="form-control"  value="<?php echo $applicants->gate_score ? $applicants->gate_score : set_value('gate_score');?>" autocomplete="off"/>
                        <span class="text-danger"><?php echo form_error('gate_score'); ?></span>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Gate Score Valid Upto </label>
                        <input id="gate_score_validity" name="" placeholder="" type="number" class="form-control"  value="<?php echo $applicants->gate_score_validity ? $applicants->gate_score_validity : set_value('gate_score_validity');?>" autocomplete="off"/>
                        <span class="text-danger"><?php echo form_error('gate_score_validity'); ?></span>
                      </div>
                    </div>
                  </div>
                  
                  
                                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>UGC-NET Score</label>
                        <input id="gate_score" name="" placeholder="" type="number" class="form-control"  value="<?php echo $applicants->gate_score ? $applicants->gate_score : set_value('gate_score');?>" autocomplete="off"/>
                        <span class="text-danger"><?php echo form_error('gate_score'); ?></span>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-group">
                        <label>UGC-NET Score Valid Upto </label>
                        <input id="gate_score" name="" placeholder="" type="number" class="form-control"  value="<?php echo $applicants->gate_score ? $applicants->gate_score : set_value('gate_score');?>" autocomplete="off"/>
                        <span class="text-danger"><?php echo form_error('gate_score'); ?></span>
                      </div>
                    </div>
                  </div>
                <?php } ?>

        <?php if ($applicants->specialization == 'PhD (Electronics Engineering)' ||  
        $applicants->specialization =='M.Tech (Electronics Design and Technology)-Part Time' || $applicants->specialization == 'PG Diploma in VLSI and Embedded Systems'  || $applicants->specialization == 'PG Diploma in System on Chip Design and Verification')  { ?>
 
                <span class="mt-4" style="font-size: 15px bold !important; font-weight: bold; !important">&#8226; Working Professionals</span>
                  <table class="table mt-2" border="1">
                    <thead>
                      <tr>
                        <th></th>
                        <th>Company Name</th>
                        <th>Company Address</th>
                        <th>Designation</th>
                        <th>Department</th>
                        <th>Experience(Years)</th>
                        <th>Salary(LPA)</th>
                        <th>Job Type</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td></td>
                        <td>
                          <div class="form-group">
                            <input id="wp_company_name" name="wp_company_name" placeholder="" type="text" class="form-control" value="<?php echo $applicants->wp_company_name ? $applicants->wp_company_name : set_value('wp_company_name');?>" autocomplete="off"/>
                            <span class="text-danger"><?php echo form_error('wp_company_name'); ?></span>
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <input id="wp_company_address" name="wp_company_address" placeholder="" type="text" class="form-control" value="<?php echo $applicants->wp_company_address ? $applicants->wp_company_address : set_value('wp_company_address');?>" autocomplete="off"/>
                            <span class="text-danger"><?php echo form_error('wp_company_address'); ?></span>
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <input id="wp_designation" name="wp_designation" placeholder="" type="text" class="form-control" value="<?php echo $applicants->wp_designation ? $applicants->wp_designation : set_value('wp_designation');?>" autocomplete="off"/>
                            <span class="text-danger"><?php echo form_error('wp_designation'); ?></span>
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <input id="wp_department" name="wp_department" placeholder="" type="text" class="form-control" value="<?php echo $applicants->wp_department ? $applicants->wp_department : set_value('wp_department');?>" autocomplete="off"/>
                            <span class="text-danger"><?php echo form_error('wp_department'); ?></span>
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <select id="wp_experience" name="wp_experience" class="form-control" required>
                              <option value="" disabled>Select</option>
                              <option value="2" <?php echo ($applicants->wp_experience == '2') ? 'selected' : ''; ?>>2</option>
                              <option value="2+" <?php echo ($applicants->wp_experience == '2+') ? 'selected' : ''; ?>>2+</option>
                            </select>
                            <span class="text-danger"><?php echo form_error('wp_experience'); ?></span>
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <input id="wp_salary" name="wp_salary" placeholder="" type="number" class="form-control" value="<?php echo $applicants->wp_salary ? $applicants->wp_salary : set_value('wp_salary');?>" autocomplete="off"/>
                            <span class="text-danger"><?php echo form_error('wp_salary'); ?></span>
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <input id="wp_jobtype" name="wp_jobtype" placeholder="" type="number" class="form-control" value="<?php echo $applicants->wp_jobtype ? $applicants->wp_jobtype : set_value('wp_jobtype');?>" autocomplete="off"/>
                            <span class="text-danger"><?php echo form_error('wp_jobtype'); ?></span>
                          </div>
                        </td>
                      </tr>
                
                    </tbody>
                  </table>
                <?php } ?>
                <?php } ?>
                

   
                <?php if ($applicants->specialization == 'PhD (Electronics Engineering)' || $applicants->specialization == 'PhD (Electronics Engineering)' || $applicants->specialization == 'PG Diploma in VLSI and Embedded Systems'  || $applicants->specialization == 'PG Diploma in System on Chip Design and Verification') { ?>
                <span class="mt-4" style="font-size: 15px bold !important; font-weight: bold; !important">&#8226; M.E/M.Tech Academic Details</span>
                  <table class="table mt-2" border="1">
                    <thead>
                      <tr>
                        <th></th>
                        <th>Institute Name</th>
                        <th>Board/University</th>
                        <th>Branch</th>
                        <th>Year of Passing</th>
                        <th>Marking Scheme</th>
                        <th>Obtained CGPA / Percentage</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>M.E/M.Tech</td>
                        <td>
                          <div class="form-group">
                            <input id="mtech_institute_name" name="mtech_institute_name" placeholder="" type="text" class="form-control" value="<?php echo $applicants->mtech_institute_name ? $applicants->mtech_institute_name : set_value('mtech_institute_name');?>" autocomplete="off"/>
                            <span class="text-danger"><?php echo form_error('mtech_institute_name'); ?></span>
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <input id="mtech_board" name="mtech_board" placeholder="" type="text" class="form-control" value="<?php echo $applicants->mtech_board ? $applicants->mtech_board : set_value('mtech_board');?>" autocomplete="off"/>
                            <span class="text-danger"><?php echo form_error('mtech_board'); ?></span>
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <input id="btech_stream" name="btech_stream" placeholder="" type="text" class="form-control" value="<?php echo $applicants->btech_stream ? $applicants->btech_stream : set_value('btech_stream');?>" autocomplete="off"/>
                            <span class="text-danger"><?php echo form_error('btech_stream'); ?></span>
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <input id="mtech_passing" name="mtech_passing" placeholder="" type="number" class="form-control" value="<?php echo $applicants->mtech_passing ? $applicants->mtech_passing : set_value('mtech_passing');?>" autocomplete="off"/>
                            <span class="text-danger"><?php echo form_error('mtech_passing'); ?></span>
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <select id="mtech_marking_scheme" name="mtech_marking_scheme" class="form-control" required>
                              <option value="Percentage" <?php echo ($applicants->mtech_marking_scheme == 'Percentage') ? 'selected' : ''; ?>>Percentage</option>
                              <option value="CGPA" <?php echo ($applicants->mtech_marking_scheme == 'CGPA') ? 'selected' : ''; ?>>CGPA</option>
                            </select>
                            <span class="text-danger"><?php echo form_error('mtech_marking_scheme'); ?></span>
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <input id="mtech_obtained_marks" name="mtech_obtained_marks" placeholder="" type="text" class="form-control" value="<?php echo $applicants->mtech_obtained_marks ? $applicants->mtech_obtained_marks : set_value('mtech_obtained_marks');?>" autocomplete="off"/>
                            <span class="text-danger"><?php echo form_error('mtech_obtained_marks'); ?></span>
                          </div>
                        </td>
                      </tr>
                
                    </tbody>
                  </table>
                    <?php } ?>
                    <?php } ?>
                   <?php if ($applicants->specialization == 'PG Diploma in VLSI and Embedded Systems' || $applicants->specialization == 'PG Diploma in System on Chip Design and Verification') { ?>
                     <div class="form-group">
                         <label>Select Course</label>
                            <select id="select_informal_courses" name="select_informal_courses" class="form-control" required>
                            <option value="">Select Course</option>
                            <option value="BCA" <?php echo ($applicants->select_informal_courses == 'BCA') ? 'selected' : ''; ?>>BCA</option>
                            <option value="B.SC" <?php echo ($applicants->select_informal_courses == 'B.SC') ? 'selected' : ''; ?>>B.SC</option>
                            <option value="B.E" <?php echo ($applicants->select_informal_courses == 'B.E') ? 'selected' : ''; ?>>B.E</option>
                            <option value="B.Tech" <?php echo ($applicants->select_informal_courses == 'B.Tech') ? 'selected' : ''; ?>>B.Tech</option>
                            <option value="NIELIT-B Level" <?php echo ($applicants->select_informal_courses == 'NIELIT-B Level') ? 'selected' : ''; ?>>NIELIT-B Level</option>
                            <option value="M.Sc" <?php echo ($applicants->select_informal_courses == 'M.Sc') ? 'selected' : ''; ?>>M.sc</option>
                            <option value="MCA" <?php echo ($applicants->select_informal_courses == 'MCA') ? 'selected' : ''; ?>>MCA</option>
                            <option value="M.E" <?php echo ($applicants->select_informal_courses == 'M.E') ? 'selected' : ''; ?>>M.E</option>
                            <option value="M.Tech" <?php echo ($applicants->select_informal_courses == 'M.tech') ? 'selected' : ''; ?>>M.Tech</option>

                            </select>
                            <span class="text-danger"><?php echo form_error('select_informal_courses'); ?></span>
                          </div>
                          
                              <table class="table mt-2" border="1">
    <thead>
        <tr>
            <th></th>
            <th>Institute Name</th>
            <th>Board/University</th>
            <th>Branch</th>
            <th>Year of Passing</th>
            <th>Marking Scheme</th>
            <th>Result Status</th>
            <th>Obtained CGPA / Percentage</th>
        </tr>
    </thead>
    <tbody>
         <tr>
                        <td></td>
                        <td>
                          <div class="form-group">
                            <input id="secondyear_institute_name" name="secondyear_institute_name" placeholder="" type="text" class="form-control" value="<?php echo $applicants->secondyear_institute_name ? $applicants->secondyear_institute_name : set_value('secondyear_institute_name');?>" autocomplete="off"/>
                            <span class="text-danger"><?php echo form_error('secondyear_institute_name'); ?></span>
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <input id="secondyear_board" name="secondyear_board" placeholder="" type="text" class="form-control" value="<?php echo $applicants->secondyear_board ? $applicants->secondyear_board : set_value('secondyear_board');?>" autocomplete="off"/>
                            <span class="text-danger"><?php echo form_error('secondyear_board'); ?></span>
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <input id="secondyear_stream" name="secondyear_stream" placeholder="" type="text" class="form-control" value="<?php echo $applicants->secondyear_stream ? $applicants->secondyear_stream : set_value('secondyear_stream');?>" autocomplete="off"/>
                            <span class="text-danger"><?php echo form_error('secondyear_stream'); ?></span>
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <input id="second_year_passing" name="second_year_passing" placeholder="" type="text" class="form-control" value="<?php echo $applicants->second_year_passing ? $applicants->second_year_passing : set_value('second_year_passing');?>" autocomplete="off"/>
                            <span class="text-danger"><?php echo form_error('second_year_passing'); ?></span>
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <select id="secondyear_marking_scheme" name="secondyear_marking_scheme" class="form-control" >
                              <option value="Percentage" <?php echo ($applicants->secondyear_marking_scheme == 'Percentage') ? 'selected' : ''; ?>>Percentage</option>
                              <option value="CGPA" <?php echo ($applicants->secondyear_marking_scheme == 'CGPA') ? 'selected' : ''; ?>>CGPA</option>
                            </select>
                            <span class="text-danger"><?php echo form_error('secondyear_marking_scheme'); ?></span>
                          </div>
                        </td>
                               <td>
                          <div class="form-group">
                            <select id="secondyear_result_status" name="secondyear_result_status" class="form-control" >
                              <option value="" selected disabled>Select</option> 
                              <option value="Awaited" <?php echo ($applicants->secondyear_result_status == 'Awaited') ? 'selected' : ''; ?>>Awaited</option>
                              <option value="Declared" <?php echo ($applicants->secondyear_result_status == 'Declared') ? 'selected' : ''; ?>>Declared</option>

                            </select>
                            <span class="text-danger"><?php echo form_error('secondyear_result_status'); ?></span>
                          </div>
                        </td>
                        <td>
                          <div class="form-group">
                            <input id="secondyear_obtained_marks" name="secondyear_obtained_marks" placeholder="" type="text" class="form-control" value="<?php echo $applicants->secondyear_obtained_marks ? $applicants->secondyear_obtained_marks : set_value('secondyear_obtained_marks');?>" autocomplete="off"/>
                            <span class="text-danger"><?php echo form_error('secondyear_obtained_marks'); ?></span>
                          </div>
                        </td>
                      </tr>
    </tbody>
</table>
                    <?php } ?>

                </div>
            </div>
            <input type="submit" class="btn btn-primary  action-buttonS" value="Save and Next" />
<input type="button" name="pre" class="pre action-button-pre" value="Previous" onclick="redirectToForm()" />
</form>
          </fieldset>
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
        var current = 4; // Set current to 2 to start from the second fieldset
        var steps = $("fieldset").length;

        // Hide the first fieldset and show the second fieldset
        $("fieldset").hide();
        $("fieldset:nth-of-type(4)").show(); // Show the second fieldset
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
        window.location.href = "<?php echo base_url('Welcome/student_address_details'); ?>";
    }
</script>
<script>

      $(document).ready(function() {
          $('#tenth_year_passing,#twelev_year_passing,#physics,#chemistry,#maths').on('input', function() {
              this.value = this.value.replace(/[^0-9]/g, ''); // Remove non-numeric characters
          });
      });
    
$(document).ready(function() {
    $('#tenth_obtained_marks,#twelev_obtained_marks').on('input', function() {
        this.value = this.value.replace(/[^0-9.]/g, ''); 
        this.value = this.value.replace(/(\..*)\./g, '$1');
    });
});

$(document).ready(function() {
    // Initially hide both 12th and diploma academic details
    $('#twelev_academic_details').hide();
    $('#diploma_academic_details').hide();

    // Function to toggle the visibility of academic details based on radio button selection
    function toggleAcademicDetails(selectedValue) {
        if (selectedValue === 'Yes') {
            $('#twelev_academic_details').show();
            $('#diploma_academic_details').hide();
            $('#twelev_institute_name').prop('required', true);
            $('#twelev_board').prop('required', true);
            $('#twelev_stream').prop('required', true);
            $('#twelev_year_passing').prop('required', true);
            $('#twelev_marking_scheme').prop('required', true);
            $('#twelev_result_status').prop('required', true);
            
            $('#firstyear_institute_name').prop('required', false);
            $('#firstyear_board').prop('required', false);
            $('#firstyear_stream').prop('required', false);
            $('#first_year_passing').prop('required', false);
            $('#firstyear_marking_scheme').prop('required', false);
            $('#firstyear_result_status').prop('required', false);

        } else if (selectedValue === 'No') {
            $('#twelev_academic_details').hide();
            $('#diploma_academic_details').show();
            
            $('#firstyear_institute_name').prop('required', true);
            $('#firstyear_board').prop('required', true);
            $('#firstyear_stream').prop('required', true);
            $('#first_year_passing').prop('required', true);
            $('#firstyear_marking_scheme').prop('required', true);
            $('#firstyear_result_status').prop('required', true);
            
             $('#twelev_institute_name').prop('required', false);
            $('#twelev_board').prop('required', false);
            $('#twelev_stream').prop('required', false);
            $('#twelev_year_passing').prop('required', false);
            $('#twelev_marking_scheme').prop('required', false);
            $('#twelev_result_status').prop('required', false);


        } else if (selectedValue === 'Both') {
            $('#twelev_academic_details').show();
            $('#diploma_academic_details').show();
            
            $('#twelev_institute_name').prop('required', true);
            $('#twelev_board').prop('required', true);
            $('#twelev_stream').prop('required', true);
            $('#twelev_year_passing').prop('required', true);
            $('#twelev_marking_scheme').prop('required', true);
            $('#twelev_result_status').prop('required', true);
            
            $('#firstyear_institute_name').prop('required', true);
            $('#firstyear_board').prop('required', true);
            $('#firstyear_stream').prop('required', true);
            $('#first_year_passing').prop('required', true);
            $('#firstyear_marking_scheme').prop('required', true);
            $('#firstyear_result_status').prop('required', true);

        }
    }

    // Show or hide academic details based on the selected radio button
    $('input[name="twelev_yes_no"]').change(function() {
        var selectedValue = $(this).val();
        toggleAcademicDetails(selectedValue);
    });

    // Call the toggle function initially based on the default selected value
    var defaultValue = $('input[name="twelev_yes_no"]:checked').val();
    toggleAcademicDetails(defaultValue);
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

  } else if (resultStatus.value === 'Declared') {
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
    function calculateAverage() {
        var physics = parseFloat(document.getElementById('physics').value);
        var chemistry = parseFloat(document.getElementById('chemistry').value);
        var maths = parseFloat(document.getElementById('maths').value);
        
        var avarage = (physics + chemistry + maths) / 3;
        if (!isNaN(avarage)) {
            document.getElementById('avarage').value = avarage.toFixed(2);
        }
    }
</script>
<script>
    function calculateDiplomaAverage() {
        var firstYear = parseFloat(document.getElementById('diploma_firstyear_per').value);
        var secondYear = parseFloat(document.getElementById('diploma_second_per').value);
        var thirdYear = parseFloat(document.getElementById('diploma_third_per').value);
        
        var average = (firstYear + secondYear + thirdYear) / 3;
        if (!isNaN(average)) {
            document.getElementById('diploma_avg_per').value = average.toFixed(2);
        }
    }
    
$(document).ready(function() {
    // Add submit event listener to the form
    $('form').submit(function(event) {
        // Get the values of Year of Passing for both 10th and 12th
        var tenthYear = $('#tenth_year_passing').val();
        var twelevYear = $('#twelev_year_passing').val();
        
        // Check if the values are the same and not empty
        if (tenthYear !== '' && twelevYear !== '' && tenthYear === twelevYear) {
            // If the values are the same, prevent form submission
            alert('Year of Passing should not be the same for both 10th and 12th.');
            event.preventDefault(); // Prevent form submission
        }
    });
});



</script>
