<?php
ob_start();
require 'db.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

function sendConfirmationEmail($email, $fullname) {
    $mail = new PHPMailer(true);
    $mail->SMTPDebug = 0;
    $mail->Debugoutput = 'html';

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
        $mail->Subject = 'Akaun EClinic Telah Disahkan';
        $mail->Body = "
            Hi $fullname,<br><br>
            Akaun anda telah berjaya disahkan dan kini aktif.<br><br>
            Anda boleh login ke sistem EClinic sekarang.<br><br>
            Terima kasih,<br>EClinic
        ";

        $mail->send();
    } catch (Exception $e) {
        error_log("PHPMailer error: " . $mail->ErrorInfo);
    }
}

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    $stmt = $conn->prepare("SELECT ev.user_id, u.email, u.fullname, ev.expires_at FROM email_verifications ev JOIN users u ON ev.user_id = u.id WHERE ev.token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        $userId = $row['user_id'];
        $email = $row['email'];
        $fullname = $row['fullname'];
        $expiresAt = $row['expires_at'];

        if (strtotime($expiresAt) >= time()) {
            $updateStmt = $conn->prepare("UPDATE users SET status = 'active' WHERE id = ?");
            $updateStmt->bind_param("i", $userId);
            $updateStmt->execute();

            $deleteStmt = $conn->prepare("DELETE FROM email_verifications WHERE user_id = ?");
            $deleteStmt->bind_param("i", $userId);
            $deleteStmt->execute();

            sendConfirmationEmail($email, $fullname);

            // Paparan HTML + popup + redirect
            echo "
            <!DOCTYPE html>
            <html lang='en'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>Email Verified</title>
                <script>
                    alert('✅ You already verified your email');
                    setTimeout(function() {
                        window.location.href = 'login.php';
                    }, 1000);
                </script>
            </head>
            <body style='display: flex; justify-content: center; align-items: center; height: 100vh; font-family: Arial, sans-serif; background: #f5f5f5;'>
                <div style='text-align: center; background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);'>
                    <h2 style='color: #4F46E5;'>Email Verified</h2>
                    <p style='color: #333;'>Redirecting to login page...</p>
                </div>
            </body>
            </html>
            ";
        } else {
            echo "❌ Pautan pengesahan telah luput.";
        }
    } else {
        echo "❌ Token tidak sah.";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "❌ Tiada token disediakan.";
}
ob_end_flush();
