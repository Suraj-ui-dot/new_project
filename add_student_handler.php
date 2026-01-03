<?php
require 'newconnection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $firstname = $_POST['firstname'];
    $lastname  = $_POST['lastname'];
    $dob       = $_POST['dob'];
    $address   = $_POST['address'];
    $phone     = $_POST['phone'];
    $gender    = $_POST['gender'];
    $section   = $_POST['section'];
    $hobby     = $_POST['hobby'];

    $sql = "INSERT INTO student 
            (firstname, lastname, dob, address, phone, gender, section, hobby)
            VALUES 
            ('$firstname', '$lastname', '$dob', '$address', '$phone', '$gender', '$section', '$hobby')";

    if (mysqli_query($conn, $sql)) {
        header("Location: dashboard.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }

} else {
    echo "Please submit the form first.";
}
?>
