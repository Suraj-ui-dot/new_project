<?php
include 'newconnection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST')  {

    $firstname = $_POST['firstname'];
    $lastname  = $_POST['lastname'];
    $address   = $_POST['address'];
    $phone     = $_POST['phone'];
    $hobby     = $_POST['hobby'];
    $section   = $_POST['section'];
    $gender    = $_POST['gender'];
    $dob       = $_POST['dob'];

    // Insert into database WITHOUT photo
    $sql = "INSERT INTO student(firstname, lastname, address, phone, hobby, section, gender, dob)
            VALUES ('$firstname', '$lastname', '$address', '$phone', '$hobby', '$section', '$gender', '$dob')";

    if(mysqli_query($conn, $sql)){
        echo "Registration successful!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>



