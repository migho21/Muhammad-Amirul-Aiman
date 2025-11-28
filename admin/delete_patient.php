<?php
require '../db.php';

// Get patient ID from URL
$patient_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($patient_id <= 0) {
    header('Location: patientlist.php?error=invalid_id');
    exit();
}

// Check if patient exists and is actually a patient
$check_query = "SELECT id, fullname FROM users WHERE id = ? AND role = 'patient'";
$check_stmt = $conn->prepare($check_query);
$check_stmt->bind_param("i", $patient_id);
$check_stmt->execute();
$result = $check_stmt->get_result();
$patient = $result->fetch_assoc();

if (!$patient) {
    $check_stmt->close();
    $conn->close();
    header('Location: patientlist.php?error=not_found');
    exit();
}

$patient_name = $patient['fullname'];
$check_stmt->close();

// Count appointments before deletion
$count_query = "SELECT COUNT(*) as count FROM appointments WHERE patient_id = ?";
$count_stmt = $conn->prepare($count_query);
$count_stmt->bind_param("i", $patient_id);
$count_stmt->execute();
$count_result = $count_stmt->get_result();
$deleted_appointments = $count_result->fetch_assoc()['count'];
$count_stmt->close();

// Delete the patient - CASCADE will automatically delete appointments
$delete_query = "DELETE FROM users WHERE id = ? AND role = 'patient'";
$delete_stmt = $conn->prepare($delete_query);
$delete_stmt->bind_param("i", $patient_id);

if ($delete_stmt->execute()) {
    $delete_stmt->close();
    $conn->close();
    
    // Redirect with success message including appointment count
    if ($deleted_appointments > 0) {
        header('Location: patientlist.php?success=deleted&name=' . urlencode($patient_name) . '&appointments=' . $deleted_appointments);
    } else {
        header('Location: patientlist.php?success=deleted&name=' . urlencode($patient_name));
    }
    exit();
} else {
    $delete_stmt->close();
    $conn->close();
    header('Location: patientlist.php?error=delete_failed&msg=' . urlencode($conn->error));
    exit();
}
?>