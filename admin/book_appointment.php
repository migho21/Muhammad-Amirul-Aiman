<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - EClinic</title>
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

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }

        .form-input,
        textarea,
        select {
            width: 100%;
            max-width: 400px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        .form-input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #4F46E5;
            box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.1);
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

        /* Alert Messages */
        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            max-width: 600px;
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

        .alert-icon {
            font-size: 20px;
            font-weight: bold;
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

            <a href="book_appointment.php" class="nav-link active">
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
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>

        <div class="content-area">
            <h1 class="form-title">Book New Appointment</h1>

            <?php
            // Display success message
            if (isset($_GET['success']) && $_GET['success'] === 'appointment_booked') {
                echo '<div class="alert alert-success">
                        <span class="alert-icon">✓</span>
                        <span>Appointment has been booked successfully!</span>
                      </div>';
            }

            // Display error messages
            if (isset($_GET['error'])) {
                $error_message = '';
                switch ($_GET['error']) {
                    case 'empty_fields':
                        $error_message = 'All fields are required. Please fill in all the information.';
                        break;
                    case 'invalid_date':
                        $error_message = 'Invalid date. Please select a date in the future.';
                        break;
                    case 'time_conflict':
                        $error_message = 'This time slot is already booked for the selected doctor. Please choose a different time.';
                        break;
                    case 'invalid_patient':
                        $error_message = 'Invalid patient selected.';
                        break;
                    case 'invalid_doctor':
                        $error_message = 'Invalid doctor selected.';
                        break;
                    case 'invalid_treatment':
                        $error_message = 'Invalid treatment selected.';
                        break;
                    case 'booking_failed':
                        $error_message = 'Failed to book appointment. Please try again.';
                        break;
                    case 'database_error':
                        $error_message = 'Database error occurred. Please contact administrator.';
                        break;
                    case 'invalid_request':
                        $error_message = 'Invalid request method.';
                        break;
                    default:
                        $error_message = 'An unknown error occurred.';
                }

                echo '<div class="alert alert-error">
                        <span class="alert-icon">✕</span>
                        <span>' . htmlspecialchars($error_message) . '</span>
                      </div>';
            }
            ?>

            <form action="book_appointment_process.php" method="POST" onsubmit="return validateForm()">
                <div class="form-group">
                    <label class="form-label" for="patient">Select Patient</label>
                    <select id="patient" name="patient_id" class="form-input" required>
                        <option value="">-- Choose Patient --</option>
                        <?php
                        require '../db.php';
                        $patients = $conn->query("SELECT id, fullname, email FROM users WHERE role = 'patient' ORDER BY fullname ASC");
                        while ($row = $patients->fetch_assoc()) {
                            $selected = (isset($_GET['patient_id']) && $_GET['patient_id'] == $row['id']) ? 'selected' : '';
                            echo "<option value=\"{$row['id']}\" $selected>{$row['fullname']} ({$row['email']})</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="doctor">Select Doctor</label>
                    <select id="doctor" name="doctor_id" class="form-input" required>
                        <option value="">-- Choose Doctor --</option>
                        <?php
                        $doctors = $conn->query("SELECT id, fullname, email FROM users WHERE role = 'doctor' ORDER BY fullname ASC");
                        while ($row = $doctors->fetch_assoc()) {
                            $selected = (isset($_GET['doctor_id']) && $_GET['doctor_id'] == $row['id']) ? 'selected' : '';
                            echo "<option value=\"{$row['id']}\" $selected>{$row['fullname']} ({$row['email']})</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="treatment">Select Treatment</label>
                    <select id="treatment" name="treatment_id" class="form-input" required>
                        <option value="">-- Choose Treatment --</option>
                        <?php
                        $treatments = $conn->query("SELECT id, treatment_name, session_name FROM treatments WHERE is_active = 1 ORDER BY session_name, treatment_name");
                        $grouped = [];

                        while ($row = $treatments->fetch_assoc()) {
                            $grouped[$row['session_name']][] = $row;
                        }

                        foreach ($grouped as $session => $items) {
                            echo "<optgroup label=\"" . htmlspecialchars($session) . "\">";
                            foreach ($items as $t) {
                                $selected = (isset($_GET['treatment_id']) && $_GET['treatment_id'] == $t['id']) ? 'selected' : '';
                                echo "<option value=\"{$t['id']}\" $selected>" . htmlspecialchars($t['treatment_name']) . "</option>";
                            }
                            echo "</optgroup>";
                        }
                        ?>
                    </select>

                </div>

                <div class="form-group">
                    <label class="form-label" for="date">Appointment Date</label>
                    <input type="date" id="date" name="date" class="form-input"
                        min="<?php echo date('Y-m-d'); ?>"
                        value="<?php echo isset($_GET['date']) ? htmlspecialchars($_GET['date']) : ''; ?>"
                        required>
                    <small style="color: #666; font-size: 12px;">Select a date from today onwards</small>
                </div>

                <div class="form-group">
                    <label class="form-label" for="time">Appointment Time</label>
                    <select id="time" name="time" class="form-input" required>
                        <option value="">-- Choose Time --</option>
                        <?php
                        $start = strtotime("08:00");
                        $end = strtotime("18:00");
                        $selected_time = isset($_GET['time']) ? $_GET['time'] : '';
                        while ($start < $end) {
                            $timeSlot = date("H:i", $start);
                            $timeDisplay = date("h:i A", $start);
                            $selected = ($selected_time == $timeSlot) ? 'selected' : '';
                            echo "<option value=\"$timeSlot\" $selected>$timeDisplay</option>";
                            $start = strtotime("+30 minutes", $start);
                        }
                        ?>
                    </select>
                    <small style="color: #666; font-size: 12px;">Available slots: 8:00 AM - 6:00 PM</small>
                </div>

                <div class="form-group">
                    <label class="form-label" for="purpose">Purpose / Reason for Visit (Optional)</label>
                    <textarea id="purpose" name="purpose" class="form-input" rows="4"
                        placeholder="Describe the reason for this appointment (optional)..."><?php echo isset($_GET['purpose']) ? htmlspecialchars($_GET['purpose']) : ''; ?></textarea>
                    <small style="color: #666; font-size: 12px;">Optional field - you can leave this blank</small>
                </div>

                <button type="submit" class="submit-btn">Book Appointment</button>
            </form>
        </div>
    </main>

    <script>
        function validateForm() {
            const date = document.getElementById('date').value;
            const today = new Date().toISOString().split('T')[0];

            // Check if date is in the past
            if (date < today) {
                alert('Please select a date from today onwards.');
                return false;
            }

            return true;
        }

        // Auto-hide success/error messages after 5 seconds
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

    <?php $conn->close(); ?>
</body>

</html>