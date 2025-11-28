<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient List - EClinic</title>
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

        .search-btn {
            background: #92674ee8;
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            border-color: #92674eff;
            text-decoration: none;
            font-size: 14px;
        }

        .search-btn:hover {
            background: #92674eff;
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

        /* Alert Messages */
        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert-warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }

        .alert-icon {
            font-size: 20px;
            font-weight: bold;
        }

        /* Search Bar */
        .search-section {
            margin-bottom: 20px;
        }

        .search-input {
            padding: 10px;
            width: 300px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 20px;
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
            font-weight: bold;
            color: white;
            text-transform: uppercase;
        }


        tr:last-child td {
            border-bottom: none;
        }

        .action-links {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .action-links a {
            padding: 6px 12px;
            background: #f3f4f6;
            border-radius: 6px;
            font-size: 13px;
            text-decoration: none;
            color: #4F46E5;
            transition: background 0.3s ease, color 0.3s ease;
        }

        .action-links a:hover {
            background: #4F46E5;
            color: white;
        }

        .action-links a.delete {
            background: #fee2e2;
            color: #dc2626;
        }

        .action-links a.delete:hover {
            background: #dc2626;
            color: white;
        }

        .action-links a.report {
            background: #dbeafe;
            color: #1e40af;
        }

        .action-links a.report:hover {
            background: #1e40af;
            color: white;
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

        .filter-controls {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
            align-items: center;
        }


        .filter-group {
            flex-shrink: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .sort-select .filter-group label {
            font-size: 14px;
            color: #92674ee8;
            font-weight: 500;
        }

        .search-box {
            flex: 1;
            min-width: 250px;
        }

        .form-input,
        select {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            width: 500px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-input:focus,
        select:focus {
            outline: none;
            border-color: #92674ee8;
            box-shadow: 0 0 0 2px #92674ee8;
        }

        .submit-btn {
            background: #92674ee8;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            flex-shrink: 0;
        }

        .submit-btn:hover {
            background: #92674eff;
        }

        .submit-btn.download {
            background: #8a9e93;
        }

        .submit-btn.download:hover {
            background: #829189;
        }


        .flex-grow {
            flex-grow: 1;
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

            <a href="patientlist.php" class="nav-link active">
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
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>

        <div class="content-area">
            <h1 class="form-title">Patient List</h1>

            <?php
            // Display success messages
            if (isset($_GET['success'])) {
                $patient_name = isset($_GET['name']) ? htmlspecialchars($_GET['name']) : 'Patient';

                if ($_GET['success'] === 'deleted') {
                    $message = '<strong>' . $patient_name . '</strong> has been deleted successfully!';

                    // Add appointment deletion info if present
                    if (isset($_GET['appointments'])) {
                        $appointment_count = (int)$_GET['appointments'];
                        $message .= ' (' . $appointment_count . ' associated appointment' . ($appointment_count > 1 ? 's' : '') . ' also removed)';
                    }

                    echo '<div class="alert alert-success">
                            <span class="alert-icon">✓</span>
                            <span>' . $message . '</span>
                          </div>';
                }
            }

            // Display error messages
            if (isset($_GET['error'])) {
                $error_message = '';

                switch ($_GET['error']) {
                    case 'invalid_id':
                        $error_message = 'Invalid patient ID provided.';
                        break;
                    case 'not_found':
                        $error_message = 'Patient not found or invalid role.';
                        break;
                    case 'delete_failed':
                        $error_message = 'Failed to delete patient. Please try again.';
                        break;
                    default:
                        $error_message = 'An error occurred.';
                }

                if (!empty($error_message)) {
                    echo '<div class="alert alert-error">
                            <span class="alert-icon">✕</span>
                            <span>' . $error_message . '</span>
                          </div>';
                }
            }
            ?>

            <?php
            require '../db.php';

            // Pagination variables
            $limit = 10; // Number of rows per page
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $page = max(1, $page); // Ensure page is at least 1
            $offset = ($page - 1) * $limit;

            // Search filter
            $search = isset($_GET['search']) ? $_GET['search'] : '';
            $searchTerm = "%$search%";

            // Sort filter
            $sort_by = isset($_GET['sort_by']) ? $_GET['sort_by'] : 'latest';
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
                case 'latest':
                default:
                    $date_filter = ""; // No filter
                    break;
            }


            // Count total records for pagination
            if (!empty($search)) {
                $count_query = "SELECT COUNT(*) as total FROM users WHERE role = 'patient' AND (fullname LIKE ? OR email LIKE ?) $date_filter";
                $count_stmt = $conn->prepare($count_query);
                $count_stmt->bind_param("ss", $searchTerm, $searchTerm);
            } else {
                $count_query = "SELECT COUNT(*) as total FROM users WHERE role = 'patient' $date_filter";
                $count_stmt = $conn->prepare($count_query);
            }
            if (!empty($search)) {
                $query = "SELECT * FROM users WHERE role = 'patient' AND (fullname LIKE ? OR email LIKE ?) $date_filter ORDER BY id DESC LIMIT ? OFFSET ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("ssii", $searchTerm, $searchTerm, $limit, $offset);
            } else {
                $query = "SELECT * FROM users WHERE role = 'patient' $date_filter ORDER BY id DESC LIMIT ? OFFSET ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("ii", $limit, $offset);
            }

            $count_stmt->execute();
            $total_rows = $count_stmt->get_result()->fetch_assoc()['total'];
            $total_pages = ceil($total_rows / $limit);

            // Fetch patients with pagination
            if (!empty($search)) {
                $query = "SELECT * FROM users WHERE role = 'patient' AND (fullname LIKE ? OR email LIKE ?) ORDER BY id DESC LIMIT ? OFFSET ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("ssii", $searchTerm, $searchTerm, $limit, $offset);
            } else {
                $query = "SELECT * FROM users WHERE role = 'patient' ORDER BY id DESC LIMIT ? OFFSET ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("ii", $limit, $offset);
            }

            $stmt->execute();
            $result = $stmt->get_result();
            ?>

            <!-- Search Section -->
            <form method="GET">
                <div class="filter-controls">
                    <div class="search-box">
                        <input type="text" name="search" class="form-input search-input"
                            placeholder="Search by name or email..."
                            value="<?php echo htmlspecialchars($search); ?>">
                    </div>

                    <div class="filter-group">
                        <label>Sort By:</label>
                        <select name="sort_by" class="sort-select" onchange="this.form.submit()">
                            <option value="latest" <?php echo (!isset($_GET['sort_by']) || $_GET['sort_by'] == 'latest') ? 'selected' : ''; ?>>Latest</option>
                            <option value="weekly" <?php echo (isset($_GET['sort_by']) && $_GET['sort_by'] == 'weekly') ? 'selected' : ''; ?>>This Week</option>
                            <option value="monthly" <?php echo (isset($_GET['sort_by']) && $_GET['sort_by'] == 'monthly') ? 'selected' : ''; ?>>This Month</option>
                            <option value="yearly" <?php echo (isset($_GET['sort_by']) && $_GET['sort_by'] == 'yearly') ? 'selected' : ''; ?>>This Year</option>
                        </select>
                    </div>

                    <button type="submit" class="submit-btn">Search</button>

                    <?php if (!empty($search)): ?>
                        <a href="patientlist.php" class="submit-btn" style="background: #6b7280;">Clear</a>
                    <?php endif; ?>

                    <!-- ✅ Butang Download Report -->
                    <a href="download_patient_report.php?search=<?php echo urlencode($search); ?>&sort_by=<?php echo urlencode($sort_by); ?>" class="submit-btn" style="background: #8a9e93;">Download Report</a>
                </div>
            </form>




            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                <td>{$row['id']}</td>
                                <td>" . htmlspecialchars($row['fullname']) . "</td>
                                <td>" . htmlspecialchars($row['email']) . "</td>
                                <td>" . ucfirst($row['role']) . "</td>
                                <td>" . date('M d, Y', strtotime($row['created_at'])) . "</td>
                                <td>
                                    <div class='action-links'>
                                        <a href='edit_patient.php?id={$row['id']}'>Edit</a>
                                        <a href='delete_patient.php?id={$row['id']}' class='delete' onclick=\"return confirm('Are you sure you want to delete " . addslashes($row['fullname']) . "? This action cannot be undone.');\">Delete</a>
                                        <a href='generate_report.php?id={$row['id']}' class='report' target='_blank'>Report</a>
                                    </div>
                                </td>
                              </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align: center;'>No patients found.</td></tr>";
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
                    Showing <?php echo $offset + 1; ?> to <?php echo min($offset + $limit, $total_rows); ?> of <?php echo $total_rows; ?> patients
                </div>
            <?php endif; ?>

            <?php
            $stmt->close();
            $count_stmt->close();
            $conn->close();
            ?>
        </div>
    </main>

    <script>
        // Auto-hide alerts after 5 seconds
        window.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    alert.style.transition = 'opacity 0.5s ease-out';
                    alert.style.opacity = '0';
                    setTimeout(function() {
                        alert.remove();
                        // Clean URL
                        const cleanUrl = window.location.protocol + "//" + window.location.host + window.location.pathname;
                        window.history.replaceState({}, document.title, cleanUrl);
                    }, 500);
                }, 5000);
            });
        });
    </script>
</body>

</html>