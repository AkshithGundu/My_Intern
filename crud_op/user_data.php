<?php
    require 'dbcon.php';

    // $sql = 'CREATE TABLE students(id int(30) primary key,first_name varchar(30),last_name varchar(30),age int(30))';

    $sql = "INSERT INTO students(first_name,last_name,age) values('Akshith','Akki',22)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
?>