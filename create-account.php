<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role']; // 'patient', 'doctor', 'admin'

    // Tentukan status ikut role
    $status = ($role === 'patient') ? 'pending' : 'active';

    $stmt = $conn->prepare("INSERT INTO users (fullname, email, password, role, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $fullname, $email, $password, $role, $status);

    if ($stmt->execute()) {
        // Redirect atau hantar emel pengesahan jika patient
        if ($role === 'patient') {
            // Hantar emel pengesahan seperti biasa
        }
        echo "Akaun berjaya didaftarkan.";
    } else {
        echo "Ralat semasa mendaftar.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - eclinic</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
            background: #d4b782;
        }

        .navbar {
            background: white;
            padding: 15px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 20px 80px rgba(151, 95, 62, 0.84);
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
            background: #925e40ff;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            flex: 1;
            padding: 20px;
        }

        .form-card {
            background: #fefefec2;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 1px 10px #92674eff;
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
            background: #92674eff;
            color: white;
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            margin-bottom: 20px;
        }

        .submit-btn:hover {
            background: #925e40ff;
        }

        .login-link {
            text-align: center;
            color: #666;
        }

        .login-link a {
            color: #92674eff;
            text-decoration: none;
        }

        .error {
            color: #dc2626;
            font-size: 14px;
            margin-top: 5px;
        }

        .swal-rounded {
            border-radius: 20px !important;
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <a href="#" class="logo">
            <img class="h-8 w-auto" src="assets/images/swc2.png" alt="eclinic" style="width: 200px; height: auto;">
        </a>
        <div class="nav-links">
            <a href="index.php">HOME</a>
            <a href="about.php">ABOUT</a>
            <a href="contact.php">CONTACT</a>
        </div>
        <a href="login.php" class="create-account-btn">Login</a>
    </nav>

    <div class="container">
        <div class="form-card">
            <h2 class="form-title">Create Account</h2>

            <?php if (isset($_GET['error'])): ?>
                <div class="error"><?php echo htmlspecialchars($_GET['error']); ?></div>
            <?php endif; ?>

            <form action="register_process.php" method="POST">
                <div class="form-group">
                    <label for="fullname">Full Name</label>
                    <input type="text" id="fullname" name="fullname" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <input type="hidden" name="role" value="patient">

                <button type="submit" class="submit-btn">Create account</button>

                <p class="login-link">
                    Already have an account? <a href="login.php">Login here</a>
                </p>
            </form>
        </div>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <script>
            window.onload = function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: "<?php echo htmlspecialchars($_GET['success']); ?>",
                    confirmButtonColor: '#92674eff',
                    customClass: {
                        popup: 'swal-rounded'
                    }
                }).then(() => {
                    // Padam ?success dari URL supaya tak muncul semula bila refresh
                    if (window.history.replaceState) {
                        const url = new URL(window.location);
                        url.searchParams.delete('success');
                        window.history.replaceState({}, document.title, url.pathname);
                    }
                });
            };
        </script>
    <?php endif; ?>
</body>

</html>