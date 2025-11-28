<?php
session_start();
// Check if user is logged in and is a doctor
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor') {
    header("Location: login.php");
    exit();
}

require_once '../db.php';

$doctor_id = $_SESSION['user_id'];
$patient_id = isset($_GET['patient_id']) ? (int) $_GET['patient_id'] : 0;

// Verify patient exists and has appointments with this doctor
$verify_query = "SELECT COUNT(*) as count FROM appointments WHERE patient_id = ? AND doctor_id = ?";
$verify_stmt = $conn->prepare($verify_query);
$verify_stmt->bind_param("ii", $patient_id, $doctor_id);
$verify_stmt->execute();
$verify_result = $verify_stmt->get_result()->fetch_assoc();

if ($verify_result['count'] == 0) {
    header("Location: patient_records.php");
    exit();
}

// Get patient information
$patient_query = "SELECT fullname, email, created_at FROM users WHERE id = ? AND role = 'patient'";
$patient_stmt = $conn->prepare($patient_query);
$patient_stmt->bind_param("i", $patient_id);
$patient_stmt->execute();
$patient = $patient_stmt->get_result()->fetch_assoc();

if (!$patient) {
    header("Location: patient_records.php");
    exit();
}

// Get all appointments for this patient with this doctor
$appointments_query = "SELECT 
                        a.id,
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

// Count appointments with notes
$appointments_with_notes = 0;
$all_appointments = [];
while ($apt = $appointments_result->fetch_assoc()) {
    $all_appointments[] = $apt;
    if (!empty($apt['note'])) {
        $appointments_with_notes++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Notes - <?php echo htmlspecialchars($patient['fullname']); ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            display: flex;
            min-height: 100vh;
            background: #d4b7821b;
        }

        .sidebar {
            width: 250px;
            background: rgb(255, 255, 255);
            padding: 20px;
            box-shadow: 2px 0 5px #92674eff;
            display: flex;
            flex-direction: column;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            margin-bottom: 30px;
        }

        .logo-section img {
            width: 32px;
            height: 32px;
        }

        .brand-name {
            font-size: 20px;
            font-weight: bold;
            color: #333;
        }

        .doctor-badge {
            background: #e6f2ff;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            color: #0066cc;
        }

        .nav-links {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            text-decoration: none;
            color: #666;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            background: #f3f4f6;
            color: rgb(146, 103, 78);
        }

        .nav-link.active {
            background: rgb(146, 103, 78);
            color: white;
        }

        .nav-link svg {
            width: 20px;
            height: 20px;
        }

        .main-content {
            flex: 1;
            padding: 20px;
            display: flex;
            flex-direction: column;
        }

        .top-bar {
            display: flex;
            justify-content: flex-end;
            padding: 10px 20px;
            background: rgb(146, 103, 78);
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .logout-btn {
            background: rgba(255, 255, 255, 0.250);
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
        }

        .content-area {
            background: white;
            flex: 1;
            border-radius: 8px;
            padding: 20px;
        }

        .patient-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #eee;
        }

        .patient-info h2 {
            color: #333;
            margin-bottom: 15px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .info-item {
            font-size: 14px;
        }

        .info-label {
            font-weight: bold;
            color: #666;
            margin-bottom: 5px;
        }

        .stats-row {
            display: flex;
            gap: 20px;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
        }

        .stat-item {
            background: white;
            padding: 10px 15px;
            border-radius: 6px;
            text-align: center;
        }

        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #92674eff;
        }

        .stat-label {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }

        .notes-container {
            margin-top: 20px;
        }

        .filter-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            border-bottom: 2px solid #eee;
        }

        .filter-tab {
            padding: 10px 20px;
            cursor: pointer;
            border: none;
            background: none;
            color: #666;
            font-size: 14px;
            font-weight: 500;
            border-bottom: 2px solid transparent;
            margin-bottom: -2px;
        }

        .filter-tab.active {
            color: #92674eff;
            border-bottom-color: #92674eff;
        }

        .appointment-item {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 15px;
            border-left: 4px solid #ddd;
        }

        .appointment-item.has-note {
            border-left-color: #92674eff;
        }

        .appointment-item.no-note {
            opacity: 0.7;
        }

        .appointment-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 12px;
        }

        .appointment-info {
            flex: 1;
        }

        .appointment-date {
            font-size: 16px;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }

        .appointment-details {
            font-size: 14px;
            color: #666;
            line-height: 1.6;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-complete {
            background: #dcfce7;
            color: #166534;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-reschedule {
            background: #fef3c7;
            color: #92400e;
        }

        .note-content {
            background: white;
            padding: 15px;
            border-radius: 6px;
            margin-top: 12px;
            font-size: 14px;
            line-height: 1.6;
            color: #333;
            white-space: pre-wrap;
            border: 1px solid #e5e7eb;
        }

        .note-label {
            font-weight: 600;
            color: #92674eff;
            margin-bottom: 8px;
            font-size: 13px;
        }

        .no-note-label {
            color: #9ca3af;
            font-size: 13px;
            font-style: italic;
            margin-top: 10px;
        }

        .back-btn {
            display: inline-block;
            padding: 8px 16px;
            background: #8a9e93;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .back-btn:hover {
            background: #4b5563;
        }

        .page-title {
            margin-bottom: 20px;
            color: #333;
            font-size: 24px;
        }

        .no-appointments {
            text-align: center;
            padding: 40px;
            color: #666;
        }
    </style>
</head>

<body>
    <aside class="sidebar">
        <div class="logo-section">
            <a href="#" class="logo">
                <img class="h-8 w-auto" src="../assets/images/logoclinic.png" alt="EClinic"
                    style="width: 80px; height: auto;">
            </a>
            <div class="brand-name">EClinic</div>
            <span class="doctor-badge">Doctor</span>
        </div>

        <nav class="nav-links">
            <a href="index.php" class="nav-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Dashboard
            </a>

            <a href="patient_records.php" class="nav-link active">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Patient Records
            </a>

            <a href="appointments.php" class="nav-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                Appointments
            </a>

            <a href="add_notess.php" class="nav-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                Add Notes
            </a>
        </nav>
    </aside>

    <main class="main-content">
        <div class="top-bar">
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>

        <div class="content-area">
            <a href="patient_records.php" class="back-btn">← Back to Patient Records</a>

            <!-- Patient Information -->
            <div class="patient-info">
                <h2>Patient Information</h2>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Name</div>
                        <div><?php echo htmlspecialchars($patient['fullname']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Email</div>
                        <div><?php echo htmlspecialchars($patient['email']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Registered Date</div>
                        <div><?php echo date('d M Y', strtotime($patient['created_at'])); ?></div>
                    </div>
                </div>
                <div class="stats-row">
                    <div class="stat-item">
                        <div class="stat-number"><?php echo count($all_appointments); ?></div>
                        <div class="stat-label">Total Appointments</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number"><?php echo $appointments_with_notes; ?></div>
                        <div class="stat-label">With Notes</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number"><?php echo count($all_appointments) - $appointments_with_notes; ?></div>
                        <div class="stat-label">Without Notes</div>
                    </div>
                </div>
            </div>

            <!-- Appointments & Notes -->
            <div class="notes-container">
                <h3 class="page-title">Appointments & Medical Notes</h3>

                <div class="filter-tabs">
                    <button class="filter-tab active" onclick="filterAppointments('all')">All Appointments</button>
                    <button class="filter-tab" onclick="filterAppointments('with-notes')">With Notes</button>
                    <button class="filter-tab" onclick="filterAppointments('without-notes')">Without Notes</button>
                </div>

                <div id="appointmentsContainer">
                    <?php if (count($all_appointments) > 0): ?>
                        <?php foreach ($all_appointments as $apt): ?>
                            <div class="appointment-item <?php echo !empty($apt['note']) ? 'has-note' : 'no-note'; ?>"
                                data-filter="<?php echo !empty($apt['note']) ? 'with-notes' : 'without-notes'; ?>">
                                <div class="appointment-header">
                                    <div class="appointment-info">
                                        <div class="appointment-date">
                                            📅 <?php echo date('d M Y', strtotime($apt['date'])); ?>
                                            at <?php echo date('h:i A', strtotime($apt['time'])); ?>
                                        </div>
                                        <div class="appointment-details">
                                            <strong>Purpose:</strong> <?php echo htmlspecialchars($apt['purpose']); ?><br>
                                            <?php if ($apt['treatment_name']): ?>
                                                <strong>Treatment:</strong> <?php echo htmlspecialchars($apt['treatment_name']); ?><br>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <span class="status-badge status-<?php echo $apt['status']; ?>">
                                        <?php echo ucfirst($apt['status']); ?>
                                    </span>
                                </div>

                                <?php if (!empty($apt['note'])): ?>
                                    <div class="note-label">📝 Medical Note:</div>
                                    <div class="note-content">
                                        <?php echo nl2br(htmlspecialchars($apt['note'])); ?>
                                    </div>
                                <?php else: ?>
                                    <div class="no-note-label">No medical note added for this appointment</div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="no-appointments">
                            <p>No appointments found for this patient.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <script>
        function filterAppointments(filter) {
            // Update active tab
            document.querySelectorAll('.filter-tab').forEach(tab => {
                tab.classList.remove('active');
            });
            event.target.classList.add('active');

            // Filter appointments
            const appointments = document.querySelectorAll('.appointment-item');
            appointments.forEach(apt => {
                if (filter === 'all') {
                    apt.style.display = 'block';
                } else if (apt.dataset.filter === filter) {
                    apt.style.display = 'block';
                } else {
                    apt.style.display = 'none';
                }
            });
        }
    </script>
</body>

</html>

<?php
$patient_stmt->close();
$appointments_stmt->close();
$verify_stmt->close();
$conn->close();
?>