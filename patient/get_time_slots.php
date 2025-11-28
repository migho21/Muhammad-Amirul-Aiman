<?php
require '../db.php';

if (isset($_GET['doctor_id']) && isset($_GET['date'])) {
    $doctor_id = intval($_GET['doctor_id']);
    $date = htmlspecialchars($_GET['date']);

    // Generate time slots from 10 AM to 9 PM with 30-minute intervals
    $slots = [];
    for ($hour = 10; $hour < 21; $hour++) {
        $time_full = str_pad($hour, 2, '0', STR_PAD_LEFT) . ':00';
        $slots[$time_full] = true;
    }


    // Check booked slots for the selected doctor and date
    $query = "SELECT time FROM appointments WHERE doctor_id = ? AND date = ? AND status IN ('pending', 'reschedule', 'complete')";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('is', $doctor_id, $date);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $time = date('H:i', strtotime($row['time']));
        if (isset($slots[$time])) {
            $slots[$time] = false; // Mark slot as unavailable
        }
    }

    // Prepare the output
    $output = [];
    foreach ($slots as $time => $available) {
        $output[] = [
            'time' => $time,
            'available' => $available
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($output);
}
?>