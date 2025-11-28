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
    $fullname = htmlspecialchars(trim($_POST['username']));
    $email = strtolower(htmlspecialchars(trim($_POST['email']))); // Convert to lowercase
    $password = htmlspecialchars(trim($_POST['password']));
    $confirm_password = htmlspecialchars(trim($_POST['confirm_password']));
    $role = 'patient'; // Set directly in backend for security

    // Validate inputs - check for empty fields
    if (empty($fullname) || empty($email) || empty($password) || empty($confirm_password)) {
        header("Location: addpatient.php?error=empty_fields&username=" . urlencode($fullname) . "&email=" . urlencode($email));
        exit();
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: addpatient.php?error=invalid_email&username=" . urlencode($fullname) . "&email=" . urlencode($email));
        exit();
    }

    // Validate password length (server-side)
    if (strlen($password) < 6) {
        header("Location: addpatient.php?error=password_too_short&username=" . urlencode($fullname) . "&email=" . urlencode($email));
        exit();
    }

    // Check if passwords match (server-side validation)
    if ($password !== $confirm_password) {
        header("Location: addpatient.php?error=password_mismatch&username=" . urlencode($fullname) . "&email=" . urlencode($email));
        exit();
    }

    // Check if email already exists
    $check_email_query = "SELECT id FROM users WHERE email = ?";
    $stmt = $conn->prepare($check_email_query);
    
    if (!$stmt) {
        header("Location: addpatient.php?error=database_error");
        exit();
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Email already exists
        $stmt->close();
        $conn->close();
        header("Location: addpatient.php?error=email_exists&username=" . urlencode($fullname));
        exit();
    }

    $stmt->close();

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // Prepare the SQL statement to insert new patient
    $insert_stmt = $conn->prepare("INSERT INTO users (fullname, email, password, created_at, role) VALUES (?, ?, ?, NOW(), ?)");
    
    if (!$insert_stmt) {
        header("Location: addpatient.php?error=database_error");
        exit();
    }

    // Bind parameters and execute
    $insert_stmt->bind_param("ssss", $fullname, $email, $hashed_password, $role);
    
    if ($insert_stmt->execute()) {
        // Success - redirect with success message
        $insert_stmt->close();
        $conn->close();
        header("Location: addpatient.php?success=patient_added");
        exit();
    } else {
        // Error executing query
        $insert_stmt->close();
        $conn->close();
        header("Location: addpatient.php?error=add_failed&username=" . urlencode($fullname) . "&email=" . urlencode($email));
        exit();
    }
} else {
    // Invalid request method
    header("Location: addpatient.php?error=invalid_request");
    exit();
}
?>