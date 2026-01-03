<?php
include 'newconnection.php';

// Check if ID is provided
if (isset($_GET['phone'])) {
    $phone = $_GET['phone'];

    // Delete student from database
    $sql = "DELETE FROM student WHERE phone = $phone";
    if (mysqli_query($conn, $sql)) {
        // Redirect back to dashboard after deletion
        header("Location: dashboard.php");
        exit;
    } else {
        echo "Error deleting student: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request";
}
?>
