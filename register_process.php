<?php
ob_start();
require 'db.php';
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
    $mail->SMTPDebug = 0; // Tukar ke 2 jika nak debug
    $mail->Debugoutput = 'html';

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'dentalclinicofficial01@gmail.com';
        $mail->Password = 'pcmljrroihdyjitb'; // App Password Gmail
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('dentalclinicofficial01@gmail.com', 'EClinic');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'EClinic Email Verification';
        $verificationLink = "http://localhost/eclinic2/verify-register.php?token=$token";

        $mail->Body = "
            Hi,<br><br>
            Sila klik pautan di bawah untuk sahkan akaun anda:<br><br>
            <a href='$verificationLink'>Verify My Account</a><br><br>
            Pautan ini akan luput dalam masa 1 jam.<br><br>
            Terima kasih,<br>EClinic
        ";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("PHPMailer error: " . $mail->ErrorInfo);
        return false;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = htmlspecialchars(trim($_POST['fullname']));
    $email = htmlspecialchars(trim($_POST['email']));
    $password = htmlspecialchars(trim($_POST['password']));

    if (empty($fullname) || empty($email) || empty($password)) {
        header("Location: create-account.php?error=Semua medan wajib diisi.");
        exit();
    }

    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $checkStmt->bind_param("s", $email);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();

    if ($checkResult->num_rows > 0) {
        header("Location: create-account.php?error=Email already exists. Please try another Email");
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO users (fullname, email, password, status, created_at) VALUES (?, ?, ?, 'pending', NOW())");
    $stmt->bind_param("sss", $fullname, $email, $hashed_password);

    if ($stmt->execute()) {
        $userId = $stmt->insert_id;
        $token = generateToken();
        $expiresAt = date("Y-m-d H:i:s", strtotime("+1 hour"));

        $verifyStmt = $conn->prepare("INSERT INTO email_verifications (user_id, token, expires_at) VALUES (?, ?, ?)");
        $verifyStmt->bind_param("iss", $userId, $token, $expiresAt);
        $verifyStmt->execute();

        if (sendVerificationEmail($email, $token)) {
            sleep(1); // beri masa buffer untuk emel dihantar
            header("Location: create-account.php?success=Please check your email to verify your account.");
            exit();
        } else {
            header("Location: create-account.php?error=Gagal menghantar emel pengesahan.");
            exit();
        }
    } else {
        header("Location: create-account.php?error=Ralat semasa mendaftar.");
        exit();
    }
}
ob_end_flush();
