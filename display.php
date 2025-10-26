<?php
session_start();
include 'connect.php';

if(isset($_POST['signUp'])) {
    $firstName = $_POST['fName'];
    $lastName  = $_POST['lName'];
    $email     = $_POST['email'];

    echo "<!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Submission Result</title>
        <link rel='stylesheet' href='style.css'>
    </head>
    <body>
        <div class='container' style='text-align:center;'>
            <h1>Registration Successful!</h1>
            <p><strong>First Name:</strong> $firstName</p>
            <p><strong>Last Name:</strong> $lastName</p>
            <p><strong>Email:</strong> $email</p>
            <a href='index.php'><button class='btn'>Go Back</button></a>
        </div>
    </body>
    </html>";
}
?>
