<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <title>Nielit Document</title>
    <style>
        .main {
            margin: auto;
            width: 850px;
            background-color: whitesmoke;
            position: relative; /* Added to position the overlay */
            overflow: hidden; /* Ensure the background doesn't overflow the container */
            padding: 3em;
        }

        .container-fluidd {
            border: 2px solid rgb(35, 34, 34);
            border-radius: 10px;
        }

        .background-image {
            background: url('https://nielitaurangabad.in/uploads/school_content/admin_logo/1711004990-188794743465fbdd3e985e1!NIELIT_logo.jpg') no-repeat center center;
            background-size: auto;
            position: absolute; /* Position it relative to the container */
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1; /* Place it behind other content */
            opacity: 10%;
        }

        .text-primary {
            color: #000079 !important;
        }
        .text-info {
            color: #17a2b8 !important;
        }

        .text-danger {
            color: red !important;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            /*border-left: 1px solid black;*/
            border-right: 1px solid black;
            padding-left: 5px;
            font-weight: bold;
            font-size: 13px;
        }

        tr {
            border-top: 1px solid black;
        }

        .no-border {
            border: none !important;
        }

        .p {
            font-weight: 600;
        }

        .h4 {
            font-size: 13px;
        }
    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.3.2/html2canvas.min.js"></script>
    <script>
        function downloadDiv() {
            html2canvas(document.querySelector("#my-div")).then(canvas => {
                var link = document.createElement("a");
                document.body.appendChild(link);
                link.download = "combined-marksheet.png";
                link.href = canvas.toDataURL();
                link.target = '_blank';
                link.click();
            });
        }
    </script>
</head>

<body>
    <div class="d-flex justify-content-center">
        <button onclick="downloadDiv()" class='btn btn-success btn-sm text-center my-3'>Download Your Marksheet</button>
    </div>
    <div class="main" id="my-div">
        <div class="background-image"></div>
        <div class="container-fluidd">
            <h4 class="text-center m-0 p-0 text-primary mt-2 mb-2">National Institute of Electronics & Information Technology</h4>
            <div class="d-flex justify-content-center">
                <div class="">
                    <img src="https://nielitaurangabad.in/uploads/school_content/admin_logo/1711004990-188794743465fbdd3e985e1!NIELIT_logo.jpg" alt="" height="55px">
                </div>
                <div class="">
                    <h6 class="text-center m-0 p-0 text-primary mb-2">(NIELIT),Aurangabad-431004 (Maharashtra)India.</h6>
                    <p class="text-center mt-1 p h6">( An Autonomous Scientific Society under the Administrative Control of Ministry of Electronics & Information Technology ( MeitY ), Government of India)</p>
                </div>
            </div>
            <div class="d-flex justify-content-between px-3 my-2">
                <p class="h6">Sr. No. : <span class="text-danger h6"><?= str_pad($student_sesion->id, 4, '0', STR_PAD_LEFT) ?></span></p>
                <p class="h5">Semester Grade Sheet</p>
                <p class="h6">Date : <?= date('d-m-Y'); ?></p>
            </div>

            <div class="">
                <table class="tbl">
                    <tr>
                        <td class="text-primary text-center">CANDIDATE’S NAME</td>
                        <td class="text-primary text-center">ROLL NO</td>
                        <td class="text-primary text-center">YEAR OF ADMISSION</td>
                        <td class="text-primary text-center">MONTH & YEAR OF PASSING</td>
                    </tr>
                    <tr>
                        <td class="text-center"><?= $student_sesion->firstname.' '.$student_sesion->lastname ?></td>
                        <td class="text-center"><?= $student_sesion->roll_no ?></td>
                        <td class="text-center">
                            <?php
                                $year = date('Y', strtotime($student_sesion->admission_date));
                                $next_year = substr($year + 1, -2);
                                echo $year . '-' . $next_year;
                            ?>
                        </td>
                        <td class="text-center">MAY 2014</td>
                    </tr>
                    <tr>
                        <td colspan="4" class="text-center font-weight-bold h5 text-danger p-3">BACHELOR OF TECHNOLOGY IN ELECTRONICS SYSTEM ENGINEERING</td>
                    </tr>
                </table>

                <div class="row no-gutters">
                    <?php
                        $i = 1;
                        $sgpa_array = [];
                        foreach($exam_ids as $tr){
                            $subject_data = $this->db_model->select_all('*', 'exam_group_class_batch_exam_subjects', array('exam_group_class_batch_exams_id' => $tr['id']));
                    ?>
                    <div class="col-6">
                        <table class="tbl">
                            <tr>
                                <th style="width: 50%;" class="text-primary text-center p-2 text-danger no-border" colspan="2">SEMESTER <?= $i++ ?></th>
                                <th style="width: 30%;" class="text-primary text-center p-2 text-info"><?php echo strtoupper(date('M-Y', strtotime($tr['created_at'])));?></th>
                            </tr>
                        </table>
                        <table class="tbl" style="width: 100%; table-layout: fixed;">
                            <tr>
                                <th style="width: 60%;" class="text-primary text-center" colspan="2">SUBJECT NAME</th>
                                <th style="width: 20%;" class="text-primary text-center">CREDITS</th>
                                <th style="width: 20%;" class="text-primary text-center">GV ON 10 POINT</th>
                            </tr>
                            <?php
                                $sum_grade   = [];
                                $my_grade    = [];
                                foreach($subject_data as $subject){
                                    $grade_point    = $this->db_model->select('grades', 'subjects', array('id' => $subject['subject_id'])) ?? 0;
                                    $subject_detail = $this->db_model->select_multi("*", 'subjects', array('id' => $subject['subject_id']));
                                    $my_mark        = $this->db_model->select("get_marks", 'exam_group_exam_results', array('exam_group_class_batch_exam_subject_id' => $subject['id']));
                                    $max_marks      = $subject['max_marks'];
                                    $sub_per        = ($my_mark / $max_marks) * 100;
                                    $my_points      = $this->db_model->select('point', 'grades', array('mark_upto <=' => $sub_per, 'mark_from >=' => $sub_per));
                                    $sum_grade[]    = $grade_point * $my_points;
                                    $my_grade[]     = $my_points;
                            ?>
                            <tr class="b-none">
                                <td class="b-none" colspan="2" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; width: 60%;">
                                    <?= $subject_detail->name ?>
                                </td>
                                <td class="b-none text-center" style="width: 20%;">
                                <?php
                                    $marks = $my_points;
                                    if ($marks !== null) {
                                        $marks = floor($marks);
                                        echo $my_points;;
                                    }
                                    
                                    if ($exam_result_value->attendence == "absent") {
                                        $exam_absent_status = 1;
                                        echo "&nbsp;<span class='text-danger'>A</span>";
                                    }
                                ?>
                                </td>
                                <td class="b-none text-center" style="width: 20%;"><?= $subject_detail->grades; ?></td>
                            </tr>
                            <?php } ?>
                            <?php 
                                $tot_grades = array_sum($sum_grade);
                                $my_grades  = array_sum($my_grade);
                                $sgpa       = ($my_grades > 0) ? ($tot_grades / $my_grades) : 0;
                                $sgpa_array[] = $sgpa;
                            ?>
                            <tr>
                                <td colspan="4" class="text-center h4 text-danger p-2">SGPA = <?= number_format($sgpa, 2) ?></td>
                            </tr>
                        </table>
                    </div>
                    <?php } ?>
                </div>
                <?php
                    $total_semesters       = count($sgpa_array);
                    $final_cgpa            = ($total_semesters > 0) ? (array_sum($sgpa_array) / $total_semesters) : 0;
                    $equivalent_percentage = $final_cgpa * 10;
                
                    if ($final_cgpa >= 7.5) {
                        $class_awarded = "FIRST CLASS WITH DISTINCTION";
                    } elseif ($final_cgpa >= 6.0) {
                        $class_awarded = "FIRST CLASS";
                    } elseif ($final_cgpa >= 5.0) {
                        $class_awarded = "SECOND CLASS";
                    } elseif($final_cgpa <= 3){
                        $class_awarded = "<span class=text-danger>FAIL</span>";
                    }
                    else {
                        $class_awarded = "<span class=text-success>PASS</span>";
                    }
                ?>
                <div class="">
                    <table class="tbl">
                        <tr>
                            <td class="text-primary text-center">CUMULATIVE GRADE PONIT AVERAGE</td>
                            <td class="text-primary text-center">EQUIVALENT PERCENTAGE =(CGPA*10)</td>
                            <td class="text-primary text-center">CLASS AWARDED</td>
                        </tr>
                        <tr>
                            <td class="text-center">CGPA on 10 Point Scale = <?= number_format($final_cgpa, 2) ?></td>
                            <td class="text-center"><?= number_format($equivalent_percentage, 2) ?> %</td>
                            <td class="text-center"><?= $class_awarded ?></td>
                        </tr>
                    </table>

                    <table>
                        <tr>
                            <td style="width: 10%;" class="text-center text-primary"></td>
                            <td style="width: 40%;" class="text-center"></td>
                        </tr>
                    </table>
                    <div class="container mt-5">
                        <div class="row">
                            <div class="col-md-4">
                                <p class="text-primary font-weight-bold pb-4">Prepared by</p>
                            </div>
                            <div class="col-md-4">
                                <p class="text-primary font-weight-bold pb-4">Verified by</p>
                            </div>
                            <div class="col-md-4 text-right">
                                <p class="text-primary font-weight-bold pb-4">Controller of Examinations</p>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>

</html>

