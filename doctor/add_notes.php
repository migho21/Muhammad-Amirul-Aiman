<?php
session_start();
// Check if user is logged in and is a doctor
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor') {
    header("Location: login.php");
    exit();
}

require_once '../db.php';

$doctor_id = $_SESSION['user_id'];



// Fetch only patients who have appointments with this doctor
$query = "SELECT DISTINCT 
            u.id,
            u.fullname,
            u.email,
            u.created_at,
            COUNT(a.id) as total_appointments,
            MAX(a.date) as last_appointment_date,
            SUM(CASE WHEN a.status = 'complete' THEN 1 ELSE 0 END) as completed_appointments,
            SUM(CASE WHEN a.status = 'reschedule' THEN 1 ELSE 0 END) as pending_appointments,
            SUM(CASE WHEN a.status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_appointments
          FROM users u
          INNER JOIN appointments a ON u.id = a.patient_id
          WHERE u.role = 'patient' AND a.doctor_id = ?
          GROUP BY u.id, u.fullname, u.email, u.created_at
          ORDER BY MAX(a.date) DESC";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$patients = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Patients - EClinic</title>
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
            background: #f5f7fb;
        }

        .sidebar {
            width: 250px;
            background: white;
            padding: 20px;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.05);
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
            color: #4F46E5;
        }

        .nav-link.active {
            background: #4F46E5;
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
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            background: white;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .page-title {
            font-size: 24px;
            color: #333;
            font-weight: bold;
        }

        .logout-btn {
            background: #4F46E5;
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

        .stats-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            border-radius: 8px;
            color: white;
        }

        .stat-card h3 {
            font-size: 14px;
            margin-bottom: 10px;
            opacity: 0.9;
        }

        .stat-card .number {
            font-size: 32px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
        }

        thead {
            background: rgb(152, 169, 245);
            color: white;
            text-align: left;
        }

        th,
        td {
            padding: 12px 16px;
            border-bottom: 1px solid #ddd;
            font-size: 14px;
        }

        th {
            font-weight: bold;
            text-transform: uppercase;
        }

        tr:hover {
            background: #f9fafb;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .view-btn {
            background: #4F46E5;
            color: white;
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 12px;
            display: inline-block;
        }

        .view-btn:hover {
            background: #4338ca;
        }

        .badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 500;
            display: inline-block;
            margin: 0 2px;
        }

        .badge-complete {
            background: #d4edda;
            color: #155724;
        }

        .badge-pending {
            background: #fff3cd;
            color: #856404;
        }

        .badge-cancelled {
            background: #f8d7da;
            color: #721c24;
        }

        .no-patients {
            text-align: center;
            padding: 40px;
            color: #666;
        }

        .no-patients svg {
            width: 64px;
            height: 64px;
            margin-bottom: 20px;
            opacity: 0.3;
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

    <?php 

    var_dump($_SESSION);

    ?>

    <main class="main-content">
        <div class="top-bar">
            <h1 class="page-title">My Patients</h1>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>

        <div class="content-area">
            <?php if ($patients->num_rows > 0): ?>
                <!-- Statistics Summary -->
                <div class="stats-summary">
                    <div class="stat-card">
                        <h3>Total Patients</h3>
                        <div class="number"><?php echo $patients->num_rows; ?></div>
                    </div>
                </div>

                <!-- Patients Table -->
                <table>
                    <thead>
                        <tr>
                            <th>Patient Name</th>
                            <th>Email</th>
                            <th>Total Visits</th>
                            <th>Completed</th>
                            <th>Pending</th>
                            <th>Cancelled</th>
                            <th>Last Visit</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // Reset pointer to iterate again
                        $patients->data_seek(0);
                        while ($patient = $patients->fetch_assoc()): 
                        ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($patient['fullname']); ?></strong></td>
                                <td><?php echo htmlspecialchars($patient['email']); ?></td>
                                <td><?php echo $patient['total_appointments']; ?></td>
                                <td>
                                    <?php if ($patient['completed_appointments'] > 0): ?>
                                        <span class="badge badge-complete"><?php echo $patient['completed_appointments']; ?></span>
                                    <?php else: ?>
                                        <span style="color: #999;">0</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($patient['pending_appointments'] > 0): ?>
                                        <span class="badge badge-pending"><?php echo $patient['pending_appointments']; ?></span>
                                    <?php else: ?>
                                        <span style="color: #999;">0</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($patient['cancelled_appointments'] > 0): ?>
                                        <span class="badge badge-cancelled"><?php echo $patient['cancelled_appointments']; ?></span>
                                    <?php else: ?>
                                        <span style="color: #999;">0</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $patient['last_appointment_date'] ? date('M d, Y', strtotime($patient['last_appointment_date'])) : 'N/A'; ?></td>
                                <td>
                                    <a href="patient_details.php?patient_id=<?php echo $patient['id']; ?>" class="view-btn">View Details</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <!-- No Patients Message -->
                <div class="no-patients">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <h3>No Patients Yet</h3>
                    <p>You don't have any patients with appointments yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <?php $conn->close(); ?>
</body>

</html>