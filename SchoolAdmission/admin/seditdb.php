<?php
if(isset($_POST['edit'])) {
    $sname = $_POST['sname'];
   $id=$_GET['id'];

        include 'session.php';
        $sql = "UPDATE `school` SET `name`='$sname' WHERE `id`='$id'";

        if(mysqli_query($cn, $sql)) {
            echo "<script type=\"text/javascript\">alert(\"Successfully Updated\");";
            echo "window.location.href='schoool';</script>"; 
           
        } else {
            echo "<script type=\"text/javascript\">alert(\"Error \");";
            echo "window.location.href='schoool';</script>"; 
        }
     
} else {
    header("location:logout");
}
?>
