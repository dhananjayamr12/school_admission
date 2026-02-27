<?php

   $id=$_GET['id'];

        include 'session.php';
        $sql = "DELETE FROM `school` WHERE `id`='$id'";

        if(mysqli_query($cn, $sql)) {
            echo "<script type=\"text/javascript\">alert(\"Successfully Deleted\");";
            echo "window.location.href='schoool';</script>"; 
           
        } else {
            echo "<script type=\"text/javascript\">alert(\"Error \");";
            echo "window.location.href='schoool';</script>"; 
        }
     
        
?>
