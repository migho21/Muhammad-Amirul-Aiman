<?php
require '../db.php';

// Fetch appointment counts by status
$query = "
    SELECT status, COUNT(*) AS count
    FROM appointments
    GROUP BY status";
$result = $conn->query($query);

$labels = [];
$values = [];

while ($row = $result->fetch_assoc()) {
    $labels[] = ucfirst($row['status']);
    $values[] = (int)$row['count'];
}

// Output JSON for Chart.js
echo json_encode(['labels' => $labels, 'values' => $values]);
?>
