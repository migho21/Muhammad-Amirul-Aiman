<?php
session_start();
require '../db.php';

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve and sanitize inputs
    $patient_id = (int)$_POST['patient_id'];
    $doctor_id = (int)$_POST['doctor_id'];
    $treatment_id = isset($_POST['treatment_id']) ? (int)$_POST['treatment_id'] : null;
    $date = htmlspecialchars(trim($_POST['date']));
    $time = htmlspecialchars(trim($_POST['time']));
    $purpose = isset($_POST['purpose']) ? htmlspecialchars(trim($_POST['purpose'])) : ''; // Optional field

    // Build query string for form persistence
    $query_params = http_build_query([
        'patient_id' => $patient_id,
        'doctor_id' => $doctor_id,
        'treatment_id' => $treatment_id,
        'date' => $date,
        'time' => $time,
        'purpose' => $purpose
    ]);

    // Validate inputs - check for empty fields (purpose is optional)
    if (empty($patient_id) || empty($doctor_id) || empty($date) || empty($time)) {
        header("Location: book_appointment.php?error=empty_fields&$query_params");
        exit();
    }

    // Purpose is now optional - no validation needed

    // Validate date - must be today or future date
    $today = date('Y-m-d');
    if ($date < $today) {
        header("Location: book_appointment.php?error=invalid_date&$query_params");
        exit();
    }

    // Validate patient exists and is a patient
    $check_patient = $conn->prepare("SELECT id FROM users WHERE id = ? AND role = 'patient'");
    if (!$check_patient) {
        header("Location: book_appointment.php?error=database_error");
        exit();
    }
    
    $check_patient->bind_param("i", $patient_id);
    $check_patient->execute();
    $check_patient->store_result();
    
    if ($check_patient->num_rows === 0) {
        $check_patient->close();
        header("Location: book_appointment.php?error=invalid_patient&$query_params");
        exit();
    }
    $check_patient->close();

    // Validate doctor exists and is a doctor
    $check_doctor = $conn->prepare("SELECT id FROM users WHERE id = ? AND role = 'doctor'");
    if (!$check_doctor) {
        header("Location: book_appointment.php?error=database_error");
        exit();
    }
    
    $check_doctor->bind_param("i", $doctor_id);
    $check_doctor->execute();
    $check_doctor->store_result();
    
    if ($check_doctor->num_rows === 0) {
        $check_doctor->close();
        header("Location: book_appointment.php?error=invalid_doctor&$query_params");
        exit();
    }
    $check_doctor->close();

    // Validate treatment if provided
    if ($treatment_id !== null && $treatment_id > 0) {
        $check_treatment = $conn->prepare("SELECT id FROM treatments WHERE id = ? AND is_active = 1");
        if (!$check_treatment) {
            header("Location: book_appointment.php?error=database_error");
            exit();
        }
        
        $check_treatment->bind_param("i", $treatment_id);
        $check_treatment->execute();
        $check_treatment->store_result();
        
        if ($check_treatment->num_rows === 0) {
            $check_treatment->close();
            header("Location: book_appointment.php?error=invalid_treatment&$query_params");
            exit();
        }
        $check_treatment->close();
    }

    // Check for time conflicts - same doctor, date, and time
    $check_conflict = $conn->prepare("SELECT id FROM appointments WHERE doctor_id = ? AND date = ? AND time = ?");
    if (!$check_conflict) {
        header("Location: book_appointment.php?error=database_error");
        exit();
    }
    
    $check_conflict->bind_param("iss", $doctor_id, $date, $time);
    $check_conflict->execute();
    $check_conflict->store_result();
    
    if ($check_conflict->num_rows > 0) {
        // Time slot already booked for this doctor
        $check_conflict->close();
        $conn->close();
        header("Location: book_appointment.php?error=time_conflict&$query_params");
        exit();
    }
    $check_conflict->close();

    // Set default status as 'reschedule' (pending)
    $status = 'reschedule';

    // Prepare the SQL statement to insert new appointment
    if ($treatment_id !== null && $treatment_id > 0) {
        $insert_stmt = $conn->prepare("INSERT INTO appointments (patient_id, doctor_id, treatment_id, date, time, purpose, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if (!$insert_stmt) {
            header("Location: book_appointment.php?error=database_error");
            exit();
        }
        $insert_stmt->bind_param("iiissss", $patient_id, $doctor_id, $treatment_id, $date, $time, $purpose, $status);
    } else {
        $insert_stmt = $conn->prepare("INSERT INTO appointments (patient_id, doctor_id, date, time, purpose, status) VALUES (?, ?, ?, ?, ?, ?)");
        if (!$insert_stmt) {
            header("Location: book_appointment.php?error=database_error");
            exit();
        }
        $insert_stmt->bind_param("iissss", $patient_id, $doctor_id, $date, $time, $purpose, $status);
    }

    // Execute the insert
    if ($insert_stmt->execute()) {
        // Success - redirect with success message
        $insert_stmt->close();
        $conn->close();
        header("Location: book_appointment.php?success=appointment_booked");
        exit();
    } else {
        // Error executing query
        $insert_stmt->close();
        $conn->close();
        header("Location: book_appointment.php?error=booking_failed&$query_params");
        exit();
    }
} else {
    // Invalid request method
    header("Location: book_appointment.php?error=invalid_request");
    exit();
}
?>