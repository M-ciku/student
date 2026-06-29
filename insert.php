<?php

include "dbconnection.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

$fullname = $_POST['fullname'] ?? '';
$email = $_POST['email'] ?? '';
$course = $_POST['course'] ?? '';

if (empty($fullname) || empty($email) || empty($course)) {
    die("Please complete all fields.");
}

$sql = "INSERT INTO students (fullname, email, course)
        VALUES ('$fullname', '$email', '$course')";

if (mysqli_query($conn, $sql)) {
    header("Location: index.php");
    exit();
} else {
    echo "Database Error: " . mysqli_error($conn);
}
?>