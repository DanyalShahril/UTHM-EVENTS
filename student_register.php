<?php
include_once 'classes/db1.php'; // Ensure this file contains the correct DB connection details

if (isset($_POST['register'])) {
    // Get form data
    $matric_no = $_POST['matric_no'];
    $full_name = $_POST['full_name'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match'); window.location.href='student_register.php';</script>";
        exit();
    }

    // Check if matric_no already exists
    $stmt = $conn->prepare("SELECT matric_no FROM students WHERE matric_no = ?");
    $stmt->bind_param("s", $matric_no);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Matric No already registered'); window.location.href='student_register.php';</script>";
        exit();
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert new student record
    $stmt = $conn->prepare("INSERT INTO students (matric_no, password, full_name) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $matric_no, $hashed_password, $full_name);


    if ($stmt->execute()) {
        echo "<script>alert('Registration successful! You can now log in.'); window.location.href='student_login.php';</script>";
    } else {
        echo "<script>alert('Error during registration'); window.location.href='student_register.php';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE HTML>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Student Registration</title>
    <style>
        span.error {
            color: red;
        }
    </style>
    <?php require 'utils/styles.php'; ?>
</head>
<body>
    <?php require 'utils/login_header.html'; ?>
    <div class="content">
        <div class="container">
            <div class="col-md-6 col-md-offset-3">
                <h2>Student Registration</h2><br>
                <form method="POST" action="">
                    <label>Matric No:</label><br>
                    <input type="text" name="matric_no" class="form-control" required><br>
                    <label>Full Name:</label><br>
                    <input type="text" name="full_name" class="form-control" required><br>
                    <label>Password:</label><br>
                    <input type="password" name="password" class="form-control" required><br>
                    <label>Confirm Password:</label><br>
                    <input type="password" name="confirm_password" class="form-control" required><br>
                    <button type="submit" name="register" class="btn btn-default">Register</button><br><br>
                    <a class="btn btn-default" href="student_login.php"><span class="glyphicon glyphicon-circle-arrow-left"></span> Back</a>
                </form>
            </div>
        </div>
    </div>
    <?php require 'utils/footer.php'; ?>
</body>
</html>
