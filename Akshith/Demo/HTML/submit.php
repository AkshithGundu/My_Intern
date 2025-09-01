<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Genc_demo";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$First_name = $_POST['First_name'];
$Last_name = $_POST['Last_name'];
$email = $_POST['email'];
$phone_number = $_POST['phone_number'];
$Gender = $_POST['Gender'];
$Course = $_POST['Course'];

$sql = "INSERT INTO user_details (First_name, Last_name, email, phone_number, Gender, Course)
VALUES ('$First_name', '$Last_name', '$email', '$phone_number', '$Gender', '$Course')";

if ($conn->query($sql) === TRUE)
{
    echo "New record inserted successfully!";
}
else
{
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
