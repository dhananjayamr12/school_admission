<?php
include 'dbconfig.php';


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
                    <h3>Admission form</h3>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <form action="stadd" method="post">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="left-side-form">
                                        <h5><label for="sname">Student name</label></h5>
                                        <p><input type="text" name="sname" value=""></p>

                                        <h5><label for="gname">Guardian name</label></h5>
                                        <p><input type="text" name="gname" value=""></p>

                                        <h5><label for="contact">Contact</label></h5>
                                        <p><input type="text" name="contact" value=""></p>

                                        <h5><label for="email">Email</label></h5>
                                        <p><input type="text" name="email" value=""></p>

                                        <h5><label for="address">Address</label></h5>
                                        <p><textarea name="address"></textarea></p>
                                        
                                          <h5><label for="school">Select School</label></h5>
                                        <p>
                                            <select name="school">
                                                <option value="">Select School</option>
                                                 <?php 
                        
                        $sql = "SELECT `id`, `name` FROM `school`";
$result = $cn->query($sql);


if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {

        $id=$row['id'];
        $sname=$row['name'];
        echo "<option value='$id'>$sname</option>";
    }

}
                        
                        
                        ?>
                                            </select>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="right-side-form">
                                      

                                        <h5><label for="class">Class</label></h5>
                                        <p>
                                            <select name="class" id="">
                                                <option value="">Select</option>
                                                <option value="1">1</option>
                                                <option value="2">2</option>
                                                <option value="3">3</option>
                                                <option value="4">4</option>
                                                <option value="5">5</option>
                                                <option value="6">6</option>
                                                <option value="7">7</option>
                                                <option value="8">8</option>
                                                <option value="9">9</option>
                                                <option value="10">10</option>
                                            </select>
                                        </p>

                                        <h5><label for="shift">Shift</label></h5>
                                        <p>
                                            <select name="shift" id="">
                                                <option value=" ">Select</option>
                                                <option >Day School</option>
                                                <option >Online</option>
                                            </select>
                                        </p>

                                        <h5><label for="gender">Gender</label></h5>
                                        <p>
                                            <input type="radio" name="gender" value="male" class="rad">Male 
                                             <input type="radio" name="gender" value="female" class="rad">Female
                                           <input type="radio" name="gender" value="others" class="rad">  Others
                                        </p>

                                        <h5><label for="blgroup">Blood group</label></h5>
                                        <p><input type="text" name="blgroup" value=""></p>

                                        <h5><label for="division">Division</label></h5>
                                        <p>
                                            <select name="division" id="">
                                                <option >N/A</option>
                                                <option >Primary</option>
                                                <option >Higher-Primary</option>
                                                <option >High-School</option>
                                            </select>
                                        </p>

                                        <p><input type="submit" name="submit" value="Submit"></p>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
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
