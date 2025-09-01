<?php
    require 'dbcon.php';

    // $sql = 'CREATE TABLE users(firstname varchar(100),lastname varchar(100),email varchar(150),pass varchar(30),phone varchar(20))';

    $cid=$_POST['cid'];
    $cname=$_POST['cname'];
    $desc=$_POST['desc'];
    $duration = $_POST['duration'];
    $Keywords = $_POST['keywords'];
    

    $sql = "INSERT INTO course (`cid`,`cname`,`desc`,`duration`,`keywords`) VALUES
     ('$cid', '$cname','$desc','$duration','$Keywords')";
    $statement = $pdo->prepare($sql);
    $statement->execute();

    // CREATE TABLE `user` (
    //     `id` int(11) NOT NULL,
    //     `name` varchar(254)  NOT NULL,
    //     `username` varchar(254)  NOT NULL,
    //     `password` varchar(254)  NOT NULL,
    //     `email` varchar(254)  NOT NULL,  
    //     `roleid` int(11));
?>