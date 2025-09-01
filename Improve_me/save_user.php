<?php
    require 'dbcon.php';

    // $sql = 'CREATE TABLE users(firstname varchar(100),lastname varchar(100),email varchar(150),pass varchar(30),phone varchar(20))';

    $id=$_POST['id'];
    $name=$_POST['name'];
    $Username=$_POST['username'];
    $Pass = $_POST['password'];
    $Email = $_POST['email'];
    $Roleid = $_POST['roleid'];
    

    $sql = "INSERT INTO user(`id`,`name`,`username`,`password`,`email`,`roleid`) VALUES ('$id', '$name','$Username','$Pass','$Email',$Roleid)";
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