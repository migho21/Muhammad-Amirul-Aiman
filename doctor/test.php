<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard - EClinic</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>
    <style>
        /* Previous styles remain the same */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            text-align: center;
        }

        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #4F46E5;
            margin: 10px 0;
        }

        .stat-label {
            color: #666;
            font-size: 14px;
        }

        .chart-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        .chart-container {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .upcoming-appointments {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .appointment-list {
            margin-top: 15px;
        }

        .appointment-item {
            display: grid;
            grid-template-columns: auto 1fr auto;
            gap: 15px;
            padding: 15px;
            border-bottom: 1px solid #eee;
            align-items: center;
        }

        .appointment-time {
            font-weight: bold;
            color: #4F46E5;
        }

        .appointment-patient {
            color: #333;
        }

        .appointment-status {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
        }

        .status-scheduled {
            background: #e6f2ff;
            color: #0066cc;
        }

        .status-completed {
            background: #e6ffe6;
            color: #008000;
        }

        @media (max-width: 768px) {
            .stats-grid, .chart-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar remains the same -->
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
    
    // Get upcoming appointments
    $upcoming_appointments = $conn->query("
        SELECT a.*, u.fullname as patient_name 
        FROM appointments a 
        JOIN users u ON a.patient_id = u.id 
        WHERE a.doctor_id = $doctor_id 
        AND a.date >= '$today' 
        AND a.status != 'cancelled'
        ORDER BY a.date, a.time 
        LIMIT 5
    ");
    ?>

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
                    <h2>Appointments by Status</h2>
                    <canvas id="appointmentStatusChart"></canvas>
                </div>
                <div class="chart-container">
                    <h2>Weekly Appointments</h2>
                    <canvas id="weeklyAppointmentsChart"></canvas>
                </div>
            </div>

            <!-- Upcoming Appointments -->
            <div class="upcoming-appointments">
                <h2>Upcoming Appointments</h2>
                <div class="appointment-list">
                    <?php
                    if ($upcoming_appointments->num_rows > 0) {
                        while ($appointment = $upcoming_appointments->fetch_assoc()) {
                            $status_class = $appointment['status'] == 'complete' ? 'status-completed' : 'status-scheduled';
                            echo "<div class='appointment-item'>
                                    <div class='appointment-time'>" . date('M d, H:i', strtotime($appointment['date'] . ' ' . $appointment['time'])) . "</div>
                                    <div class='appointment-patient'>" . htmlspecialchars($appointment['patient_name']) . "</div>
                                    <div class='appointment-status {$status_class}'>" . ucfirst($appointment['status']) . "</div>
                                </div>";
                        }
                    } else {
                        echo "<p>No upcoming appointments.</p>";
                    }
                    ?>
                </div>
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
        
        // Fetch weekly appointments data
        $weekly_query = "SELECT DATE(date) as date, COUNT(*) as count 
                        FROM appointments 
                        WHERE doctor_id = $doctor_id 
                        AND date >= DATE_SUB(CURRENT_DATE, INTERVAL 7 DAY)
                        GROUP BY DATE(date)
                        ORDER BY date";
        $weekly_result = $conn->query($weekly_query);
        $weekly_data = [];
        while ($row = $weekly_result->fetch_assoc()) {
            $weekly_data[] = $row;
        }
        ?>

        // Appointment Status Chart
        new Chart(document.getElementById('appointmentStatusChart'), {
            type: 'pie',
            data: {
                labels: <?php echo json_encode(array_column($status_data, 'status')); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_column($status_data, 'count')); ?>,
                    backgroundColor: ['#4F46E5', '#EF4444', '#F59E0B']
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
                labels: <?php echo json_encode(array_column($weekly_data, 'date')); ?>,
                datasets: [{
                    label: 'Number of Appointments',
                    data: <?php echo json_encode(array_column($weekly_data, 'count')); ?>,
                    backgroundColor: '#4F46E5'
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
    </script>
    <?php $conn->close(); ?>
</body>
</html>