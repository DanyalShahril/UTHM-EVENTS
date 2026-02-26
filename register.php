<?php
session_start();
include_once 'classes/db1.php';

// Check if the user is logged in and if the matric number is available in session
$usn = isset($_SESSION['usn']) ? $_SESSION['usn'] : ''; // Assuming the matric number is stored in session after login

$name = $branch = $sem = $email = $phone = $college = '';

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

// Fetch events from the database
$events_query = mysqli_query($conn, "SELECT event_id, event_title FROM events");

if (!$events_query) {
    echo "Error fetching events: " . mysqli_error($conn);
    exit;
}

?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title>UTHM-Event Announcement</title>
        <?php require 'utils/styles.php'; ?>
        <style>
            .button {
                border: none;
                color: white;
                padding: 16px 32px;
                text-decoration: none;
                cursor: pointer;
            }
            .green {
                background-color: #04AA6D;
            }
            .blue {
                background-color: #59C1BD;
            }
            .red {
                color: red;
            }
            .green-font {
                color: green;
            }
        </style>
    </head>
    <body>
    <?php require 'utils/header.php'; ?>
    <div class="content">
        <div class="container">
            <div class="col-md-6 col-md-offset-3">
                <form method="POST">
                    <br><label>Student Matric Number:</label><br>
                    <input type="text" name="usn" class="form-control" value="<?php echo $usn; ?>" required readonly><br><br>

                    <label>Event ID:</label><br>
                    <select name="eid" class="form-control" required>
                        <option value="" disabled selected>Select Event</option>
                        <?php
                        // Check if events were fetched successfully
                        if (mysqli_num_rows($events_query) > 0) {
                            while ($event = mysqli_fetch_assoc($events_query)) {
                                $event_id = $event['event_id'];
                                $event_title = $event['event_title'];

                                // Check if the user is already registered for this event
                                $checkRegistration = mysqli_query($conn, "SELECT * FROM registered WHERE usn = '$usn' AND event_id = '$event_id'");
                                $font_class = (mysqli_num_rows($checkRegistration) > 0) ? 'green-font' : 'red'; // Green if registered, Red if not
                                echo "<option value='$event_id' class='$font_class'>$event_title</option>";
                            }
                        } else {
                            echo "<option value='' disabled>No events available</option>";
                        }
                        ?>
                    </select><br><br>

                    <label>Student Name:</label><br>
                    <input type="text" name="name" class="form-control" value="<?php echo $name; ?>" required><br><br>

                    <label>Faculty:</label><br>
                    <input type="text" name="branch" class="form-control" value="<?php echo $branch; ?>" required><br><br>

                    <label>Semester:</label><br>
                    <input type="text" name="sem" class="form-control" value="<?php echo $sem; ?>" required><br><br>
                    <label>Email:</label><br>
                    <input type="text" name="email" class="form-control" value="<?php echo $email; ?>" required><br><br>

                    <label>Phone:</label><br>
                    <input type="text" name="phone" class="form-control" value="<?php echo $phone; ?>" required><br><br>

                    <label>College:</label><br>
                    <input type="text" name="college" class="form-control" value="<?php echo $college; ?>" required><br><br>

                    <button type="submit" class="button green" name="update" required>Submit</button><br><br>
                </form>
            </div>
        </div>
    </div>
    <?php require 'utils/footer.php'; ?>
    </body>
</html>

<?php
if (isset($_POST["update"])) {
    $usn = $_POST["usn"];
    $event_id = $_POST["eid"];
    $name = $_POST["name"];
    $branch = $_POST["branch"];
    $sem = $_POST["sem"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $college = $_POST["college"];

    // Check if all fields are filled
    if (!empty($usn) && !empty($event_id) && !empty($name) && !empty($branch) && !empty($sem) && !empty($email) && !empty($phone) && !empty($college)) {

        // Check if the event exists
        $result = mysqli_query($conn, "SELECT event_id FROM events WHERE event_id = $event_id");
        if (mysqli_num_rows($result) > 0) {

            // Check if the user is already registered for this event
            $checkRegistration = mysqli_query($conn, "SELECT * FROM registered WHERE usn = '$usn' AND event_id = '$event_id'");
            if (mysqli_num_rows($checkRegistration) > 0) {
                echo "<script>
                    alert('You are already registered for this event!');
                    window.location.href='student_page.php';
                    </script>";
            } else {
                // Insert the participant into the participent table (no primary key conflict now)
                $INSERT = "INSERT INTO participent (usn, name, branch, sem, email, phone, college, event_id) 
                           VALUES ('$usn', '$name', '$branch', '$sem', '$email', '$phone', '$college', '$event_id')";
                if ($conn->query($INSERT)) {
                    // Insert the registration record into the registered table
                    $conn->query("INSERT INTO registered (usn, event_id) VALUES ('$usn', '$event_id')");
                    echo "<script>
                        alert('Registration Successful!');
                        window.location.href='student_page.php';
                        </script>";
                } else {
                    echo "<script>
                        alert('Error during registration!');
                        window.location.href='register.php';
                        </script>";
                }
            }
        } else {
            echo "<script>
                alert('Invalid event ID!');
                window.location.href='register.php';
                </script>";
        }
        
        $conn->close();
    } else {
        echo "<script>
            alert('All fields are required');
            window.location.href='register.php';
            </script>";
    }
}
?>