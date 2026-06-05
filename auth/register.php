<?php
include './config/connection.php';

session_start();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $partner_username = $_POST['partner_username'];

    // Basic validation
    if (empty($username) || empty($password) || empty($confirm_password) || empty($partner_username)) {
          $_SESSION['toast'] = [
            'type' => 'fail',
            'message' => 'Invalid data'
        ];

        header('Location: ../index.php');
        exit();
    }

    if ($password !== $confirm_password) {
          $_SESSION['toast'] = [
            'type' => 'fail',
            'message' => 'password mismatch'
        ];

        header('Location: ../index.php');
        exit();
    }

    // Check if email already exists
    $sql = "SELECT id FROM users WHERE username = '$username'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {

        $_SESSION['toast'] = [
            'type' => 'fail',
            'message' => 'user already exists!'
        ];

        header('Location: ../index.php');
        exit();
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // Insert new user into the database
    $sql = "INSERT INTO users (username, password) VALUES ('$username', '$hashed_password')";
    if (mysqli_query($conn, $sql)) {

        $_SESSION['toast'] = [
            'type' => 'success',
            'message' => 'Registration successful!'
        ];

        header('Location: ../index.php');
        exit();
    } else {
        die('Error: ' . mysqli_error($conn));
    }
} else {
    die('Invalid request method.');
}
