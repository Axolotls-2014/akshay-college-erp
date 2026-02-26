<style type="text/css">
    @media print {
        .pagebreak { page-break-before: always; } /* page-break-after works, as well */
    }

    * { 
        padding: 0; margin: 0; 
    }
    
    .tableone td { 
        padding: 5px 10px;
    }
    
    table.denifittable { 
        border: 1px solid #999; 
        border-collapse: collapse; 
        width: 100%; 
    }
    
    .denifittable th, .denifittable td { 
        padding: 10px; 
        border: 1px solid #999; 
        text-align: center; 
        text-transform: uppercase; 
    }
    
    .denifittable th { 
        font-weight: normal; 
    }
    
    .denifittable td { 
        font-weight: bold; 
    }

    .mark-container {
        width: 1000px;
        position: relative;
        z-index: 2; 
        margin: 0 auto; 
        padding: 20px 30px;
    }

    .tcmybg {
        background-size: 100% 100%;
        position: absolute;
        top: 0;
        left: 0;
        bottom: 0;
        z-index: 1;
        opacity:7%;
    }

    .tablemain {
        position: relative;
        z-index: 2;
        padding: 1em;
        border: 1px solid black;
    }

    .header-table {
        width: 100%;
        text-align: center;
    }

    .header-table img {
        width: 100px;
        height: 100px;
    }

    .header-title {
        font-size: 26px;
        font-weight: bold;
        padding-top: 10px;
    }

    .header-subtitle {
        font-size: 20px;
        text-decoration: underline;
    }

    .student-info-table {
        width: 100%;
        text-transform: uppercase;
    }

    .student-info-table td {
        padding-bottom: 10px;
    }

    .photo {
        width: 100px;
        height: 130px;
        border: 2px solid #fff;
        outline: 1px solid #000;
    }

</style>
    <script>
        // function printPage() {
        //     window.print();
        // }
        // window.onload = printPage;
    </script>
<?php
    if (!empty($student_details)) {
        foreach ($student_details as $student_key => $student_value) {
?>
        <div class="mark-container">
            <?php if ($admitcard->background_img != "") {  ?>
                <img src="<?php echo 'https://nielitaurangabad.in/uploads/admit_card/' . $admitcard->background_img; ?>" class="tcmybg" width="100%" height="100%" />
            <?php } ?>
            <table cellpadding="0" cellspacing="0" width="100%" class="tablemain">
                <?php if ($admitcard->title != "" || $admitcard->heading != "" || $admitcard->left_logo != "") { ?>
                    <tr style="border-bottom:1px solid black">
                        <td valign="top">
                            <table cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td valign="top" align="center" width="100">
                                        <?php if ($admitcard->left_logo != "") { ?>
                                            <img src="<?php echo 'https://nielitaurangabad.in/uploads/admit_card/' . $admitcard->left_logo; ?>" style="height:4em;width:10em">
                                        <?php } ?>
                                    </td>
                                    <td valign="top">
                                        <table cellpadding="0" cellspacing="0" width="100%">
                                            <?php if ($admitcard->heading != "") { ?>
                                                <tr>
                                                    <td valign="top" style="font-size: 26px; font-weight: bold; text-align: center; text-transform: uppercase; padding-top: 10px;"><?php echo $admitcard->heading; ?></td>
                                                </tr>
                                            <?php } ?>
                                        </table>
                                    </td>
                                    <td width="100" valign="top" align="center">
                                        <?php if ($admitcard->right_logo != "") {  ?>
                                            <img src="<?php echo 'https://nielitaurangabad.in/uploads/admit_card/' . $admitcard->right_logo; ?>" width="100" height="100">
                                        <?php } ?>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                <?php }  ?>
                <tr><td valign="top" height="5"></td></tr>
                <?php if ($admitcard->title != "") { ?>
                    <tr>
                        <td valign="top">
                            <p style="border-top:3px solid black;font-weight:bold;font-size: 24px;text-align: center; text-transform: uppercase;margin-top:1em;padding-top:1em;"><?php echo $admitcard->title; ?></p>
                        </td>
                    </tr>
                <?php }  ?>
                <?php if ($admitcard->exam_name) { ?>
                    <tr>
                        <td valign="top" style="text-align: center; text-transform: capitalize; font-weight: bold; padding-top: 5px;"><?php echo $admitcard->exam_name; ?></td>
                    </tr>
                <?php } ?>
                <tr><td valign="top" height="10"></td></tr>
                <tr>
                    <td valign="top">
                        <table cellpadding="0" cellspacing="0" width="100%" style="text-transform: uppercase;">
                            <tr>
                                <td valign="top">
                                    <table cellpadding="0" cellspacing="0" width="100%">
                                        <tr>
                                            <?php if ($admitcard->is_roll_no) {  ?>
                                                <td valign="top" width="25%" style="padding-bottom: 10px;">Roll Number</td>
                                                <td valign="top" width="30%" style="font-weight: bold;padding-bottom: 10px;">
                                                    <?php echo $student_value->roll_no; ?>
                                                </td>
                                            <?php }  ?>
                                            <?php if ($admitcard->is_admission_no) { ?>
                                                <td valign="top" width="20%" style="padding-bottom: 10px;">Admission Number</td>
                                                <td valign="top" width="25%" style="font-weight: bold;padding-bottom: 10px;"><?php echo $student_value->admission_no; ?></td>
                                            <?php }  ?>
                                        </tr>
                                        <?php if ($admitcard->is_name) { ?>
                                            <tr>
                                                <td valign="top" style="padding-bottom: 10px;">Candidate's Name</td>
                                                <td valign="top" style="text-transform: uppercase; font-weight: bold;padding-bottom: 10px;"><?php echo $student_value->firstname . ' ' . $student_value->lastname; ?></td>
                                                <?php if ($admitcard->is_class || $admitcard->is_section) { ?>
                                                    <td valign="top" style="padding-bottom: 10px;">Class</td>
                                                    <td valign="top" style="text-transform: uppercase; font-weight: bold;padding-bottom: 10px;">
                                                        <?php
                                                            if ($admitcard->is_class && $admitcard->is_section) {
                                                                echo $student_value->class . " (" . $student_value->section . ")";
                                                            } elseif ($admitcard->is_class) {
                                                                echo $student_value->class;
                                                            } elseif ($admitcard->is_section) {
                                                                echo $student_value->section;
                                                            }
                                                        ?>
                                                    </td>
                                                <?php } ?>
                                            </tr>
                                        <?php } ?>
                                        <tr>
                                            <?php if ($admitcard->is_dob) { ?>
                                                <td valign="top" style="padding-bottom: 10px;">Date of Birth</td>
                                                <td valign="top" style="text-transform: uppercase; font-weight: bold;padding-bottom: 10px;"><?php echo date(strtotime($student_value->dob)); ?></td>
                                            <?php } ?>
                                            <?php if ($admitcard->is_gender) {  ?>
                                                <td valign="top" style="padding-bottom: 10px;">Gender</td>
                                                <td valign="top" style="text-transform: uppercase; font-weight: bold;padding-bottom: 10px;"><?php echo ucfirst(strtolower($student_value->gender)); ?></td>
                                            <?php } ?>
                                        </tr>
                                        <tr>
                                            <?php if ($admitcard->is_father_name) { ?>
                                                <td valign="top" style="padding-bottom: 10px;">Father's Name</td>
                                                <td valign="top" style="text-transform: uppercase; font-weight: bold;padding-bottom: 10px;"><?php echo $student_value->father_name; ?></td>
                                            <?php } ?>
                                            <?php if ($admitcard->is_mother_name) { ?>
                                                <td valign="top" style="padding-bottom: 10px;">Mother's Name</td>
                                                <td valign="top" style="text-transform: uppercase; font-weight: bold;padding-bottom: 10px;"><?php echo $student_value->mother_name; ?></td>
                                            <?php } ?>
                                        </tr>
                                        <?php if ($admitcard->is_address) { ?>
                                            <tr>
                                                <td valign="top" style="padding-bottom: 10px;"><?php echo $this->lang->line('address'); ?></td>
                                                <td colspan="3" valign="top" style="text-transform: uppercase; font-weight: bold;padding-bottom: 10px;"><?php echo $student_value->current_address; ?></td>
                                            </tr>
                                        <?php } ?>
                                        <?php if ($admitcard->school_name != "") { ?>
                                            <tr>
                                                <td valign="top" style="padding-bottom: 10px;"><?php echo $this->lang->line('school_name') ?></td>
                                                <td valign="top" colspan="3" style="text-transform: uppercase; font-weight: bold;padding-bottom: 10px;"><?php echo $admitcard->school_name; ?></td>
                                            </tr>
                                        <?php } ?>
                                        <?php if ($admitcard->exam_center != "") { ?>
                                            <tr>
                                                <td valign="top" style="padding-bottom: 10px;"><?php echo $this->lang->line('exam_center'); ?></td>
                                                <td valign="top" colspan="3" style="text-transform: uppercase; font-weight: bold;padding-bottom: 10px;"><?php echo $admitcard->exam_center; ?></td>
                                            </tr>
                                        <?php } ?>
                                    </table>
                                </td>
                                <?php if ($admitcard->is_photo) { ?>
                                    <td valign="top" width="25%" align="right">
                                        <?php if ($student_value->image != '') { ?>
                                            <img src="<?php echo base_url($student_value->image); ?>" width="100" height="130" style="border: 2px solid #fff;outline: 1px solid #000000;">
                                        <?php }?>
                                    </td>
                                <?php  } ?>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr><td valign="top" height="10"></td></tr>
                <tr>
                    <td valign="top">
                        <table cellpadding="0" cellspacing="0" width="100%" class="denifittable">
                            <tr>
                                <th valign="top" style="text-align: center; text-transform: uppercase; border: 1px solid black;">Date</th>
                                <th valign="top" style="text-align: center; text-transform: uppercase; border: 1px solid black;">Time</th>
                                <th valign="top" style="text-align: center; text-transform: uppercase; border: 1px solid black;">Subject</th>
                                <th valign="top" style="text-align: center; text-transform: uppercase; border: 1px solid black;">Subject code</th>
                                <th valign="top" style="text-align: center; text-transform: uppercase; border: 1px solid black;">INVIGILATOR SIGN</th>
                                <!--<th valign="top" style="text-align: center; text-transform: uppercase; border: 1px solid black;"><?php echo $this->lang->line('obtained_by_student') ?></th>-->
                            </tr>
                            <?php
                                foreach ($exam_subjects as $subject_key => $subject_value) {
                                    $time_from        = $subject_value->time_from;
                                    $start_time       = DateTime::createFromFormat('H:i:s', $time_from);
                                    $duration_parts   = explode(':', $subject_value->duration);
                                    $duration_hours   = isset($duration_parts[0]) ? (int)$duration_parts[0] : 0;
                                    $duration_minutes = isset($duration_parts[1]) ? (int)$duration_parts[1] : 0;
                                    $end_time         = clone $start_time;
                                    $end_interval     = new DateInterval('PT' . $duration_hours . 'H' . $duration_minutes . 'M');
                                    $end_time->add($end_interval);
                                    $start_time_formatted = $start_time->format('h:i A');
                                    $end_time_formatted   = $end_time->format('h:i A');
                            ?>
                            <tr>
                                <td valign="top" style="text-align: center; border: 1px solid black;"><?php echo date('d-m-Y', strtotime($subject_value->date_from)); ?></td>
                                <td valign="top" style="text-align: center; border: 1px solid black;"><?php echo $start_time_formatted . ' TO '.$end_time_formatted ; ?></td>
                                <td style="text-align: center; text-transform: uppercase; border: 1px solid black;"><?php echo $subject_value->subject_name; ?></td>
                                <td style="text-align: center; text-transform: uppercase; border: 1px solid black;"><?php echo $subject_value->subject_code; ?></td>
                                <td style="text-align: center; text-transform: uppercase; border: 1px solid black;"></td>
                                <!--<td style="text-align: center; text-transform: uppercase; border: 1px solid black;"><?php echo $subject_value->subject_type; ?></td>-->
                            </tr>
                            <?php
                            }
                            ?>
                        </table>
                    </td>
                </tr>
                <tr><td valign="top" height="5"></td></tr>
                <?php if ($admitcard->content_footer != "") {  ?>
                    <tr>
                        <td valign="top" style="padding-bottom: 15px; line-height: normal;"> <?php echo htmlspecialchars_decode($admitcard->content_footer); ?></td>
                    </tr>
                <?php } ?>
                <tr><td valign="top" height="20px"></td></tr>
                <?php if ($admitcard->sign != "") {  ?>
                    <tr>
                        <td align="right" valign="top">
                            <table cellpadding="0" cellspacing="0" width="100%" style="text-align: center;">
                                <tr>
                                    <td valign="top">
                                        <img src="<?php echo base_url('uploads/admit_card/' . $admitcard->sign); ?>" width="100" height="38"  />
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                <?php } ?>
                <?php if ($admitcard->manual_sign != 0) {  ?>
                <tr><td valign="top" height="20"></td></tr>
                <tr>
                    <td align="right" valign="top">
                        <table cellpadding="0" cellspacing="0" width="100%" style="text-align: center;">
                            <tr>
                                <td valign="top" style="margin-top:1em;margin-botom:1em">
                                    <p >SIGNATURE OF STUDENT</p>
                                </td>
                                <td valign="top" style="margin-top:1em;margin-botom:1em">
                                    <p >CONTROLLER OF EXAMINATION</p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr><td valign="top" height="30"></td></tr>
                <?php } ?>
                <tr><td valign="top" height="5"></td></tr>
                <?php if ($admitcard->instructions != "") {  ?>
                <tr style="border:1px solid black;text-align:center;">
                    <td valign="top" style="padding: 1em; line-height: 1.5; border:1px solid black;"> 
                        <h2 style="text-align:center">------------------INSTRUCTIONS TO THE STUDENT------------------</h2>
                        <p style="text-align:justify;margin-top:1.3em; white-space: pre-wrap;">
                            <?php echo nl2br(htmlspecialchars($admitcard->instructions)); ?>
                        </p>
                    </td>
                </tr>
                <?php } ?>
                <tr><td valign="top" height="5"></td></tr>
            </table>
        </div>
<?php
        }
    }
?>
