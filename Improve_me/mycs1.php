<?php 
session_start(); 
require 'dbcon.php';

if (!isset($_SESSION['userid'])) {
    header('Location: login.php');
    exit();
}

$uid = $_SESSION['userid'];

// Fetch user details
$sql = "SELECT name, roleid FROM user WHERE id = :id";
$statement = $pdo->prepare($sql);
$statement->execute([':id' => $uid]);
$user = $statement->fetch();

if (!$user || $user['roleid'] != 3) {
    echo "Access denied. Only students can view enrolled courses.";
    exit();
}

$name = $user['name'];

// Fetch enrolled courses

$sql = "SELECT c.cid AS cid, c.cname AS cname
        FROM user_course_status ucs 
        JOIN course c ON ucs.cid = c.cid WHERE ucs.uid = :uid";



$statement = $pdo->prepare($sql);
$statement->execute([':uid' => $uid]);
$courses = $statement->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Courses - Darwin Dawkins Library</title>
    <link rel="stylesheet" href="mystyles.css">
    <style>
        body { font-family: "Times New Roman", Georgia, Serif; }
        h1 {
            text-align: center;
            font-family: "Playfair Display";
            letter-spacing: 5px;
        }
        table {
            width: 80%;
            margin: 30px auto;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: center;
        }
        a.button {
            padding: 6px 12px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        a.button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

<h1>Welcome, <?= htmlspecialchars($name) ?>! Here are your enrolled courses:</h1>

<table>
    <tr>
        <th>Course ID</th>
        <th>Course Name</th>
        <th>View</th>
    </tr>
    <?php if (count($courses) > 0): ?>
        <?php foreach ($courses as $course): ?>
            <tr>
                <td><?= htmlspecialchars($course['cid']) ?></td>
                <td><?= htmlspecialchars($course['cname']) ?></td>
                <td><a class="button" href="view1.php?cid=<?= $course['cid'] ?>">View</a></td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="3">You are not enrolled in any courses yet.</td></tr>
    <?php endif; ?>
</table>

</body>
</html>
