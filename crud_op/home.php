<?php include 'dbconn.php' ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOME PAGE</title>
    <link rel="stylesheet" href="home.css">
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous"> -->
</head>
<body>
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script> -->
    

    <h1>CRUD APPLICATION</h1>
    <h2>ALL students</h2>
   <a href="form.php"><h3>Add Students</h3></a>

    <table>
           <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last name</th>
                <th>Age</th>
                <th>Update</th>
                <th>Delete</th>
            </tr>
    <?php
        $query = "select * from `students`";
        $result = mysqli_query($conn,$query);

        if(!$result) {
            // die("Connection Failed".mysqli_error());
        }
        else {
            while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo ($row['id']); ?></td>
                <td><?php echo ($row['first_name']); ?></td>
                <td><?php echo ($row['last_name']); ?></td>
                <td><?php echo ($row['age']); ?></td>
                <td><a href="update.php?id=<?php echo $row['id'];?>">update</a></td>
                <td><a href="delete.php?id=<?php echo $row['id'];?>">delete</a></td>
            </tr>
            <?php }
        }   
    ?>     
    </table>
    <!-- <h1>Hello From Chennai</h1>
    <h2>Namaste</h2>
    <h3>Vanakkam</h3> -->
    <?php
        if(isset($_GET['message'])){
            echo "<h5>".$_GET['message']."</h5>";
        }
    ?>
     <?php
        if(isset($_GET['msg'])){
            echo "<h4>".$_GET['msg']."</h5>";
        }
    ?>
</body>
</html>