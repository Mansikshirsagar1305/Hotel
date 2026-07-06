<?php
session_start();
include "config.php";

$action = $_POST['action'];

if ($action == "signup") {

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (fullname, email, password)
            VALUES ('$fullname', '$email', '$password')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Signup Successful! Please login'); window.location='Login.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}


if ($action == "login") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {

            // ✅ STORE FULL USER DATA
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['fullname'];
            $_SESSION['user_email'] = $row['email'];

            // ✅ REDIRECT TO MENU PAGE (IMPORTANT FIX)
            header("Location: menu.php");
            exit();

        } else {
            echo "<script>alert('Wrong Password'); window.location='Login.php';</script>";
        }

    } else {
        echo "<script>alert('User not found'); window.location='Login.php';</script>";
    }
}
$conn->query("UPDATE users SET login_time=NOW() WHERE email='$email'");