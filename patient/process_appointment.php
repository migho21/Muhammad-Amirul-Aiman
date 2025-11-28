<?php
session_start();
require '../db.php';

// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize inputs
    $patient_id = $_SESSION['user_id']; // Logged-in patient's ID
    $doctor_id = intval($_POST['doctor_id']);
    $treatment_id = intval($_POST['treatment_id']);
    $date = htmlspecialchars(trim($_POST['date']));
    $time = htmlspecialchars(trim($_POST['time']));
    $purpose = isset($_POST['purpose']) ? htmlspecialchars(trim($_POST['purpose'])) : ''; // Optional field

    // Validate required input fields (purpose is optional)
    if (empty($patient_id) || empty($doctor_id) || empty($treatment_id) || empty($date) || empty($time)) {
        header("Location: index.php?error=empty_fields");
        exit();
    }

    // Validate date is not in the past
    $today = date('Y-m-d');
    if ($date < $today) {
        header("Location: index.php?error=past_date");
        exit();
    }

    // Check for conflicting appointments (same doctor, date, and time)
    $conflict_query = "SELECT id FROM appointments WHERE doctor_id = ? AND date = ? AND time = ? AND status != 'cancelled'";
    $stmt = $conn->prepare($conflict_query);
    $stmt->bind_param('iss', $doctor_id, $date, $time);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->close();
        $conn->close();
        header("Location: index.php?error=time_conflict");
        exit();
    }

    $stmt->close();

    // Insert the new appointment
    $insert_query = "INSERT INTO appointments (patient_id, doctor_id, treatment_id, date, time, purpose, status) 
                     VALUES (?, ?, ?, ?, ?, ?, 'reschedule')";
    $stmt = $conn->prepare($insert_query);
    $stmt->bind_param('iiisss', $patient_id, $doctor_id, $treatment_id, $date, $time, $purpose);

    if ($stmt->execute()) {
        // Redirect to the appointments page with success message
        header("Location: index.php?success=booked");
        exit();
    } else {
        header("Location: index.php?error=booking_failed");
        exit();
    }

    $stmt->close();
    $conn->close();
} else {
    // Redirect if accessed without POST method
    header("Location: index.php");
    exit();
}
?>