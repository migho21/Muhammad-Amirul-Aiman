<?php
session_start();
require '../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve and sanitize inputs
    $fullname = htmlspecialchars(trim($_POST['username']));
    $email = htmlspecialchars(trim($_POST['email']));
    $password = htmlspecialchars(trim($_POST['password']));
    $role = htmlspecialchars(trim($_POST['role'])); // Hidden field with value 'doctor'

    // Validate inputs
    if (empty($fullname) || empty($email) || empty($password) || empty($role)) {
        header("Location: adddoctor.php?error=empty_fields");
        exit();
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: adddoctor.php?error=invalid_email");
        exit();
    }

    // Check if email already exists
    $check_email_query = "SELECT id FROM users WHERE email = ?";
    $stmt = $conn->prepare($check_email_query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->close();
        $conn->close();
        header("Location: adddoctor.php?error=email_exists");
        exit();
    }

    $stmt->close();

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // Set status to active for doctor
    $status = 'active';

    // Prepare the SQL statement to insert new doctor
    $insert_stmt = $conn->prepare("INSERT INTO users (fullname, email, password, created_at, role, status) VALUES (?, ?, ?, NOW(), ?, ?)");

    if (!$insert_stmt) {
        header("Location: adddoctor.php?error=database_error");
        exit();
    }

    // Bind parameters and execute
    $insert_stmt->bind_param("sssss", $fullname, $email, $hashed_password, $role, $status);

    if ($insert_stmt->execute()) {
        $insert_stmt->close();
        $conn->close();
        header("Location: adddoctor.php?success=doctor_added");
        exit();
    } else {
        $insert_stmt->close();
        $conn->close();
        header("Location: adddoctor.php?error=add_failed");
        exit();
    }
} else {
    header("Location: adddoctor.php?error=invalid_request");
    exit();
}
?>