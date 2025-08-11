<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../db_config.php'; // Make sure this path is correct

header("Access-Control-Allow-Origin: *"); // Allow frontend requests
header("Content-Type: application/json"); // Ensure response is JSON

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $appointment_date = $_POST['date'] ?? '';
    $department = $_POST['department'] ?? '';
    $doctor = $_POST['doctor'] ?? '';
    $message = $_POST['message'] ?? '';

    if (!$name || !$email || !$phone || !$appointment_date || !$department || !$doctor) {
        echo json_encode(["status" => "error", "message" => "Missing required fields"]);
        exit;
    }

    // Insert into MySQL
    $stmt = $conn->prepare("INSERT INTO appointments (name, email, phone, appointment_date, department, doctor, message) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $name, $email, $phone, $appointment_date, $department, $doctor, $message);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Appointment request submitted successfully!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Database error: " . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
}
?>
