<?php
include 'session.php';


?>



<!doctype html>
<html lang="en">

<head>
    <!--============================== Required meta tags ===========================-->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!--============================= Fonts =======================================-->
    <link href="https://fonts.googleapis.com/css?family=Roboto:100i,300,300i,400,700" rel="stylesheet">

    <!--============================= CSS =======================================-->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="style.css">

    <script src="assets/js/jquery-3.2.1.slim.min.js"></script>

    <title>Student Management</title>
    <link rel="shourtcut icon" type="image/png" href="assets/img/favicon.png">
</head>

<body>
    <!--================= Header-area ======================-->
    <div class="header-area header-absoulate">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="logo">
                        <a href="">
                            <i class="fa fa-home"></i>
                            <span>RTE<span id="na">Admission</span></span>
                        </a>
                    </div>
                </div>
    <!--================== Main menu-area ====================-->
                <div class="col-md-7">
                    <div class="main-menu">
                        <?php include('component/menu.php'); ?>
                    </div>
                </div>
                <div class="col-md-1 text-right">
                   
                </div>
            </div>
        </div>
    </div>
    <!--======================= Slide-area =======================-->
    <div class="welcome-area slider-bg-1 " style="height: 70px;margin-bottom: 20px">
        <div class="owl-carousel slider-content" >
            
            
        </div>
    </div>
    <!--=========================== Content-area ============================-->
    <div class="content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">

<div class="form-area">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="section-title">
                    <h3>Enquiry List</h3>
                </div>
<?php 
// Query to fetch student data
$sql_student = "SELECT * FROM student WHERE uid='$uname'";
$result_student = $cn->query($sql_student);

if ($result_student->num_rows > 0) {
    // Output data of each row
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Student Name</th><th>Guardian Name</th><th>Contact</th><th>Email</th><th>Address</th><th>School</th><th>Class</th><th>Shift</th><th>Gender</th><th>Blood Group</th><th>Division</th><th>Status</th></tr>";
    while($row_student = $result_student->fetch_assoc()) {
        // Fetch school name for each student
        $school_id = $row_student['school'];
        $sql_school = "SELECT name FROM school WHERE id='$school_id'";
        $result_school = $cn->query($sql_school);
        $row_school = $result_school->fetch_assoc();
        $school_name = $row_school['name'];

        // Determine row color and status text based on status
        $row_color = '';
        $status_text = '';
        if ($row_student['status'] == 'E') {
            $status_text = 'Processing';
        } elseif ($row_student['status'] == 'R') {
            $row_color = '#FCA991';
            $status_text = 'Rejected';
        } elseif ($row_student['status'] == 'A') {
            $row_color = '#A3FC91 ';
            $status_text = "<a href='download.php?id=" . $row_student['id'] . "'>Download</a>";
        }

        // Output student data along with formatted row
        echo "<tr style='background-color: $row_color;'>";
        echo "<td>" . $row_student["id"] . "</td>";
        echo "<td>" . $row_student["sname"] . "</td>";
        echo "<td>" . $row_student["gname"] . "</td>";
        echo "<td>" . $row_student["contact"] . "</td>";
        echo "<td>" . $row_student["email"] . "</td>";
        echo "<td>" . $row_student["address"] . "</td>";
        echo "<td>" . $school_name . "</td>";
        echo "<td>" . $row_student["class"] . "</td>";
        echo "<td>" . $row_student["shift"] . "</td>";
        echo "<td>" . $row_student["gender"] . "</td>";
        echo "<td>" . $row_student["blgroup"] . "</td>";
        echo "<td>" . $row_student["division"] . "</td>";
        echo "<td>" . $status_text . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "0 results";
}
?>




            </div>
        </div>
    </div>
</div>


                </div>
            </div>
        </div>
    </div>
    <!--========================== Footer-area ===============================-->
    <footer>
        <div class="container">
            <div class="row">
               
                
               
                <p class="copy-right">Copyright &copy;Developed By Students</p>
            </div>
        </div>
    </footer>


    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->

    <script src="assets/js/popper-1.12.9.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/owl.carousel.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>

</html>
