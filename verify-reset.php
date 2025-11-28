<?php
require_once 'db.php';

if (!isset($_GET['token'])) {
    $error = "Token tidak sah.";
} else {
    $token = $_GET['token'];

    $stmt = $conn->prepare("SELECT * FROM password_resets WHERE token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        $error = "Token tidak dijumpai atau telah digunakan.";
    } else {
        $row = $result->fetch_assoc();
        $expiresAt = strtotime($row['expires_at']);
        $now = time();

        if ($now > $expiresAt) {
            $error = "Token telah luput.";
        } else {
            $email = $row['email'];
            $newPassword = $row['new_password'];

            $updateStmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ? AND status = 'active'");
            $updateStmt->bind_param("ss", $newPassword, $email);

            if ($updateStmt->execute()) {
                $deleteStmt = $conn->prepare("DELETE FROM password_resets WHERE token = ?");
                $deleteStmt->bind_param("s", $token);
                $deleteStmt->execute();

                $success = "your password successfully changed.";
            } else {
                $error = "Ralat semasa menukar kata laluan.";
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
    <title>Verify Password Reset - EClinic</title>
    <style>
        /* Gaya popup alert sahaja */
        .alert-overlay {
            display: flex;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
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
            from { opacity: 0; transform: translateY(-50px); }
            to { opacity: 1; transform: translateY(0); }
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

        .alert-icon.error { color: #dc2626; }
        .alert-icon.success { color: #2e7d32; }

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
    <div class="alert-overlay" id="alertOverlay">
        <div class="alert-box">
            <div class="alert-header">
                <span class="alert-icon <?= isset($error) ? 'error' : 'success' ?>">
                    <?= isset($error) ? '✕' : '✓' ?>
                </span>
                <span class="alert-title"><?= isset($error) ? 'Ralat' : 'Success' ?></span>
            </div>
            <p class="alert-message"><?= isset($error) ? $error : $success ?></p>
            <button class="alert-button" onclick="window.location.href='login.php'">OK</button>
        </div>
    </div>
</body>
</html>
