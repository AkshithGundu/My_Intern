<?php
$servername="localhost:3307";
$username="root";
$password="";
$dbname="crud_opr";

$conn=mysqli_connect($servername, $username, $password, $dbname);
if(!$conn){
    die("connection failed");
}
else
{
    echo "connection successfull";
}
?>