<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EClinic</title>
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

        .register-link {
            text-align: center;
            color: #666;
        }

        .register-link a {
            color: #92674eff;
            text-decoration: none;
        }
        

        .forgot-password {
            text-align: right;
            margin-bottom: 20px;
        }

        .forgot-password a {
            color: #92674eff;
            text-decoration: none;
            font-size: 14px;
        }

        /* Alert Popup Styles */
        .alert-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }

        .alert-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            max-width: 400px;
            width: 90%;
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .alert-icon {
            font-size: 30px;
        }

        .alert-icon.error {
            color: #dc2626;
        }

        .alert-title {
            font-size: 20px;
            font-weight: bold;
            color: #333;
        }

        .alert-message {
            color: #666;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .alert-button {
            background: #4F46E5;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }

        .alert-button:hover {
            background: #4338ca;
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <a href="#" class="logo">
            <img class="h-8 w-auto" src="assets/images/swc2.png" alt="EClinic"
                style="width: 200px; height: auto;">
        </a>
        <div class="nav-links">
            <a href="index.php">HOME</a>
            <a href="about.php">ABOUT</a>
            <a href="contact.php">CONTACT</a>
        </div>
        <a href="create-account.php" class="create-account-btn">Create account</a>
    </nav>

    <div class="container">
        <div class="form-card">
            <h2 class="form-title">Login</h2>
            <p class="form-subtitle">Welcome back! Please login to your account</p>

            <form action="login_process.php" method="POST">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="forgot-password">
                    <a href="forgot-password.php">Forgot password?</a>
                </div>

                <button type="submit" class="submit-btn">Login</button>

                <p class="register-link">
                    Don't have an account? <a href="create-account.php">Create account</a>
                </p>
            </form>
        </div>
    </div>

    <!-- Alert Popup -->
    <div class="alert-overlay" id="alertOverlay">
        <div class="alert-box">
            <div class="alert-header">
                <span class="alert-icon error">✕</span>
                <span class="alert-title">Login Failed</span>
            </div>
            <p class="alert-message" id="alertMessage"></p>
            <button class="alert-button" onclick="closeAlert()">OK</button>
        </div>
    </div>

    <script>
        // Check for error parameter in URL
        window.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const error = urlParams.get('error');
            
            if (error) {
                let message = '';
                switch(error) {
                    case 'invalid_password':
                        message = 'Invalid password. Please try again.';
                        break;
                    case 'no_account':
                        message = 'No account found with that email address. Please create an account.';
                        break;
                    case 'invalid_role':
                        message = 'Invalid user role. Please contact support.';
                        break;
                    case 'empty_fields':
                        message = 'Please fill in all fields.';
                        break;
                    default:
                        message = 'An error occurred. Please try again.';
                }
                
                showAlert(message);
                
                // Clean URL after showing alert
                const cleanUrl = window.location.protocol + "//" + window.location.host + window.location.pathname;
                window.history.replaceState({}, document.title, cleanUrl);
            }
        });

        function showAlert(message) {
            document.getElementById('alertMessage').textContent = message;
            document.getElementById('alertOverlay').style.display = 'flex';
        }

        function closeAlert() {
            document.getElementById('alertOverlay').style.display = 'none';
        }

        // Close alert when clicking outside the box
        document.getElementById('alertOverlay').addEventListener('click', function(e) {
            if (e.target === this) {
                closeAlert();
            }
        });
    </script>
</body>

</html>