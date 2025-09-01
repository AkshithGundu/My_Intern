<?php 
session_start(); 
require 'dbcon.php';

// if(isset($_SESSION['userid'])) {
//     $sql = "SELECT * FROM user WHERE id = :id";
//     $statement = $pdo->prepare($sql);
//     $statement->execute([':id' => $_SESSION['userid']]);
//     $user    = $statement->fetch();
//     $name = $user['name'];
// } else {
//   header('Location: login.php');
// }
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
    <a href="#home" class="w3-bar-item w3-button">Darwin Dawkins Library</a><br><br><br>
	
    <!-- Right-sided navbar links. Hide them on small screens -->
    <!-- <div class="w3-right w3-hide-small">
      <a href="add_user1.php" class="w3-bar-item w3-button">Add User</a>
      <a href="add_course.php" class="w3-bar-item w3-button">Add Course</a>
      <a href="logout.php" class="w3-bar-item w3-button">Logout</a>
    </div>     -->
    <div class="w3-right w3-hide-small">
    <!-- <?php if(isset($_SESSION['userid']) && $_SESSION['roleid'] == 1) { ?>
      <a href="add_course.php" class="w3-bar-item w3-button">Add Course</a>
      <a href="add_user1.php" class="w3-bar-item w3-button">Add User</a>
      <?php } elseif(isset($_SESSION['userid']) && $_SESSION['roleid'] == 2) { ?>
        <a href="#borrow" class="w3-bar-item w3-button">Borrow</a>
        <a href="mycourses.php" class="w3-bar-item w3-button">My Courses</a>
      <?php } elseif(isset($_SESSION['userid']) && $_SESSION['roleid'] == 3) { ?>
        <a href="mycourses.php" class="w3-bar-item w3-button">Books</a>
        <a href="mycourses.php" class="w3-bar-item w3-button">My Courses</a>
        <a href="mycourses.php" class="w3-bar-item w3-button">Contact</a>
      <?php } ?> -->
      <!-- <?php if(isset($_SESSION['userid'])) { ?>
      <a href="logout.php" class="w3-bar-item w3-button">Logout</a>
      <?php } ?>
    </div> -->
  </div>
</div>

<!-- Header -->
<header class="w3-display-container w3-content w3-wide" style="max-width:1600px;min-width:500px" id="home"></header>

<!-- Page content -->
<div class="w3-content" style="max-width:1100px">
    <table>
        <tr>
            <th>Username</th>
            <th>Coursename</th>
            <th>Course Status</th>
        </tr>
        <tr>
            <td>Student</td>
            <td>Python</td>
            <td>Completed</td>
        </tr>
        <tr>
            <td>Student</td>
            <td>SQL</td>
            <td>Completed</td>
        </tr>
        <tr>
            <td>Arjun</td>
            <td>NLP</td>
            <td>Completed</td>
        </tr>
        <tr>
            <td>Akshith</td>
            <td>HTML</td>
            <td>Completed</td>
        </tr>
        <tr>
            <td>Arjun</td>
            <td>SQL</td>
            <td>Completed</td>
        </tr>
    </table>

  <!-- About Section  -->
  <!-- <div class="w3-row w3-padding-64" id="about">		
    <?php if(isset($_SESSION['userid'])) { ?>    
    <p>Hi <?= $name ?>, Welcome!</p>
    <?php } else { ?>
    <p>Login <a href="login.php">Here</a></p>
    <?php } ?>  
  </div> -->
<!-- End page content -->
</div>

<!-- Footer -->
<footer class="w3-center w3-light-grey w3-padding-32">
  <p>Powered by <a href="https://www.cognizant.com/" title="Cognizant" target="_blank" class="w3-hover-text-green">Cognizant	</a></p>
</footer>

</body>
</html>
