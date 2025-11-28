<?php
session_start();
require_once '../db.php';

// Check if user is logged in and is a doctor
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor') {
  header("Location: login.php");
  exit();
}

$doctor_id = $_SESSION['user_id'];
$patient_id = isset($_GET['patient_id']) ? (int) $_GET['patient_id'] : 0;

if (!$patient_id) {
  echo "<p>Invalid patient ID.</p>";
  exit();
}

// Fetch patient info
$patient_query = "SELECT fullname, email, created_at FROM users WHERE id = ? AND role = 'patient'";
$patient_stmt = $conn->prepare($patient_query);
$patient_stmt->bind_param("i", $patient_id);
$patient_stmt->execute();
$patient_result = $patient_stmt->get_result();

if ($patient_result->num_rows === 0) {
  echo "<p>Patient not found.</p>";
  exit();
}

$patient = $patient_result->fetch_assoc();

// Fetch appointments between this doctor and patient
$appointments_query = "SELECT a.date, a.time, a.status, a.purpose, a.note, t.treatment_name
FROM appointments a
LEFT JOIN treatments t ON a.treatment_id = t.id
WHERE a.doctor_id = ? AND a.patient_id = ?
ORDER BY a.date DESC, a.time DESC";

$appointments_stmt = $conn->prepare($appointments_query);
$appointments_stmt->bind_param("ii", $doctor_id, $patient_id);
$appointments_stmt->execute();
$appointments_result = $appointments_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Patient Details - EClinic</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #d4b7821b;
      padding: 20px;
    }

    .container {
      max-width: 900px;
      margin: auto;
      background: white;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 4px 8px #92674eff;
    }

    .header-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }

    .header-row h1 {
      margin: 0;
      font-size: 24px;
      color: #333;
    }

    .info {
      margin-bottom: 30px;
    }

    .info p {
      margin: 6px 0;
      color: #555;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th,
    td {
      padding: 12px;
      border-bottom: 1px solid #6b728038;
      font-size: 14px;
    }

    th {
      background: #92674eff;
      color: white;
      text-align: left;
    }

    .badge {
      padding: 4px 8px;
      border-radius: 12px;
      font-size: 12px;
      font-weight: 500;
    }

    .complete {
      background: #d4edda;
      color: #155724;
    }

    .pending {
      background: #fff3cd;
      color: #856404;
    }

    .cancelled {
      background: #f8d7da;
      color: #721c24;
    }

    .note-block {
      background: #f9fafb;
      border: 1px solid #e5e7eb;
      padding: 10px;
      border-radius: 10px;
      margin: 8px 0;
      font-size: 14px;
      color: #374151;
      line-height: 1.8;
    }

    .back-btn,
    .print-btn {
      background: #8a9e93;
      color: white;
      padding: 8px 16px;
      border-radius: 6px;
      text-decoration: none;
      cursor: pointer;
      border: none;
    }

    .back-btn:hover,
    .print-btn:hover {
      background: #829189;
    }

    .hide {
      display: none !important;
    }
  </style>
</head>

<body>
  <div class="container" id="reportContent">
    <div class="header-row">
      <h1>Patient Details</h1>
      <button id="printPdfBtn" class="print-btn">🖨️ Download PDF</button>
    </div>

    <div class="info">
      <p><strong>Name:</strong> <?= htmlspecialchars($patient['fullname']) ?></p>
      <p><strong>Email:</strong> <?= htmlspecialchars($patient['email']) ?></p>
      <p><strong>Registered:</strong> <?= date('M d, Y', strtotime($patient['created_at'])) ?></p>
    </div>

    <h2>Appointment History</h2>
    <br>
    <?php if ($appointments_result->num_rows > 0): ?>
      <table>
        <thead>
          <tr>
            <th>Date</th>
            <th>Time</th>
            <th>Status</th>
            <th>Treatment</th>
            <th>Purpose</th>
            <th>Note</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $appointments_result->fetch_assoc()): ?>
            <tr>
              <td><?= date('M d, Y', strtotime($row['date'])) ?></td>
              <td><?= date('H:i', strtotime($row['time'])) ?></td>
              <td>
                <span class="badge <?= $row['status'] === 'complete' ? 'complete' : ($row['status'] === 'reschedule' ? 'pending' : 'cancelled') ?>">
                  <?= ucfirst($row['status']) ?>
                </span>
              </td>
              <td><?= htmlspecialchars($row['treatment_name'] ?? 'N/A') ?></td>
              <td><?= htmlspecialchars($row['purpose']) ?></td>
              <td>
                <?php if ($row['note']): ?>
                  <div class="note-block"><?= nl2br(htmlspecialchars($row['note'])) ?></div>
                <?php else: ?>
                  <span style="color: #999;">No notes</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p>No appointments found for this patient.</p>
    <?php endif; ?>

    <a href="patient_records.php" class="back-btn">← Back to Patient Records</a>
  </div>

  <!-- jsPDF & html2canvas -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

  <script>
    document.getElementById("printPdfBtn").addEventListener("click", function() {
      const container = document.getElementById("reportContent");
      const printBtn = document.getElementById("printPdfBtn");
      const backBtn = document.querySelector(".back-btn");

      printBtn.classList.add("hide");
      backBtn.classList.add("hide");

      setTimeout(() => {
        html2canvas(container, {
          scale: 2
        }).then(canvas => {
          const imgData = canvas.toDataURL("image/png");
          const pdf = new jspdf.jsPDF("p", "mm", "a4");

          const pageWidth = pdf.internal.pageSize.getWidth();
          const pageHeight = pdf.internal.pageSize.getHeight();
          const imgWidth = pageWidth;
          const imgHeight = canvas.height * imgWidth / canvas.width;

          let position = 0;
          if (imgHeight > pageHeight) {
            let heightLeft = imgHeight;
            while (heightLeft > 0) {
              pdf.addImage(imgData, "PNG", 0, position, imgWidth, imgHeight);
              heightLeft -= pageHeight;
              position -= pageHeight;
              if (heightLeft > 0) pdf.addPage();
            }
          } else {
            pdf.addImage(imgData, "PNG", 0, 0, imgWidth, imgHeight);
          }

          pdf.save("patient-report.pdf");

          printBtn.classList.remove("hide");
          backBtn.classList.remove("hide");
        });
      }, 300);
    });
  </script>
</body>

</html>

<?php $conn->close(); ?>