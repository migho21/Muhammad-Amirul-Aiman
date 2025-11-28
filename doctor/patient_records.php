<?php
session_start();
// Check if user is logged in and is a doctor
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor') {
    header("Location: login.php");
    exit();
}

require_once '../db.php';

// Get logged-in doctor ID
$doctor_id = $_SESSION['user_id'];

// Search functionality
$search = isset($_GET['search']) ? $_GET['search'] : '';
$searchTerm = "%$search%";

// Pagination
$items_per_page = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $items_per_page;

// Sorting
$sort_by = isset($_GET['sort_by']) ? $_GET['sort_by'] : 'latest';

// Build ORDER BY clause
$order_clause = "ORDER BY u.id DESC"; // Default: Latest
switch ($sort_by) {
    case 'date_asc':
        $order_clause = "ORDER BY u.created_at ASC";
        break;
    case 'date_desc':
        $order_clause = "ORDER BY u.created_at DESC";
        break;
    case 'treatment':
        $order_clause = "ORDER BY latest_treatment ASC, u.fullname ASC";
        break;
    case 'latest':
    default:
        $order_clause = "ORDER BY u.id DESC";
        break;
}

// Get total count for pagination
$count_query = "SELECT COUNT(DISTINCT u.id) as total
                FROM users u
                INNER JOIN appointments a ON u.id = a.patient_id
                WHERE u.role = 'patient'
                AND a.doctor_id = ?
                AND (u.fullname LIKE ? OR u.email LIKE ?)";

$count_stmt = $conn->prepare($count_query);
$count_stmt->bind_param("iss", $doctor_id, $searchTerm, $searchTerm);
$count_stmt->execute();
$total_items = $count_stmt->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_items / $items_per_page);

// Fetch patients that have appointments with this doctor only
$query = "SELECT DISTINCT u.id, u.fullname, u.email, u.created_at,
          (SELECT t.treatment_name 
           FROM appointments a2 
           LEFT JOIN treatments t ON a2.treatment_id = t.id
           WHERE a2.patient_id = u.id AND a2.doctor_id = ?
           ORDER BY a2.date DESC, a2.time DESC 
           LIMIT 1) as latest_treatment,
          (SELECT COUNT(*) 
           FROM appointments a3 
           WHERE a3.patient_id = u.id AND a3.doctor_id = ?) as appointment_count
          FROM users u 
          INNER JOIN appointments a ON u.id = a.patient_id
          WHERE u.role = 'patient'
          AND a.doctor_id = ?
          AND (u.fullname LIKE ? OR u.email LIKE ?)
          GROUP BY u.id
          $order_clause
          LIMIT ? OFFSET ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("iiissii", $doctor_id, $doctor_id, $doctor_id, $searchTerm, $searchTerm, $items_per_page, $offset);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Records</title>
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

        .patients-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }

        .patients-table th,
        .patients-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .patients-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
        }

        .patients-table tr:hover {
            background: #f5f5f5;
        }

        .view-notes-btn {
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

        .view-notes-btn:hover {
            background: #4338ca;
        }

        .page-title {
            margin-bottom: 20px;
            color: #333;
            font-size: 24px;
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
        }

        .badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            background: #e6f2ff;
            color: #0066cc;
        }

        .no-results {
            text-align: center;
            padding: 40px;
            color: #666;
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
            <h1 class="page-title">My Patient Records</h1>

            <!-- Filter Section -->
            <form method="GET" class="filter-section">
                <input type="text" name="search" id="searchInput" class="search-input" 
                       placeholder="Search patients by name or email..."
                       value="<?php echo htmlspecialchars($search); ?>">
                
                <div class="filter-group">
                    <label>Sort By:</label>
                    <select name="sort_by" onchange="this.form.submit()">
                        <option value="latest" <?php echo $sort_by == 'latest' ? 'selected' : ''; ?>>Latest</option>
                        <option value="date_asc" <?php echo $sort_by == 'date_asc' ? 'selected' : ''; ?>>Registration Date (Oldest)</option>
                        <option value="date_desc" <?php echo $sort_by == 'date_desc' ? 'selected' : ''; ?>>Registration Date (Newest)</option>
                        <option value="treatment" <?php echo $sort_by == 'treatment' ? 'selected' : ''; ?>>Last Treatment</option>
                    </select>
                </div>
            </form>

            <!-- Patients Table -->
            <?php if ($result->num_rows > 0): ?>
            <table class="patients-table">
                <thead>
                    <tr>
                        <th>Patient Name</th>
                        <th>Email</th>
                        <th>Registered Date</th>
                        <th>Last Treatment</th>
                        <th>Total Appointments</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                            <td><?php echo $row['latest_treatment'] ? htmlspecialchars($row['latest_treatment']) : 'N/A'; ?></td>
                            <td>
  <a href="patient_details.php?patient_id=<?= $row['id']; ?>" class="badge" style="text-decoration: none;">
    <?= $row['appointment_count']; ?> appointment<?= $row['appointment_count'] > 1 ? 's' : '' ?>
  </a>
</td>

                            <td>
                                <a href="patient_notes.php?patient_id=<?php echo $row['id']; ?>" class="view-notes-btn">View Notes</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=<?php echo $page - 1; ?>&sort_by=<?php echo $sort_by; ?>&search=<?php echo urlencode($search); ?>">Previous</a>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <?php if ($i == $page): ?>
                        <span><?php echo $i; ?></span>
                    <?php else: ?>
                        <a href="?page=<?php echo $i; ?>&sort_by=<?php echo $sort_by; ?>&search=<?php echo urlencode($search); ?>"><?php echo $i; ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
                
                <?php if ($page < $total_pages): ?>
                    <a href="?page=<?php echo $page + 1; ?>&sort_by=<?php echo $sort_by; ?>&search=<?php echo urlencode($search); ?>">Next</a>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php else: ?>
            <div class="no-results">
                <p>No patients found. Only patients with appointments with you will be shown here.</p>
            </div>
            <?php endif; ?>
        </div>
    </main>

    <script>
        // Search functionality - submit on Enter key
        const searchInput = document.getElementById('searchInput');
        searchInput.addEventListener('keyup', function (e) {
            if (e.key === 'Enter') {
                this.form.submit();
            }
        });
    </script>
</body>

</html>

<?php
$stmt->close();
$count_stmt->close();
$conn->close();
?>