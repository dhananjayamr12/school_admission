<?php
if(isset($_POST['reg'])) {
    $name = $_POST['name'];
    $phno = $_POST['phno'];
    $email = $_POST['email'];
    $ads=$_POST['address'];
    $pass = $_POST['pass'];
    $rpass = $_POST['cpass'];

    if($pass == $rpass) {
        include 'dbconfig.php';
        $sql = "INSERT INTO `reg`(`name`, `phno`, `email`, `adrs`, `pass`) VALUES ('$name','$phno','$email','$ads','$pass')";

        if(mysqli_query($cn, $sql)) {
            echo "<script type=\"text/javascript\">alert(\"Successfully Registred \");";
            echo "window.location.href='index';</script>"; 
           
        } else {
            echo "<script type=\"text/javascript\">alert(\"Error \");";
            echo "window.location.href='reg';</script>"; 
        }
    } else {
        echo "<script type=\"text/javascript\">alert(\"Re-entered password does not match\");";
        echo "window.location.href='reg';</script>";
    }
} else {
    header("location:logout");
}
?>
