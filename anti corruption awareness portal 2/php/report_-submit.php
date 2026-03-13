<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "corruption_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$name = isset($_POST['name']) ? $_POST['name'] : '';
$email = isset($_POST['email']) ? $_POST['email'] : '';
$phone = isset($_POST['phone']) ? $_POST['phone'] : '';
$incident_date = $_POST['incident_date'];
$location = $_POST['location'];
$department = $_POST['department'];
$incident_type = $_POST['incident_type'];
$description = $_POST['description'];
$anonymous = isset($_POST['anonymous']) ? 1 : 0;

// Handle file upload
$evidence_path = '';
if (isset($_FILES['evidence']) && $_FILES['evidence']['error'] == 0) {
    $target_dir = "../uploads/";
    
    // Create uploads directory if it doesn't exist
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_name = time() . '_' . basename($_FILES["evidence"]["name"]);
    $target_file = $target_dir . $file_name;
    
    if (move_uploaded_file($_FILES["evidence"]["tmp_name"], $target_file)) {
        $evidence_path = $file_name;
    }
}

// Prepare SQL statement
$sql = "INSERT INTO corruption_reports (name, email, phone, incident_date, location, department, incident_type, description, evidence_path, anonymous, report_date) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssssssi", $name, $email, $phone, $incident_date, $location, $department, $incident_type, $description, $evidence_path, $anonymous);

if ($stmt->execute()) {
    // Success - redirect to report page with success message
    header("Location: ../report.html?status=success");
} else {
    // Error - redirect to report page with error message
    header("Location: ../report.html?status=error");
}

$stmt->close();
$conn->close();
?>