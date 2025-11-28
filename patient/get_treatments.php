<?php
require '../db.php';

header('Content-Type: application/json');

$result = $conn->query("SELECT id, treatment_name, session_name FROM treatments WHERE is_active = 1 ORDER BY session_name, treatment_name");

$treatments = [];

while ($row = $result->fetch_assoc()) {
    $treatments[] = [
        'id' => $row['id'],
        'treatment_name' => $row['treatment_name'],
        'session_name' => $row['session_name']
    ];
}

echo json_encode($treatments);
$conn->close();
