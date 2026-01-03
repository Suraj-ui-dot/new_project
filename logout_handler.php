<?php
include 'newconnection.php';
session_destroy();
header("Location: login_form.php");
?>
