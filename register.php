<?php
session_start();
include 'connect.php'; // Make sure connect.php points to your registration_app database

// --- SIGN UP ---
if (isset($_POST['signUp'])) {
    $firstName = mysqli_real_escape_string($conn, $_POST['fName']);
    $lastName  = mysqli_real_escape_string($conn, $_POST['lName']);
    $email     = mysqli_real_escape_string($conn, $_POST['email']);
    $password  = password_hash($_POST['password'], PASSWORD_DEFAULT); // Secure hashing

    // Check if email already exists
    $checkEmail = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($checkEmail);

    if ($result->num_rows > 0) {
        echo "<script>alert('Email Address Already Exists!'); window.location='index.php';</script>";
    } else {
        $insertQuery = "INSERT INTO users (firstName, lastName, email, password)
                        VALUES ('$firstName', '$lastName', '$email', '$password')";
        if ($conn->query($insertQuery) === TRUE) {
            echo "<script>alert('Registration Successful!'); window.location='index.php';</script>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
}

// --- SIGN IN ---
if (isset($_POST['signIn'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['email'] = $row['email']; // Store user session
            header("Location: homepage.php"); // Redirect to homepage
            exit();
        } else {
            echo "<script>alert('Incorrect Password!'); window.location='index.php';</script>";
        }
    } else {
        echo "<script>alert('Email Not Registered!'); window.location='index.php';</script>";
    }
}
?>
