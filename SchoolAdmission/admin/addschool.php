<?php
if(isset($_POST['add'])) {
    $sname = $_POST['sname'];
   

        include 'session.php';
        $sql = "INSERT INTO `school`(`id`, `name`) VALUES (NULL,'$sname')";

        if(mysqli_query($cn, $sql)) {
            echo "<script type=\"text/javascript\">alert(\"Successfully Added \");";
            echo "window.location.href='schoool';</script>"; 
           
        } else {
            echo "<script type=\"text/javascript\">alert(\"Error \");";
            echo "window.location.href='schoool';</script>"; 
        }
     
} else {
    header("location:logout");
}
?>
