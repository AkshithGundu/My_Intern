<?php
    include('dbconn.php');
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $age = $_POST['age'];

    if($fname==" " || empty($fname)) {
        header('location:home.php?message=you need to fill First Name');
    }
    elseif($lname==" " || empty($lname)) {
        header('location:home.php?message=you need to fill Last Name');
    }
    elseif($age==" " || empty($age)) {
        header('location:home.php?message=you need to fill Age');
    }
    else{
        
    $query = "insert into `students`(`first_name`,`last_name`,`age`) values('$fname','$lname','$age')";
 
    $result = mysqli_query($conn, $query);

    if(!$result){
        die("Query Failed to execute");
    }
    else {
        header('location:home.php?msg=Data Inserted Successfully');
    }
    }
?>