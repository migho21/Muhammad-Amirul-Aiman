<?php
require '../db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: patientlist.php');
    exit();
}

// Get form data
$patient_id = isset($_POST['patient_id']) ? (int)$_POST['patient_id'] : 0;
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';
$confirm_password = isset($_POST['confirm_password']) ? trim($_POST['confirm_password']) : '';

// Validate patient ID
if ($patient_id <= 0) {
    header('Location: patientlist.php?error=invalid_id');
    exit();
}

// Check if required fields are filled
if (empty($username) || empty($email)) {
    header("Location: edit_patient.php?id=$patient_id&error=empty_fields");
    exit();
}

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: edit_patient.php?id=$patient_id&error=invalid_email");
    exit();
}

// Check if email is already taken by another user
$check_email_query = "SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1";
$check_stmt = $conn->prepare($check_email_query);
$check_stmt->bind_param("si", $email, $patient_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows > 0) {
    $check_stmt->close();
    header("Location: edit_patient.php?id=$patient_id&error=email_exists");
    exit();
}
$check_stmt->close();

// Prepare update query
if (!empty($password)) {
    // Password is being changed
    
    // Validate password
    if (strlen($password) < 6) {
        header("Location: edit_patient.php?id=$patient_id&error=password_too_short");
        exit();
    }
    
    // Check if passwords match
    if ($password !== $confirm_password) {
        header("Location: edit_patient.php?id=$patient_id&error=password_mismatch");
        exit();
    }
    
    // Hash the new password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Update with new password
    $update_query = "UPDATE users SET fullname = ?, email = ?, password = ? WHERE id = ? AND role = 'patient'";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("sssi", $username, $email, $hashed_password, $patient_id);
} else {
    // Password is not being changed
    $update_query = "UPDATE users SET fullname = ?, email = ? WHERE id = ? AND role = 'patient'";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("ssi", $username, $email, $patient_id);
}

// Execute update
if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    header("Location: edit_patient.php?id=$patient_id&success=updated");
    exit();
} else {
    $stmt->close();
    $conn->close();
    header("Location: edit_patient.php?id=$patient_id&error=update_failed");
    exit();
}
?>