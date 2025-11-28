<?php
session_start();
require '../db.php';

// Fetch the logged-in patient's ID
$patient_id = $_SESSION['user_id'];

// Fetch appointments for the logged-in patient with treatment and doctor notes
$appointments_query = "
    SELECT 
        a.id,
        u.fullname AS doctor,
        CONCAT(a.date, ' ', a.time) AS datetime,
        a.purpose,
        a.status,
        t.treatment_name,
        GROUP_CONCAT(mn.notes SEPARATOR '\n---\n') AS doctor_notes
    FROM appointments a
    JOIN users u ON a.doctor_id = u.id
    LEFT JOIN treatments t ON a.treatment_id = t.id
    LEFT JOIN medical_notes mn ON a.id = mn.appointment_id
    WHERE a.patient_id = ?
    GROUP BY a.id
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
    <title>My Appointments - EClinic</title>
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

        /* Sidebar styles */
        .sidebar {
            width: 250px;
            background: white;
            padding: 20px;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-direction: column;
        }

        /* Main content styles */
        .main-content {
            flex: 1;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .appointments-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .appointments-table th,
        .appointments-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .appointments-table th {
            background: #4F46E5;
            color: white;
            font-weight: 500;
        }

        .appointments-table tr:hover {
            background: #f9fafb;
        }

        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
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

        .action-btn {
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 12px;
            margin-right: 4px;
            color: white;
            border: none;
            cursor: pointer;
        }

        .view-notes-btn {
            background: #17a2b8;
        }

        .cancel-action-btn {
            background: #dc3545;
        }

        .book-btn {
            background: #4F46E5;
            color: white;
            padding: 12px 24px;
            border-radius: 6px;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 20px;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        /* Modal styles */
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

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }

        .form-group select,
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }

        .modal-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }

        .modal-btn {
            padding: 10px 20px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .submit-btn {
            background: #4F46E5;
            color: white;
        }

        .cancel-btn {
            background: #dc3545;
            color: white;
        }

        .time-slot-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .time-slot-container button {
            padding: 10px 15px;
            border: 2px solid #ddd;
            border-radius: 4px;
            cursor: pointer;
            background: #4F46E5;
            color: white;
            font-size: 14px;
            transition: all 0.3s;
        }

        .time-slot-container button:hover:not(:disabled) {
            transform: scale(1.05);
        }

        .time-slot-container button:disabled {
            background: #dc3545;
            cursor: not-allowed;
            opacity: 0.6;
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

        /* Notes modal */
        .notes-content {
            white-space: pre-wrap;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 4px;
            border-left: 4px solid #4F46E5;
            max-height: 300px;
            overflow-y: auto;
            font-family: 'Courier New', monospace;
            font-size: 14px;
        }

        .no-notes {
            color: #999;
            font-style: italic;
            text-align: center;
            padding: 20px;
        }
    </style>
</head>

<body>
    <main class="main-content">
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
                            <td><?php echo htmlspecialchars($appointment['treatment_name'] ?? 'N/A'); ?></td>
                            <td><?php echo date('M d, Y h:i A', strtotime($appointment['datetime'])); ?></td>
                            <td><?php echo htmlspecialchars($appointment['purpose']); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo htmlspecialchars($appointment['status']); ?>">
                                    <?php 
                                    // Display "Pending" for reschedule status
                                    echo $appointment['status'] === 'reschedule' ? 'Pending' : ucfirst($appointment['status']); 
                                    ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($appointment['doctor_notes']): ?>
                                    <button class="action-btn view-notes-btn" 
                                            onclick="viewNotes(<?php echo htmlspecialchars(json_encode($appointment['doctor_notes'])); ?>)">
                                        View Notes
                                    </button>
                                <?php endif; ?>
                                
                                <?php if ($appointment['status'] === 'reschedule'): ?>
                                    <button class="action-btn cancel-action-btn"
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
                        <label for="purpose">Purpose of Visit</label>
                        <textarea name="purpose" id="purpose" rows="3" required></textarea>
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
        // Check for success parameter on page load and load treatments
        window.addEventListener('DOMContentLoaded', function() {
            // Load all treatments on page load
            loadTreatments();
            
            // Check for success message
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('success') === 'booked') {
                showSuccessPopup();
                // Clean URL without reloading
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
            location.reload(); // Reload to show the new appointment
        }

        function openBookingModal() {
            document.getElementById('bookingModal').style.display = 'flex';
        }

        function closeBookingModal() {
            document.getElementById('bookingModal').style.display = 'none';
            document.getElementById('bookingModal').querySelector('form').reset();
            document.getElementById('time-slots').innerHTML = '<p>Select a doctor and date to view available times.</p>';
            document.getElementById('selected-time').value = '';
            loadTreatments(); // Reload treatments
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

                    data.forEach(treatment => {
                        const option = document.createElement('option');
                        option.value = treatment.id;
                        option.textContent = treatment.treatment_name;
                        treatmentSelect.appendChild(option);
                    });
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
                        button.disabled = !slot.available;

                        if (slot.available) {
                            button.onclick = function () {
                                document.getElementById('selected-time').value = slot.time;
                                document.querySelectorAll('.time-slot-container button').forEach(btn => {
                                    btn.classList.remove('selected');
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
                    body: JSON.stringify({ id: appointmentId, status: 'cancelled' }),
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
            notesDisplay.textContent = notes || 'No notes available';
            document.getElementById('notesModal').style.display = 'flex';
        }

        function closeNotesModal() {
            document.getElementById('notesModal').style.display = 'none';
        }

        // Close modals when clicking outside
        window.onclick = function (event) {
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