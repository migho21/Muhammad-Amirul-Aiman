<?php
session_start();
// Check if user is logged in and is a doctor
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor') {
    header("Location: login.php");
    exit();
}

require_once '../db.php';

$doctor_id = $_SESSION['user_id'];
$success_message = '';
$error_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appointment_id = isset($_POST['appointment_id']) ? (int) $_POST['appointment_id'] : 0;
    $notes = trim($_POST['notes']);

    if ($appointment_id && !empty($notes)) {
        // Verify that the appointment exists and belongs to this doctor
        $verify_query = "SELECT id FROM appointments WHERE id = ? AND doctor_id = ?";
        $verify_stmt = $conn->prepare($verify_query);
        $verify_stmt->bind_param("ii", $appointment_id, $doctor_id);
        $verify_stmt->execute();
        $verify_result = $verify_stmt->get_result();

        if ($verify_result->num_rows > 0) {
            // Update appointment with notes
            $query = "UPDATE appointments SET note = ? WHERE id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("si", $notes, $appointment_id);

            if ($stmt->execute()) {
                $success_message = "Note added successfully!";
                // Clear form
                $_POST = array();
            } else {
                $error_message = "Error adding note. Please try again.";
            }
        } else {
            $error_message = "Invalid appointment selected. Please try again.";
        }
    } else {
        $error_message = "Please fill in all required fields.";
    }
}

// Fetch appointments for this doctor with patient information
$appointments_query = "SELECT 
    a.id as appointment_id,
    a.date as appointment_date,
    a.time as appointment_time,
    a.purpose,
    a.status,
    a.note,
    u.id as patient_id,
    u.fullname as patient_name,
    u.email as patient_email,
    t.treatment_name
FROM appointments a
INNER JOIN users u ON a.patient_id = u.id
LEFT JOIN treatments t ON a.treatment_id = t.id
WHERE a.doctor_id = ?
ORDER BY a.date DESC, a.time DESC";

$appointments_stmt = $conn->prepare($appointments_query);
$appointments_stmt->bind_param("i", $doctor_id);
$appointments_stmt->execute();
$appointments_result = $appointments_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Medical Notes - EClinic</title>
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
            border-radius: 8px;
            padding: 20px;
        }

        .form-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .page-title {
            margin-bottom: 20px;
            color: #333;
            font-size: 24px;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }

        .search-input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        .notes-textarea {
            width: 100%;
            min-height: 200px;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            resize: vertical;
        }

        .submit-btn {
            background: #4F46E5;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s ease;
        }

        .submit-btn:hover {
            background: #4338ca;
        }

        .submit-btn:disabled {
            background: #9ca3af;
            cursor: not-allowed;
        }

        .appointment-info {
            margin-top: 20px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            background-color: #f9fafb;
        }

        .appointment-info h3 {
            margin-top: 0;
            color: #374151;
            font-size: 1.1rem;
            margin-bottom: 10px;
        }

        .appointment-info p {
            margin: 8px 0;
            color: #4b5563;
        }

        .back-btn {
            display: inline-block;
            padding: 8px 16px;
            background: #6b7280;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .back-btn:hover {
            background: #4b5563;
        }

        .alert {
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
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
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .no-appointments {
            text-align: center;
            padding: 40px;
            color: #666;
        }

        // Dropdown Styles
        .appointment-dropdown {
            display: none;
            position: absolute;
            background: white;
            border: 1px solid #ddd;
            border-radius: 6px;
            max-height: 350px;
            overflow-y: auto;
            width: 100%;
            z-index: 1000;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-top: 4px;
        }

        .appointment-dropdown.show {
            display: block;
        }

        .appointment-option {
            padding: 12px;
            cursor: pointer;
            border-bottom: 1px solid #f0f0f0;
            transition: background 0.2s;
        }

        .appointment-option:hover {
            background: #f3f4f6;
        }

        .appointment-option:last-child {
            border-bottom: none;
        }

        .appointment-option .patient-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 4px;
        }

        .appointment-option .appointment-date {
            font-size: 14px;
            color: #4F46E5;
            margin-bottom: 4px;
        }

        .appointment-option .appointment-details {
            font-size: 13px;
            color: #666;
        }

        .status-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            margin-left: 8px;
        }

        .status-complete {
            background: #dcfce7;
            color: #166534;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-reschedule {
            background: #fef3c7;
            color: #92400e;
        }

        .no-results {
            padding: 12px;
            text-align: center;
            color: #999;
            font-style: italic;
        }

        .has-note-indicator {
            display: inline-block;
            padding: 2px 6px;
            background: #dbeafe;
            color: #1e40af;
            border-radius: 4px;
            font-size: 11px;
            margin-left: 8px;
        }*/
    </style>
</head>

<body>
    <aside class="sidebar">
        <div class="logo-section">
            <a href="#" class="logo">
                <img src="../assets/images/swc2.png" alt="EClinic" style="width: 130px; height: auto;">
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
            <a href="appointments.php" class="nav-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                Appointments
            </a>
            <a href="add_notess.php" class="nav-link active">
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
            <a href="patient_records.php" class="back-btn">← Back to Patient Records</a>

            <div class="form-container">
                <h1 class="page-title">Add Medical Notes to Appointment</h1>

                <?php if ($success_message): ?>
                    <div class="alert alert-success">
                        <?php echo htmlspecialchars($success_message); ?>
                    </div>
                <?php endif; ?>

                <?php if ($error_message): ?>
                    <div class="alert alert-error">
                        <?php echo htmlspecialchars($error_message); ?>
                    </div>
                <?php endif; ?>

                <?php if ($appointments_result->num_rows > 0): ?>
                    <form method="POST">
                        <div class="form-group">
                            <label for="appointment_search">Search Appointment (by patient name or date):</label>
                            <input type="text" id="appointment_search" class="search-input" 
                                   placeholder="Type patient name or date (e.g., John or 2025-10-02)..." 
                                   autocomplete="off">
                            <input type="hidden" name="appointment_id" id="appointment_id_hidden">
                            <div id="appointment_dropdown" class="appointment-dropdown"></div>
                        </div>

                        <div id="appointmentInfo" class="appointment-info" style="display: none;">
                            <h3>Selected Appointment Details</h3>
                            <div id="appointmentDetails"></div>
                        </div>

                        <div class="form-group">
                            <label for="notes">Medical Notes:</label>
                            <textarea name="notes" id="notes" class="notes-textarea" 
                                placeholder="Enter medical notes here..." required></textarea>
                        </div>

                        <button type="submit" class="submit-btn" id="submitBtn" disabled>Save Notes</button>
                    </form>
                <?php else: ?>
                    <div class="no-appointments">
                        <p>You don't have any appointments yet.</p>
                        <p><a href="appointments.php" style="color: #4F46E5;">View your appointments</a></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <script>
        // Build appointments data from PHP
        const appointments = [
            <?php 
            $appointments_result->data_seek(0);
            $appointment_array = [];
            while ($appointment = $appointments_result->fetch_assoc()): 
                $appointment_array[] = json_encode([
                    'appointment_id' => $appointment['appointment_id'],
                    'patient_id' => $appointment['patient_id'],
                    'patient_name' => $appointment['patient_name'],
                    'patient_email' => $appointment['patient_email'],
                    'appointment_date' => $appointment['appointment_date'],
                    'appointment_time' => $appointment['appointment_time'],
                    'purpose' => $appointment['purpose'],
                    'status' => $appointment['status'],
                    'treatment_name' => $appointment['treatment_name'],
                    'has_note' => !empty($appointment['note']),
                    'existing_note' => $appointment['note']
                ]);
            endwhile;
            echo implode(',', $appointment_array);
            ?>
        ];

        const searchInput = document.getElementById('appointment_search');
        const dropdown = document.getElementById('appointment_dropdown');
        const hiddenInput = document.getElementById('appointment_id_hidden');
        const appointmentInfo = document.getElementById('appointmentInfo');
        const appointmentDetails = document.getElementById('appointmentDetails');
        const notesTextarea = document.getElementById('notes');
        const submitBtn = document.getElementById('submitBtn');

        // Show dropdown when input is focused
        searchInput.addEventListener('focus', function() {
            renderDropdown('');
        });

        // Filter as user types
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            renderDropdown(searchTerm);
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.form-group')) {
                dropdown.classList.remove('show');
            }
        });

        function renderDropdown(searchTerm) {
            dropdown.innerHTML = '';
            
            const filtered = appointments.filter(apt => 
                apt.patient_name.toLowerCase().includes(searchTerm) ||
                apt.patient_email.toLowerCase().includes(searchTerm) ||
                apt.appointment_date.includes(searchTerm) ||
                apt.purpose.toLowerCase().includes(searchTerm)
            );

            if (filtered.length === 0) {
                dropdown.innerHTML = '<div class="no-results">No appointments found</div>';
            } else {
                filtered.forEach(apt => {
                    const option = document.createElement('div');
                    option.className = 'appointment-option';
                    
                    const statusClass = 'status-' + apt.status;
                    const statusText = apt.status.charAt(0).toUpperCase() + apt.status.slice(1);
                    const hasNoteIndicator = apt.has_note ? '<span class="has-note-indicator">Has Note</span>' : '';
                    
                    option.innerHTML = `
                        <div class="patient-name">
                            ${escapeHtml(apt.patient_name)}
                            <span class="status-badge ${statusClass}">${statusText}</span>
                            ${hasNoteIndicator}
                        </div>
                        <div class="appointment-date">
                            📅 ${formatDate(apt.appointment_date)} at ${formatTime(apt.appointment_time)}
                        </div>
                        <div class="appointment-details">
                            Purpose: ${escapeHtml(apt.purpose)}
                            ${apt.treatment_name ? ' | Treatment: ' + escapeHtml(apt.treatment_name) : ''}
                        </div>
                    `;
                    option.addEventListener('click', function() {
                        selectAppointment(apt);
                    });
                    dropdown.appendChild(option);
                });
            }

            dropdown.classList.add('show');
        }

        function selectAppointment(apt) {
            const displayText = `${apt.patient_name} - ${formatDate(apt.appointment_date)} ${formatTime(apt.appointment_time)}`;
            searchInput.value = displayText;
            hiddenInput.value = apt.appointment_id;
            dropdown.classList.remove('show');

            const statusClass = 'status-' + apt.status;
            const statusText = apt.status.charAt(0).toUpperCase() + apt.status.slice(1);

            appointmentDetails.innerHTML = `
                <p><strong>Patient:</strong> ${escapeHtml(apt.patient_name)}</p>
                <p><strong>Email:</strong> ${escapeHtml(apt.patient_email)}</p>
                <p><strong>Date & Time:</strong> ${formatDate(apt.appointment_date)} at ${formatTime(apt.appointment_time)}</p>
                <p><strong>Purpose:</strong> ${escapeHtml(apt.purpose)}</p>
                ${apt.treatment_name ? `<p><strong>Treatment:</strong> ${escapeHtml(apt.treatment_name)}</p>` : ''}
                <p><strong>Status:</strong> <span class="status-badge ${statusClass}">${statusText}</span></p>
                ${apt.has_note ? `<p style="margin-top:10px;padding:10px;background:#fef3c7;border-radius:4px;"><strong>⚠️ Existing Note:</strong><br>${escapeHtml(apt.existing_note)}</p>` : ''}
            `;
            
            appointmentInfo.style.display = 'block';
            submitBtn.disabled = false;
            
            // Pre-fill with existing note if available
            if (apt.has_note) {
                notesTextarea.value = apt.existing_note;
            } else {
                notesTextarea.value = '';
            }
            
            notesTextarea.focus();
        }

        function formatDate(dateStr) {
            const date = new Date(dateStr + 'T00:00:00');
            return date.toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
        }

        function formatTime(timeStr) {
            const [hours, minutes] = timeStr.split(':');
            const time = new Date();
            time.setHours(hours, minutes);
            return time.toLocaleTimeString('en-US', {
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Auto-hide success message after 3 seconds
        <?php if ($success_message): ?>
            setTimeout(() => {
                const alertSuccess = document.querySelector('.alert-success');
                if (alertSuccess) {
                    alertSuccess.style.transition = 'opacity 0.5s ease-out';
                    alertSuccess.style.opacity = '0';
                    setTimeout(() => {
                        alertSuccess.remove();
                        // Clear the form
                        searchInput.value = '';
                        hiddenInput.value = '';
                        notesTextarea.value = '';
                        appointmentInfo.style.display = 'none';
                        submitBtn.disabled = true;
                    }, 500);
                }
            }, 3000);
        <?php endif; ?>
    </script>
</body>

</html>

<?php
$appointments_stmt->close();
$conn->close();
?>