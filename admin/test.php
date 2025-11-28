<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - EClinic</title>
    <!-- Add Chart.js CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>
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

        .admin-badge {
            background: #f3f4f6;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            color: #666;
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
            background: white;
            border-radius: 8px;
            margin-bottom: 20px;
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

        .chart-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #333;
        }

        @media (max-width: 768px) {
            .chart-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php
    // Database connection
    $conn = new mysqli("localhost", "root", "", "eclinic");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Fetch user role statistics
    $userRoleQuery = "SELECT role, COUNT(*) as count FROM users GROUP BY role";
    $userRoleResult = $conn->query($userRoleQuery);
    $userRoleData = [];
    while($row = $userRoleResult->fetch_assoc()) {
        $userRoleData[] = $row;
    }

    // Fetch appointment status statistics
    $appointmentStatusQuery = "SELECT status, COUNT(*) as count FROM appointments GROUP BY status";
    $appointmentStatusResult = $conn->query($appointmentStatusQuery);
    $appointmentStatusData = [];
    while($row = $appointmentStatusResult->fetch_assoc()) {
        $appointmentStatusData[] = $row;
    }

    // Fetch appointments by date
    $appointmentDateQuery = "SELECT date, COUNT(*) as count FROM appointments GROUP BY date ORDER BY date";
    $appointmentDateResult = $conn->query($appointmentDateQuery);
    $appointmentDateData = [];
    while($row = $appointmentDateResult->fetch_assoc()) {
        $appointmentDateData[] = $row;
    }

    $conn->close();
    ?>

    <aside class="sidebar">
        <!-- Same sidebar content as before -->
        <div class="logo-section">
            <a href="#" class="logo">
                <img src="../assets/images/logoclinic.png" alt="EClinic" style="width: 80px; height: auto;">
            </a>
            <div class="brand-name">EClinic</div>
            <span class="admin-badge">Admin</span>
        </div>

        <nav class="nav-links">
            <!-- Same navigation links as before -->
            <a href="index.php" class="nav-link active">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Dashboard
            </a>
            <!-- Add other navigation links -->
        </nav>
    </aside>

    <main class="main-content">
        <div class="top-bar">
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>

        <div class="content-area">
            <h1 style="margin-bottom: 20px;">Dashboard Analytics</h1>
            
            <div class="chart-grid">
                <div class="chart-container">
                    <h2 class="chart-title">User Role Distribution</h2>
                    <canvas id="userRoleChart"></canvas>
                </div>
                
                <div class="chart-container">
                    <h2 class="chart-title">Appointment Status Distribution</h2>
                    <canvas id="appointmentStatusChart"></canvas>
                </div>
            </div>

            <div class="chart-container">
                <h2 class="chart-title">Appointments Timeline</h2>
                <canvas id="appointmentTimelineChart"></canvas>
            </div>
        </div>
    </main>

    <script>
        // Convert PHP data to JavaScript
        const userRoleData = <?php echo json_encode($userRoleData); ?>;
        const appointmentStatusData = <?php echo json_encode($appointmentStatusData); ?>;
        const appointmentDateData = <?php echo json_encode($appointmentDateData); ?>;

        // User Role Chart
        new Chart(document.getElementById('userRoleChart'), {
            type: 'pie',
            data: {
                labels: userRoleData.map(item => item.role),
                datasets: [{
                    data: userRoleData.map(item => item.count),
                    backgroundColor: ['#4F46E5', '#10B981', '#F59E0B']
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

        // Appointment Status Chart
        new Chart(document.getElementById('appointmentStatusChart'), {
            type: 'pie',
            data: {
                labels: appointmentStatusData.map(item => item.status),
                datasets: [{
                    data: appointmentStatusData.map(item => item.count),
                    backgroundColor: ['#10B981', '#EF4444', '#F59E0B']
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

        // Appointments Timeline Chart
        new Chart(document.getElementById('appointmentTimelineChart'), {
            type: 'bar',
            data: {
                labels: appointmentDateData.map(item => item.date),
                datasets: [{
                    label: 'Number of Appointments',
                    data: appointmentDateData.map(item => item.count),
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
</body>
</html>