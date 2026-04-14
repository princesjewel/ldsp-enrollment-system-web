<?php
include 'dbconn.php';

$student_id = $_POST['student_id'];
$name = $_POST['name'];
$email = $_POST['email'];
$course = $_POST['course'];

$sql = "INSERT INTO students (student_id, name, email, course)
        VALUES ('$student_id', '$name', '$email', '$course')";

mysqli_query($conn, $sql);

header("Location: dashboard.php");
?>

