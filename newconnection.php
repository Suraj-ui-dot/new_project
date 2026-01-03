<?php
$conn = mysqli_connect("localhost", "root", "", "newform", 3307);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "Database connected successfully!";
?>