<?php
session_start();
require '../db.php';

// Get doctor ID from session
$doctor_id = $_SESSION['user_id'];

// Get today's date
$today = date('Y-m-d');

// Get total appointments count
$total_appointments = $conn->query("SELECT COUNT(*) as count FROM appointments WHERE doctor_id = $doctor_id")->fetch_assoc()['count'];

// Get today's appointments
$today_appointments = $conn->query("SELECT COUNT(*) as count FROM appointments WHERE doctor_id = $doctor_id AND date = '$today'")->fetch_assoc()['count'];

// Get total patients count
$total_patients = $conn->query("SELECT COUNT(DISTINCT patient_id) as count FROM appointments WHERE doctor_id = $doctor_id")->fetch_assoc()['count'];

// Pagination and sorting for upcoming appointments
$items_per_page = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $items_per_page;

// Get sorting parameters
$sort_by = isset($_GET['sort_by']) ? $_GET['sort_by'] : 'date';
$status_filter = isset($_GET['status_filter']) ? $_GET['status_filter'] : 'all';

// Build ORDER BY clause
$order_clause = "ORDER BY a.date ASC, a.time ASC";
if ($sort_by == 'status') {
    $order_clause = "ORDER BY a.status, a.date ASC, a.time ASC";
}

// Build WHERE clause for status filter
$status_where = "";
if ($status_filter != 'all') {
    $status_where = "AND a.status = '$status_filter'";
}

// Get total count for pagination
$count_query = "SELECT COUNT(*) as total 
                    FROM appointments a 
                    WHERE a.doctor_id = $doctor_id 
                    AND a.date >= '$today' 
                    AND a.status != 'cancelled'
                    $status_where";
$total_items = $conn->query($count_query)->fetch_assoc()['total'];
$total_pages = ceil($total_items / $items_per_page);

// Get upcoming appointments with pagination
$upcoming_appointments = $conn->query("
        SELECT a.*, u.fullname as patient_name, t.treatment_name
        FROM appointments a 
        JOIN users u ON a.patient_id = u.id 
        LEFT JOIN treatments t ON a.treatment_id = t.id
        WHERE a.doctor_id = $doctor_id 
        AND a.date >= '$today' 
        AND a.status != 'cancelled'
        $status_where
        $order_clause
        LIMIT $items_per_page OFFSET $offset
    ");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard - EClinic</title>
    <link rel="stylesheet" href="styles.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        /*
        body {
            display: flex;
            min-height: 100vh;
            background: #d4b7821b;
        }

        .sidebar {
            width: 250px;
            background: white;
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

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.150);
            color: white;
            transition: all 0.3s ease;
        }

        .content-area {
            background: white;
            flex: 1;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 2px 0 5px #92674eff;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: #92674e2a;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 2px 0 5px #92674eff;
            text-align: center;
        }

        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #92674eff;
            margin: 10px 0;
        }

        .stat-label {
            color: #666;
            font-size: 14px;
        }

        .chart-grid {
            display: grid;
            color: #92674eff;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        .chart-container {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 2px 0 5px #92674eff;
        }

        .upcoming-appointments {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 2px 0 5px #92674eff;
        }

        .filter-controls {
            display: flex;
            gap: 15px;
            margin: 15px 0;
            align-items: center;
        }

        .filter-controls select {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        .appointment-list {
            margin-top: 15px;
        }

        .appointment-item {
            display: grid;
            grid-template-columns: auto 1fr auto auto;
            gap: 15px;
            padding: 15px;
            border-bottom: 1px solid #eee;
            align-items: center;
        }

        .appointment-time {
            font-weight: bold;
            color: #92674eff;
        }

        .appointment-details {
            color: #333;
        }

        .appointment-patient {
            font-weight: 500;
        }

        .appointment-treatment {
            font-size: 12px;
            color: #666;
        }

        .appointment-status {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
        }

        .status-reschedule {
            background: #fff3cd;
            color: #856404;
        }

        .status-complete {
            background: #d4edda;
            color: #155724;
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 20px;
        }

        .pagination a, .pagination span {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            text-decoration: none;
            color: #4F46E5;
        }

        .pagination span {
            background: #4F46E5;
            color: white;
        }

        .pagination a:hover {
            background: #f3f4f6;
        }

        @media (max-width: 1024px) {
            .chart-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }*/
    </style>
</head>

<body>
    <aside class="sidebar">
        <div class="logo-section">
            <a href="#" class="logo">
                <img class="h-8 w-auto" src="../assets/images/swc2.png" alt="EClinic"
                    style="width: 130px; height: auto;">
            </a>
            <div class="brand-name"></div>
            <span class="doctor-badge">Doctor</span>
        </div>

        <nav class="nav-links">
            <a href="index.php" class="nav-link active">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Dashboard
            </a>

            <a href="patient_records.php" class="nav-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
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
                    <path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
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
            <h1 style="margin-bottom: 20px;">Doctor Dashboard</h1>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_appointments; ?></div>
                    <div class="stat-label">Total Appointments</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $today_appointments; ?></div>
                    <div class="stat-label">Today's Appointments</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_patients; ?></div>
                    <div class="stat-label">Total Patients</div>
                </div>
            </div>

            <!-- Charts -->
            <div class="chart-grid">
                <div class="chart-container">
                    <h3>Appointments by Status</h3>
                    <canvas id="appointmentStatusChart"></canvas>
                </div>
                <div class="chart-container">
                    <h3>Weekly Appointments</h3>
                    <canvas id="weeklyAppointmentsChart"></canvas>
                </div>
                <div class="chart-container">
                    <h3>Daily Appointments (Last 7 Days)</h3>
                    <canvas id="dailyAppointmentsChart"></canvas>
                </div>
            </div>

            <!-- Upcoming Appointments -->
            <div class="upcoming-appointments">
                <h2>Upcoming Appointments</h2>

                <!-- Filter Controls -->
                <form method="GET" class="filter-controls">
                    <label>Sort By:</label>
                    <select name="sort_by" onchange="this.form.submit()">
                        <option value="date" <?php echo $sort_by == 'date' ? 'selected' : ''; ?>>Date</option>
                        <option value="status" <?php echo $sort_by == 'status' ? 'selected' : ''; ?>>Status</option>
                    </select>

                    <label>Status Filter:</label>
                    <select name="status_filter" onchange="this.form.submit()">
                        <option value="all" <?php echo $status_filter == 'all' ? 'selected' : ''; ?>>All</option>
                        <option value="reschedule" <?php echo $status_filter == 'reschedule' ? 'selected' : ''; ?>>Pending</option>
                        <option value="complete" <?php echo $status_filter == 'complete' ? 'selected' : ''; ?>>Complete</option>
                    </select>

                    <input type="hidden" name="page" value="1">
                </form>

                <div class="appointment-list">
                    <?php
                    if ($upcoming_appointments->num_rows > 0) {
                        while ($appointment = $upcoming_appointments->fetch_assoc()) {
                            $status_class = $appointment['status'] == 'complete' ? 'status-complete' : 'status-reschedule';
                            $status_label = $appointment['status'] == 'reschedule' ? 'Pending' : ucfirst($appointment['status']);
                            echo "<div class='appointment-item'>
                                    <div class='appointment-time'>" . date('M d, H:i', strtotime($appointment['date'] . ' ' . $appointment['time'])) . "</div>
                                    <div class='appointment-details'>
                                        <div class='appointment-patient'>" . htmlspecialchars($appointment['patient_name']) . "</div>
                                        <div class='appointment-treatment'>" . htmlspecialchars($appointment['treatment_name'] ?? 'N/A') . "</div>
                                    </div>
                                    <div class='appointment-status {$status_class}'>" . $status_label . "</div>
                                </div>";
                        }
                    } else {
                        echo "<p>No upcoming appointments.</p>";
                    }
                    ?>
                </div>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="?page=<?php echo $page - 1; ?>&sort_by=<?php echo $sort_by; ?>&status_filter=<?php echo $status_filter; ?>">Previous</a>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <?php if ($i == $page): ?>
                                <span><?php echo $i; ?></span>
                            <?php else: ?>
                                <a href="?page=<?php echo $i; ?>&sort_by=<?php echo $sort_by; ?>&status_filter=<?php echo $status_filter; ?>"><?php echo $i; ?></a>
                            <?php endif; ?>
                        <?php endfor; ?>

                        <?php if ($page < $total_pages): ?>
                            <a href="?page=<?php echo $page + 1; ?>&sort_by=<?php echo $sort_by; ?>&status_filter=<?php echo $status_filter; ?>">Next</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <script>
        // Fetch appointment status data
        <?php
        $status_query = "SELECT status, COUNT(*) as count 
                        FROM appointments 
                        WHERE doctor_id = $doctor_id 
                        GROUP BY status";
        $status_result = $conn->query($status_query);
        $status_data = [];
        while ($row = $status_result->fetch_assoc()) {
            $status_data[] = $row;
        }

        // Fetch weekly appointments data (last 7 weeks)
        $weekly_query = "SELECT CONCAT('Week ', WEEK(date)) as week, COUNT(*) as count 
                        FROM appointments 
                        WHERE doctor_id = $doctor_id 
                        AND date >= DATE_SUB(CURRENT_DATE, INTERVAL 7 WEEK)
                        GROUP BY WEEK(date)
                        ORDER BY WEEK(date)";
        $weekly_result = $conn->query($weekly_query);
        $weekly_data = [];
        while ($row = $weekly_result->fetch_assoc()) {
            $weekly_data[] = $row;
        }

        // Fetch daily appointments data (last 7 days)
        $daily_query = "SELECT DATE_FORMAT(date, '%a %m/%d') as day, COUNT(*) as count 
                       FROM appointments 
                       WHERE doctor_id = $doctor_id 
                       AND date >= DATE_SUB(CURRENT_DATE, INTERVAL 7 DAY)
                       AND date <= CURRENT_DATE
                       GROUP BY DATE(date)
                       ORDER BY date";
        $daily_result = $conn->query($daily_query);
        $daily_data = [];
        while ($row = $daily_result->fetch_assoc()) {
            $daily_data[] = $row;
        }
        ?>

        // Appointment Status Chart
        new Chart(document.getElementById('appointmentStatusChart'), {
            type: 'pie',
            data: {
                labels: <?php echo json_encode(array_map(function ($s) {
                            return $s == 'reschedule' ? 'Pending' : ucfirst($s);
                        }, array_column($status_data, 'status'))); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_column($status_data, 'count')); ?>,
                    backgroundColor: ['#d0b691cc', '#92674ebe', '#8a9e93']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Weekly Appointments Chart
        new Chart(document.getElementById('weeklyAppointmentsChart'), {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_column($weekly_data, 'week')); ?>,
                datasets: [{
                    label: 'Appointments',
                    data: <?php echo json_encode(array_column($weekly_data, 'count')); ?>,
                    backgroundColor: '#92674ebe'
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        // Daily Appointments Chart
        new Chart(document.getElementById('dailyAppointmentsChart'), {
            type: 'line',
            data: {
                labels: <?php echo json_encode(array_column($daily_data, 'day')); ?>,
                datasets: [{
                    label: 'Daily Appointments',
                    data: <?php echo json_encode(array_column($daily_data, 'count')); ?>,
                    borderColor: '#92674eff',
                    backgroundColor: '#92674e2a',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    </script>

    <?php $conn->close(); ?>

</body>

</html>