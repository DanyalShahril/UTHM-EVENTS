<?php
session_start();

// Include the database connection file
include_once 'classes/db1.php';

// Initialize error message
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login_type = $_POST['login_type']; // Login type (student or admin)
    $username_or_email = trim($_POST['username_or_email']);
    $password = $_POST['password'];

    if (empty($username_or_email) || empty($password)) {
        $error = "Both fields are required.";
    } else {
        if ($login_type === 'student') {
            // Query for student login
            $stmt = $conn->prepare("SELECT matric_no, password, full_name FROM students WHERE matric_no = ?");
            $stmt->bind_param('s', $username_or_email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();

                // Verify password
                if (password_verify($password, $user['password'])) {
                    $_SESSION['loggedin'] = true;
                    $_SESSION['username'] = $user['matric_no'];
                    $_SESSION['full_name'] = $user['full_name'];
                    $_SESSION['role'] = 'student';

                    header("Location: student_page.php"); // Redirect to student dashboard
                    exit;
                } else {
                    $error = "Invalid password.";
                }
            } else {
                $error = "Matric number not found.";
            }

            $stmt->close();
        } elseif ($login_type === 'admin') {
            // Query for admin login (you can customize this logic as needed)
            $stmt = $conn->prepare("SELECT username, password FROM admin_table WHERE username = ?");
        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }
        $stmt->bind_param("s", $username); // Bind username
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $stored_hashed_password = $row['password'];

            // Verify the entered password with the stored hashed password
            if (password_verify($password, $stored_hashed_password)) {
                // Set session variables on successful login
                $_SESSION['loggedin'] = true;
                $_SESSION['username'] = $username;
                $_SESSION['role'] = 'admin';

                // Redirect to admin page
                header("Location: adminPage.php");
                exit();
            } else {
                $error = "Invalid Password.";
            }
        } else {
            $error = "User not found.";
        }

        // Close the statement
        $stmt->close();
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: url('library.jpg') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #fff;
        }

        .container {
            background: rgba(255, 255, 255, 0.7);
            color: #333;
            padding: 30px 25px;
            border-radius: 10px;
            width: 350px;
            text-align: center;
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.2);
            position: relative;
            overflow: hidden;
        }

        h2 {
            margin-bottom: 20px;
            font-size: 24px;
            font-weight: bold;
            color: #444;
        }

        input[type="text"], input[type="password"] {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            outline: none;
            font-size: 14px;
        }

        button {
            width: 90%;
            padding: 12px;
            margin: 10px 0;
            background: #2575fc;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background: #6a11cb;
        }

        .error {
            color: red;
            margin: 10px 0;
        }

        .switch-container {
            display: flex;
            justify-content: space-around;
            margin-bottom: 20px;
        }

        .switch {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .switch.active {
            background: #2575fc;
            color: #fff;
        }

        .switch:not(.active) {
            background: #f1f1f1;
            color: #444;
        }

        .switch:not(.active):hover {
            background: #dcdcdc;
        }

        .signup-link {
            margin-top: 15px;
            font-size: 14px;
        }

        .signup-link a {
            color: #2575fc;
            text-decoration: none;
            font-weight: bold;
        }

        .signup-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container" id="loginContainer">
        <div class="switch-container">
            <button id="studentSwitch" class="switch active">Student</button>
            <button id="adminSwitch" class="switch">Admin</button>
        </div>
        <h2 id="loginTitle">Student Login</h2>
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        <form action="" method="POST">
            <input type="hidden" name="login_type" id="loginType" value="student">
            <input type="text" name="username_or_email" placeholder="Matric Number or Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <div class="signup-link">
            Don't have an account? <a href="student_register.php">Sign Up</a>
        </div>
    </div>
    <script>
        const studentSwitch = document.getElementById('studentSwitch');
        const adminSwitch = document.getElementById('adminSwitch');
        const loginTitle = document.getElementById('loginTitle');
        const loginType = document.getElementById('loginType');

        studentSwitch.addEventListener('click', () => {
            loginTitle.textContent = 'Student Login';
            loginType.value = 'student';
            studentSwitch.classList.add('active');
            adminSwitch.classList.remove('active');
        });

        adminSwitch.addEventListener('click', () => {
            loginTitle.textContent = 'Admin Login';
            loginType.value = 'admin';
            adminSwitch.classList.add('active');
            studentSwitch.classList.remove('active');
        });
    </script>
</body>
</html>
