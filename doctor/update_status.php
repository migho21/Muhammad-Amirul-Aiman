<?php
session_start();
require '../db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

// Handle both JSON (from patient) and POST (from doctor) requests
$is_json_request = false;
$appointment_id = null;
$new_status = null;

// Check if it's a JSON request (from patient cancel button)
if ($_SERVER['CONTENT_TYPE'] === 'application/json' || strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false) {
    $is_json_request = true;
    $json_data = json_decode(file_get_contents('php://input'), true);
    $appointment_id = isset($json_data['id']) ? intval($json_data['id']) : 0;
    $new_status = isset($json_data['status']) ? $json_data['status'] : '';
} else {
    // Regular POST request (from doctor status dropdown)
    $appointment_id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $new_status = isset($_POST['status']) ? $_POST['status'] : '';
}

// Validate inputs
if ($appointment_id === 0 || empty($new_status)) {
    if ($is_json_request) {
        echo json_encode(['success' => false, 'message' => 'Invalid input']);
    } else {
        header('Location: appointments.php?error=invalid_input');
    }
    exit();
}

// Validate status value
$valid_statuses = ['reschedule', 'complete', 'cancelled'];
if (!in_array($new_status, $valid_statuses)) {
    if ($is_json_request) {
        echo json_encode(['success' => false, 'message' => 'Invalid status']);
    } else {
        header('Location: appointments.php?error=invalid_status');
    }
    exit();
}

// Get user role and ID
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'];

// Verify the appointment belongs to this user
if ($user_role === 'patient') {
    // Patient can only update their own appointments
    $verify_query = "SELECT id FROM appointments WHERE id = ? AND patient_id = ?";
    $verify_stmt = $conn->prepare($verify_query);
    $verify_stmt->bind_param('ii', $appointment_id, $user_id);
} else if ($user_role === 'doctor') {
    // Doctor can only update appointments assigned to them
    $verify_query = "SELECT id FROM appointments WHERE id = ? AND doctor_id = ?";
    $verify_stmt = $conn->prepare($verify_query);
    $verify_stmt->bind_param('ii', $appointment_id, $user_id);
} else {
    // Admin can update any appointment (if admin role exists)
    $verify_query = "SELECT id FROM appointments WHERE id = ?";
    $verify_stmt = $conn->prepare($verify_query);
    $verify_stmt->bind_param('i', $appointment_id);
}

$verify_stmt->execute();
$verify_result = $verify_stmt->get_result();

if ($verify_result->num_rows === 0) {
    if ($is_json_request) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    } else {
        header('Location: appointments.php?error=unauthorized');
    }
    $verify_stmt->close();
    $conn->close();
    exit();
}

$verify_stmt->close();

// Update the appointment status
$update_query = "UPDATE appointments SET status = ? WHERE id = ?";
$update_stmt = $conn->prepare($update_query);
$update_stmt->bind_param('si', $new_status, $appointment_id);

if ($update_stmt->execute()) {
    if ($is_json_request) {
        // JSON response for patient
        echo json_encode(['success' => true, 'message' => 'Status updated successfully']);
    } else {
        // Redirect for doctor
        $redirect_page = 'appointments.php';
        header("Location: $redirect_page?success=status_updated");
    }
} else {
    if ($is_json_request) {
        echo json_encode(['success' => false, 'message' => 'Failed to update status']);
    } else {
        header('Location: appointments.php?error=update_failed');
    }
}

$update_stmt->close();
$conn->close();
?>