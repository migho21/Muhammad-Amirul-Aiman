<?php
require '../db.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Appointment History - EClinic</title>
    <link rel="stylesheet" href="style.css"> <!-- Optional: external stylesheet -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fb;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 20px;
        }

        h1 {
            font-size: 24px;
            margin-bottom: 20px;
            color: #333;
        }

        .filter-controls {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 20px;
            align-items: center;
        }

        .filter-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-group label {
            font-weight: bold;
            color: #92674e;
        }

        .form-input,
        select {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        .submit-btn {
            background: #92674e;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
        }

        .submit-btn:hover {
            background: #7a543c;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
        }

        th,
        td {
            padding: 12px 16px;
            border-bottom: 1px solid #ddd;
            font-size: 14px;
            color: #555;
        }

        th {
            background: #92674e;
            color: white;
            text-transform: uppercase;
        }

        .pagination {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .pagination a,
        .pagination span {
            padding: 8px 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            text-decoration: none;
            color: #333;
        }

        .pagination .active {
            background: #92674e;
            color: white;
            font-weight: bold;
        }

        .download-btn {
            background: #8a9e93;
        }

        .download-btn:hover {
            background: #829189;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Appointment History</h1>

        <!-- Filter Controls -->
        <form method="GET">
            <div class="filter-controls">

                <!-- Download Button -->
                <a href="generate_appointment_pdf.php?<?php echo http_build_query($_GET); ?>" class="submit-btn download-btn" target="_blank">Download PDF Report</a>

                <!-- Treatment Filter -->
                <div class="filter-group">
                    <label>Treatment:</label>
                    <select name="treatment">
                        <option value="">All</option>
                        <?php
                        $treatments = $conn->query("SELECT id, treatment_name FROM treatments WHERE is_active = 1 ORDER BY treatment_name");
                        while ($row = $treatments->fetch_assoc()) {
                            $selected = ($_GET['treatment'] ?? '') == $row['id'] ? 'selected' : '';
                            echo "<option value='{$row['id']}' $selected>{$row['treatment_name']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- Doctor Filter -->
                <div class="filter-group">
                    <label>Doctor:</label>
                    <select name="doctor">
                        <option value="">All</option>
                        <?php
                        $doctors = $conn->query("SELECT id, fullname FROM users WHERE role = 'doctor' ORDER BY fullname");
                        while ($row = $doctors->fetch_assoc()) {
                            $selected = ($_GET['doctor'] ?? '') == $row['id'] ? 'selected' : '';
                            echo "<option value='{$row['id']}' $selected>{$row['fullname']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- Month Filter -->
                <div class="filter-group">
                    <label>Month:</label>
                    <select name="month">
                        <option value="">All</option>
                        <?php
                        for ($m = 1; $m <= 12; $m++) {
                            $selected = ($_GET['month'] ?? '') == $m ? 'selected' : '';
                            echo "<option value='$m' $selected>" . date('F', mktime(0, 0, 0, $m, 10)) . "</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- Year Filter -->
                <div class="filter-group">
                    <label>Year:</label>
                    <select name="year">
                        <option value="">All</option>
                        <?php
                        $years = $conn->query("SELECT DISTINCT YEAR(date) as year FROM appointments ORDER BY year DESC");
                        while ($row = $years->fetch_assoc()) {
                            $selected = ($_GET['year'] ?? '') == $row['year'] ? 'selected' : '';
                            echo "<option value='{$row['year']}' $selected>{$row['year']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <button type="submit" class="submit-btn">Apply Filters</button>
            </div>
        </form>

        <!-- Table -->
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
                $limit = 10;
                $page = max(1, (int)($_GET['page'] ?? 1));
                $offset = ($page - 1) * $limit;

                $where = [];

                if (!empty($_GET['treatment'])) $where[] = "a.treatment_id = " . (int)$_GET['treatment'];
                if (!empty($_GET['doctor'])) $where[] = "a.doctor_id = " . (int)$_GET['doctor'];
                if (!empty($_GET['month'])) $where[] = "MONTH(a.date) = " . (int)$_GET['month'];
                if (!empty($_GET['year'])) $where[] = "YEAR(a.date) = " . (int)$_GET['year'];

                $whereClause = count($where) ? 'WHERE ' . implode(' AND ', $where) : '';

                $count = $conn->query("SELECT COUNT(*) as total FROM appointments a $whereClause")->fetch_assoc()['total'];
                $total_pages = ceil($count / $limit);

                $query = "
        SELECT a.*, p.fullname AS patient, d.fullname AS doctor, t.treatment_name
        FROM appointments a
        JOIN users p ON a.patient_id = p.id
        JOIN users d ON a.doctor_id = d.id
        LEFT JOIN treatments t ON a.treatment_id = t.id
        $whereClause
        ORDER BY a.date DESC, a.time ASC
        LIMIT $limit OFFSET $offset
        ";

                $result = $conn->query($query);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['patient']}</td>
                    <td>{$row['doctor']}</td>
                    <td>" . ($row['treatment_name'] ?? 'N/A') . "</td>
                    <td>" . date('M d, Y', strtotime($row['date'])) . "</td>
                    <td>" . date('h:i A', strtotime($row['time'])) . "</td>
                    <td>{$row['purpose']}</td>
                    <td>" . ucfirst($row['status']) . "</td>
                </tr>";
                    }
                } else {
                    echo "<tr><td colspan='8' style='text-align:center;'>No appointments found.</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <!-- Back Button Below Table -->
        <div style="margin-top: 20px;">
            <a href="appointments.php" class="submit-btn" style="text-decoration: none;">← Back</a>
        </div>

        <!-- Pagination -->
        <div class="pagination">

            <?php
            for ($i = 1; $i <= $total_pages; $i++) {
                $active = $i == $page ? 'active' : '';
                $query_params = $_GET;
                $query_params['page'] = $i;
                $link = '?' . http_build_query($query_params);
                echo "<a href='$link' class='$active'>$i</a>";
            }
            ?>
        </div