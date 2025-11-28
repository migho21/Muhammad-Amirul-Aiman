<?php
require('../db.php');
require '../vendor/setasign/fpdf/fpdf.php'; // Make sure to download and include FPDF library

class PDF extends FPDF {
    // Page header
    function Header() {
        $this->SetFont('Arial', 'B', 16);
        $this->Cell(0, 10, 'Patient Medical Report', 0, 1, 'C');
        $this->Ln(5);
        $this->SetFont('Arial', 'I', 10);
        $this->Cell(0, 5, 'EClinic - Patient Care Records', 0, 1, 'C');
        $this->Ln(10);
    }

    // Page footer
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Page ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}

// Get patient ID from URL
$patient_id = isset($_GET['id']) ? (int)$_GET['id'] : die('Patient ID not provided');

// Get patient details
$patient_sql = "SELECT * FROM users WHERE id = ? AND role = 'patient'";
$stmt = $conn->prepare($patient_sql);
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$patient_result = $stmt->get_result();
$patient = $patient_result->fetch_assoc();

if (!$patient) {
    die('Patient not found');
}

// Get appointments with notes from appointments table
$appointments_sql = "SELECT 
                        a.id,
                        a.date,
                        a.time,
                        a.purpose,
                        a.status,
                        a.note,
                        u.fullname as doctor_name,
                        t.treatment_name,
                        CONCAT(a.date, ' ', a.time) as appointment_datetime
                    FROM appointments a
                    JOIN users u ON a.doctor_id = u.id
                    LEFT JOIN treatments t ON a.treatment_id = t.id
                    WHERE a.patient_id = ?
                    ORDER BY a.date DESC, a.time DESC";

$stmt = $conn->prepare($appointments_sql);
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$appointments_result = $stmt->get_result();

// Count appointments with notes
$appointments_with_notes = 0;
$all_appointments = [];
while ($apt = $appointments_result->fetch_assoc()) {
    $all_appointments[] = $apt;
    if (!empty($apt['note'])) {
        $appointments_with_notes++;
    }
}

// Create PDF
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();

// Patient Information Section
$pdf->SetFont('Arial', 'B', 14);
$pdf->SetFillColor(79, 70, 229);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(0, 10, 'Patient Information', 0, 1, 'L', true);
$pdf->SetTextColor(0, 0, 0);
$pdf->Ln(5);

$pdf->SetFont('Arial', '', 11);
$pdf->Cell(40, 8, 'Name:', 0, 0);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, $patient['fullname'], 0, 1);

$pdf->SetFont('Arial', '', 11);
$pdf->Cell(40, 8, 'Email:', 0, 0);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, $patient['email'], 0, 1);

$pdf->SetFont('Arial', '', 11);
$pdf->Cell(40, 8, 'Registered:', 0, 0);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, date('F d, Y', strtotime($patient['created_at'])), 0, 1);

$pdf->SetFont('Arial', '', 11);
$pdf->Cell(40, 8, 'Report Date:', 0, 0);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, date('F d, Y'), 0, 1);

$pdf->Ln(5);

// Summary Statistics
$pdf->SetFont('Arial', 'B', 14);
$pdf->SetFillColor(79, 70, 229);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(0, 10, 'Summary', 0, 1, 'L', true);
$pdf->SetTextColor(0, 0, 0);
$pdf->Ln(5);

$pdf->SetFont('Arial', '', 11);
$pdf->Cell(60, 8, 'Total Appointments:', 0, 0);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, count($all_appointments), 0, 1);

$pdf->SetFont('Arial', '', 11);
$pdf->Cell(60, 8, 'Appointments with Notes:', 0, 0);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, $appointments_with_notes, 0, 1);

$pdf->Ln(5);

// Medical Records / Appointments Section
$pdf->SetFont('Arial', 'B', 14);
$pdf->SetFillColor(79, 70, 229);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(0, 10, 'Medical Records & Appointments', 0, 1, 'L', true);
$pdf->SetTextColor(0, 0, 0);
$pdf->Ln(5);

if (count($all_appointments) > 0) {
    foreach ($all_appointments as $index => $apt) {
        // Check if we need a new page
        if ($pdf->GetY() > 250) {
            $pdf->AddPage();
        }

        // Appointment number
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 8, 'Appointment #' . ($index + 1), 0, 1);
        
        // Appointment details box
        $pdf->SetFont('Arial', '', 10);
        $pdf->SetFillColor(248, 249, 250);
        
        $y_start = $pdf->GetY();
        $pdf->Cell(40, 6, 'Date & Time:', 0, 0, 'L', true);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(0, 6, date('F d, Y h:i A', strtotime($apt['appointment_datetime'])), 0, 1, 'L', true);
        
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(40, 6, 'Doctor:', 0, 0, 'L', true);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(0, 6, $apt['doctor_name'], 0, 1, 'L', true);
        
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(40, 6, 'Treatment:', 0, 0, 'L', true);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(0, 6, $apt['treatment_name'] ? $apt['treatment_name'] : 'General Consultation', 0, 1, 'L', true);
        
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(40, 6, 'Status:', 0, 0, 'L', true);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(0, 6, ucfirst($apt['status']), 0, 1, 'L', true);
        
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(40, 6, 'Purpose:', 0, 0, 'L', true);
        $pdf->SetFont('Arial', '', 10);
        $pdf->MultiCell(0, 6, $apt['purpose'], 0, 'L', true);
        
        // Medical notes if available
        if (!empty($apt['note'])) {
            $pdf->Ln(2);
            $pdf->SetFont('Arial', 'B', 10);
            $pdf->SetFillColor(220, 252, 231);
            $pdf->Cell(0, 6, 'Medical Notes:', 0, 1, 'L', true);
            $pdf->SetFont('Arial', '', 10);
            $pdf->MultiCell(0, 6, $apt['note'], 0, 'L', true);
        } else {
            $pdf->Ln(2);
            $pdf->SetFont('Arial', 'I', 9);
            $pdf->SetTextColor(150, 150, 150);
            $pdf->Cell(0, 6, 'No medical notes recorded for this appointment', 0, 1);
            $pdf->SetTextColor(0, 0, 0);
        }
        
        $pdf->Ln(5);
        
        // Separator line
        $pdf->SetDrawColor(200, 200, 200);
        $pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());
        $pdf->Ln(5);
    }
} else {
    $pdf->SetFont('Arial', 'I', 11);
    $pdf->Cell(0, 10, 'No appointments found for this patient.', 0, 1, 'C');
}

// Footer note
$pdf->Ln(10);
$pdf->SetFont('Arial', 'I', 9);
$pdf->SetTextColor(100, 100, 100);
$pdf->MultiCell(0, 5, 'This report was automatically generated by EClinic system. For any inquiries regarding this report, please contact the clinic administration.', 0, 'C');

// Output PDF
$filename = 'Patient_Report_' . str_replace(' ', '_', $patient['fullname']) . '_' . date('Y-m-d') . '.pdf';
$pdf->Output($filename, 'D');

$stmt->close();
$conn->close();
?>