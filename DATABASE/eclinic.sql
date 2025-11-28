-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 02, 2025 at 05:50 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `eclinic`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `treatment_id` int(11) DEFAULT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `purpose` text NOT NULL,
  `note` text DEFAULT NULL,
  `status` enum('complete','cancelled','reschedule') NOT NULL DEFAULT 'reschedule'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `patient_id`, `doctor_id`, `treatment_id`, `date`, `time`, `purpose`, `note`, `status`) VALUES
(1, 10, 11, NULL, '2025-01-18', '11:00:00', 'yuigyiughui', NULL, 'cancelled'),
(6, 12, 6, NULL, '2025-01-20', '10:00:00', 'Flu', NULL, 'reschedule'),
(7, 10, 11, NULL, '2024-10-15', '09:00:00', 'General Checkup', NULL, 'complete'),
(8, 12, 6, NULL, '2024-10-20', '10:30:00', 'Follow-up', NULL, 'reschedule'),
(10, 10, 6, NULL, '2024-11-12', '11:30:00', 'Flu Symptoms', NULL, 'cancelled'),
(11, 12, 11, NULL, '2024-11-20', '16:00:00', 'Skin Rash', NULL, 'reschedule'),
(13, 13, 11, NULL, '2024-12-18', '15:00:00', 'Regular Checkup', NULL, 'cancelled'),
(14, 12, 6, NULL, '2025-01-02', '10:00:00', 'Allergy', NULL, 'reschedule'),
(15, 10, 11, NULL, '2025-01-05', '13:30:00', 'Headache', NULL, 'complete'),
(17, 12, 11, NULL, '2025-01-10', '12:15:00', 'Vaccination', NULL, 'complete'),
(18, 13, 6, NULL, '2025-01-12', '09:30:00', 'Throat Infection', NULL, 'reschedule'),
(19, 10, 11, NULL, '2025-01-15', '11:00:00', 'Routine Checkup', NULL, 'complete'),
(21, 12, 11, NULL, '2025-01-19', '10:30:00', 'Follow-up', NULL, 'reschedule'),
(22, 17, 18, NULL, '2025-09-30', '10:00:00', 'scaling', NULL, 'complete'),
(23, 19, 18, NULL, '2025-09-30', '09:30:00', 'check', NULL, 'reschedule'),
(24, 17, 18, NULL, '2025-09-30', '10:30:00', 'check', NULL, 'cancelled'),
(25, 22, 6, NULL, '2025-10-03', '10:00:00', 'tst', NULL, 'reschedule'),
(26, 22, 15, NULL, '2025-10-25', '17:30:00', 'test2', NULL, 'cancelled'),
(27, 22, 11, NULL, '2025-10-29', '08:00:00', 'test', NULL, 'cancelled'),
(28, 22, 6, 13, '2025-10-04', '08:30:00', '123', NULL, 'reschedule'),
(29, 22, 6, 13, '2025-10-04', '09:00:00', 'test', NULL, 'reschedule'),
(30, 22, 6, 13, '2025-10-04', '11:30:00', 'test', NULL, 'reschedule'),
(33, 26, 25, 7, '2025-10-02', '10:00:00', 'scaling', NULL, 'complete'),
(34, 13, 25, 12, '2025-10-04', '16:00:00', 'hahahaasdasdasda', NULL, 'complete'),
(35, 13, 25, 13, '2025-10-03', '15:00:00', 'hahahahhahahahahahah', NULL, 'complete'),
(37, 13, 25, 13, '2025-10-03', '16:30:00', '', NULL, 'complete'),
(38, 22, 6, 13, '2025-10-03', '10:30:00', '', NULL, 'reschedule');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(1, 'asdasd', 'asdasd@gmail.com', 'asdasd', 'asdasd', '2025-01-19 02:27:42');

-- --------------------------------------------------------

--
-- Table structure for table `medical_notes`
--

CREATE TABLE `medical_notes` (
  `id` int(11) NOT NULL,
  `appointment_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `notes` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medical_notes`
--

INSERT INTO `medical_notes` (`id`, `appointment_id`, `patient_id`, `doctor_id`, `notes`, `created_at`, `updated_at`) VALUES
(6, 1, 10, 6, '123', '2025-01-19 09:12:55', '2025-01-19 09:12:55'),
(7, 6, 12, 6, 'need to eat healthy', '2025-01-19 09:37:57', '2025-01-19 09:37:57'),
(8, 1, 10, 6, '123', '2025-01-19 09:45:08', '2025-01-19 09:45:08'),
(9, 22, 17, 18, 'come again at 1/sept', '2025-09-29 16:11:38', '2025-09-29 16:11:38');

-- --------------------------------------------------------

--
-- Table structure for table `treatments`
--

CREATE TABLE `treatments` (
  `id` int(11) NOT NULL,
  `treatment_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `duration` int(11) DEFAULT NULL COMMENT 'Duration in minutes',
  `price` decimal(10,2) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `treatments`
--

INSERT INTO `treatments` (`id`, `treatment_name`, `description`, `duration`, `price`, `is_active`, `created_at`) VALUES
(1, 'General Consultation', 'Basic health consultation and checkup', 30, 50.00, 1, '2025-09-30 16:38:00'),
(2, 'Blood Test', 'Complete blood count and analysis', 15, 80.00, 1, '2025-09-30 16:38:00'),
(3, 'X-Ray', 'Digital X-ray imaging', 20, 120.00, 1, '2025-09-30 16:38:00'),
(4, 'Vaccination', 'Various vaccination services', 10, 40.00, 1, '2025-09-30 16:38:00'),
(5, 'Diabetes Management', 'Diabetes consultation and management', 45, 100.00, 1, '2025-09-30 16:38:00'),
(6, 'Physical Therapy', 'Rehabilitation and physical therapy', 60, 150.00, 1, '2025-09-30 16:38:00'),
(7, 'Dental Scaling', 'Professional teeth cleaning', 45, 80.00, 1, '2025-09-30 16:38:00'),
(8, 'Dental Checkup', 'Routine dental examination', 30, 60.00, 1, '2025-09-30 16:38:00'),
(9, 'Tooth Extraction', 'Tooth removal procedure', 30, 100.00, 1, '2025-09-30 16:38:00'),
(10, 'ECG Test', 'Electrocardiogram test', 20, 70.00, 1, '2025-09-30 16:38:00'),
(11, 'Ultrasound', 'Ultrasound imaging', 30, 100.00, 1, '2025-09-30 16:38:00'),
(12, 'Blood Pressure Monitoring', 'Blood pressure check and monitoring', 15, 30.00, 1, '2025-09-30 16:38:00'),
(13, 'Allergy Testing', 'Comprehensive allergy testing', 30, 90.00, 1, '2025-09-30 16:38:00'),
(14, 'Health Screening', 'Full body health screening', 60, 200.00, 1, '2025-09-30 16:38:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `role` enum('doctor','admin','patient') NOT NULL DEFAULT 'patient'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `password`, `created_at`, `role`) VALUES
(5, 'Admin User', 'admin@mail.com', '$2y$10$6cTsThYq7fbn.ga7h.zg5udeEmOZCyAdtbP64491OfF3rjFDew/kW', '2024-09-03 21:48:34', 'admin'),
(6, 'Doctor1 User', 'doctor@mail.com', '$2y$10$liXnr5xiZtcIxb85H2YpsefRR95nWSkutR1cDCD0.bKFuMXafGI5i', '2025-01-18 21:48:34', 'doctor'),
(10, 'test', 'test@mail.com', '$2y$10$/7BnT5bt65Kz7gXyo.3x1.cNdDT9StjbHyNlmUeA7Azk3RWP9H5v.', '2024-11-13 23:54:46', 'patient'),
(11, 'doctortest', 'testt@gmail.com', '$2y$10$nNVM1Fftg3O/RYdIzuh7EuIU0TGCJaK.abeADGTMi5viLlhxSvL4G', '2024-12-15 23:55:05', 'doctor'),
(12, 'Ciken', 'nayrakhansrk@gmail.con', '$2y$10$teV4eKUWx6NrKxI2OI0fv.qx7O9AJdTw4H1HTdcmRlty99gjO3hd6', '2024-10-27 11:58:32', 'patient'),
(13, 'Aaa', 'patient@gmail.com', '$2y$10$hpa5hjvWK6/fRuP15JgBQ.bCuLSa3mphVFxT.l4//lXJRwL31Dtky', '2024-11-15 14:57:18', 'patient'),
(15, 'testt', 'testmg@gmail.com', '$2y$10$nTwMEO.k9Ybx12ps3RpKX.ExK7JW3RxJ82uw07VNwlTqeo/hlowVu', '2025-09-29 23:42:23', 'doctor'),
(17, 'mtest', 'mtest@gmail.com', '$2y$10$A42vK/8eE4RNeRQmlUZpReLMgDeAd.AQZ29mUVP3JZj4OybBjXDwe', '2025-09-29 23:57:01', 'patient'),
(18, 'mdoctor', 'mdoc@gmail.com', '$2y$10$Aow4vl/gUXBGcQWOoI.ZBun5uEeT2py927LGzx3zT/boCXtKVluZe', '2025-09-29 23:58:37', 'doctor'),
(19, 'mtest2', 'mtest2@gmail.com', '$2y$10$pqpaaWz4g.vUYwW4DqC7P.OqUmId78LbfPnrBkhJCrSf07Z.6Exjq', '2025-09-30 00:19:35', 'patient'),
(22, 'haziq najmi', 'devtest@gmail.com', '$2y$10$De2WYJhIq60EiMVRUzvkbePg1vqkg0tOrIP81B3NL4Qp.rJ9X4T3W', '2025-10-01 00:23:38', 'patient'),
(25, 'dina', 'docdina@gmail.com', '$2y$10$/F5rO8SD35k8yj7lKzWM4uvm4PhzETMbBTQob4IVxvoY3xCSZ1gU6', '2025-10-01 22:30:18', 'doctor'),
(26, 'pt1', 'pt1@gmail.com', '$2y$10$7mu9a9kfQmviUnFTEr4/c.XugLXF5m6qCWpoHDpOO0Hoj.IrcJjg.', '2025-10-01 22:31:05', 'patient'),
(27, 'test1', 'test11@gmail.com', '$2y$10$x8gl.RHvqwIcDMX76s4TC.RSXhMi3/xWMtvD7EAwMbPDZ9qIZgTmm', '2025-10-01 23:41:38', 'patient');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `treatment_id` (`treatment_id`),
  ADD KEY `appointments_ibfk_1` (`patient_id`),
  ADD KEY `appointments_ibfk_2` (`doctor_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `medical_notes`
--
ALTER TABLE `medical_notes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `medical_notes_ibfk_1` (`appointment_id`),
  ADD KEY `medical_notes_ibfk_2` (`patient_id`),
  ADD KEY `medical_notes_ibfk_3` (`doctor_id`);

--
-- Indexes for table `treatments`
--
ALTER TABLE `treatments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `medical_notes`
--
ALTER TABLE `medical_notes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `treatments`
--
ALTER TABLE `treatments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_3` FOREIGN KEY (`treatment_id`) REFERENCES `treatments` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `medical_notes`
--
ALTER TABLE `medical_notes`
  ADD CONSTRAINT `medical_notes_ibfk_1` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `medical_notes_ibfk_2` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `medical_notes_ibfk_3` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
