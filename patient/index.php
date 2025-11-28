<?php
session_start();
require '../db.php';

// Fetch the logged-in patient's ID
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

$patient_id = $_SESSION['user_id'];

// Fetch appointments for the logged-in patient with treatment and doctor notes from appointments table
$appointments_query = "
    SELECT 
        a.id,
        u.fullname AS doctor,
        CONCAT(a.date, ' ', a.time) AS datetime,
        a.purpose,
        a.status,
        a.note AS doctor_notes,
        t.treatment_name
    FROM appointments a
    JOIN users u ON a.doctor_id = u.id
    LEFT JOIN treatments t ON a.treatment_id = t.id
    WHERE a.patient_id = ?
    ORDER BY a.date DESC, a.time DESC";

$stmt = $conn->prepare($appointments_query);
$stmt->bind_param('i', $patient_id);
$stmt->execute();
$appointments = $stmt->get_result();

// Fetch doctors for the booking modal dropdown
$doctors_query = "SELECT id, fullname FROM users WHERE role = 'doctor'";
$doctors = $conn->query($doctors_query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard - EClinic</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .modal-content {
            background: white;
            padding: 25px;
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .time-slot-container button.selected {
            background: #28a745 !important;
            border-color: #28a745;
            box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.3);
        }

        /* Success popup */
        .success-popup {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            z-index: 2000;
            text-align: center;
            min-width: 300px;
        }

        .success-popup.show {
            display: block;
            animation: slideIn 0.3s ease-out;
        }

        .success-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1999;
        }

        .success-overlay.show {
            display: block;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translate(-50%, -60%);
            }

            to {
                opacity: 1;
                transform: translate(-50%, -50%);
            }
        }

        .success-popup h3 {
            color: #28a745;
            margin-bottom: 15px;
            font-size: 24px;
        }

        .success-popup p {
            color: #666;
            margin-bottom: 20px;
        }

        .success-popup button {
            background: #4F46E5;
            color: white;
            padding: 10px 25px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }

        .view-notes-btn {
            background: #92674ee8;
            padding: 6px 12px;
            border-radius: 4px;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 12px;
            margin-right: 4px;
        }

        .view-notes-btn:hover {
            background: #92674eff;
        }

        .notes-content {
            white-space: pre-wrap;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 4px;
            border-left: 4px solid #4F46E5;
            max-height: 300px;
            overflow-y: auto;
            font-size: 14px;
            line-height: 1.6;
            color: #333;
        }

        .no-notes {
            text-align: center;
            color: #999;
            font-style: italic;
            padding: 20px;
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
            <span class="patient-badge">Patient</span>
        </div>

        <nav class="nav-links">
            <a href="index.php" class="nav-link active">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Dashboard
            </a>
        </nav>
    </aside>

    <main class="main-content">
        <div class="top-bar">
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>

        <h1>My Appointments</h1>

        <button class="book-btn" onclick="openBookingModal()">Book New Appointment</button>

        <table class="appointments-table">
            <thead>
                <tr>
                    <th>Doctor</th>
                    <th>Treatment</th>
                    <th>Date & Time</th>
                    <th>Purpose</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($appointments->num_rows > 0): ?>
                    <?php while ($appointment = $appointments->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($appointment['doctor']); ?></td>
                            <td><?php echo htmlspecialchars($appointment['treatment_name'] ?? 'General Consultation'); ?></td>
                            <td><?php echo date('M d, Y h:i A', strtotime($appointment['datetime'])); ?></td>
                            <td><?php echo htmlspecialchars($appointment['purpose']); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo htmlspecialchars($appointment['status']); ?>">
                                    <?php
                                    echo $appointment['status'] === 'reschedule' ? 'Pending' : ucfirst($appointment['status']);
                                    ?>
                                </span>
                            </td>
                            <td>
                                <?php if (!empty($appointment['doctor_notes'])): ?>
                                    <button class="action-btn view-notes-btn"
                                        onclick="viewNotes(<?php echo htmlspecialchars(json_encode($appointment['doctor_notes'])); ?>)">
                                        View Notes
                                    </button>
                                <?php endif; ?>

                                <?php if ($appointment['status'] === 'reschedule'): ?>
                                    <button class="action-btn delete-btn"
                                        onclick="cancelAppointment(<?php echo $appointment['id']; ?>)">
                                        Cancel
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center;">No appointments found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Booking Modal -->
        <div id="bookingModal" class="modal">
            <div class="modal-content">
                <h2>Book New Appointment</h2>
                <form action="process_appointment.php" method="POST">
                    <div class="form-group">
                        <label for="doctor">Select Doctor</label>
                        <select name="doctor_id" id="doctor" required onchange="updateTimeSlots()">
                            <option value="">Select Doctor</option>
                            <?php while ($doctor = $doctors->fetch_assoc()): ?>
                                <option value="<?php echo $doctor['id']; ?>">
                                    <?php echo htmlspecialchars($doctor['fullname']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="treatment">Select Treatment</label>
                        <select name="treatment_id" id="treatment" required>
                            <option value="">Loading treatments...</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="date">Select Date</label>
                        <input type="date" id="date" name="date" required min="<?php echo date('Y-m-d'); ?>"
                            onchange="updateTimeSlots()">
                    </div>

                    <div class="form-group">
                        <label>Select Time</label>
                        <div id="time-slots" class="time-slot-container">
                            <p>Select a doctor and date to view available times.</p>
                        </div>
                    </div>

                    <input type="hidden" id="selected-time" name="time">

                    <div class="form-group">
                        <label for="purpose">Purpose of Visit (Optional)</label>
                        <textarea name="purpose" id="purpose" rows="3"
                            placeholder="Optional - describe the reason for your visit"></textarea>
                    </div>

                    <div class="modal-buttons">
                        <button type="button" class="modal-btn cancel-btn" onclick="closeBookingModal()">Cancel</button>
                        <button type="submit" class="modal-btn submit-btn">Book Appointment</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Doctor Notes Modal -->
        <div id="notesModal" class="modal">
            <div class="modal-content">
                <h2>Doctor's Notes</h2>
                <div id="notes-display" class="notes-content"></div>
                <div class="modal-buttons">
                    <button type="button" class="modal-btn cancel-btn" onclick="closeNotesModal()">Close</button>
                </div>
            </div>
        </div>

        <!-- Success Popup Overlay -->
        <div id="successOverlay" class="success-overlay"></div>

        <!-- Success Popup -->
        <div id="successPopup" class="success-popup">
            <h3>✓ Success!</h3>
            <p>Your appointment has been booked successfully.</p>
            <button onclick="closeSuccessPopup()">OK</button>
        </div>
    </main>

    <script>
        window.addEventListener('DOMContentLoaded', function() {
            loadTreatments();

            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('success') === 'booked') {
                showSuccessPopup();
                const cleanUrl = window.location.protocol + "//" + window.location.host + window.location.pathname;
                window.history.replaceState({}, document.title, cleanUrl);
            }
        });

        function showSuccessPopup() {
            document.getElementById('successOverlay').classList.add('show');
            document.getElementById('successPopup').classList.add('show');
        }

        function closeSuccessPopup() {
            document.getElementById('successOverlay').classList.remove('show');
            document.getElementById('successPopup').classList.remove('show');
            location.reload();
        }

        function openBookingModal() {
            document.getElementById('bookingModal').style.display = 'flex';
        }

        function closeBookingModal() {
            document.getElementById('bookingModal').style.display = 'none';
            document.getElementById('bookingModal').querySelector('form').reset();
            document.getElementById('time-slots').innerHTML = '<p>Select a doctor and date to view available times.</p>';
            document.getElementById('selected-time').value = '';
            loadTreatments();
        }

        function loadTreatments() {
            const treatmentSelect = document.getElementById('treatment');
            treatmentSelect.disabled = true;
            treatmentSelect.innerHTML = '<option value="">Loading treatments...</option>';

            fetch('get_treatments.php')
                .then(response => response.json())
                .then(data => {
                    treatmentSelect.disabled = false;
                    treatmentSelect.innerHTML = '<option value="">Select Treatment</option>';

                    if (data.length === 0) {
                        treatmentSelect.innerHTML = '<option value="">No treatments available</option>';
                        return;
                    }

                    const grouped = {};
                    data.forEach(t => {
                        if (!grouped[t.session_name]) grouped[t.session_name] = [];
                        grouped[t.session_name].push(t);
                    });

                    for (const session in grouped) {
                        const optgroup = document.createElement('optgroup');
                        optgroup.label = session;

                        grouped[session].forEach(t => {
                            const option = document.createElement('option');
                            option.value = t.id;
                            option.textContent = t.treatment_name;
                            optgroup.appendChild(option);
                        });

                        treatmentSelect.appendChild(optgroup);
                    }
                })
                .catch(error => {
                    console.error('Error loading treatments:', error);
                    treatmentSelect.disabled = false;
                    treatmentSelect.innerHTML = '<option value="">Error loading treatments</option>';
                });
        }


        function updateTimeSlots() {
            const doctorId = document.getElementById('doctor').value;
            const date = document.getElementById('date').value;
            const timeSlotsContainer = document.getElementById('time-slots');

            timeSlotsContainer.innerHTML = '';
            document.getElementById('selected-time').value = '';

            if (!doctorId || !date) {
                timeSlotsContainer.innerHTML = '<p>Select a doctor and date to view available times.</p>';
                return;
            }

            fetch(`get_time_slots.php?doctor_id=${doctorId}&date=${date}`)
                .then(response => response.json())
                .then(data => {
                    if (data.length === 0) {
                        timeSlotsContainer.innerHTML = '<p>No available time slots for the selected date.</p>';
                        return;
                    }

                    data.forEach(slot => {
                        const button = document.createElement('button');
                        button.type = 'button';
                        button.textContent = slot.time;
                        button.style.padding = '10px';
                        button.style.border = '1px solid #ddd';
                        button.style.borderRadius = '4px';
                        button.style.cursor = 'pointer';
                        button.style.backgroundColor = slot.available ? '#4F46E5' : '#dc3545';
                        button.style.color = 'white';
                        button.style.transition = 'all 0.2s ease';
                        button.disabled = !slot.available;

                        if (slot.available) {
                            button.onclick = function() {
                                document.getElementById('selected-time').value = slot.time;
                                document.querySelectorAll('.time-slot-container button').forEach(btn => {
                                    btn.classList.remove('selected');
                                    if (!btn.disabled) {
                                        btn.style.backgroundColor = '#4F46E5';
                                    }
                                });
                                button.classList.add('selected');
                            };
                        }

                        timeSlotsContainer.appendChild(button);
                    });
                })
                .catch(error => {
                    console.error('Error fetching time slots:', error);
                    timeSlotsContainer.innerHTML = '<p>Unable to load time slots. Please try again later.</p>';
                });
        }

        function cancelAppointment(appointmentId) {
            if (confirm("Are you sure you want to cancel this appointment?")) {
                fetch(`update_status.php`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            id: appointmentId,
                            status: 'cancelled'
                        }),
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert("Appointment cancelled successfully.");
                            location.reload();
                        } else {
                            alert("Failed to cancel the appointment. Please try again.");
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert("An error occurred. Please try again.");
                    });
            }
        }

        function viewNotes(notes) {
            const notesDisplay = document.getElementById('notes-display');
            if (notes && notes.trim() !== '') {
                notesDisplay.innerHTML = notes.replace(/\n/g, '<br>');
            } else {
                notesDisplay.innerHTML = '<div class="no-notes">No notes available for this appointment.</div>';
            }
            document.getElementById('notesModal').style.display = 'flex';
        }

        function closeNotesModal() {
            document.getElementById('notesModal').style.display = 'none';
        }

        window.onclick = function(event) {
            const bookingModal = document.getElementById('bookingModal');
            const notesModal = document.getElementById('notesModal');

            if (event.target == bookingModal) {
                closeBookingModal();
            }
            if (event.target == notesModal) {
                closeNotesModal();
            }
        }
    </script>
</body>

</html>

<?php
$stmt->close();
$conn->close();
?>