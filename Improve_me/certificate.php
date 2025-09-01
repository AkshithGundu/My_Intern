<?php
session_start();
require 'dbcon.php';

if (!isset($_SESSION['userid']) || !isset($_GET['cid'])) {
    echo "Unauthorized access.";
    exit();
}


// if (!isset($_SESSION['userid'])) {
//     echo "Unauthorized access: User not logged in.";
//     exit();
//     }
    
//     if (!isset($_GET['cid'])) {
//         echo "Unauthorized access: Course ID missing.";
//         exit();
//     }
    


$uid = $_SESSION['userid'];
$cid = $_GET['cid'];

// echo "User ID: " . $_SESSION['userid'] . "<br>";
// echo "Course ID: " . $_GET['cid'] . "<br>";


// Fetch user and course info
$userStmt = $pdo->prepare("SELECT name FROM user WHERE id = :uid");
$userStmt->execute([':uid' => $uid]);
$user = $userStmt->fetch();

$courseStmt = $pdo->prepare("SELECT cname FROM course WHERE cid = :cid");
$courseStmt->execute([':cid' => $cid]);
$course = $courseStmt->fetch();

if (!$user || !$course) {
    echo "Certificate data not found.";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Certificate of Completion</title>
    <style>
        body {
            font-family: 'Georgia', serif;
            background: #fdfdfd;
            padding: 50px;
            text-align: center;
        }
        .certificate {
            border: 10px solid #4CAF50;
            padding: 40px;
            width: 80%;
            margin: auto;
            background: #fff;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        h1 {
            font-size: 48px;
            color: #4CAF50;
            margin-bottom: 10px;
        }
        h2 {
            font-size: 28px;
            margin: 20px 0;
        }
        p {
            font-size: 20px;
            margin: 10px 0;
        }
        .name {
            font-weight: bold;
            font-size: 26px;
            margin: 20px 0;
        }
        .course {
            font-style: italic;
            font-size: 22px;
        }
        .date {
            margin-top: 30px;
            font-size: 18px;
            color: #555;
        }
        .print-btn {
            margin-top: 30px;
        }
        .print-btn button {
            padding: 10px 20px;
            font-size: 16px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .print-btn button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

<div class="certificate">
    <h1>Certificate of Completion</h1>
    <p>This is to certify that</p>
    <div class="name"><?= htmlspecialchars($user['name']) ?></div>
    <p>has successfully completed the course</p>
    <div class="course"><?= htmlspecialchars($course['cname']) ?></div>
    <div class="date">Date: <?= date('F j, Y') ?></div>
</div>

<div class="print-btn">
    <button onclick="window.print()">Print Certificate</button>
</div>

</body>
</html>
