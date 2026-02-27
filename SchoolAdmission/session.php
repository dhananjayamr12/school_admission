<?php 
    session_start();
    if(isset($_SESSION['uname']) && isset($_SESSION['pass']))
    {
        $uname=$_SESSION['uname'];
        $pass=$_SESSION['pass'];
    }
    else 
    {
        header("location:logout");
    }
    include 'dbconfig.php';
?>