<?php
require '../db.php';

// Get doctor ID from URL
$doctor_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($doctor_id <= 0) {
    header('Location: doctorslist.php?error=invalid_id');
    exit();
}

// Check if doctor exists and is actually a doctor
$check_query = "SELECT id, fullname FROM users WHERE id = ? AND role = 'doctor'";
$check_stmt = $conn->prepare($check_query);
$check_stmt->bind_param("i", $doctor_id);
$check_stmt->execute();
$result = $check_stmt->get_result();
$doctor = $result->fetch_assoc();

if (!$doctor) {
    $check_stmt->close();
    $conn->close();
    header('Location: doctorslist.php?error=not_found');
    exit();
}

$doctor_name = $doctor['fullname'];
$check_stmt->close();

// Count appointments before deletion
$count_query = "SELECT COUNT(*) as count FROM appointments WHERE doctor_id = ?";
$count_stmt = $conn->prepare($count_query);
$count_stmt->bind_param("i", $doctor_id);
$count_stmt->execute();
$count_result = $count_stmt->get_result();
$deleted_appointments = $count_result->fetch_assoc()['count'];
$count_stmt->close();

// Delete the doctor - CASCADE will automatically delete appointments
$delete_query = "DELETE FROM users WHERE id = ? AND role = 'doctor'";
$delete_stmt = $conn->prepare($delete_query);
$delete_stmt->bind_param("i", $doctor_id);

if ($delete_stmt->execute()) {
    $delete_stmt->close();
    $conn->close();
    
    // Redirect with success message including appointment count
    if ($deleted_appointments > 0) {
        header('Location: doctorslist.php?success=deleted&name=' . urlencode($doctor_name) . '&appointments=' . $deleted_appointments);
    } else {
        header('Location: doctorslist.php?success=deleted&name=' . urlencode($doctor_name));
    }
    exit();
} else {
    $delete_stmt->close();
    $conn->close();
    header('Location: doctorslist.php?error=delete_failed&msg=' . urlencode($conn->error));
    exit();
}
?>