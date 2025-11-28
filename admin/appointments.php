<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments - EClinic</title>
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

        .form-title {
            font-size: 24px;
            color: #333;
            margin-bottom: 20px;
        }

        .form-input,
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-input:focus,
        select:focus {
            outline: none;
            border-color: #92674ee8;
            box-shadow: 0 0 0 2px #92674ee8
        }

        .submit-btn {
            background: #92674ee8;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
            transition: background 0.3s ease;
            font-weight: bold;
        }

        .submit-btn:hover {
            background: #92674eff;
        }

        .submit-btn:active {
            background: #92674ee8;
        }

        /* Filter Controls */
        .filter-controls {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
            align-items: center;
        }

        .filter-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-group label {
            font-size: 14px;
            color: #92674ee8;
            font-weight: 500;
        }

        .filter-group select {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            min-width: 150px;
        }

        .search-box {
            flex: 1;
            min-width: 250px;
        }

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255, 255, 255, 0.35);
            border-radius: 8px;
            overflow: hidden;
            margin-top: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
        }

        thead {
            background: #92674eff;
            color: white;
            text-align: left;
        }

        th,
        td {
            padding: 12px 16px;
            border-bottom: 1px solid #ddd;
            font-size: 14px;
            color: #555;
        }

        th {
            color: white;
            text-transform: uppercase;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-complete {
            background: #d4edda;
            color: #155724;
        }

        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }

        .status-reschedule {
            background: #fff3cd;
            color: #856404;
        }

        /* Pagination Styles */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 20px;
            padding: 20px 0;
        }

        .pagination a,
        .pagination span {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            text-decoration: none;
            color: #666;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .pagination a:hover {
            background: #4F46E5;
            color: white;
            border-color: #4F46E5;
        }

        .pagination .active {
            background: #4F46E5;
            color: white;
            border-color: #4F46E5;
            font-weight: bold;
        }

        .pagination .disabled {
            opacity: 0.5;
            cursor: not-allowed;
            pointer-events: none;
        }

        .pagination-info {
            text-align: center;
            color: #666;
            font-size: 14px;
            margin-top: 10px;
        }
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
            <span class="admin-badge">Admin</span>
        </div>

        <nav class="nav-links">
            <a href="index.php" class="nav-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Dashboard
            </a>

            <a href="appointments.php" class="nav-link active">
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
        </nav>
    </aside>

    <main class="main-content">
        <div class="top-bar">
            <a href="appointment_history.php" class="logout-btn" style="margin-right: 10px;">Appointment History</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>



        <div class="content-area">
            <h1 class="form-title">Appointments</h1>

            <!-- Filter and Search Controls -->
            <form action="" method="GET">
                <div class="filter-controls">
                    <div class="search-box">
                        <input type="text" name="search" class="form-input"
                            placeholder="Search by patient name, doctor name, or treatment"
                            value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    </div>

                    <div class="filter-group">
                        <label>Sort By:</label>
                        <select name="sort_by" onchange="this.form.submit()">
                            <option value="latest" <?php echo (!isset($_GET['sort_by']) || $_GET['sort_by'] == 'latest') ? 'selected' : ''; ?>>Latest</option>
                            <option value="date_asc" <?php echo (isset($_GET['sort_by']) && $_GET['sort_by'] == 'date_asc') ? 'selected' : ''; ?>>Date (Oldest First)</option>
                            <option value="date_desc" <?php echo (isset($_GET['sort_by']) && $_GET['sort_by'] == 'date_desc') ? 'selected' : ''; ?>>Date (Newest First)</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label>Status:</label>
                        <select name="status_filter" onchange="this.form.submit()">
                            <option value="all" <?php echo (!isset($_GET['status_filter']) || $_GET['status_filter'] == 'all') ? 'selected' : ''; ?>>All</option>
                            <option value="reschedule" <?php echo (isset($_GET['status_filter']) && $_GET['status_filter'] == 'reschedule') ? 'selected' : ''; ?>>Pending</option>
                            <option value="complete" <?php echo (isset($_GET['status_filter']) && $_GET['status_filter'] == 'complete') ? 'selected' : ''; ?>>Complete</option>
                            <option value="cancelled" <?php echo (isset($_GET['status_filter']) && $_GET['status_filter'] == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label>Treatment:</label>
                        <select name="treatment_filter" onchange="this.form.submit()" class="form-input">
                            <option value="all" <?php echo (!isset($_GET['treatment_filter']) || $_GET['treatment_filter'] == 'all') ? 'selected' : ''; ?>>All</option>
                            <?php
                            require '../db.php';
                            $treatments_filter = $conn->query("SELECT id, treatment_name, session_name FROM treatments WHERE is_active = 1 ORDER BY session_name, treatment_name");
                            $grouped = [];

                            while ($row = $treatments_filter->fetch_assoc()) {
                                $grouped[$row['session_name']][] = $row;
                            }

                            foreach ($grouped as $session => $items) {
                                echo '<optgroup label="' . htmlspecialchars($session) . '">';
                                foreach ($items as $t) {
                                    $selected = (isset($_GET['treatment_filter']) && $_GET['treatment_filter'] == $t['id']) ? 'selected' : '';
                                    echo '<option value="' . $t['id'] . '" ' . $selected . '>' . htmlspecialchars($t['treatment_name']) . '</option>';
                                }
                                echo '</optgroup>';
                            }
                            ?>
                        </select>
                    </div>


                    <button type="submit" class="submit-btn">Apply Filters</button>
                </div>
            </form>

            <!-- Appointment Table -->
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Treatment</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Purpose</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Pagination variables
                    $limit = 10; // Number of rows per page
                    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                    $page = max(1, $page); // Ensure page is at least 1
                    $offset = ($page - 1) * $limit;

                    // Initialize WHERE clauses
                    $whereConditions = [];

                    // Search filter
                    if (isset($_GET['search']) && !empty($_GET['search'])) {
                        $search = $conn->real_escape_string($_GET['search']);
                        $whereConditions[] = "(p.fullname LIKE '%$search%' OR d.fullname LIKE '%$search%' OR t.treatment_name LIKE '%$search%')";
                    }

                    // Status filter
                    if (isset($_GET['status_filter']) && $_GET['status_filter'] != 'all') {
                        $status = $conn->real_escape_string($_GET['status_filter']);
                        $whereConditions[] = "a.status = '$status'";
                    }

                    // Treatment filter
                    if (isset($_GET['treatment_filter']) && $_GET['treatment_filter'] != 'all') {
                        $treatment = $conn->real_escape_string($_GET['treatment_filter']);
                        $whereConditions[] = "a.treatment_id = '$treatment'";
                    }

                    // Build WHERE clause
                    $whereClause = count($whereConditions) > 0 ? "WHERE " . implode(" AND ", $whereConditions) : "";

                    // Sort order
                    $orderBy = "ORDER BY a.id DESC"; // Default: Latest
                    if (isset($_GET['sort_by'])) {
                        switch ($_GET['sort_by']) {
                            case 'date_asc':
                                $orderBy = "ORDER BY a.date ASC, a.time ASC";
                                break;
                            case 'date_desc':
                                $orderBy = "ORDER BY a.date DESC, a.time DESC";
                                break;
                            case 'latest':
                            default:
                                $orderBy = "ORDER BY a.id DESC";
                                break;
                        }
                    }

                    // Count total records for pagination
                    $count_query = "
                        SELECT COUNT(*) as total
                        FROM appointments a
                        JOIN users p ON a.patient_id = p.id
                        JOIN users d ON a.doctor_id = d.id
                        LEFT JOIN treatments t ON a.treatment_id = t.id
                        $whereClause
                    ";
                    $count_result = $conn->query($count_query);
                    $total_rows = $count_result->fetch_assoc()['total'];
                    $total_pages = ceil($total_rows / $limit);

                    // Fetch filtered and sorted appointments with pagination
                    $query = "
                        SELECT a.id, 
                               p.fullname AS patient_name, 
                               d.fullname AS doctor_name,
                               t.treatment_name,
                               a.date, 
                               a.time, 
                               a.purpose, 
                               a.status
                        FROM appointments a
                        JOIN users p ON a.patient_id = p.id
                        JOIN users d ON a.doctor_id = d.id
                        LEFT JOIN treatments t ON a.treatment_id = t.id
                        $whereClause
                        $orderBy
                        LIMIT $limit OFFSET $offset
                    ";

                    $appointments = $conn->query($query);

                    if ($appointments->num_rows > 0) {
                        while ($row = $appointments->fetch_assoc()) {
                            $statusClass = 'status-' . $row['status'];
                            $statusLabel = $row['status'] === 'reschedule' ? 'Pending' : ucfirst($row['status']);

                            echo "<tr>
                                <td>{$row['id']}</td>
                                <td>{$row['patient_name']}</td>
                                <td>{$row['doctor_name']}</td>
                                <td>" . ($row['treatment_name'] ?? 'N/A') . "</td>
                                <td>" . date('M d, Y', strtotime($row['date'])) . "</td>
                                <td>" . date('h:i A', strtotime($row['time'])) . "</td>
                                <td>{$row['purpose']}</td>
                                <td>
                                    <form action='update_status.php' method='POST' style='display: inline;'>
                                        <input type='hidden' name='id' value='{$row['id']}'>
                                        <select name='status' class='status-badge $statusClass' onchange='this.form.submit()'>
                                            <option value='complete' " . ($row['status'] === 'complete' ? 'selected' : '') . ">Complete</option>
                                            <option value='cancelled' " . ($row['status'] === 'cancelled' ? 'selected' : '') . ">Cancelled</option>
                                            <option value='reschedule' " . ($row['status'] === 'reschedule' ? 'selected' : '') . ">Pending</option>
                                        </select>
                                    </form>
                                </td>
                              </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='8' style='text-align: center;'>No appointments found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>

            <?php if ($total_pages > 1): ?>
                <!-- Pagination -->
                <div class="pagination">
                    <?php
                    // Build query string for pagination links
                    $query_params = $_GET;
                    unset($query_params['page']); // Remove page parameter
                    $query_string = http_build_query($query_params);
                    $query_string = $query_string ? '&' . $query_string : '';

                    // Previous button
                    if ($page > 1) {
                        echo '<a href="?page=' . ($page - 1) . $query_string . '">← Previous</a>';
                    } else {
                        echo '<span class="disabled">← Previous</span>';
                    }

                    // Page numbers
                    $start_page = max(1, $page - 2);
                    $end_page = min($total_pages, $page + 2);

                    // First page
                    if ($start_page > 1) {
                        echo '<a href="?page=1' . $query_string . '">1</a>';
                        if ($start_page > 2) {
                            echo '<span>...</span>';
                        }
                    }

                    // Page numbers
                    for ($i = $start_page; $i <= $end_page; $i++) {
                        if ($i == $page) {
                            echo '<span class="active">' . $i . '</span>';
                        } else {
                            echo '<a href="?page=' . $i . $query_string . '">' . $i . '</a>';
                        }
                    }

                    // Last page
                    if ($end_page < $total_pages) {
                        if ($end_page < $total_pages - 1) {
                            echo '<span>...</span>';
                        }
                        echo '<a href="?page=' . $total_pages . $query_string . '">' . $total_pages . '</a>';
                    }

                    // Next button
                    if ($page < $total_pages) {
                        echo '<a href="?page=' . ($page + 1) . $query_string . '">Next →</a>';
                    } else {
                        echo '<span class="disabled">Next →</span>';
                    }
                    ?>
                </div>

                <!-- Pagination Info -->
                <div class="pagination-info">
                    Showing <?php echo $offset + 1; ?> to <?php echo min($offset + $limit, $total_rows); ?> of <?php echo $total_rows; ?> appointments
                </div>
            <?php endif; ?>

            <?php
            $conn->close();
            ?>
        </div>
    </main>

</body>

</html>