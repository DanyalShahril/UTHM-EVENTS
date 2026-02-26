<?php
session_start();


include_once 'classes/db1.php'; // Include the database connection file

// Check if the admin is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header("Location:index.php");
    exit();
}

// Fetch suggestions from the database
$result = $conn->query("SELECT * FROM suggestions ORDER BY submitted_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>UTHM-Event Announcement</title>
    <?php require 'utils/styles.php'; ?>
    <style>
        .container {
            margin-top: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            text-align: left;
            padding: 10px;
            border: 1px solid #ddd;
        }
        th {
            background-color: #f4f4f4;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .btn-respond {
            padding: 8px 16px;
            background-color: #04AA6D;
            color: white;
            border: none;
            cursor: pointer;
        }
        .btn-respond:hover {
            background-color: #3e8e41;
        }
    </style>
</head>
<body>
    <?php require 'utils/adminHeader.php'; ?>

    <div class="container">
        <h1>Suggestions from Users</h1>
        
        <!-- Display success or error message if any -->
        <?php if (isset($message)): ?>
            <p><?php echo $message; ?></p>
        <?php endif; ?>

        <?php if ($result->num_rows > 0): ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Email</th>
                        <th>Matric Number</th>
                        <th>Suggestion</th>
                        <th>Submitted At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['matric_no']) ?></td>
                            <td><?= nl2br(htmlspecialchars($row['suggestions'])) ?></td>
                            <td><?= htmlspecialchars($row['submitted_at']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No suggestions available at the moment.</p>
        <?php endif; ?>
    </div>

    <?php require 'utils/footer.php'; ?>
</body>
</html>
