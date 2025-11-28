<?php
require '../db.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Decode JSON request body
    $data = json_decode(file_get_contents('php://input'), true);
    $id = intval($data['id']);
    $status = htmlspecialchars($data['status']);

    // Validate inputs
    if (empty($id) || empty($status) || $status !== 'cancelled') {
        echo json_encode(['success' => false, 'message' => 'Invalid input.']);
        exit();
    }

    // Update the status in the database
    $query = "UPDATE appointments SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('si', $status, $id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database update failed.']);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
