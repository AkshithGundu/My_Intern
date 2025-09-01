<?php
require 'dbcon.php';

if (!isset($_GET['cid'])) {
    echo "Course ID not provided.";
    exit();
}

$cid = $_GET['cid'];

// Fetch course details
// $sql = "SELECT cid, cname, desc, duration,keywords FROM course WHERE cid = :cid";
$sql = "SELECT cid, cname, `desc`, duration, keywords FROM course WHERE cid = ?";

$statement = $pdo->prepare($sql);
$statement->execute([$cid]);
$course = $statement->fetch();

if (!$course) {
    echo "Course not found.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Details</title>
    <style>
        body {
            font-family: "Times New Roman", Georgia, Serif;
            padding: 20px;
        }
        .course-box {
            border: 1px solid #ccc;
            padding: 20px;
            margin: 30px auto;
            max-width: 600px;
            box-shadow: 2px 2px 10px #aaa;
        }
        h2 {
            font-family: "Playfair Display";
            letter-spacing: 2px;
        }
    </style>
</head>
<body>

<div class="course-box">
    <h2><?= htmlspecialchars($course['cname']) ?></h2>
    <p><strong>Description:</strong> <?= htmlspecialchars($course['desc']) ?></p>
    <p><strong>Duration:</strong> <?= htmlspecialchars($course['duration']) ?></p>
    <p><strong>keywords:</strong> ₹<?= htmlspecialchars($course['keywords']) ?></p>
</div>

<a href="mycourses.php">← Back to My Courses</a>

</body>
</html>





<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Page</title>
</head>
<body>
    <div>
        <img src="#ceem" alt="HTML">
        <h3>HTML Tutorials</h3>
        <p>3 Hours Duration</p>
        <p>400/- Rupess</p>
 
    </div>
    <div>
        <img src="#ceem" alt="HTML">
        <h3>CSS Tutorials</h3>
        <p>3 Hours Duration</p>
        <p>500/- Rupess</p>
       
 
    </div>
    <div>
        <img src="#ceem" alt="HTML">
        <h3>JavaScript Tutorials</h3>
        <p>5 Hours Duration</p>
        <p>800/- Rupess</p>
       
 
    </div>
    <div>
        <img src="#ceem" alt="HTML">
        <h3>PHP Tutorials</h3>
        <p>10 Hours Duration</p>
        <p>2K/- Rupess</p>
       
 
    </div><br><br>
    <a href="student1.php">Back to student page</a>
</body>
</html>
  -->