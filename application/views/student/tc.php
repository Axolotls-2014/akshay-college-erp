<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Certificate</title>
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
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
      font-weight: bold;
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
      top: 80%;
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
  </style>
</head>
<body>
  <div class="download-buttons">
    <button onclick="downloadAsImage()">Download as Image</button>
    <button onclick="downloadAsPDF()">Download as PDF</button>
    <a class="btn btn-primary btn-md py-2" href="<?= base_url('student/certificate/'.$data->student_id); ?>">Go Back</a>
  </div>

  <main id="certificate">
    <div class="cer-head">
      <div class="certificate" style="position: relative; font-family: 'Times New Roman', serif; width: 794px; min-height: 1123px;">
        
        <img src="https://nielitaurangabad.in/uploads/school_content/logo/1711019561-170602601765fc162997f15!NIELIT_logo.jpg" alt="Watermark"
          style="position: absolute; top: 50%; left: 50%; width: 400px; opacity: 0.08; transform: translate(-50%, -50%); z-index: 0;" />

        <div style="position: relative; z-index: 2;">
            <div class="d-flex justify-content-center"><div class="py-1 px-3" style="margin-top: -1em;font-weight:  bold;color:white;background-color: black; width: fit-content;">ORIGINAL</div></div>
            <h6 class="m-0 font-weight-bold text-center">NATIONAL INSTITUTE OF ELECTRONICS & INFORMATION TECHNOLOGY (NIELIT)</h6>
            <div class="text-center d-flex">
              <img class="logo" style="height: 4em;" src="https://nielitaurangabad.in/uploads/school_content/logo/1711019561-170602601765fc162997f15!NIELIT_logo.jpg">
              <div class="first">
                  <p class="m-0">
                    (An Autonomous Scientific Society under the administrative control of Ministry of Electronics & Information Technology (MeitY), Govt. of India) Dr. Babasaheb Ambedkar Marathwada University Campus, Aurangabad 431004, Maharashtra, India
                  </p>
              </div>
            </div>
          <hr>

          <h5 class="text-center mt-3 font-weight-bold">LEAVING CERTIFICATE</h5>
          <p class="text-center" style="font-style: italic;">
            (No change in any entry in this certificate shall be made except by the authority issuing it and any infringement of this requirements liable to involve the imposition of penalty such as that of rustication)
          </p>

          <div class="d-flex justify-content-between mb-3">
            <div><strong>Registration No. of Student</strong> : <?= $data->registration_no ?></div>
            <div><strong>Issue Sr. No</strong>: <span class="text-danger font-weight-bold"><?= $data->issue_sr_no ?></span></div>
          </div>

          <div>
            <div class="d-flex"><div class="w-50">1) Name of the Student in Full</div><div class="w-50 font-weight-bold">: <?= $data->student_name ?></div></div>
            <div class="d-flex"><div class="w-50">2) Mother's Name</div><div class="w-50 font-weight-bold">: <?= $data->mother_name ?></div></div>
            <div class="d-flex"><div class="w-50">3) Father's Name</div><div class="w-50 font-weight-bold">: <?= $data->father_name ?></div></div>
            <div class="d-flex"><div class="w-50">4) Caste/ sub- caste & Race</div><div class="w-50 font-weight-bold">: <?= $data->caste ?></div></div>
            <div class="d-flex"><div class="w-50">5) Nationality</div><div class="w-50 font-weight-bold">: <?= $data->nationality ?></div></div>
            <div class="d-flex"><div class="w-50">6) Place of Birth</div><div class="w-50 font-weight-bold">: <?= $data->place_of_birth ?></div></div>
            <div class="d-flex"><div class="w-50">7) Date of Birth, Month & Year</div><div class="w-50 font-weight-bold">: <?= $data->dob ?><br>: <?= $data->dob_in_words ?></div></div>
            <div class="d-flex"><div class="w-50">8) Last School / College attended</div><div class="w-50 font-weight-bold">: <?= $data->last_school ?></div></div>
            <div class="d-flex"><div class="w-50">9) Date of Admission</div><div class="w-50 font-weight-bold">: <?= $data->date_of_admission ?></div></div>
            <div class="d-flex"><div class="w-50">10) Progress</div><div class="w-50 font-weight-bold">: <?= $data->progress ?></div></div>
            <div class="d-flex"><div class="w-50">11) Conduct</div><div class="w-50 font-weight-bold">: <?= $data->conduct ?></div></div>
            <div class="d-flex"><div class="w-50">12) Date of Leaving Centre</div><div class="w-50 font-weight-bold">: <?= $data->date_of_leaving ?></div></div>
            <div class="d-flex"><div class="w-50">13) Year of Course Studying since</div><div class="w-50 font-weight-bold">: <?= $data->course_studied ?></div></div>
            <div class="d-flex"><div class="w-50">14) Reason of Leaving</div><div class="w-50 font-weight-bold">: <?= $data->reason_of_leaving ?></div></div>
            <div class="d-flex"><div class="w-50">15) Remarks</div><div class="w-50 font-weight-bold">: <?= $data->remarks ?></div></div>
          </div>

          <p class="mt-4 mb-1">Certified that the above information is in accordance with Institute Register</p>
          <div class="row text-center" style="margin-top: 10em;">
            <div class="col font-weight-bold">Prepared by</div>
            <div class="col font-weight-bold">Verified by</div>
            <div class="col font-weight-bold"><strong>Controller of Examinations</strong></div>
          </div>
          <div class="mt-2 font-weight-bold">Date : <span><?= $data->issue_date ?></span></div>
        </div>
      </div>
    </div>
  </main>

  <script>
    async function captureMainElement() {
      const mainElement = document.getElementById("certificate");
      return await html2canvas(mainElement, { scale: 2, useCORS: true });
    }

    async function downloadAsImage() {
      const canvas = await captureMainElement();
      const image = canvas.toDataURL("image/png");
      const link = document.createElement("a");
      link.href = image;
      link.download = "leaving_certificate.png";
      link.click();
    }

    async function downloadAsPDF() {
      const { jsPDF } = window.jspdf;
      const canvas = await captureMainElement();
      const imgData = canvas.toDataURL("image/png");
      const pdf = new jsPDF("p", "mm", "a4");
      const imgWidth = 210;
      const imgHeight = (canvas.height * imgWidth) / canvas.width;
      pdf.addImage(imgData, "PNG", 0, 0, imgWidth, imgHeight);
      pdf.save("leaving_certificate.pdf");
    }
  </script>
</body>

</html>
