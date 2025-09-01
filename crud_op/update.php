<?php
    include 'dbconn.php';

    if(isset($_GET['id'])) {
        $id = $_GET['id'];
       
        $query = "select * from students where `id`='$id'";
        $result = mysqli_query($conn, $query);
       
        if(!$result) {
            die("Connection Faled".mysqli_error($conn));
        }
        else {
            $row = mysqli_fetch_assoc($result);
        }
     }
    ?>

    <?php
        if(isset($_POST['updates'])) {
            if(isset($_GET['id_new'])) {
                $idnew = $_GET['id_new'];
            }
            $fname = $_POST['fname'];
            $lname = $_POST['lname'];
            $age = $_POST['age'];

            $query = "update `students` SET `first_name`='$fname',`last_name`='$lname',`age`='$age' where `id`='$idnew'";
            $result = mysqli_query($conn, $query);

            if(!$result) {
                die("Connection Faled".mysqli_error($conn));
            }
            else {
                header('location:home.php?message=updated succesfully');
            }
        }
    ?>
    <form action="update.php?id_new=<?php echo $id;?>" method="POST">
        <fieldset>
            First Name: <input type="text" name="fname" value="<?php echo $row['first_name'];?>"><br><br>
            Last Name: <input type="text" name="lname" value="<?php echo $row['last_name'];?>"><br><br>
            Age: <input type="number" name="age" value="<?php echo $row['age'];?>"><br><br>
            Update: <input type="submit" name="updates" value="update"><br><br>
        </fieldset>
    </form>
</body>
</html>