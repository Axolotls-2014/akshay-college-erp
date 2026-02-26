<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <title>Nielit Document</title>
    <style>
        body{
            background-color: whitesmoke;
        }
        
        .main {
            margin: auto;
            width: 800px;
            background-color: white; /* Make background white */
            position: relative;
            overflow: hidden;
            padding: 3em;
        }
        
        .background-image {
            background: url('https://nielitaurangabad.in/uploads/school_content/admin_logo/1711004990-188794743465fbdd3e985e1!NIELIT_logo.jpg') no-repeat center center;
            background-size: 60%;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1; /* Make sure it stays behind everything */
            opacity: 0.08; /* Lighter opacity for watermark effect */
        }
        
        .container-fluidd {
            border: 2px solid rgb(35, 34, 34);
            border-radius: 10px;
            position: relative;
            z-index: 1;
            background-color: transparent; /* Make transparent to show watermark */
        }

        .text-primary {
            color: #000079 !important;
        }

        .text-danger {
            color: red !important;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border-left: 1px solid black;
            padding: 8px;
            font-weight: bold;
        }

        tr {
            border-top: 1px solid black;
        }

        .p{
            font-weight:600;
        }
        .tbl th, 
        .tbl td {
            padding-top: 12px;
            padding-bottom: 12px;
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
        }
        .watermarked-div {
            font-weight: bold;
            position: relative;
            overflow: hidden;
        }
    
        .watermark-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            color: rgba(0, 0, 0, 0.07);
            font-size: 12px;
            z-index: 0;
            pointer-events: none;
            white-space: nowrap;
        }
    
        .content {
            position: relative;
            z-index: 1;
        }
    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.3.2/html2canvas.min.js"></script>
	<script>
		function downloadDiv() {
			html2canvas(document.querySelector("#my-div")).then(canvas => {
				var link = document.createElement("a");
				document.body.appendChild(link);
				link.download = "my-marksheet.png";
				link.href     = canvas.toDataURL();
				link.target   = '_blank';
				link.click();
			});
		}
	</script>
</head>
<body>
<div class="d-flex justify-content-center">
    <button onclick="downloadDiv()" class='btn btn-success btn-sm text-center my-3'>Download Your Marksheet</button>
</div>
    <?php
    if (!empty($exam_result)) {
        foreach ($exam_result as $exam_key => $exam_value) {
            if($exam_value->exam_result['result']){
            $x_data    = $exam_value->exam_result['result'];
            $ex_id     = $x_data[0]->exam_group_class_batch_exams_id;
            $dateFrom  = $x_data[0]->date_from;
            
            $temp_id   = $this->db->get_where('exam_group_class_batch_exams', ['id' => $ex_id])->row();
            $temp_data = $this->db->get_where('template_marksheets', ['id' => $temp_id->markshit_id])->row();
            $date      = new DateTime($dateFrom);
            $monthName = $date->format('F'); 
            $year      = $date->format('Y'); 
            $exam_quality_points = 0;
            $exam_total_points   = 0;
            $exam_credit_hour    = 0;
            $exam_grand_total    = 0;
            $exam_get_total      = 0;
            $exam_pass_status    = 1;
            $exam_absent_status  = 0;
            $total_exams         = 0;
    ?>
    <div class="main" id="my-div">
        <div class="background-image"></div>
        <div class="container-fluidd watermarked-div">
                    <div class="watermark-background">
                        <?php
                        $i = 0;
                        while($i <= 65){
                            $i++;
                        ?>
                        <span class="p-3">NIELIT AURANGABAD NIELIT AURANGABAD NIELIT AURANGABAD NIELIT AURANGABAD NIELIT AURANGABAD NIELIT AURANGABAD</span> <br>
                        <?php } ?>
                    </div>
            <h4 class="text-center m-0 p-0 text-primary mt-2 mb-2">National Institute of Electronics & Information Technology</h4>
            <div class="d-flex justify-content-center">
                <div class="">
                    <img src="https://nielitaurangabad.in/uploads/school_content/admin_logo/1711004990-188794743465fbdd3e985e1!NIELIT_logo.jpg" alt="" height="55px">
                </div>
                <div class="">
                    <h6 class="text-center m-0 p-0 text-primary mb-2">(NIELIT),Aurangabad-431004 (Maharashtra)India.</h6>
                    <p class="text-center mt-1 p h6"> ( An Autonomous Scientific Society under the Administrative Control of Ministry
                        of Electronics & Information Technology ( MeitY ), Government of India)
                    </p>
                </div>
            </div>
            <div class="d-flex justify-content-between px-3 my-2">
                <p class="h6">Sr. No. : <span class="text-danger h6"><?= str_pad($exam_value->id, 4, '0', STR_PAD_LEFT) ?></span></p>
                <p class="h5"><?= $temp_data->exam_name; ?></p>
                <p class="h6">Date : <?= $date->format('d-m-Y'); ?></p>
            </div>  
    
            <div class="">
                <table class="tbl">
                    <tr>
                        <td class="text-primary  text-center">CANDIDATE’S NAME</td>
                        <td class="text-primary  text-center">ROLL NO</td>
                        <td class="text-primary  text-center">SEM</td>
                        <td class="text-primary  text-center">MONTH</td>
                        <td class="text-primary  text-center">YEAR</td>
                    </tr>
                    <tr>
                        <td class="text-center "><?= $student_sesion->firstname.' '.$student_sesion->lastname ?></td>
                        <td class="text-center "><?= $student_sesion->roll_no ?></td>
                        <td class="text-center ">FIRST</td>
                        <td class="text-center text-uppercase"><?= $monthName ?></td>
                        <td class="text-center "><?= $year ?></td>
                    </tr>
                    <tr>
                        <td colspan="5" class="text-center h4 text-danger"> <?= $temp_data->title ?></td>
                    </tr>
                </table>
                <table class="tbl">
                    <tr>
                        <th style="width: 70%;" class="text-primary text-center" colspan="2">SUBJECT NAME</th>
                        <th style="width: 10%;" class="text-primary text-center">SUBJECT CODE</th>
                        <th style="width: 10%;" class="text-primary text-center">SUBJECT CREDIT</th>
                        <th style="width: 10%;" class="text-primary text-center">GRADE POINTS</th>
                    </tr>
                    <?php
                    if (!empty($x_data)) {
                        $total_credits = 0;
                        $total_weighted_points = 0;
                        $exam_grand_total = 0;
                        $exam_get_total = 0;
                        $exam_pass_status = 1;
                
                        foreach ($exam_value->exam_result['result'] as $exam_result_value) {
                            $exam_grand_total += $exam_result_value->max_marks;
                            $exam_get_total   += $exam_result_value->get_marks;
                            $percentage       = ($exam_result_value->get_marks / $exam_result_value->max_marks) * 100;
                
                            if ($exam_result_value->get_marks < $exam_result_value->min_marks) {
                                $exam_pass_status = 0;
                            }
                
                            $subject_credit = $this->db_model->select('grades', 'subjects', array('id' => $exam_result_value->subject_id)) ?? 0;;
                            $grade_point    = $this->db_model->select('point', 'grades', array('mark_from >=' => $percentage, 'mark_upto <=' => $percentage)) ?? 0;
                
                            $total_credits         += $subject_credit;
                            $total_weighted_points += ($subject_credit * $grade_point);
                    ?>
                    <tr class="b-none">
                        <td class="b-none" colspan="2" style="text-align: left !important"><?php echo $exam_result_value->name; ?></td>
                        <td class="b-none"><?php echo $exam_result_value->code; ?></td>
                        <td class="b-none">
                            <?php
                            echo $subject_credit;
                            if ($exam_result_value->attendence == "absent") {
                                $exam_absent_status = 1;
                                echo "&nbsp;<span class='text-danger'>A</span>";
                            }
                            ?>
                        </td>
                        <td class="b-none"><?php echo $grade_point; ?></td>
                    </tr>
                    <?php } ?>
                    <tr>
                        <td colspan="5" class="text-center h4 text-danger p-3"></td>
                    </tr>
                    <?php } ?>
                </table>
                
                <table class="tbl" style="border-bottom: 1px solid black">
                    <tr>
                        <td class="text-center text-primary">SEMESTER GRADE POINT AVERAGE (SGPA)</td>
                        <td class="text-center text-primary">CUMULATIVE GRADE POINT AVERAGE (CGPA)</td>
                    </tr>
                
                    <?php
                    if ($total_credits > 0) {
                        $sgpa = $total_weighted_points / $total_credits;
                    } else {
                        $sgpa = 0;
                    }
                    ?>
                    <tr>
                        <td class="text-center h5"><?= number_format($sgpa, 2) ?></td>
                        <td class="text-center h5"><?= number_format($sgpa, 2) ?></td>
                    </tr>
                </table>
    
                <table>
                    <tr>
                        <td style="width:10%;" class="text-center text-primary">REMARKS</td>
                        <td style="width:40%;" class="text-center"> 
                            Equivalent Percentage =
                        <?php
                            $percentage = ($exam_get_total / $exam_grand_total) * 100 + 0;
                            $percentage_formatted = number_format($percentage, 2);
                            echo $percentage_formatted.'%';
                        ?>
                        </td>
                    </tr>
                    <tr></tr>
                </table>
                <div class=" px-3 mt-5">
                    <p class="text-primary p pb-4">Prepared by :</p>
                    <p class="text-primary p pb-4">Verified by :</p>
                    <p class="text-primary p pb-4 text-right">Controller of Examinations</p>
                </div>
            </div>
        </div>
    </div>
    <?php }} } ?>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>