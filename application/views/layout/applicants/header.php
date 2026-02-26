<!DOCTYPE html>
<html lang="en">
<head>
  <title>NIELIT</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src=  
      'https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js'>  
      <script src="https://code.jquery.com/jquery-3.6.0.min.js">
    </script>
    <script src="https://code.jquery.com/ui/1.13.1/jquery-ui.min.js"></script>
    <link rel="stylesheet" href="<?php echo base_url(); ?>backend/datepicker/css/bootstrap-datetimepicker.css">
    <script src="<?php echo base_url(); ?>backend/datepicker/js/bootstrap-datetimepicker.js"></script>
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.min.css">
    <!-- Select2 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" />
    </script>  
      <script>
    $(document).ready(function() {
        $('#nationality').select2({
            placeholder: 'Select Nationality', // Optional placeholder text
            allowClear: true, // Allow clearing selected options
            // Add any additional options or callbacks as needed
        });
    });
</script>

  
  <style>
    /* Set the sidebar width and background color */
            .download-button-container {
            text-align: center;
            margin: 20px;
        }

        .download-button {
            background-color: #1da0e0;
            color: white;
            padding: 10px 10px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin: 4px 2px;
            cursor: pointer;
            border: none;
            border-radius: 5px;
        }

        .download-button:hover {
            background-color: #1da0e0;
        }
        .custom-p {
            text-align:center;
    line-height: 1px;
    font-weight:bolder;
}
    .sidebar {
      height: 100%;
      width: 250px;
      position: fixed;
      top: 0;
      left: 0;
      background-color: #fff; /* Black color */
      padding-top: 3.5rem; /* Adjusted padding */
      margin-top: 0; /* Remove default margin */
      transition: transform 0.3s ease;
    }

    /* Style the sidebar links */
    .sidebar a {
      padding: 10px 15px;
      text-decoration: none;
      font-size: 18px;
      color: black;
      display: block;
    }

    /* Change the color of sidebar links on hover */
    .sidebar a:hover {
      background-color: #1da0e0;
    }

    /* Main content */
    .main-content {
      margin-left: 250px; /* Same as the sidebar width */
      padding-top: 3.5rem; /* Adjusted padding to align with sidebar */
      transition: margin-left 0.3s ease;
    }

    /* Hide the sidebar on small screens */
    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-250px);
      }
      .sidebar.show {
        transform: translateX(0);
      }
      .main-content {
        margin-left: 0;
      }
    }

    .navbar-dark {
      background-color: #1da0e0 !important;
    }

    .navbar.fixed-top {
      position: fixed;
      top: 0;
      width: 100%;
    }

    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f4f4f4;
    }

    .container {
      max-width: 800px;
      margin: 20px auto;
      padding: 20px;
      background-color: #fff;
      border-radius: 5px;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    h1 {
      text-align: center;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    th, td {
      padding: 8px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    th {
      background-color: #f2f2f2;
    }

    .action-btn {
      display: block;
      width: 100%;
      text-align: center;
      padding: 5px;
      background-color: #007bff;
      color: #fff;
      text-decoration: none;
      border-radius: 3px;
    }

    .action-btn:hover {
      background-color: #0056b3;
    }

    .complete {
      color: green;
    }

    .incomplete {
      color: red;
    }
    
        .complete {
        color: green;
    }

   .text-left {
      text-align: left;
      display: block;
      margin-bottom: 5px;
    }
  .radio-group {
  display: flex;
  align-items: center;
}

.radio-inline {
  margin-right: 15px; /* Adjust the spacing between labels if necessary */
}

.text-danger {
  margin-left: 10px; /* Adjust the spacing between the last radio button and the error message if necessary */
}

    .progress {
    position: relative;
    }
    .progress-percent {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: #333;
    font-weight: bold;
    }
    html {  
    height: 100%  
    }  
    p {  
    color: grey  
    }  
    h1 {  
    text-transform: uppercase;  
    color: green;  
    font-weight: normal;  
    text-align: center;  
    margin: 10;  
    padding: 10  
    }  
    #heading {  
    text-transform: capitalize;  
    color: #004a9b;  
    font-weight: normal  
    }  
    #msform {  
    text-align: center;  
    position: relative;  
    margin: 20px  
    }  
    #msform fieldset {  
    background: white;  
    border: 0 none;  
    border-radius: 0.5rem;  
    box-sizing: border-box;  
    width: 100%;  
    margin: 0;  
    padding-bottom: 20px;  
    position: relative  
    }  
    .form-card {  
    text-align: left  
    }  
    #msform fieldset:not(:first-of-type) {  
    display: none  
    }  
    #msform textarea {  
    padding: 8px 15px 8px 15px;  
    border: 1px solid #ccc;  
    border-radius: 0px;  
    margin-bottom: 15px;  
    margin-top: 2px;  
    width: 100%;  
    box-sizing: border-box;  
    font-family: montserrat;  
    color: #2C3E50;  
    background-color: #ECEFF1;  
    font-size: 16px;  
    letter-spacing: 1px  
    }  
    #msform input:focus  
    {  
    -moz-box-shadow: none !important;  
    -webkit-box-shadow: none !important;  
    box-shadow: none !important;  
    border: 1px solid green;  
    outline-width: 0  
    }  
    #msform textarea:focus {  
    -moz-box-shadow: none !important;  
    -webkit-box-shadow: none !important;  
    box-shadow: none !important;  
    border: 1px solid green;  
    outline-width: 0  
    }  
    #msform .action-button {  
    width: 200px;  
    background: #1da0e0;  
    font-weight: bold;  
    color: white;  
    border: 0 none;  
    border-radius: 0px;  
    cursor: pointer;  
    padding: 10px 5px;  
    margin: 10px 0px 10px 5px;  
    float: right  
    }  
    #msform .action-buttonS {  
    width: 200px;  
    background: #254792            ;  
    font-weight: bold;  
    color: white;  
    border: 0 none;  
    border-radius: 0px;  
    cursor: pointer;  
    padding: 10px 5px;  
    margin: 10px 0px 10px 5px;  
    float: right  
    }  
    #msform .action-button:hover  
    {  
    background-color: #254792  
    }  
    #msform .action-button:focus {  
    background-color: #254792  
    }  
    #msform .action-button-pre {  
    width: 100px;  
    background:#707273;  
    font-weight: bold;  
    color: white;  
    border: 0 none;  
    border-radius: 0px;  
    cursor: pointer;  
    padding: 10px 5px;  
    margin: 10px 5px 10px 0px;  
    float: right  
    }  
    #msform .action-button-pre:hover  
    {  
    background-color: #000000  
    }  
    #msform .action-button-pre:focus {  
    background-color: #000000  
    }  
    .card {  
    z-index: 0;  
    border: none;  
    position: relative  
    }  
    .fs-title {  
    font-size: 25px;  
    color: #333;  
    margin-bottom: 15px;  
    font-weight: normal;  
    text-align: left;
    font-weight: bold;
    }  
    .purple-text {  
    color: green;  
    font-weight: normal  
    }  
    .steps {  
    font-size: 15px;  
    color: black;  
    margin-bottom: 1px;  
    font-weight: normal;  
    text-align: center;  
    background-color: #1da0e0;
    }  
    .fieldlabels {  
    color: gray;  
    text-align: left  
    }  
    #progressbar {  
    margin-bottom: 20px;  
    overflow: hidden;  
    color: lightgrey  
    }  
    #progressbar .active {  
    color: #333 
    }  
    #progressbar li {  
    list-style-type: none;  
    font-size: 15px;  
    width: 14%;  
    float: left;  
    position: relative;  
    font-weight: 400  
    }  
    #progressbar #account::before {
    font-family: "Font Awesome 5 Free"; /* Make sure FontAwesome is loaded */
    font-weight: 900; /* Adjust font weight if needed */
    font-style: normal; /* Ensure normal font style */
    content: "1"; /* Unicode value for the user icon in FontAwesome */
    }
    #progressbar #personal:before {  
    font-family: FontAwesome;  
    content: "2"  
    }  
    #progressbar #payment:before {  
    font-family: FontAwesome;  
    content: "3"  
    }  
    #progressbar #educational:before {  
    font-family: FontAwesome;  
    content: "4"  
    }  
    #progressbar #document:before {  
    font-family: FontAwesome;  
    content: "5"  
    }   
    #progressbar #manualpayment:before {  
    font-family: FontAwesome;  
    content: "6"  
    }   
    #progressbar #confirm:before {  
    font-family: FontAwesome;  
    content: "7"  
    }  
    #progressbar li:before {  
    width: 50px;  
    height: 50px;  
    line-height: 45px;  
    display: block;  
    font-size: 20px;  
    color: #ffffff;  
    background: lightgray;  
    border-radius: 50%;  
    margin: 0 auto 10px auto;  
    padding: 2px  
    }  
    #progressbar li:after {  
    content: '';  
    width: 100%;  
    height: 2px;  
    background: lightgray;  
    position: absolute;  
    left: 0;  
    top: 25px;  
    z-index: -1  
    }  
    #progressbar li.active:before  
    {  
    background: #1da0e0  
    }  
    #progressbar li.active:after {  
    background: #1da0e0
    }  
    .progress {  
    height: 15px;
    margin:20px;
    }  
    .pbar {  
    background-color: #1da0e0
    }  
    .fit-image {  
    width: 100%;  
    object-fit: cover  
    }  
    .col-md-6
    {
    text-align: left;
    }
    th
    {
    font-size: 12px;
    }
    .table th, .table td {
    border-right: 1px solid #dadfe3;
    }
    
/* Adjust width, height, and line-height for small screens */
@media (max-width: 767.98px) {
    #progressbar li:before {
         content: '';  
        width: 20px; /* Adjust width */
        height: 20px; /* Adjust height */
        line-height: 20px; /* Adjust line-height */
        font-size: 10px; /* Adjust font size */
        top: 10px !important; /* Adjust top position */
    }
     
}


  </style>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
  <img src="https://nielitaurangabad.in/uploads/school_content/logo/1711019561-170602601765fc162997f15!NIELIT_logo.jpg" height="60px" width="180px;" style="display: block; margin: 0 auto;"> 
  <a href="<?php echo base_url("Welcome/applicant_dashboard"); ?>" class="mt-3 text-center" style="background-color: #1da0e0 !important; color:white; display: block; padding: 5px; margin-bottom: 5px;">Dashboard</a>
  <a href="<?php echo base_url("Welcome/applicant_profile"); ?>" class="text-center" style="background-color: #1da0e0 !important; color:white;display: block; padding: 5px; margin-bottom: 5px;">Profile</a>
  <a href="<?php echo base_url("Welcome/logout"); ?>" class="text-center" style="background-color: #1da0e0 !important; color:white; display: block; padding: 5px; margin-bottom: 5px;">Logout</a>
</div>

<!-- Page content -->
<div class="main-content">
  <nav class="navbar navbar-expand-sm bg-dark navbar-dark fixed-top">
    <div class="container-fluid">
      <button class="navbar-toggler" type="button" onclick="toggleSidebar()">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="collapsibleNavbar">
        <ul class="navbar-nav m-auto">
          <li class="nav-item">
            <span style="color: #fff; font-size: 20px; font-weight: bold; align:center;">National Institute of Electronics and Information Technology</span>
          </li>
        </ul>
      </div>
    </div>
  </nav>



<script>
  function toggleSidebar() {
    var sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('show');
  }
</script>

</body>
</html>
