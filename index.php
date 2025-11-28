<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smileworks.Co</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: #f5f5f5;
        }

        .navbar {
            background: white;
            padding: 15px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
            font-weight: bold;
            color: #4F46E5;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 30px;
        }

        .nav-links a {
            text-decoration: none;
            color: #92674eff;
        }

        .create-account-btn {
            background: #92674eff;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
        }

        .create-account-btn:hover {
            background: #925e40ff;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            flex: 1;
            padding: 20px;
        }

        .form-card {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }

        .form-title {
            font-size: 24px;
            color: #333;
            margin-bottom: 10px;
        }

        .form-subtitle {
            color: #666;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }

        .submit-btn {
            background: #4F46E5;
            color: white;
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            margin-bottom: 20px;
        }

        .login-link {
            text-align: center;
            color: #666;
        }

        .login-link a {
            color: #4F46E5;
            text-decoration: none;
        }

        .error {
            color: #dc2626;
            font-size: 14px;
            margin-top: 5px;
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="navbar">
        <a href="#" class="logo">
            <img class="h-8 w-auto" src="assets/images/swc2.png" alt="eclinic"
                style="width: 200px; height: auto;">
        </a>

        <div class="nav-links">
            <a href="index.php">HOME</a>
            <a href="about.php">ABOUT</a>
            <a href="contact.php">CONTACT</a>
        </div>
        <a href="login.php" class="create-account-btn">Login</a>
    </nav>

    <!-- Hero Section -->
    <div style="background-color: #d4b782; color: white; padding: 16px; box-shadow: inset 0 20px 80px rgba(151, 95, 62, 0.84);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                <div>
                    <h2 class="text-6xl font-bold mb-4">Welcome To<br>Smileworks & Co.</h2>
                    <h1 class="text-3xl font-bold mb-3">Dental Clinic</h1>
                    <p class="mb-6">Simply browse through our extensive list of trusted doctors, schedule your
                        appointment hassle-free.</p>
                    <div class="flex items-center space-x-4 mb-6">
                        <div class="flex -space-x-2">
                            <img class="h-8 w-8 rounded-full ring-2 ring-white" src="assets/images/doctor1.jpg" alt="">
                            <img class="h-8 w-8 rounded-full ring-2 ring-white" src="assets/images/doctor2.jpg" alt="">
                            <img class="h-8 w-8 rounded-full ring-2 ring-white" src="assets/images/doctor3.webp" alt="">
                        </div>
                    </div>
                    <a href="patient/index.php"
                        style="display: inline-block; padding: 12px 24px; border-radius: 6px; font-size: 16px; font-weight: 500; color: #975e3e; background-color: #ffffff; text-decoration: none; border: 1px solid transparent;"
                            onmouseover="this.style.backgroundColor='#92674eff'; this.style.color='#ffffff';"
                         onmouseout="this.style.backgroundColor='#ffffff'; this.style.color='#92674eff';">
                     Book appointment →
                    </a>
                </div>
                <div class="hidden md:block">
                    <!-- Hero image would go here -->
                </div>
            </div>
        </div>
    </div>

    <!-- Specialties Section -->
    <div style="max-width: 1280px; margin: 0 auto; padding-left: 1rem; padding-right: 1rem; padding-top: 4rem; padding-bottom: 4rem;">
    <h2 style="font-size: 1.875rem; font-weight: bold; text-align: center; margin-bottom: 0.5rem; color: #92674eff;">
        Find by Speciality
    </h2>
    <p style="color: #92674eff; text-align: center; margin-bottom: 3rem; font-size: 1.125rem;">
        Simply browse through our extensive list of trusted doctors, schedule your appointment hassle-free.
    </p>

    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem;">
        <!-- Content here -->
    </div>
</div>

    <script>
        document.getElementById('specialty').addEventListener('change', function () {
            const specialty_id = this.value;
            const doctor_select = document.getElementById('doctor');

            if (specialty_id) {
                fetch(`/api/doctors.php?specialty=${specialty_id}`)
                    .then(response => response.json())
                    .then(doctors => {
                        doctor_select.innerHTML = '<option value="">Select a doctor</option>';
                        doctors.forEach(doctor => {
                            doctor_select.innerHTML += `<option value="${doctor.id}">${doctor.name}</option>`;
                        });
                    });
            } else {
                doctor_select.innerHTML = '<option value="">First select a specialty</option>';
            }
        });
    </script>
</body>

</html>