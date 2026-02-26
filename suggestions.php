
<?php
session_start();
include_once 'classes/db1.php'; // Include the database connection file

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $email = $_POST['mail'];
    $matric_no = $_POST['reg'];
    $suggestion = $_POST['sugg'];

    // Sanitize input data to prevent SQL injection
    $email = $conn->real_escape_string($email);
    $matric_no = $conn->real_escape_string($matric_no);
    $suggestion = $conn->real_escape_string($suggestion);

    // Prepare the SQL query to insert data into the suggestions table
    $query = "INSERT INTO suggestions (email, matric_no, suggestions) VALUES ('$email', '$matric_no', '$suggestion')";

    // Execute the query
    if ($conn->query($query) === TRUE) {
        // Success message (or redirect to a success page)
        $message = "Thank you for your suggestion!";
    } else {
        // Error message if the query fails
        $message = "Error: " . $query . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>UTHM-Event Announcement</title>
    <?php require 'utils/styles.php'; ?>
    <style>
        hr.blueline {
            border: 10px solid black;
            border-radius: 5px;
        }

        #bj {
            font-size: 22px;
        }

        input,
        textarea {
            margin-left: 43em;
            margin-top: 30px;
        }

        label {
            position: absolute;
            margin-top: 30px;
            margin-left: 10px;
        }

        input[type=button],
        input[type=submit],
        input[type=reset] {
            background-color: #04AA6D;
            border: none;
            color: white;
            padding: 16px 32px;
            text-decoration: none;
            cursor: pointer;
        }
    </style>
</head>

<body style="background-color:white ">

    <?php require 'utils/header.php'; ?>
    <hr class="blueline">
    <div class="col-md-12">
        <h1 style="text-align:center">Suggestions</h1><br>
        
        <!-- Display success or error message if any -->
        <?php if (isset($message)): ?>
            <p><?php echo $message; ?></p>
        <?php endif; ?>

        <form action="suggestions.php" method="post">
            <label id="bj" for="mail">Your Email</label>
            <input type="email" id="mail" name="mail" required><br>
            <label id="bj" for="reg">Matric Number</label>
            <input type="text" id="reg" name="reg" required><br>
            <label id="bj" for="sugg">Give Us Feedback & Suggestions For Improvement</label>
            <textarea name="sugg" id="sugg" cols="50" rows="10" required></textarea><br><br>
            <input type="submit" name="submit" value="Submit"><br><br>
        </form>
    </div>
    <hr class="blueline">
</body>

<?php require 'utils/footer.php'; ?>

</html>
