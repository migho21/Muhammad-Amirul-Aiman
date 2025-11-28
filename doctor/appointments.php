<?php
session_start();
// Check if user is logged in and is a doctor
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor') {
    header("Location: login.php");
    exit();
}

require_once '../db.php';

// Get doctor's ID from session
$doctor_id = $_SESSION['user_id'];

// Pagination
$items_per_page = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $items_per_page;

// Filters
$search = isset($_GET['search']) ? $_GET['search'] : '';
$searchTerm = "%$search%";
$status_filter = isset($_GET['status_filter']) ? $_GET['status_filter'] : 'all';
$sort_by = isset($_GET['sort_by']) ? $_GET['sort_by'] : 'latest';

// Build WHERE clause for status filter
$status_where = "";
if ($status_filter != 'all') {
    $status_where = "AND a.status = ?";
}

// Build ORDER BY clause
$order_clause = "ORDER BY a.id DESC"; // Default: Latest
switch ($sort_by) {
    case 'date_asc':
        $order_clause = "ORDER BY a.date ASC, a.time ASC";
        break;
    case 'date_desc':
        $order_clause = "ORDER BY a.date DESC, a.time DESC";
        break;
    case 'status':
        $order_clause = "ORDER BY a.status, a.date DESC";
        break;
    case 'latest':
    default:
        $order_clause = "ORDER BY a.id DESC";
        break;
}

// Get total count for pagination
$count_query = "SELECT COUNT(*) as total
                FROM appointments a
                INNER JOIN users u ON a.patient_id = u.id
                LEFT JOIN treatments t ON a.treatment_id = t.id
                WHERE a.doctor_id = ?
                AND (u.fullname LIKE ? OR t.treatment_name LIKE ?)
                $status_where";

if ($status_filter != 'all') {
    $count_stmt = $conn->prepare($count_query);
    $count_stmt->bind_param("isss", $doctor_id, $searchTerm, $searchTerm, $status_filter);
} else {
    $count_stmt = $conn->prepare($count_query);
    $count_stmt->bind_param("iss", $doctor_id, $searchTerm, $searchTerm);
}
$count_stmt->execute();
$total_items = $count_stmt->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_items / $items_per_page);

// Fetch appointments for this doctor
$query = "SELECT 
            a.id,
            a.date,
            a.time,
            CONCAT(a.date, ' ', a.time) AS datetime,
            a.purpose,
            a.status,
            u.fullname as patient_name,
            t.treatment_name
          FROM appointments a
          INNER JOIN users u ON a.patient_id = u.id
          LEFT JOIN treatments t ON a.treatment_id = t.id
          WHERE a.doctor_id = ?
          AND (u.fullname LIKE ? OR t.treatment_name LIKE ?)
          $status_where
          $order_clause
          LIMIT ? OFFSET ?";

if ($status_filter != 'all') {
    $stmt = $conn->prepare($query);
    $stmt->bind_param("issssii", $doctor_id, $searchTerm, $searchTerm, $status_filter, $items_per_page, $offset);
} else {
    $stmt = $conn->prepare($query);
    $stmt->bind_param("issii", $doctor_id, $searchTerm, $searchTerm, $items_per_page, $offset);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments - Doctor Dashboard</title>
    <link rel="stylesheet" href="styles.css">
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

        .page-title {
            margin-bottom: 20px;
            color: #333;
            font-size: 24px;
        }

        .filter-section {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            align-items: center;
            flex-wrap: wrap;
        }

        .search-input {
            padding: 10px;
            width: 300px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        .filter-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-group label {
            font-size: 14px;
            color: #555;
            font-weight: 500;
        }

        .filter-group select {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            min-width: 150px;
        }

        .appointments-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }

        .appointments-table th,
        .appointments-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .appointments-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
        }

        .appointments-table tr:hover {
            background: #f5f5f5;
        }

        .status-select {
            padding: 6px 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 13px;
            cursor: pointer;
        }

        .status-reschedule {
            background: #fff3cd;
            color: #856404;
        }

        .status-complete {
            background: #d4edda;
            color: #155724;
        }

        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }

        .btn-add-notes {
            padding: 6px 12px;
            background: #4F46E5;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 13px;
        }

        .btn-add-notes:hover {
            background: #4338ca;
        }

        .no-appointments {
            text-align: center;
            padding: 40px;
            color: #666;
            font-size: 16px;
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 20px;
        }

        .pagination a,
        .pagination span {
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
            <a href="index.php" class="nav-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Dashboard
            </a>

            <a href="patient_records.php" class="nav-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Patient Records
            </a>

            <a href="appointments.php" class="nav-link active">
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
            <h1 class="page-title">My Appointments</h1>

            <!-- Filter Section -->
            <form method="GET" class="filter-section">
                <input type="text" name="search" class="search-input" 
                       placeholder="Search by patient name or treatment..."
                       value="<?php echo htmlspecialchars($search); ?>">
                
                <div class="filter-group">
                    <label>Sort By:</label>
                    <select name="sort_by" onchange="this.form.submit()">
                        <option value="latest" <?php echo $sort_by == 'latest' ? 'selected' : ''; ?>>Latest</option>
                        <option value="date_asc" <?php echo $sort_by == 'date_asc' ? 'selected' : ''; ?>>Date (Oldest First)</option>
                        <option value="date_desc" <?php echo $sort_by == 'date_desc' ? 'selected' : ''; ?>>Date (Newest First)</option>
                        <option value="status" <?php echo $sort_by == 'status' ? 'selected' : ''; ?>>Status</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label>Status:</label>
                    <select name="status_filter" onchange="this.form.submit()">
                        <option value="all" <?php echo $status_filter == 'all' ? 'selected' : ''; ?>>All</option>
                        <option value="reschedule" <?php echo $status_filter == 'reschedule' ? 'selected' : ''; ?>>Pending</option>
                        <option value="complete" <?php echo $status_filter == 'complete' ? 'selected' : ''; ?>>Complete</option>
                        <option value="cancelled" <?php echo $status_filter == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                </div>
            </form>

            <?php if ($result->num_rows > 0): ?>
                <table class="appointments-table">
                    <thead>
                        <tr>
                            <th>Date & Time</th>
                            <th>Patient Name</th>
                            <th>Treatment</th>
                            <th>Purpose</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo date('d M Y h:i A', strtotime($row['datetime'])); ?></td>
                                <td><?php echo htmlspecialchars($row['patient_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['treatment_name'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($row['purpose']); ?></td>
                                <td>
                                    <form action="update_status.php" method="POST" style="display: inline;">
                                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                        <select name="status" class="status-select status-<?php echo $row['status']; ?>" onchange="this.form.submit()">
                                            <option value="reschedule" <?php echo $row['status'] == 'reschedule' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="complete" <?php echo $row['status'] == 'complete' ? 'selected' : ''; ?>>Complete</option>
                                            <option value="cancelled" <?php echo $row['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                        </select>
                                    </form>
                                </td>
                                <td>
                                    <a href="add_notess.php?appointment_id=<?php echo $row['id']; ?>" class="btn-add-notes">Add Notes</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?>&sort_by=<?php echo $sort_by; ?>&status_filter=<?php echo $status_filter; ?>&search=<?php echo urlencode($search); ?>">Previous</a>
                    <?php endif; ?>
                    
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <?php if ($i == $page): ?>
                            <span><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="?page=<?php echo $i; ?>&sort_by=<?php echo $sort_by; ?>&status_filter=<?php echo $status_filter; ?>&search=<?php echo urlencode($search); ?>"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                    
                    <?php if ($page < $total_pages): ?>
                        <a href="?page=<?php echo $page + 1; ?>&sort_by=<?php echo $sort_by; ?>&status_filter=<?php echo $status_filter; ?>&search=<?php echo urlencode($search); ?>">Next</a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

            <?php else: ?>
                <div class="no-appointments">
                    <p>No appointments found</p>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>

</html>

<?php
$stmt->close();
$count_stmt->close();
$conn->close();
?>