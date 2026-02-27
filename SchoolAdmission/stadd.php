<?php
include 'session.php';

if(isset($_POST['submit'])) {
    // Retrieve form data
    $sname = $_POST['sname'];
    $gname = $_POST['gname'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $school = $_POST['school'];
    $class = $_POST['class'];
    $shift = $_POST['shift'];
    $gender = $_POST['gender'];
    $blgroup = $_POST['blgroup'];
    $division = $_POST['division'];

    // Insert into database
    $sql = "INSERT INTO `student`(`id`, `sname`, `gname`, `contact`, `email`, `address`, `school`, `class`, `shift`, `gender`, `blgroup`, `division`, `uid`, `status`) VALUES (NULL,'$sname', '$gname', '$contact', '$email', '$address', '$school', '$class', '$shift', '$gender', '$blgroup', '$division','$uname','E')";
   
           if(mysqli_query($cn, $sql)) {
            echo "<script type=\"text/javascript\">alert(\"Submitted Successfully\");";
            echo "window.location.href='viewenq';</script>"; 
           
        } else {
            echo "<script type=\"text/javascript\">alert(\"Error \");";
          //  echo "window.location.href='home';</script>"; 
        }
    
} else {
    header("location:logout");
}
?>
