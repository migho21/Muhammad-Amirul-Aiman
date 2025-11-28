<?php
session_start();
require '../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$action = $_POST['action'] ?? '';

if ($action === 'add') {
    $name = trim($_POST['treatment_name']);
    $session = trim($_POST['session_name']);

    if ($name !== '' && $session !== '') {
        $stmt = $conn->prepare("INSERT INTO treatments (treatment_name, session_name, is_active) VALUES (?, ?, 1)");
        $stmt->bind_param("ss", $name, $session);
        $stmt->execute();
        $stmt->close();

        header("Location: addtreatment.php?success=added");
        exit();
    } else {
        header("Location: addtreatment.php?error=empty");
        exit();
    }
}
if ($action === 'add_session') {
    $session = trim($_POST['session_name']);
    if ($session !== '') {
        $stmt = $conn->prepare("INSERT INTO sessions (session_name) VALUES (?)");
        $stmt->bind_param("s", $session);
        $stmt->execute();
        $stmt->close();
        header("Location: addtreatment.php?success=session_added");
        exit();
    } else {
        header("Location: addtreatment.php?error=session_empty");
        exit();
    }
}


if ($action === 'edit') {
    $id = (int)$_POST['id'];
    $new_name = trim($_POST['new_name']);
    if ($new_name !== '') {
        $stmt = $conn->prepare("UPDATE treatments SET treatment_name = ? WHERE id = ?");
        $stmt->bind_param("si", $new_name, $id);
        $stmt->execute();
        $stmt->close();
        header("Location: addtreatment.php?success=edited");
        exit();
    } else {
        header("Location: addtreatment.php?error=empty");
        exit();
    }
}

if ($action === 'delete') {
    $id = (int)$_POST['id'];
    $stmt = $conn->prepare("DELETE FROM treatments WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: addtreatment.php?success=deleted");
    exit();
}

$conn->close();
header("Location: addtreatment.php");
exit();
?>
