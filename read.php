<?php
include "dbconnection.php";

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $result = mysqli_query($conn, "SELECT * FROM students WHERE id='$id'");

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
    } else {
        die("Student not found.");
    }

} else {
    die("No student selected.");
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>View Student</title>
    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container">

        <h2>Student Details</h2>

        <p><strong>ID:</strong> <?php echo $row['id']; ?></p>

        <p><strong>Full Name:</strong> <?php echo $row['fullname']; ?></p>

        <p><strong>Email:</strong> <?php echo $row['email']; ?></p>

        <p><strong>Course:</strong> <?php echo $row['course']; ?></p>

        <br>

        <a href="index.php">Back</a>

    </div>

</body>

</html>