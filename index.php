<?php
include "dbconnection.php";
?>

<!DOCTYPE html>
<html>

<head>
    <title>Student Management System</title>
    <link rel="stylesheet" href="style.css">

    <style>
    body {
        font-family: Arial;
        background: #f4f4f4;
        margin: 40px;
    }

    .container {
        width: 800px;
        margin: auto;
        background: white;
        padding: 20px;
        border-radius: 10px;
    }

    input {
        width: 100%;
        padding: 10px;
        margin-top: 8px;
        margin-bottom: 15px;
    }

    button {
        padding: 10px 20px;
        background: green;
        color: white;
        border: none;
        cursor: pointer;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 30px;
    }

    table,
    th,
    td {
        border: 1px solid gray;
    }

    th,
    td {
        padding: 10px;
        text-align: center;
    }

    a {
        text-decoration: none;
    }
    </style>

</head>

<body>

    <div class="container">

        <h2>Student Registration Form</h2>

        <form action="insert.php" method="POST">

            <label>Full Name</label>

            <input type="text" name="fullname" required>

            <label>Email</label>

            <input type="email" name="email" required>

            <label>Course</label>

            <input type="text" name="course" required>

            <button type="submit">Save Student</button>

        </form>

        <h2>Student Records</h2>

        <table>

            <tr>

                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Action</th>

            </tr>

            <?php

$result=mysqli_query($conn,"SELECT * FROM students");

while($row=mysqli_fetch_assoc($result))
{

?>

            <tr>

                <td><?php echo $row['id']; ?></td>

                <td><?php echo $row['fullname']; ?></td>

                <td><?php echo $row['email']; ?></td>

                <td><?php echo $row['course']; ?></td>

                <td>

                    <a href="edit.php?id=<?php echo $row['id'];?>">Edit</a>

                    |

                    <a href="delete.php?id=<?php echo $row['id'];?>"
                        onclick="return confirm('Delete this record?')">Delete</a>

                </td>

            </tr>

            <?php
}
?>

        </table>

    </div>

</body>

</html>