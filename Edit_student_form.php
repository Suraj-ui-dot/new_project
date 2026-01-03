<?php
session_start();
include 'newconnection.php';

// Redirect if not logged in
if (!isset($_SESSION['phone'])) {
    header("Location: login_form.php");
    exit;
}

// Redirect if no student phone provided
if (!isset($_GET['phone'])) {
    header("Location: dashboard.php");
    exit;
}

$phone = $_GET['phone'];

// Fetch student data
$result = mysqli_query($conn, "SELECT * FROM student WHERE phone='$phone'");
$student = mysqli_fetch_assoc($result);

if (!$student) {
    die("Student not found!");
}
?>

<h2>Edit Student</h2>

<form method="post" action="student_edit_handler.php">
    <input type="hidden" name="phone" value="<?= $student['phone'] ?>">

    First Name: <input type="text" name="firstname" value="<?= $student['firstname'] ?>" required><br><br>
    Last Name: <input type="text" name="lastname" value="<?= $student['lastname'] ?>" required><br><br>
    DOB: <input type="date" name="dob" value="<?= $student['dob'] ?>" required><br><br>
    Address: <input type="text" name="address" value="<?= $student['address'] ?>" required><br><br>

    Gender:
    <select name="gender" required>
        <option value="Male" <?= $student['gender']=='Male'?'selected':'' ?>>Male</option>
        <option value="Female" <?= $student['gender']=='Female'?'selected':'' ?>>Female</option>
        <option value="Other" <?= $student['gender']=='Other'?'selected':'' ?>>Other</option>
    </select><br><br>

    Section: <input type="text" name="section" value="<?= $student['section'] ?>" required><br><br>
    Hobby: <input type="text" name="hobby" value="<?= $student['hobby'] ?>"><br><br>

    <button type="submit" name="Edit_student">Edit</button>
</form>

<br>
<a href="dashboard.php">Back to Dashboard</a>
