<?php
session_start();
require 'dbcon.php';

if (!isset($_SESSION['userid'])) {
    header('Location: login.php');
    exit();
}

$uid = $_SESSION['userid'];

// Check if user is a student
$sql = "SELECT roleid, name FROM user WHERE id = :id";
$statement = $pdo->prepare($sql);
$statement->execute([':id' => $uid]);
$user = $statement->fetch();

if (!$user || $user['roleid'] != 3) {
    echo "Access denied. Only students can view enrolled courses.";
    exit();
}

$name = $user['name'];

// Fetch enrolled courses
        $sql = "SELECT c.id AS cid, c.name AS cname
                FROM user_course_status ucs
                JOIN course c ON ucs.cid = c.id
                WHERE ucs.uid = :uid";
        $statement = $pdo->prepare($sql);
        $statement->execute([':uid' => $uid]);
        $courses = $statement->fetchAll();
        ?>

<!DOCTYPE html>
<html>
<head>
    <title>My Courses</title>
    <link rel="stylesheet" href="mystyles.css">
    <style>
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: center;
        }
        h1 {
            text-align: center;
        }
    </style>
</head>
<body>

<h1>Welcome, <?= htmlspecialchars($name) ?>! Here are your enrolled courses:</h1>

<table>
    <tr>
        <th>Course ID</th>
        <th>Course Name</th>
        <th>Progress</th>
    </tr>
    <?php if (count($courses) > 0): ?>
        <?php foreach ($courses as $course): ?>
            <tr>
                <td><?= htmlspecialchars($course['cid']) ?></td>
                <td><?= htmlspecialchars($course['cname']) ?></td>
                <td><?= htmlspecialchars($course['progress'] ?? '0%') ?></td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="3">You are not enrolled in any courses yet.</td></tr>
    <?php endif; ?>
</table>

</body>
</html>
