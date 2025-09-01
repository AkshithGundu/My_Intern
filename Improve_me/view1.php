<?php
session_start();
require 'dbcon.php';

if (!isset($_SESSION['userid']) || !isset($_GET['cid'])) {
    echo "Unauthorized access.";
    exit();
}

$uid = $_SESSION['userid'];
$cid = $_GET['cid'];

// Fetch course details
$sql = "SELECT cid, cname, `desc`, duration, keywords FROM course WHERE cid = ?";
$statement = $pdo->prepare($sql);
$statement->execute([$cid]);
$course = $statement->fetch();

if (!$course) {
    echo "Course not found.";
    exit();
}

// If "Mark as Complete" is clicked, update progress and redirect to certificate
// if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['complete'])) {
//     $update = $pdo->prepare("UPDATE user_course_status SET progress = 'completed' WHERE uid = :uid AND cid = :cid");
//     $update->execute([':uid' => $uid, ':cid' => $cid]);
//     header("Location: certificate.php?cid=$cid");
//     exit();
// }
    
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['complete'])) {
    header("Location: certificate.php?cid=$cid");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Course Details</title>
    <style>
        body {
            font-family: "Times New Roman", Georgia, Serif;
            padding: 20px;
            background-color: #f9f9f9;
        }
        .course-box {
            border: 1px solid #ccc;
            padding: 20px;
            margin: 30px auto;
            max-width: 600px;
            background-color: #fff;
            box-shadow: 2px 2px 10px #aaa;
        }
        h2 {
            font-family: "Playfair Display";
            letter-spacing: 2px;
        }
        p {
            font-size: 18px;
            margin: 10px 0;
        }
        .button {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }
        .button:hover {
            background-color: #45a049;
        }
        .back-link {
            display: block;
            margin-top: 30px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="course-box">
    <h2><?= htmlspecialchars($course['cname']) ?></h2>
    <p><strong>Description:</strong> <?= htmlspecialchars($course['desc']) ?></p>
    <p><strong>Duration:</strong> <?= htmlspecialchars($course['duration']) ?></p>
    <p><strong>Keywords:</strong> <?= htmlspecialchars($course['keywords']) ?></p>

    <form action="certificate.php" method="post">
        <button type="submit" name="complete" class="button">Mark as Complete</button>
    </form>

    <div class="back-link">
        <a href="mycourses.php">← Back to My Courses</a>
    </div>
</div>

</body>
</html>
