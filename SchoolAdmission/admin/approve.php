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
<?php

if(isset($_POST['yes'])) {
    
    $id = $_GET['id'];

    $sql = "UPDATE student SET status='A' WHERE id=$id";

    if ($cn->query($sql) === TRUE)  {
            echo "<script type=\"text/javascript\">alert(\"Student approved successfully\");";
            echo "window.location.href='home';</script>"; 
           
        } else {
            echo "<script type=\"text/javascript\">alert(\"Error \");";
            echo "window.location.href='home';</script>"; 
        }


}

if(isset($_POST['no'])) 
    {
    header("Location: home");
    exit();
}
?>

<div class="form-area">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="section-title">
                    <h3>Do you Really Want to Approve</h3>
                    <form action="" method="POST">
                        
                        <input type="submit" value="Yes" name="yes">
                     
                        <input type="submit" value="No" name="no">   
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
