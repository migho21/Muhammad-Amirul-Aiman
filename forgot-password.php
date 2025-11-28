<?php
require_once 'db.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

function sendVerificationEmail($email, $token) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'dentalclinicofficial01@gmail.com';
        $mail->Password = 'pcmljrroihdyjitb';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('dentalclinicofficial01@gmail.com', 'EClinic');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'EClinic Password Reset Verification';
        $mail->Body = "Hi,<br><br>Please click the link below to verify your password reset:<br><br>
        <a href='http://localhost/eclinic2/verify-reset.php?token=$token'>Verify Password Reset</a><br><br>
        This link will expire in 30 minutes.";

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $newPassword = $_POST["new-password"];
    $confirmPassword = $_POST["confirm-password"];

    if (empty($email) || empty($newPassword) || empty($confirmPassword)) {
        $error = "Sila isi semua medan.";
    } elseif ($newPassword !== $confirmPassword) {
        $error = "Kata laluan tidak sepadan.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND status = 'active'");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $error = "Emel tidak dijumpai atau akaun belum aktif.";
        } else {
            $token = generateToken();
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $expiresAt = date("Y-m-d H:i:s", strtotime("+30 minutes"));

            $insertStmt = $conn->prepare("INSERT INTO password_resets (email, token, new_password, expires_at) VALUES (?, ?, ?, ?)");
            $insertStmt->bind_param("ssss", $email, $token, $hashedPassword, $expiresAt);

            if ($insertStmt->execute()) {
                if (sendVerificationEmail($email, $token)) {
                    $success = "please check your email to verify.";
                } else {
                    $error = "fail to send email.";
                }
            } else {
                $error = "Ralat semasa menyimpan data reset.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - EClinic</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { min-height: 100vh; display: flex; flex-direction: column; background: #d4b782; }
        .navbar { background: white; padding: 15px 50px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 5px 300px #975e3e; }
        .logo { display: flex; align-items: center; gap: 10px; font-size: 24px; font-weight: bold; color: #4F46E5; text-decoration: none; }
        .nav-links { display: flex; gap: 30px; }
        .nav-links a { text-decoration: none; color: #92674eff; }
        .create-account-btn { background: #92674eff; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; }
        .create-account-btn:hover { background: #925e40ff; }
        .container { display: flex; justify-content: center; align-items: center; flex: 1; padding: 20px; }
        .form-card { background: #fefefec2; padding: 40px; border-radius: 10px; box-shadow: 0 1px 10px #92674eff; width: 100%; max-width: 400px; }
        .form-title { font-size: 24px; color: #333; margin-bottom: 10px; }
        .form-subtitle { color: #666; margin-bottom: 30px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: #555; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px; }
        .submit-btn { background: #92674eff; color: white; width: 100%; padding: 12px; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; margin-bottom: 15px; }
        .submit-btn:hover { background: #925e40ff; }
        .login-btn { background: transparent; color: #92674eff; border: 2px solid #92674eff; width: 100%; padding: 10px; border-radius: 5px; font-size: 16px; text-align: center; text-decoration: none; display: inline-block; transition: background 0.3s ease; }
        .login-btn:hover { background: #92674eff; color: white; }

        .alert-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 9999; justify-content: center; align-items: center; }
        .alert-box { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3); max-width: 400px; width: 90%; animation: slideDown 0.3s ease-out; }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-50px); } to { opacity: 1; transform: translateY(0); } }
        .alert-header { display: flex; align-items: center; gap: 15px; margin-bottom: 15px; }
        .alert-icon { font-size: 30px; }
        .alert-icon.error { color: #dc2626; }
        .alert-icon.success { color: #2e7d32; }
        .alert-title { font-size: 20px; font-weight: bold; color: #333; }
        .alert-message { color: #666; margin-bottom: 20px; line-height: 1.5; }
        .alert-button { background: #4F46E5; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; width: 100%; font-size: 16px; }
        .alert-button:hover { background: #4338ca; }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="#" class="logo">
            <img src="assets/images/swc2.png" alt="EClinic" style="width: 200px; height: auto;">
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
            <h2 class="form-title">Forgot Password</h2>
            <p class="form-subtitle">Reset your password below</p>

            <form method="POST" action="forgot-password.php">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="new-password">New Password</label>
                    <input type="password" id="new-password" name="new-password" required>
                </div>

                <div class="form-group">
                    <label for="confirm-password">Confirm New Password</label>
                    <input type="password" id="confirm-password" name="confirm-password" required>
                </div>

                <button type="submit" class="submit-btn">Reset Password</button>
            </form>

            <a href="login.php" class="login-btn">Back to Login</a>
        </div>
    </div>

    <!-- Alert Popup -->
    <div class="alert-overlay" id="alertOverlay">
        <div class="alert-box">
            <div class="alert-header">
                <span class="alert-icon error">✕</span>
                <span class="alert-title" id="alertTitle">Ralat</span>
            </div>
            <p class="alert-message" id="alertMessage"></p>
            <button class="alert-button" onclick="closeAlert()">OK</button>
        </div>
    </div>

    <script>
        window.addEventListener('DOMContentLoaded', function() {
            <?php if (isset($error)): ?>
                showAlert("<?= $error ?>", true);
            <?php elseif (isset($success)): ?>
                showAlert("<?= $success ?>", false);
            <?php endif; ?>
        });

        function showAlert(message, isError) {
            document.getElementById('alertMessage').textContent = message;
            document.getElementById('alertTitle').textContent = isError ? 'Ralat' : 'Success';
            document.querySelector('.alert-icon').textContent = isError ? '✕' : '✓';
            document.querySelector('.alert-icon').className = isError ? 'alert-icon error' : 'alert-icon success';
            document.getElementById('alertOverlay').style.display = 'flex';
        }

        function closeAlert() {
            document.getElementById('alertOverlay').style.display = 'none';
        }

        document.getElementById('alertOverlay').addEventListener('click', function(e) {
            if (e.target === this) {
                closeAlert();
            }
        });
    </script>
</body>
</html>