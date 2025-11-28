<?php
session_start();
// Check if user is logged in and is a doctor
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor') {
    header('HTTP/1.1 403 Forbidden');
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Access denied']);
    exit();
}

require_once '../db.php';

$doctor_id = $_SESSION['user_id'];
$patient_id = isset($_GET['patient_id']) ? (int)$_GET['patient_id'] : 0;

if ($patient_id <= 0) {
    header('HTTP/1.1 400 Bad Request');
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Invalid patient ID']);
    exit();
}

// Verify that the patient has appointments with this doctor
$verify_query = "SELECT COUNT(*) as count FROM appointments WHERE patient_id = ? AND doctor_id = ?";
$verify_stmt = $conn->prepare($verify_query);
$verify_stmt->bind_param("ii", $patient_id, $doctor_id);
$verify_stmt->execute();
$verify_result = $verify_stmt->get_result()->fetch_assoc();

if ($verify_result['count'] == 0) {
    header('HTTP/1.1 403 Forbidden');
    header('Content-Type: application/json');
    echo json_encode(['error' => 'You do not have access to this patient\'s records']);
    exit();
}

// Get patient information
$patient_query = "SELECT fullname, email FROM users WHERE id = ? AND role = 'patient'";
$patient_stmt = $conn->prepare($patient_query);
$patient_stmt->bind_param("i", $patient_id);
$patient_stmt->execute();
$patient_result = $patient_stmt->get_result()->fetch_assoc();

if (!$patient_result) {
    header('HTTP/1.1 404 Not Found');
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Patient not found']);
    exit();
}

// Get patient's appointments with notes (from appointments table)
$appointments_query = "SELECT 
                        a.id as appointment_id,
                        a.date,
                        a.time,
                        a.purpose,
                        a.status,
                        a.note,
                        t.treatment_name,
                        CONCAT(a.date, ' ', a.time) as appointment_datetime
                    FROM appointments a
                    LEFT JOIN treatments t ON a.treatment_id = t.id
                    WHERE a.patient_id = ? AND a.doctor_id = ?
                    ORDER BY a.date DESC, a.time DESC";

$appointments_stmt = $conn->prepare($appointments_query);
$appointments_stmt->bind_param("ii", $patient_id, $doctor_id);
$appointments_stmt->execute();
$appointments_result = $appointments_stmt->get_result();

$appointments = [];
while ($appointment = $appointments_result->fetch_assoc()) {
    $datetime = strtotime($appointment['appointment_datetime']);
    
    $appointments[] = [
        'appointment_id' => $appointment['appointment_id'],
        'date' => date('d M Y', strtotime($appointment['date'])),
        'time' => date('h:i A', strtotime($appointment['time'])),
        'datetime' => date('d M Y h:i A', $datetime),
        'purpose' => htmlspecialchars($appointment['purpose']),
        'treatment' => $appointment['treatment_name'] ? htmlspecialchars($appointment['treatment_name']) : 'General Consultation',
        'status' => ucfirst($appointment['status']),
        'note' => $appointment['note'] ? htmlspecialchars($appointment['note']) : null,
        'has_note' => !empty($appointment['note'])
    ];
}

// Prepare response
$response = [
    'success' => true,
    'patient_name' => htmlspecialchars($patient_result['fullname']),
    'email' => htmlspecialchars($patient_result['email']),
    'total_appointments' => count($appointments),
    'appointments_with_notes' => count(array_filter($appointments, function($a) { return $a['has_note']; })),
    'appointments' => $appointments
];

header('Content-Type: application/json');
echo json_encode($response);

$patient_stmt->close();
$appointments_stmt->close();
$verify_stmt->close();
$conn->close();
?>