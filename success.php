<?php
session_start();
if(!isset($_SESSION['email'])){
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Success</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="text-align:center;">
        <h1>Registration Successful!</h1>
        <p>Hello <?php echo $_SESSION['fName'].' '.$_SESSION['lName']; ?>!</p>
        <p>Your email: <?php echo $_SESSION['email']; ?></p>
        <a href="index.php"><button class="btn">Go to Login</button></a>
    </div>
</body>
</html>
