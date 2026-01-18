<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$nombre   = htmlspecialchars($_POST['nombre']);
$whatsapp = htmlspecialchars($_POST['whatsapp']);
$emailCliente = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

$mail = new PHPMailer(true);

try {
    // CONFIGURACIÓN SMTP (GMAIL)
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'pedrosiller85@gmail.com';
    $mail->Password = 'rfwd oknj mrps yvye';
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    // REMITENTE
    $mail->setFrom('pedrosiller85@gmail.com', 'Registro');

    // DESTINATARIO → CLIENTE
    $mail->addAddress($emailCliente);

    $mail->Subject = 'Registro exitoso';

    $mail->Body =
        "Hola $nombre,\n\n" .
        "Tu registro fue exitoso.\n\n" .
        "WhatsApp: $whatsapp\n" .
        "Correo: $emailCliente\n\n" .
        "¡Gracias por registrarte!";

    // ENVIAR CORREO
    $mail->send();

    echo "<script>
        alert('✅ Registro exitoso. Revisa tu correo.');
        window.history.back();
    </script>";
    exit;

} catch (Exception $e) {
    echo " Error al enviar el correo";
}