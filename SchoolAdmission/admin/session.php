
<?php 
    session_start();
    if(isset($_SESSION['auname']) && isset($_SESSION['apass']))
    {
        $uname=$_SESSION['auname'];
        $pass=$_SESSION['apass'];
    }
    else 
    {
        header("location:logout");
    }
    include 'dbconfig.php';
?>