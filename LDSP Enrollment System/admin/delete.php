<?php
include 'dbconn.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM students WHERE id=$id");

header("Location: dashboard.php");
?>