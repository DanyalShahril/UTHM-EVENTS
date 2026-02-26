<?php
session_start(); // Start the session

// Check if the user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    // If not logged in, redirect to the login page
    header("Location: index.php");
    exit();
}

include_once 'classes/db1.php'; // Include DB connection

// Fetch event data from the database
$result = mysqli_query($conn, "SELECT * FROM event_info ef, student_coordinator st, events e 
    WHERE e.event_id = ef.event_id AND e.event_id = st.event_id");
?>

<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>UTHM Events</title>
    <style>
        .button {
            background-color: #04AA6D;
            border: none;
            color: white;
            padding: 16px 32px;
            text-decoration: none;
            cursor: pointer;
        }
    </style>
</head>

<body>
<?php include 'utils/adminHeader.php'?>

<div class="content">
    <div class="container">
        <h1>Event details</h1>
        <?php
        if (mysqli_num_rows($result) > 0) {
        ?>
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Event Name</th>
                        <th>No. of Participants</th>
                        <th>Price</th>
                        <th>Student Co-ordinator</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Location</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while ($row = mysqli_fetch_array($result)) {
                        echo '<tr>';
                        echo '<td>' . $row['event_title'] . '</td>';
                        echo '<td>' . $row['participents'] . '</td>';
                        echo '<td>' . $row['event_price'] . '</td>';
                        echo '<td>' . $row['st_name'] . '</td>';
                        echo '<td>' . $row['Date'] . '</td>';
                        echo '<td>' . $row['time'] . '</td>';
                        echo '<td>' . $row['location'] . '</td>';
                        echo '<td>' . '<a class="delete" href="deleteEvent.php?id=' . $row['event_id'] . '">Delete</a>' . '</td>';
                        echo '</tr>';
                    }
                    ?>
                </tbody>
            </table>
        <?php
        }
        ?>
        <br><a class="button" href="createEventForm.php">Create Event</a>
    </div>
</div>

<?php require 'utils/footer.php'; ?>

</body>
</html>
