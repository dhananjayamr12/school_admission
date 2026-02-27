<?php 

    if(isset($_POST['login']))
    {
        $uname=$_POST['uname'];
        $pass=$_POST['pass'];
        include 'dbconfig.php';
        $sql="SELECT * FROM `reg` WHERE `email`='$uname' AND `pass`='$pass'";
            $result=$cn->query($sql);
            if($result->num_rows>0)
            {
                 while($row=$result->fetch_assoc())
                 {
                     session_start();
                     $_SESSION['uname']=$uname;
                     $_SESSION['pass']=$pass;
                      echo "<META http-equiv=\"refresh\" content=\"0;home\">";
                      
                 }
            }
            else 
            {
                echo "<script type=\"text/javascript\">alert(\"Username Password Does not Match\");</script>";
                echo "<META http-equiv=\"refresh\" content=\"0;index\">";
            }
    }
    else 
    {
        header("location:logout");
    }


?>
