<?php
session_start();
require '../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Treatment - EClinic</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            flex-shrink: 0;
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
            background: rgba(255, 255, 255, 0.25);
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.15);
        }

        .content-area {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 2px 0 5px #92674eff;
        }

        .form-title {
            font-size: 24px;
            margin-bottom: 20px;
            color: #333;
        }

        .form-group {
            margin-bottom: 10px;
        }

        .form-label {
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
        }

        .form-input {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            width: 100%;
            max-width: 400px;
        }

        .submit-btn {
            background: #92674eff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }

        .submit-btn:hover {
            background: #7a4f3d;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
        }

        th,
        td {
            padding: 12px 16px;
            border-bottom: 1px solid #ddd;
            font-size: 14px;
        }

        thead {
            background: #92674eff;
            color: white;
        }

        .edit-input {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 6px;
            width: 180px;
            margin-right: 8px;
        }

        .delete-btn {
            background: #e53e3e;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .delete-btn:hover {
            background: #c53030;
        }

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
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="logo-section">
            <a href="#" class="logo">
                <img class="h-8 w-auto" src="../assets/images/swc2.png" alt="EClinic" style="width: 130px; height: auto;">
            </a>
            <div class="brand-name"></div>
            <span class="admin-badge">Admin</span>
        </div>

        <nav class="nav-links">
            <a href="index.php" class="nav-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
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
                    <path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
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
                    <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                Doctors List
            </a>

            <a href="addtreatment.php" class="nav-link active">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 4v16m8-8H4" />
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
            <h1 class="form-title">Manage Treatments</h1>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert">Treatment updated successfully!</div>
            <?php elseif (isset($_GET['error'])): ?>
                <div class="alert" style="background:#f8d7da; color:#721c24; border:1px solid #f5c6cb;">Please enter a valid treatment name.</div>
            <?php endif; ?>

            <div style="display: flex; gap: 20px; flex-wrap: wrap; align-items: flex-end; margin-bottom: 20px;">
                <!-- ✅ Form Add Treatment (letak dulu) -->
                <form method="POST" action="addtreatment_process.php" style="flex: 1; min-width: 250px;">
                    <input type="hidden" name="action" value="add">
                    <label class="form-label">Session Name</label>
                    <select name="session_name" class="form-input" required>
                        <option value="">-- Select Session --</option>
                        <?php
                        $session_result = $conn->query("SELECT session_name FROM sessions ORDER BY session_name ASC");
                        while ($s = $session_result->fetch_assoc()) {
                            echo "<option value=\"{$s['session_name']}\">{$s['session_name']}</option>";
                        }
                        ?>
                    </select>
                    <label class="form-label" style="margin-top: 10px;">Treatment Name</label>
                    <input type="text" name="treatment_name" class="form-input" required>
                    <button type="submit" class="submit-btn" style="margin-top: 10px;">Add Treatment</button>
                </form>

                <!-- ✅ Form Add Session (letak bawah) -->
                <form method="POST" action="addtreatment_process.php" style="flex: 1; min-width: 250px;">
                    <input type="hidden" name="action" value="add_session">
                    <label class="form-label">Add New Session</label>
                    <input type="text" name="session_name" class="form-input" required>
                    <button type="submit" class="submit-btn" style="margin-top: 10px;">Add Session</button>
                </form>
            </div>



            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Treatment Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $limit = 10;
                    $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
                    $offset = ($page - 1) * $limit;
                    $search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
                    $where = $search ? "WHERE treatment_name LIKE '%$search%'" : '';

                    // Count total rows
                    $count = $conn->query("SELECT COUNT(*) AS total FROM treatments $where");
                    $total_rows = $count->fetch_assoc()['total'];
                    $total_pages = ceil($total_rows / $limit);

                    // Fetch data
                    $result = $conn->query("SELECT * FROM treatments $where ORDER BY id DESC LIMIT $limit OFFSET $offset");
                    $no = $offset + 1;
                    while ($row = $result->fetch_assoc()) {

                        echo "<tr>
                            <td>{$no}</td>
                            <td>{$row['treatment_name']}</td>
                            <td>
                                <form action='addtreatment_process.php' method='POST' style='display:inline-block;'>
                                    <input type='hidden' name='action' value='edit'>
                                    <input type='hidden' name='id' value='{$row['id']}'>
                                    <input type='text' name='new_name' value='{$row['treatment_name']}' class='edit-input' required>
                                    <button type='submit' class='submit-btn'>Edit</button>
                                </form>
                                <form action='addtreatment_process.php' method='POST' style='display:inline-block;' onsubmit='return confirm(\"Delete this treatment?\")'>
                                    <input type='hidden' name='action' value='delete'>
                                    <input type='hidden' name='id' value='{$row['id']}'>
                                    <button type='submit' class='delete-btn'>Delete</button>
                                </form>
                            </td>
                        </tr>";
                        $no++;
                    }
                    $conn->close();
                    ?>
                </tbody>
            </table>
            <?php if ($total_pages > 1): ?>
                <div class="pagination">
                    <?php
                    $query_params = $_GET;
                    unset($query_params['page']);
                    $query_string = http_build_query($query_params);
                    $query_string = $query_string ? '&' . $query_string : '';

                    if ($page > 1) {
                        echo '<a href="?page=' . ($page - 1) . $query_string . '">← Previous</a>';
                    } else {
                        echo '<span class="disabled">← Previous</span>';
                    }

                    $start_page = max(1, $page - 2);
                    $end_page = min($total_pages, $page + 2);

                    if ($start_page > 1) {
                        echo '<a href="?page=1' . $query_string . '">1</a>';
                        if ($start_page > 2) echo '<span>...</span>';
                    }

                    for ($i = $start_page; $i <= $end_page; $i++) {
                        if ($i == $page) {
                            echo '<span class="active">' . $i . '</span>';
                        } else {
                            echo '<a href="?page=' . $i . $query_string . '">' . $i . '</a>';
                        }
                    }

                    if ($end_page < $total_pages) {
                        if ($end_page < $total_pages - 1) echo '<span>...</span>';
                        echo '<a href="?page=' . $total_pages . $query_string . '">' . $total_pages . '</a>';
                    }

                    if ($page < $total_pages) {
                        echo '<a href="?page=' . ($page + 1) . $query_string . '">Next →</a>';
                    } else {
                        echo '<span class="disabled">Next →</span>';
                    }
                    ?>
                </div>
            <?php endif; ?>

        </div>
    </main>
</body>

</html>