<?php
session_start();

// Session timeout logic
$timeout_duration = 900; // 15 minutes (in seconds)
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout_duration) {
    session_unset();     // Unset session variables
    session_destroy();   // Destroy session
    header("Location: student_login.php"); // Redirect to login page
    exit();
}

// Update the last activity time
$_SESSION['last_activity'] = time();

// If the user is not logged in, redirect to the login page
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: student_login.php");
    exit();
}

// Continue with your page logic (e.g., displaying dashboard, etc.)
?>


<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title>UTHM Events- Contact Us</title>
        <?php require 'utils/styles.php'; ?>
        <head>
    <body>
        <?php require 'utils/header.php'; ?>
        <div class = "content">
            <div class = "container">
                <div class = "col-md-12">
                    <h1 style="color:#003300 ; font-size:38px ;"><strong>Contact Us</strong></h1>
                </div>
            </div>
			
            <div class="container">
            <div class="col-md-12">
            <hr>
            </div>
            </div>
            
            <div class="container">
                <div class="col-md-6 contacts">
                    <h1 style="color:#000080 ; font-size:42px ; font-style:bold "><span class="glyphicon glyphicon-user"></span> Danyal</h1>
                    <p>
                        <span class="glyphicon glyphicon-envelope"></span> matrix no: DI220003<br>
                        <span class="glyphicon glyphicon-envelope"></span> Email: di220003@student.uthm.edu.my<br>
                        <span class="glyphicon glyphicon-phone"></span> Mobile: 0192033106
                    </p>
                </div>
                <div class="col-md-6 contacts">
                    <h1 style="color:#000080 ; font-size:42px ; font-style:bold "><span class="glyphicon glyphicon-user"></span>Arief</h1>
                    <p>
                    <span class="glyphicon glyphicon-envelope"></span> matrix no: DI220003<br>
                        <span class="glyphicon glyphicon-envelope"></span> Email: di220003@student.uthm.edu.my<br>
                        <span class="glyphicon glyphicon-phone"></span> Mobile: 0192033106
                    </p>
                </div>
            </div>
            <div class="container">
                <div class="col-md-6 contacts">
                    <h1 style="color:#000080 ; font-size:42px ; font-style:bold "><span class="glyphicon glyphicon-user"></span> Tarven</h1>
                    <p>
                    <span class="glyphicon glyphicon-envelope"></span> matrix no: DI220003<br>
                        <span class="glyphicon glyphicon-envelope"></span> Email: di220003@student.uthm.edu.my<br>
                        <span class="glyphicon glyphicon-phone"></span> Mobile: 0192033106
                    </p>
                </div>
			
            
        </div>
        <?php require 'utils/footer.php'; ?>
    </body>
</html>
