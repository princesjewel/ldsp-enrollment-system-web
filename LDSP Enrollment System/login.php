<?php
session_start();
include "db_conn.php";

if (isset($_POST['email']) && isset($_POST['password'])) {

    function validate($data){
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    $email = validate($_POST['email']);
    $pass = validate($_POST['password']);

    if (empty($email)) {
        header("Location: index.php?error=Email Address is required");
        exit();
    } else if (empty($pass)) {
        header("Location: index.php?error=Password is required");
        exit();
    } else {
        // Use prepared statements to prevent SQL injection
        $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();
            // Verify the password
            if (password_verify($pass, $row['password'])) {
                $_SESSION['email'] = $row['email'];
                $_SESSION['firstname'] = $row['firstname'];
                $_SESSION['aid'] = $row['aid'];
                $_SESSION['role'] = $row['role']; // Store user role in session
               
                // Redirect based on user role
                if ($row['role'] === 'admin') {
                    header("Location: admin/dashboard.php");
                } else if ($row['role'] === 'registrar') {
                    header("Location: registrar/dashboard.php");
                      } else if ($row['role'] === 'accounting') {
                    header("Location: accounting/dashboard.phpp");
                      } else if ($row['role'] === 'programhead') {
                    header("Location: programhead/dashboard.php");
                      } else if ($row['role'] === 'admission') {
                    header("Location: admission/dashboard.php");

                } else {
                    header("Location: index.php?error=Invalid role");
                }
                exit();
            } else {
                header("Location: index.php?error=Invalid Credentials");
                exit();
            }
        } else {
            header("Location: index.php?error=Invalid Credentials");
            exit();
        }
        $stmt->close();
    }
} else {
    header("Location: index.php");
    exit();
}

$conn->close();
?>