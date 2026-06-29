<?php

include "dbconnection.php";

$id=$_GET['id'];

if(isset($_POST['update']))
{

$fullname=$_POST['fullname'];
$email=$_POST['email'];
$course=$_POST['course'];

$sql="UPDATE students

SET

fullname='$fullname',

email='$email',

course='$course'

WHERE id=$id";

mysqli_query($conn,$sql);

header("Location:index.php");

}

$result=mysqli_query($conn,"SELECT * FROM students WHERE id=$id");

$row=mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>

<html>

<head>

    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">

    <style>
    body {
        font-family: Arial;
        background: #f4f4f4;
    }

    .container {

        width: 500px;

        margin: auto;

        background: white;

        padding: 20px;

        margin-top: 50px;

    }

    input {

        width: 100%;

        padding: 10px;

        margin-top: 10px;

        margin-bottom: 15px;

    }

    button {

        padding: 10px 20px;

        background: blue;

        color: white;

        border: none;

    }
    </style>

</head>

<body>

    <div class="container">

        <h2>Edit Student</h2>

        <form method="POST">

            <input type="text" name="fullname" value="<?php echo $row['fullname']; ?>">

            <input type="email" name="email" value="<?php echo $row['email']; ?>">

            <input type="text" name="course" value="<?php echo $row['course']; ?>">

            <button name="update">Update</button>

        </form>

    </div>

</body>

</html>