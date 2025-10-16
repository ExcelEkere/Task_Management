<?php

session_start();
// Include your database connection file
require_once 'config.php';

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    // Check if email is already registered
    $checkEmail = $conn->query("SELECT email FROM users WHERE email = '$email'");
    if ($checkEmail->num_rows > 0) {
        $_SESSION['register_error'] = 'Email is already registered!';
        $_SESSION['active_form'] = 'register';
    } else {
        // CORRECTED: Changed 'emial' to 'email'
        $insertQuery = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$password', '$role')";
        
        if ($conn->query($insertQuery) === TRUE) {
            // Success, redirect to login with a message
            $_SESSION['login_error'] = 'Registration successful! Please log in.';
            $_SESSION['active_form'] = 'login';
        } else {
            // Database insertion failed for other reasons
            $_SESSION['register_error'] = 'Registration failed due to a server error.';
            $_SESSION['active_form'] = 'register';
        }
    }

    header("Location: index.php");
    exit();
}
// ...


// Check if the 'login' button was submitted
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // CORRECTED: SQL syntax error fixed (SELECT = FROM changed to SELECT * FROM)
    $result = $conn->query("SELECT * FROM users WHERE email = '$email'");
    
    // CORRECTED: Missing '$' on result variable
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])){
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];

            if ($user['role'] === 'admin'){
                header("Location: admin_page.php");
            }else{
                header("Location: user_page.php");
            }
            exit();
        }
    }

    $_SESSION['login_error'] = 'Incorrect email or password';
    $_SESSION['active_form'] = 'login';
    header("Location: index.php");
    exit();
}

?>