<?php
require '../db.php';
require_once '../vendor/tcpdf/tcpdf.php';

// Get filters
$search = isset($_GET['search']) ? $_GET['search'] : '';
$sort_by = isset($_GET['sort_by']) ? $_GET['sort_by'] : 'latest';
$searchTerm = "%$search%";

// Date filter
$date_filter = '';
switch ($sort_by) {
    case 'weekly':
        $date_filter = "AND created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
        break;
    case 'monthly':
        $date_filter = "AND MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())";
        break;
    case 'yearly':
        $date_filter = "AND YEAR(created_at) = YEAR(CURDATE())";
        break;
    default:
        $date_filter = "";
}

// Query patients
if (!empty($search)) {
    $query = "SELECT id, fullname, email, role, created_at FROM users WHERE role = 'patient' AND (fullname LIKE ? OR email LIKE ?) $date_filter ORDER BY created_at DESC";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
} else {
    $query = "SELECT id, fullname, email, role, created_at FROM users WHERE role = 'patient' $date_filter ORDER BY created_at DESC";
    $stmt = $conn->prepare($query);
}

$stmt->execute();
$result = $stmt->get_result();

// Prepare monthly summary
$monthly_summary = [];
while ($row = $result->fetch_assoc()) {
    $month = date('F Y', strtotime($row['created_at']));
    if (!isset($monthly_summary[$month])) {
        $monthly_summary[$month] = 0;
    }
    $monthly_summary[$month]++;
    $patients[] = $row;
}

// Create PDF
$pdf = new TCPDF();
$pdf->AddPage();
$pdf->SetFont('helvetica', '', 12);

// Title
$pdf->Write(0, 'Patient Report', '', 0, 'L', true);
$pdf->Ln(4);
$pdf->Write(0, 'Generated on: ' . date('M d, Y'), '', 0, 'L', true);
$pdf->Ln(6);

// Monthly Summary
$pdf->SetFont('', 'B');
$pdf->Write(0, 'Monthly Patient Summary:', '', 0, 'L', true);
$pdf->SetFont('', '');
foreach ($monthly_summary as $month => $count) {
    $pdf->Write(0, "- $month: $count patient(s)", '', 0, 'L', true);
}
$pdf->Ln(6);

// Patient Table
$pdf->SetFont('', 'B');
$pdf->Write(0, 'Patient List:', '', 0, 'L', true);
$pdf->SetFont('', '');
$html = '<table border="1" cellpadding="4">
<tr style="background-color:#f2f2f2;">
<th>ID</th><th>Full Name</th><th>Email</th><th>Role</th><th>Created At</th>
</tr>';
foreach ($patients as $p) {
    $html .= '<tr>
    <td>' . $p['id'] . '</td>
    <td>' . htmlspecialchars($p['fullname']) . '</td>
    <td>' . htmlspecialchars($p['email']) . '</td>
    <td>' . ucfirst($p['role']) . '</td>
    <td>' . date('M d, Y', strtotime($p['created_at'])) . '</td>
    </tr>';
}
$html .= '</table>';

$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output('patient_report.pdf', 'D');

$stmt->close();
$conn->close();
exit();
