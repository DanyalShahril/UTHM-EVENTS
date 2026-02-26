<?php
session_start();
include_once 'classes/db1.php';

// Check if event_id is passed in the URL
$event_id = isset($_GET['event_id']) ? $_GET['event_id'] : '';

if (empty($event_id)) {
    die("Event ID is missing. Please provide a valid event ID in the URL.");
}

// Fetch student data from session
$usn = isset($_SESSION['usn']) ? $_SESSION['usn'] : '';

// Fetch event and student data
$query = "
    SELECT e.event_id, e.event_title, e.event_price, 
           p.name, p.branch, p.sem, p.email, p.phone, p.college
    FROM events e
    INNER JOIN registered r ON e.event_id = r.event_id
    INNER JOIN participent p ON r.usn = p.usn
    WHERE e.event_id = ? AND r.usn = ?
";

// Prepare the query
$stmt = $conn->prepare($query);
if (!$stmt) {
    die("Error preparing the query: " . $conn->error);
}

// Bind parameters
$stmt->bind_param("is", $event_id, $usn);

// Execute the query
$stmt->execute();
$result = $stmt->get_result();

// Check if the event exists
if ($result->num_rows === 0) {
    die("Event not found or user not registered for this event.");
}

// Fetch the event details and student data
$data = $result->fetch_assoc();

// Load the PDF library
require 'libs/fpdf/fpdf.php';

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);

// Add logo
$pdf->Image('images/uthmv2.jpg', 10, 8, 30); // Adjust path and size as needed

// Add university name with red font
$pdf->SetFont('Arial', 'B', 14);  // Bold, 14pt font
$pdf->SetTextColor(255, 0, 0);    // Red color
$pdf->Cell(190, 10, "UNIVERSITI TUN HUSSEIN ONN MALAYSIA", 0, 1, 'C');
$pdf->Ln(5); // Slight spacing between university name and title

// Add main title
$pdf->SetFont('Arial', 'B', 16);  // Larger font for main title
$pdf->SetTextColor(0, 0, 0);      // Reset font color to black
$pdf->Cell(190, 10, "Event and Participant Details", 0, 1, 'C');
$pdf->Ln(20); // Space after title


// Table Headers
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetFillColor(200, 220, 255); // Light blue background
$pdf->Cell(60, 10, 'Field', 1, 0, 'C', true);
$pdf->Cell(130, 10, 'Details', 1, 1, 'C', true);

// Event and Participant Data in Table
$pdf->SetFont('Arial', '', 12);
$rows = [
    ['Event ID', $data['event_id']],
    ['Event Title', $data['event_title']],
    ['Event Price', 'RM ' . number_format($data['event_price'], 2)],
    ['Student Name', $data['name']],
    ['Faculty', $data['branch']],
    ['Semester', $data['sem']],
    ['Email', $data['email']],
    ['Phone', $data['phone']],
    ['College', $data['college']]
];

foreach ($rows as $row) {
    $pdf->Cell(60, 10, $row[0], 1);
    $pdf->Cell(130, 10, $row[1], 1, 1);
}

// Output the PDF to download
$pdf->Output("D", "Event_Participant_Details.pdf");

// Close connections
$stmt->close();
$conn->close();
?>
