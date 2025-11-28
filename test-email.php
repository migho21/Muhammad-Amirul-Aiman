<?php
ob_start();
use PHPMailer\PHPMailer\PHPMailer;
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

function sendVerificationEmail($email, $token) {
    $mail = new PHPMailer(true);
    $mail->SMTPDebug = 2;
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
        $mail->Subject = 'Ujian Sistem EClinic';
        $mail->Body = "
            Hi,<br><br>
            Ini adalah ujian emel dari sistem sebenar.<br><br>
            Token: $token<br><br>
            Terima kasih,<br>EClinic
        ";

        $mail->send();
        echo "✅ Emel sistem berjaya dihantar ke $email";
    } catch (Exception $e) {
        echo "❌ Gagal hantar emel: " . $mail->ErrorInfo;
    }
}

$email = 'amirrulaimann03@gmail.com';
$token = bin2hex(random_bytes(32));
sendVerificationEmail($email, $token);
ob_end_flush();
