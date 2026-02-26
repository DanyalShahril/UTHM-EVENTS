<?php
session_start();
include_once 'classes/db1.php';

// Define DEBUG constant for conditional debugging
define('DEBUG', true);

// Fetch user details if logged in
$usn = isset($_SESSION['usn']) ? $_SESSION['usn'] : ''; 
$event_id = isset($_GET['event_id']) ? $_GET['event_id'] : '';

// Initialize variables for student data
$name = $branch = $sem = $email = $phone = $college = '';

// Debugging: Log the $_GET array to see if 'event_id' is passed in the URL
if (DEBUG) {
    error_log(print_r($_GET, true));  // This will log GET parameters to the server log.
}

// Fetch student data if matric number is available
if (!empty($usn)) {
    $result = mysqli_query($conn, "SELECT name, branch, sem, email, phone, college FROM participent WHERE usn = '$usn'");
    if (mysqli_num_rows($result) > 0) {
        $student_data = mysqli_fetch_assoc($result);
        $name = $student_data['name'];
        $branch = $student_data['branch'];
        $sem = $student_data['sem'];
        $email = $student_data['email'];
        $phone = $student_data['phone'];
        $college = $student_data['college'];
    }
}

// Check if event_id is valid and not empty
if (empty($event_id)) {
    die("Event ID is missing. Please provide a valid event ID in the URL.");
}

// Fetch event details
$event_result = mysqli_query($conn, "SELECT * FROM events WHERE event_id = '$event_id'");

if (!$event_result) {
    die("Query failed: " . mysqli_error($conn));
}

// Check if the event was found
if (mysqli_num_rows($event_result) > 0) {
    $event = mysqli_fetch_assoc($event_result);
} else {
    die("Event not found for Event ID: " . htmlspecialchars($event_id));
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>View Event Details</title>
    <?php require 'utils/styles.php'; ?>
    <style>
        table {
            width: 80%; /* Set table width to 80% of its container */
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 16px; /* Increase font size */
        }
        th {
            background-color: #f2f2f2;
            text-align: left;
            padding: 12px; /* Increase padding for headers */
        }
        td {
            padding: 12px; /* Increase padding for cells */
            border: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <?php require 'utils/header.php'; ?>
    <div class="content">
        <div class="container">
            <h1>Event Details</h1>
            <table>
                <tr>
                    <th>Event ID</th>
                    <td><?php echo htmlspecialchars($event['event_id']); ?></td>
                </tr>
                <tr>
                    <th>Title</th>
                    <td><?php echo htmlspecialchars($event['event_title']); ?></td>
                </tr>
                <tr>
                    <th>Price</th>
                    <td><?php echo htmlspecialchars($event['event_price']); ?></td>
                </tr>
            </table>

            <h2>Student Details</h2>
            <table>
                <tr>
                    <th>Name</th>
                    <td><?php echo htmlspecialchars($name); ?></td>
                </tr>
                <tr>
                    <th>Branch</th>
                    <td><?php echo htmlspecialchars($branch); ?></td>
                </tr>
                <tr>
                    <th>Semester</th>
                    <td><?php echo htmlspecialchars($sem); ?></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><?php echo htmlspecialchars($email); ?></td>
                </tr>
                <tr>
                    <th>Phone</th>
                    <td><?php echo htmlspecialchars($phone); ?></td>
                </tr>
                <tr>
                    <th>College</th>
                    <td><?php echo htmlspecialchars($college); ?></td>
                </tr>
            </table>

            <a href="download_event_detail.php?event_id=<?php echo urlencode($event['event_id']); ?>" class="btn btn-primary">Download Details</a>
        </div>
    </div>
    <?php require 'utils/footer.php'; ?>
</body>
</html>

<?php
$conn->close();
?>
