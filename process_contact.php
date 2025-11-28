<?php
require 'db.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
    $subject = htmlspecialchars(trim($_POST['subject']));
    $message = htmlspecialchars(trim($_POST['message']));

    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        header("Location: contact.php?error=unregistered");
        exit();
    }

    if (!$email) {
        header("Location: contact.php?error=unregistered");
        exit();
    }

    // Semak email dalam sistem
    $check = $conn->prepare("SELECT status FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows === 0 || $result->fetch_assoc()['status'] !== 'active') {
        header("Location: contact.php?error=unregistered");
        exit();
    }

    // Simpan ke database
    $query = "INSERT INTO contact_messages (name, email, subject, message, created_at) VALUES (?, ?, ?, ?, NOW())";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ssss', $name, $email, $subject, $message);
    $stmt->execute();
    $stmt->close();

    // Hantar emel ke sistem
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'dentalclinicofficial01@gmail.com';
        $mail->Password = 'pcmljrroihdyjitb'; // App password Gmail
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('dentalclinicofficial01@gmail.com', 'eClinic Contact Form');
        $mail->addAddress('dentalclinicofficial01@gmail.com');

        $mail->isHTML(true);
        $mail->Subject = "New Contact Message: $subject";
        $mail->Body = "
            <strong>Name:</strong> $name<br>
            <strong>Email:</strong> $email<br>
            <strong>Subject:</strong> $subject<br>
            <strong>Message:</strong><br>
            <p>$message</p>
        ";

        $mail->send();
        header("Location: contact.php?success=sent");
        exit();
    } catch (Exception $e) {
        header("Location: contact.php?error=unregistered");
        exit();
    }

    $conn->close();
} else {
    header("Location: contact.php?error=unregistered");
    exit();
}
?>
