<?php
session_start();
require 'dbcon.php';

if (!isset($_SESSION['userid'])) {
    header('Location: login.php');
    exit();
}

$uid = $_SESSION['userid'];

// Fetch user role
$sql = "SELECT roleid FROM user WHERE id = :id";
$statement = $pdo->prepare($sql);
$statement->execute([':id' => $uid]);
$user = $statement->fetch();

if (!$user || $user['roleid'] != 3) {
    echo "Only students are allowed to enroll in courses.";
    exit();

}

// Get course ID from POST or GET
$cid = $_POST['cid'] ?? $_GET['cid'] ?? null;

if (!$cid) {
    echo "Invalid course selection.";
    exit();
}

// Check if already enrolled
$sql = "SELECT * FROM user_course_status WHERE uid = :uid AND cid = :cid";
$statement = $pdo->prepare($sql);
$statement->execute([':uid' => $uid, ':cid' => $cid]);

if ($statement->rowCount() > 0) {
    echo "You are already enrolled in this course.";
    exit();
}

// Enroll the student
$sql = "INSERT INTO user_course_status (uid, cid) VALUES (:uid, :cid)";
$statement = $pdo->prepare($sql);
$statement->execute([':uid' => $uid, ':cid' => $cid]);

echo "Enrollment successful!";
?>
