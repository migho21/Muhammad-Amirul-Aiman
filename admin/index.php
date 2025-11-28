<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "eclinic");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

session_start();

// Check if the user is logged in and has the 'admin' role
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// If the check passes, assign the user ID
$user_id = $_SESSION['user_id'];

// Fetch user role statistics
$userRoleQuery = "SELECT role, COUNT(*) as count FROM users GROUP BY role";
$userRoleResult = $conn->query($userRoleQuery);
$userRoleData = [];
while ($row = $userRoleResult->fetch_assoc()) {
    $userRoleData[] = $row;
}

// Fetch appointment status statistics
$appointmentStatusQuery = "SELECT status, COUNT(*) as count FROM appointments GROUP BY status";
$appointmentStatusResult = $conn->query($appointmentStatusQuery);
$appointmentStatusData = [];
while ($row = $appointmentStatusResult->fetch_assoc()) {
    $appointmentStatusData[] = $row;
}

// Fetch appointments by date
$appointmentDateQuery = "SELECT date, COUNT(*) as count FROM appointments GROUP BY date ORDER BY date";
$appointmentDateResult = $conn->query($appointmentDateQuery);
$appointmentDateData = [];
while ($row = $appointmentDateResult->fetch_assoc()) {
    $appointmentDateData[] = $row;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - eclinic</title>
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
            background: #ffffffff;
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
            background: #92674eff;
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

        .chart-grid {
            display: grid;
            color: #92674eff;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        .chart-container {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 2px 0 5px #92674eff;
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
    <aside class="sidebar">
        <div class="logo-section">
            <a href="#" class="logo">
                <img class="h-8 w-auto" src="../assets/images/swc2.png" alt="eclinic"
                    style="width: 130px; height: auto;">
            </a>
            <div class="brand-name"></div>
            <span class="admin-badge">Admin</span>
        </div>

        <nav class="nav-links">
            <a href="index.php" class="nav-link active">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Dashboard
            </a>

            <a href="appointments.php" class="nav-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                Appointments
            </a>

            <a href="book_appointment.php" class="nav-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 4v16m8-8H4" />
                </svg>
                Book Appointment
            </a>

            <a href="addpatient.php" class="nav-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 4v16m8-8H4" />
                </svg>
                Add Patient
            </a>

            <a href="patientlist.php" class="nav-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path
                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                Patient List
            </a>



            <a href="adddoctor.php" class="nav-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 4v16m8-8H4" />
                </svg>
                Add Doctor
            </a>

            <a href="doctorslist.php" class="nav-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                Doctors List
            </a>

            <a href="addtreatment.php" class="nav-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                Add Treatment
            </a>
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

        // Appointments Timeline Chart
        new Chart(document.getElementById('appointmentTimelineChart'), {
            type: 'bar',
            data: {
                labels: appointmentDateData.map(item => item.date),
                datasets: [{
                    label: 'Number of Appointments',
                    data: appointmentDateData.map(item => item.count),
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
    </script>
</body>

</html>