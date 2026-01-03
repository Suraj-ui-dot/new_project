<?php
session_start();
include 'newconnection.php';


if (!isset($_POST['Edit_student'])) {
    header("Location: dashboard.php");
    exit;
}

// Get form data
$phone     = $_POST['phone'];
$firstname = $_POST['firstname'];
$lastname  = $_POST['lastname'];
$dob       = $_POST['dob'];
$address   = $_POST['address'];
$gender    = $_POST['gender'];
$section   = $_POST['section'];
$hobby     = $_POST['hobby']; 

// edit student in database
$sql = "Edit student SET 
            firstname='$firstname',
            lastname='$lastname',
            dob='$dob',
            address='$address',
            gender='$gender',
            section='$section',
            hobby='$hobby'
        WHERE phone='$phone'";

if (mysqli_query($conn, $sql)) {
    header("Location: dashboard.php?msg=Student updated successfully");
    exit;
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
