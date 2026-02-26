<?php
session_start(); // Start the session

// Retrieve the logged-in student's matric number (usn) from the session
$matric_no = $_SESSION['usn'];


// Include the database connection file
include_once 'classes/db1.php';

// Query to fetch registered events for the logged-in student
$query = "
    SELECT 
        e.event_id, 
        e.event_title,
        e.event_price  -- Change from event_time and event_location to event_price
    FROM 
        registered r
    INNER JOIN events e ON r.event_id = e.event_id
    WHERE r.usn = ?
    ORDER BY e.event_title; 
";

// Prepare and execute the query
if ($stmt = $conn->prepare($query)) {
    $stmt->bind_param("s", $matric_no); // Bind the matric number to the query
    $stmt->execute();
    $result = $stmt->get_result(); // Get the result set
} else {
    // Handle query preparation error
    die("Error preparing the query.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>UTHM - My Registered Events</title>
    <style>
        .bgImage {
            background-image: url('images/UTHM.jpg');
            background-size: cover;
            background-position: center center;
            height: 650px;
            margin-bottom: 25px;
        }
    </style>
    <?php require 'utils/styles.php'; // Include your CSS styles ?>
</head>
<body>
    <header class="bgImage">
        <nav class="navbar">
            <div class="container">
                <div class="navbar-header">
                    <a class="navbar-brand">
                        <h2>
                            <img src="https://upload.wikimedia.org/wikipedia/commons/9/95/UTHM_Logo.png" alt="UTHM Logo" style="width:115px;height:87px;">
                            UTHM - PARIT RAJA
                        </h2>
                    </a>
                </div>
                <ul class="nav navbar-nav navbar-right">
                    <li><a href="student_page.php"><strong>Home</strong></a></li>
                    <li><a href="contact.php"><strong>Contact Us</strong></a></li>
                    <li><a href="aboutus.php"><strong>About Us</strong></a></li>
                    <li><a href="suggestions.php"><strong>Suggestions</strong></a></li>
                    <li><a href="student_events.php"><strong>Registered</strong></a></li>
                    <li class="btnlogout"><a class="btn btn-default navbar-btn" href="student_logout.php">Logout <span class="glyphicon glyphicon-log-in"></span></a></li>
                </ul>
            </div>
        </nav>
        <div class="col-md-12">
            <div class="container">
                <div class="jumbotron">
                    <h1><strong>Explore<br></strong> Your Registered Events</h1>
                    <p style="font-style: bold">"Limitation—It's just your imagination, so stop thinking about limitations and focus on your goals. Run towards them to achieve the peak of your aspirations."</p>
                </div>
            </div>
        </div>
    </header>
    <div class="content">
        <div class="container">
            <h1>My Registered Events</h1>
            <?php if ($result && $result->num_rows > 0) { ?>
                <table class="table table-hover">
    <thead>
        <tr>
            <th>Event ID</th>
            <th>Event Title</th>
            <th>Event Price</th>
            <th>Actions</th> <!-- New column for actions -->
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row["event_id"]); ?></td>
                <td><?php echo htmlspecialchars($row["event_title"]); ?></td>
                <td><?php echo htmlspecialchars($row["event_price"]); ?></td>
                <td>
                    <a href="view_event_detail.php?event_id=<?php echo $row['event_id']; ?>" class="btn btn-info">
                        View Details
                    </a>
                    <a href="download_event_detail.php?event_id=<?php echo $row['event_id']; ?>" class="btn btn-success">
                        Download PDF
                    </a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

            <?php } else { ?>
                <div class="alert alert-warning">You are not registered for any events.</div>
            <?php } ?>
        </div>
    </div>
    <?php include 'utils/footer.php'; // Include your footer ?>
</body>
</html>
