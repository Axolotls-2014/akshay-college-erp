<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <style>
        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            @page {
                size: A4 portrait; 
                margin: 0; 
            }
            .certificate {
                width: 100%;
                height: 100vh; 
                page-break-after: avoid;
                border: none; 
            }
            .cer-head {
                border: none;
            }
            main {
                width: 100%;
                padding: 0;
                margin: 0;
                background: white;
            }
        }

        body {
            font-family: sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        .certificate {
            background-color: rgba(255, 255, 255, 0.915);
            border: 1px solid rgb(98, 98, 98);
            padding: 20px;
            width: 816px;
            height: 100%;
            margin: 2px;
            border-radius: 10px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h2 {
            font-size: 24px;
            font-weight: bold;
        }
        .header h4 {
            font-size: 20px;
            font-weight: bold;
        }
        .content {
            margin-bottom: 20px;
        }
        .content p {
            margin: 5px 0;
            font-family: ui-monospace;
            font-weight: bolder;
            font-style: italic;
            font-size: 20px;
        }
        .footer {
            margin-top: 20px;
        }
        .footer p {
            margin: 5px 0;
            font-weight: 800;
        }
        .small {
            font-size: 20px;
        }
        .darkblue {
            color: darkblue;
        }
        .logo {
            height: 7em;
        }
        .text-primary {
            font-size: 15px;
            font-weight: bold;
            text-align: center;
            width: 100%;
        }
        .cer-head {
            border: 2px solid black;
            padding: 1px;
            border-radius: 10px;
        }
        main {
            padding-top: 2em;
            padding-bottom: 2em;
            padding-left: 4em;
            padding-right: 2em;
            background-color: white;
            width: fit-content;
            margin: auto;
        }
        .certificate-background {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 500px;  
            height: 300px; 
            background-image: url('https://nielitaurangabad.in/uploads/school_content/logo/1711019561-170602601765fc162997f15!NIELIT_logo.jpg');
            background-size: contain; 
            background-repeat: no-repeat;
            background-position: center;
            opacity: 0.1;
            z-index: 11;
            transform: translate(-50%, -50%);
        }
        .download-buttons {
            text-align: center;
            margin: 20px;
        }
        button {
            padding: 10px 15px;
            margin: 5px;
            border: none;
            background-color: #007bff;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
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
</head>
<body>
    <div class="download-buttons">
        <button onclick="downloadAsImage()">Download as Image</button>
        <button onclick="downloadAsPDF()">Download as PDF</button>
        <a class="btn btn-primary btn-md py-2" href="<?= base_url('student/certificate/'.$data->student_id); ?>">Go Back</a>
    </div>
    <main class="my-5" id="certificate">
        <div class="cer-head">
            <div class="certificate watermarked-div">
                <div class="watermark-background">
                    <?php
                    $i = 0;
                    while($i <= 65){
                        $i++;
                    ?>
                    <span class="p-3">NIELIT AURANGABAD NIELIT AURANGABAD NIELIT AURANGABAD NIELIT AURANGABAD NIELIT AURANGABAD NIELIT AURANGABAD</span> <br>
                    <?php } ?>
                </div>
                <div class="certificate-background"></div>
                <div class="header">
                    <div class="d-flex justify-content-between my-3">
                        <p class="font-weight-bold">Certificate No: <span class="text-danger"><?= $data->certificate_no ?></span> </p>
                        <p class="font-weight-bold">Regn. No. : <?= $data->regn_no ?></p>
                    </div>
                    <h2 class="m-0" style="color: darkblue;">National Institute of Electronics & Information Technology</h2>
                    <h4 class="m-0 small" style="color: darkblue;">(NIELIT), Aurangabad-431 004 (Maharashtra) India.</h4>
                    <p class="mt-4 mb-0 font-weight-bold small">An Autonomous Scientific Society under the Administrative control of Ministry of Electronics and Information Technology (MeitY)</p>
                    <p class="font-weight-bold mb-4">GOVERNMENT OF INDIA</p>
                    <img class="logo mb-4" src="https://nielitaurangabad.in/uploads/school_content/logo/1711019561-170602601765fc162997f15!NIELIT_logo.jpg">
                    <h2 style="font-family: monospace;color: rgb(250, 15, 15)">PROVISIONAL CERTIFICATE</h2>
                </div>
                <div class="content">
                    <p class="text-center mb-4">This is to certify that,</p>
                    <p class="text-center m-0"><strong><?= $data->student_name ?></strong></p>
                    <p class="text-center m-0">was a bonafide student of this institute from the academic Years <?= $data->academic_years ?></p>
                    <p class="text-center my-4">for the following Under Graduation Degree Course,</p>
                    <p class="text-center darkblue" style="font-size: 25px !important"><strong><?= $data->course ?></strong></p>
                    <p class="text-center darkblue my-4" style="font-size: 25px !important"><strong><?= $data->specialization ?></strong></p>
                    <p class="text-center">He has fulfilled the requirements for the award of</p>
                    <p class="text-center my-4"><strong class="darkblue"><?= $data->passing_title ?></strong> in <?= $data->passing_month_year ?>.</p>
                    <p class="text-center">His performance at the end of the course is as follows:</p>
                    <p class="text-center my-4"><strong>CGPA = <?= $data->cgpa ?></strong> to the scale of 10 points.</p>
                </div>
                <div class="footer d-flex justify-content-between" style="margin-top: 4em;margin-bottom: 4em;">
                    <p>Date: <span><?= $data->issue_date ?></span></p>
                    <p>Controller of Examinations</p>
                </div>
                <p class="text-primary my-3" style="color: blue !important"> *Note: This Certificate is valid for 2 years only, from the date of Passing the course.</p>
            </div>
        </div>
    </main>
    <script>
        async function captureMainElement() {
            const mainElement = document.getElementById("certificate");
            return await html2canvas(mainElement, { scale: 2 });
        }

        async function downloadAsImage() {
            const canvas = await captureMainElement();
            const image = canvas.toDataURL("image/png");

            const link = document.createElement("a");
            link.href = image;
            link.download = "certificate.png";
            link.click();
        }

        async function downloadAsPDF() {
            const { jsPDF } = window.jspdf;
            const canvas = await captureMainElement();
            const imgData = canvas.toDataURL("image/png");

            const pdf = new jsPDF("p", "mm", "a4");
            const imgWidth = 210; 
            const imgHeight = (canvas.height * imgWidth) / canvas.width; 

            pdf.addImage(imgData, "PNG", 0, 10, imgWidth, imgHeight);
            pdf.save("certificate.pdf");
        }
    </script>
</body>
</html>
