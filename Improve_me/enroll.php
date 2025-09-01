<?php 
session_start(); 
require 'dbcon.php';

if(isset($_SESSION['userid'])) {
    $sql = "SELECT * FROM user WHERE id = :id";
    $statement = $pdo->prepare($sql);
    $statement->execute([':id' => $_SESSION['userid']]);
    $user    = $statement->fetch();
    $name = $user['name'];
} else {
  header('Location: login.php');
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Darwin Dawkins Library</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="mystyles.css">
<style>
body {font-family: "Times New Roman", Georgia, Serif;}
h1, h2, h3, h4, h5, h6 {
  font-family: "Playfair Display";
  letter-spacing: 5px;
}
</style>
</head>
<body>

<!-- Navbar (sit on top) -->
<div class="w3-top">
  <div class="w3-bar w3-white w3-padding w3-card" style="letter-spacing:4px;">
    <a href="#home" class="w3-bar-item w3-button">Darwin Dawkins Library</a>
	
    <!-- Right-sided navbar links. Hide them on small screens -->
    <div class="w3-right w3-hide-small">
      <a href="#view" class="w3-bar-item w3-button">View</a>
      <a href="#edit" class="w3-bar-item w3-button">Edit</a>
      <a href="#add" class="w3-bar-item w3-button">Add</a>
      <a href="#delete" class="w3-bar-item w3-button">Delete</a>
      <a href="index.php" class="w3-bar-item w3-button"></a>
    </div> 
  </div>
</div>

<!-- Header -->
<header class="w3-display-container w3-content w3-wide" style="max-width:1600px;min-width:500px" id="home"></header>

<!-- Page content -->
<div class="w3-content" style="max-width:1100px">
  <!-- About Section  -->
  <div class="w3-row w3-padding-64" id="about">
  <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
    <form action="usc.php" method="post">
    <h1>Courses Lists</h1>
    <table>
        <tr>
            <th>Courseid</th>
            <th>Course Name</th>
            <th>Enroll</th>
        </tr>
        <tr>
            <td>1</td>
            <td>Python</td>
            <!-- <td><a href="user_course_status.php">enroll</a></td> -->
            <!-- <td><a href="usc.php">enroll</a></td> -->
            <td>
                <form action="usc.php" method="post">
                <input type="hidden" name="cid" value="1">
                <input type="submit" value="Enroll">
                </form>
            </td>
        </tr>
        <tr>
            <td>2</td>
            <td>SQL</td>
            <!-- <td><a href="user_course_status.php">enroll</a></td> -->
            <td>
                <form action="usc.php" method="post">
                <input type="hidden" name="cid" value="2">
                <input type="submit" value="Enroll">
                </form>
            </td>
        </tr>
        <tr>
            <td>3</td>
            <td>HTML</td>
            <!-- <td><a href="user_course_status.php">enroll</a></td> -->
            <td>
                <form action="usc.php" method="post">
                <input type="hidden" name="cid" value="3">
                <input type="submit" value="Enroll">
                </form>
            </td>
        </tr>
        <tr>
            <td>4</td>
            <td>LMS</td>
            <!-- <td><a href="user_course_status.php">enroll</a></td> -->
            <td>
                <form action="usc.php" method="post">
                <input type="hidden" name="cid" value="4">
                <input type="submit" value="Enroll">
                </form>
            </td>
        </tr>
        <tr>
            <td>4</td>
            <td>NLP</td>
            <!-- <td><a href="user_course_status.php">enroll</a></td> -->
            <td>
                <form action="usc.php" method="post">
                <input type="hidden" name="cid" value="5">
                <input type="submit" value="Enroll">
                </form>
            </td>
        </tr>
    </table><br><br>
    <a href="index.php">Back</a>
    </form>
    </div>
</body>
</html>
    <?php if(isset($_SESSION['userid'])) { ?>    
    <p>Hi <?= $name ?>, Welcome!</p>
    <?php } else { ?>
    <p>Login <a href="login.php">Here</a></p>
    <?php } ?>  
  </div>
<!-- End page content -->
</div>

<!-- Footer -->
<footer class="w3-center w3-light-grey w3-padding-32">
  <p>Powered by <a href="https://www.cognizant.com/" title="Cognizant" target="_blank" class="w3-hover-text-green">Cognizant	</a></p>
</footer>

</body>
</html>
