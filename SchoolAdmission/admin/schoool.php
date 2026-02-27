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
    <div class="welcome-area slider-bg-1 " style="height: 70px;">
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
					<h3>Add Schools</h3>
				</div>

				<div class="row">
					<div class="col-md-12">
						<form action="addschool" method="post">
                                                    <div class="row" >
								<div class="col-md-6" >
									<div class="left-side-form">
										<h5><label for="sname">School Name</label>
										</h5>
                                                                                <p><input type="text" name="sname" ></p>

										
										<p><input type="submit" name="add" value="ADD"></p>
                                                                                
									</div>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
         
                                <div class="section-title">
                                    <h3>School list</h3>
                                </div>
                        <?php 
                        
                        $sql = "SELECT `id`, `name` FROM `school`";
$result = $cn->query($sql);
$slno=0;

if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr><th>ID</th><th>Name</th><th>Actions</th></tr>";
    while($row = $result->fetch_assoc()) {
        $slno++;
        $id=$row['id'];
        $sname=$row['name'];
        echo "<tr><td>$slno</td><td>$sname</td><td><a class= 'action-e' href='sedit?id=$id'>Edit</a><a class= 'action-d' href='sdelete?id=$id'>Delete</a></td></tr>";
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
