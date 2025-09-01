<?php
include ('dbconn.php');
 
if(isset($_GET['id'])){
   $id = $_GET['id'];
 
$query = "delete from `students` where `id` = '$id'";
$result = mysqli_query($conn, $query);
 
if(!$result){
    die("Query failed".mysqli_error($conn));
}
else{
    header('location:index.php?message=You have deleted the RECORD!');
}
 
}
?>