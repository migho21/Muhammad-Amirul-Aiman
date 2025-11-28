<?php
require_once '../db.php';
require_once '../vendor/tcpdf/tcpdf.php';

// Ambil filter dari URL
$search = $_GET['search'] ?? '';
$treatment = $_GET['treatment'] ?? '';
$doctor = $_GET['doctor'] ?? '';
$month = $_GET['month'] ?? '';
$year = $_GET['year'] ?? '';

// SQL WHERE conditions
$where = [];
if (!empty($search)) $where[] = "(p.fullname LIKE '%$search%' OR d.fullname LIKE '%$search%' OR t.treatment_name LIKE '%$search%')";
if (!empty($treatment)) $where[] = "a.treatment_id = " . (int)$treatment;
if (!empty($doctor)) $where[] = "a.doctor_id = " . (int)$doctor;
if (!empty($month)) $where[] = "MONTH(a.date) = " . (int)$month;
if (!empty($year)) $where[] = "YEAR(a.date) = " . (int)$year;
$whereClause = count($where) ? 'WHERE ' . implode(' AND ', $where) : '';

// Query
$query = "
SELECT p.fullname AS patient, d.fullname AS doctor, t.treatment_name,
a.date, a.time, a.purpose, a.status
FROM appointments a
JOIN users p ON a.patient_id = p.id
JOIN users d ON a.doctor_id = d.id
LEFT JOIN treatments t ON a.treatment_id = t.id
$whereClause
ORDER BY a.date DESC, a.time ASC
";

$result = $conn->query($query);

// Ambil nama doktor jika difilter
$doctorName = '';
if (!empty($doctor)) {
    $stmt = $conn->prepare("SELECT fullname FROM users WHERE id = ? AND role = 'doctor'");
    $stmt->bind_param("i", $doctor);
    $stmt->execute();
    $stmt->bind_result($doctorName);
    $stmt->fetch();
    $stmt->close();
}

// Ambil nama rawatan jika difilter
$treatmentName = '';
if (!empty($treatment)) {
    $stmt = $conn->prepare("SELECT treatment_name FROM treatments WHERE id = ?");
    $stmt->bind_param("i", $treatment);
    $stmt->execute();
    $stmt->bind_result($treatmentName);
    $stmt->fetch();
    $stmt->close();
}

// Setup PDF
$pdf = new TCPDF('P', 'mm', 'A4');
$pdf->SetCreator('EClinic');
$pdf->SetAuthor('Smileworks & Co.');
$pdf->SetTitle('Appointment History Report');
$pdf->SetMargins(12, 12, 12);
$pdf->SetAutoPageBreak(true, 12);
$pdf->AddPage();
$pdf->SetFont('helvetica', '', 10);

// Title
$pdf->Cell(0, 10, 'Appointment History - Smileworks & Co.', 0, 1, 'C');
$pdf->Ln(2);

// Filter Summary
$monthName = !empty($month) ? date('F', mktime(0, 0, 0, $month, 10)) : '';
$filterText = "<b>Filters Applied:</b><br><br>";

if (!empty($search)) {
    $filterText .= "<b>Search:</b> $search<br>";
}
if (!empty($treatmentName)) {
    $filterText .= "<b>Treatment:</b> $treatmentName<br>";
}
if (!empty($doctorName)) {
    $filterText .= "<b>Doctor:</b> $doctorName<br>";
}
if (!empty($monthName)) {
    $filterText .= "<b>Month:</b> $monthName<br>";
}
if (!empty($year)) {
    $filterText .= "<b>Year:</b> $year<br>";
}

$pdf->writeHTML($filterText);
$pdf->Ln(4);

// Table Header
$pdf->SetFont('', 'B');
$pdf->Write(0, 'Appointment List:', '', 0, 'L', true);
$pdf->Ln(2);
$pdf->SetFont('', '');

// Table Content
$html = '<table border="1" cellpadding="4">
<tr style="background-color:#f2f2f2;">
<th>No</th><th>Patient</th><th>Doctor</th><th>Treatment</th><th>Date</th><th>Time</th><th>Purpose</th><th>Status</th>
</tr>';

$no = 1;
while ($row = $result->fetch_assoc()) {
    $html .= '<tr>
        <td>' . $no++ . '</td>
        <td>' . htmlspecialchars($row['patient']) . '</td>
        <td>' . htmlspecialchars($row['doctor']) . '</td>
        <td>' . htmlspecialchars($row['treatment_name'] ?? 'N/A') . '</td>
        <td>' . date('M d, Y', strtotime($row['date'])) . '</td>
        <td>' . date('h:i A', strtotime($row['time'])) . '</td>
        <td style="text-align:center;">' . (!empty($row['purpose']) ? htmlspecialchars($row['purpose']) : '-') . '</td>
        <td>' . ucfirst($row['status']) . '</td>
    </tr>';
}
$html .= '</table>';

$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output('appointment_history.pdf', 'D');

$conn->close();
exit();
