<?php
include_once 'classes/db1.php'; // Include database connection

// SQL Query to fetch student details and their registered events
$query = "
    SELECT 
        p.usn, 
        p.name, 
        p.branch, 
        p.sem, 
        p.email, 
        p.phone, 
        p.college, 
        GROUP_CONCAT(DISTINCT e.event_title ORDER BY e.event_title ASC) AS events
    FROM 
        participent p
    LEFT JOIN registered r ON p.usn = r.usn
    LEFT JOIN events e ON r.event_id = e.event_id
    GROUP BY p.usn
    ORDER BY p.name
";

// Ensure the connection is valid before proceeding
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch query result
$result = mysqli_query($conn, $query);

// Check if the query was successful
if (!$result) {
    die('Error in SQL query: ' . mysqli_error($conn)); // Show SQL error if query fails
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>UTHM-Event Announcement</title>
    <?php require 'utils/styles.php'; ?>
    <style>
        /* Custom styles for the table */
        table th, table td {
            text-align: left; /* Align all text to the left */
            vertical-align: middle;
            padding: 8px; /* Add some padding for better readability */
        }

        /* For the 'Event(s)' column, allow wrapping and improve readability */
        table td:last-child {
            white-space: normal; /* Allow text to wrap */
            word-wrap: break-word; /* Break long words */
            line-height: 1.5; /* Increase line height for better readability */
        }

        /* Style the event list, add some spacing */
        .events-list {
            list-style: none;
            padding-left: 0;
        }

        .events-list li {
            margin-bottom: 5px; /* Add space between events */
            font-size: 14px; /* Adjust font size if needed */
        }
    </style>
</head>
<body>
    <?php include 'utils/adminHeader.php'; ?>
    <div class="content">
        <div class="container">
            <h1>Student Details</h1>
            <?php
            // Check if there are rows in the result
            if (mysqli_num_rows($result) > 0) {
            ?>
            <table class="table table-hover">
                <tr>
                    <th>Matric No.</th>
                    <th>Name</th>
                    <th>Faculty</th>
                    <th>Sem</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>College</th>
                    <th>Event(s)</th>
                </tr>
                <?php
                // Fetch rows and display them
                while ($row = mysqli_fetch_assoc($result)) {
                    // Explode the events into an array
                    $events = explode(",", $row["events"]);
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($row["usn"]); ?></td>
                    <td><?php echo htmlspecialchars($row["name"]); ?></td>
                    <td><?php echo htmlspecialchars($row["branch"]); ?></td>
                    <td><?php echo htmlspecialchars($row["sem"]); ?></td>
                    <td><?php echo htmlspecialchars($row["email"]); ?></td>
                    <td><?php echo htmlspecialchars($row["phone"]); ?></td>
                    <td><?php echo htmlspecialchars($row["college"]); ?></td>
                    <td>
                        <ul class="events-list">
                            <?php foreach ($events as $event) { ?>
                                <li><?php echo htmlspecialchars(trim($event)); ?></li>
                            <?php } ?>
                        </ul>
                    </td> <!-- Display events as a list -->
                </tr>
                <?php
                }
                ?>
            </table>
            <?php
            } else {
                echo "<p>No result found</p>";
            }
            ?>
        </div>
    </div>
    <?php include 'utils/footer.php'; ?>
</body>
</html>
