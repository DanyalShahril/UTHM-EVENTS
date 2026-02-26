<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title>UTHM-Event Announcement</title>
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
        </style>
        <?php require 'utils/styles.php'; ?>
        
    </head>
    <body>
    <?php require 'utils/adminHeader.php'; ?>
    <form method="POST" enctype="multipart/form-data">
    <div class="w3-container">
        <div class="content">
            <div class="container">
                <div class="col-md-6 col-md-offset-3">
                    <label>Event ID:</label><br>
                    <input type="number" name="event_id" required class="form-control"><br><br>

                    <label>Event Name:</label><br>
                    <input type="text" name="event_title" required class="form-control"><br><br>

                    <label>Event Price:</label><br>
                    <input type="number" name="event_price" required class="form-control"><br><br>

                    <label>Upload Event Image:</label><br>
                    <input type="file" name="img_file" required class="form-control"><br><br>

                    <label>Type_ID:</label><br>
                    <input type="number" name="type_id" required class="form-control"><br><br>

                    <label>Event Date:</label><br>
                    <input type="date" name="Date" required class="form-control"><br><br>

                    <label>Event Time:</label><br>
                    <input type="text" name="time" required class="form-control"><br><br>

                    <label>Event Location:</label><br>
                    <input type="text" name="location" required class="form-control"><br><br>

                    <label>Student Co-ordinator Name:</label><br>
                    <input type="text" name="st_name" required class="form-control"><br><br>

                    <button type="submit" name="update" class="btn button green pull-right">Create Event <span class="glyphicon glyphicon-send"></span></button>
                    <a class="btn button blue navbar-btn" href="adminPage.php"><span class="glyphicon glyphicon-circle-arrow-left"></span> Back</a>
                </div>
            </div>
        </div>
    </div>
</form>

    

    
    </body>

  <?php require 'utils/footer.php'; ?>
</html>

<?php
if (isset($_POST["update"])) {
    $event_id = $_POST["event_id"];
    $event_title = $_POST["event_title"];
    $event_price = $_POST["event_price"];
    $type_id = $_POST["type_id"];
    $sname = $_POST["sname"];
    $st_name = $_POST["st_name"];
    $Date = $_POST["Date"];
    $time = $_POST["time"];
    $location = $_POST["location"];

    // File Upload Logic
    $img_name = $_FILES["img_file"]["name"];        // Original file name
    $img_tmp_name = $_FILES["img_file"]["tmp_name"]; // Temporary file location
    $upload_dir = "uploads/";                       // Destination folder

    // Ensure the upload folder exists
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    // Generate unique file name to avoid overwriting
    $img_path = $upload_dir . uniqid() . "_" . basename($img_name);

    // Move the uploaded file
    if (move_uploaded_file($img_tmp_name, $img_path)) {
        // File uploaded successfully
        include 'classes/db1.php';

        // Multi-query to insert event data into multiple tables
        $INSERT = "INSERT INTO events(event_id, event_title, event_price, img_link, type_id)
                   VALUES($event_id, '$event_title', $event_price, '$img_path', $type_id);";

        $INSERT .= "INSERT INTO event_info (event_id, Date, time, location) 
                    VALUES ($event_id, '$Date', '$time', '$location');";

        $INSERT .= "INSERT INTO student_coordinator(sid, st_name, phone, event_id) 
                    VALUES ($event_id, '$st_name', NULL, $event_id);";

        if ($conn->multi_query($INSERT) === true) {
            echo "<script>
                    alert('Event Inserted Successfully!');
                    window.location.href='adminPage.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Error: Event already exists or database issue.');
                    window.location.href='createEventForm.php';
                  </script>";
        }

        $conn->close();
    } else {
        // File upload failed
        echo "<script>
                alert('Error uploading the image. Please try again.');
                window.location.href='createEventForm.php';
              </script>";
    }
}
?>
