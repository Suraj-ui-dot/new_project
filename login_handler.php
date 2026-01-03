<?php
session_start();
include 'newconnection.php';

// Safety check
if (!isset($_POST['phone'], $_POST['dob'])) {
    die("Invalid Request");
}

$phone = $_POST['phone'];
$dob   = $_POST['dob'];

$res = mysqli_query(
    $conn,
    "SELECT * FROM student WHERE phone='$phone' AND dob='$dob'"
);

$row = mysqli_fetch_assoc($res);

if ($row) {
    $_SESSION['phone'] = $row['phone'];
    $_SESSION['firstname'] = $row['firstname']; // for dashboard welcome

    header("Location: dashboard.php");
    exit;
} else {
    echo "Login Failed";
}
?>
