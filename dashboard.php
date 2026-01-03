<?php
session_start();
require 'newconnection.php';

// Redirect if not logged in
if (!isset($_SESSION['phone'])) {
    header("Location: login_form.php");
    exit;
}

// Get all students
$res = mysqli_query($conn, "SELECT * FROM student");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        .profile {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            border: 1px solid black;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            color: rebeccapurple;
        }
        table, th, td {
            border:1px solid black;
            padding: 5px 10px;
            color:blue;
        }
        th {
            background-color:cornflowerblue;
        }
    </style>
</head>
<body>

<h2>Welcome to the User Dashboard</h2>


<div style="margin-bottom:20px;">
    <img src="viber_image_2026-01-02_18-42-32-202.jpg" class="profile">
    <br>
    <strong><?= $_SESSION['firstname']; ?></strong>
</div>

<a href="add_student_form.php">Add Student</a> |
<a href="logout_handler.php">Logout</a>

<hr>

<!-- STUDENTS TABLE -->
<table>
<tr>
    <th>First Name</th>
    <th>Last Name</th>
    <th>DOB</th>
    <th>Address</th>
    <th>Phone</th>
    <th>Gender</th>
    <th>Section</th>
    <th>Hobby</th>
    <th>Action</th>
</tr>

<?php while ($r = mysqli_fetch_assoc($res)) { ?>
<tr>
    <td><?= $r['firstname'] ?></td>
    <td><?= $r['lastname'] ?></td>
    <td><?= $r['dob'] ?></td>
    <td><?= $r['address'] ?></td>
    <td><?= $r['phone'] ?></td>
    <td><?= $r['gender'] ?></td>
    <td><?= $r['section'] ?></td>
    <td><?= $r['hobby'] ?></td>
    <td>
        <a href="delete_student.php?phone=<?= $r['phone'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
        |
        <a href="edit_student_form.php?phone=<?= $r['phone'] ?>">Edit</a>
    </td>
</tr>
<?php } ?>
</table>

</body>
</html>
