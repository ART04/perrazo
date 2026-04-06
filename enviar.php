<?php
ini_set('log_errors', 1);
ini_set('error_log', 'error_log.txt');
error_reporting(E_ALL);

echo "Generando archivo de log.";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Cargar PHPMailer desde Composer
require 'vendor/autoload.php';

$mail = new PHPMailer(true);

// Verificar si los campos están definidos antes de usarlos
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['nombre'], $_POST['telefono'], $_POST['email'], $_POST['motivo'], $_POST['mensaje'])) {
        try {
            // Configuración del servidor SMTP
            $mail->isSMTP();
            $mail->Host = 'smtp.hostinger.com'; // Servidor SMTP de Hostinger
            $mail->SMTPAuth = true;
            $mail->Username = 'contacto@superperrazo.com'; // Correo en Hostinger
            $mail->Password = 'Perrazo2025#$'; // Contraseña del correo
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Seguridad TLS
            $mail->Port = 587; // Puerto SMTP

            // Configuración del remitente y destinatario
            $mail->setFrom('contacto@superperrazo.com', 'Super Perrazo');
            $mail->addAddress('contacto@superperrazo.com'); // Destinatario
            $mail->addCC('aceri.art@gmail.com'); // Copia del correo

            // Contenido del correo
            $mail->isHTML(true);
            $mail->Subject = 'Nuevo mensaje desde el formulario';
            $mail->Body    = "<strong>Nombre:</strong> " . $_POST['nombre'] . "<br>
                              <strong>Teléfono:</strong> " . $_POST['telefono'] . "<br>
                              <strong>Email:</strong> " . $_POST['email'] . "<br>
                              <strong>Motivo:</strong> " . $_POST['motivo'] . "<br>
                              <strong>Mensaje:</strong> " . $_POST['mensaje'];

            // Enviar el correo
            if ($mail->send()) {
                // Redirigir al formulario con el mensaje de éxito
                header('Location: gracias.html'); // Redirige a una página de agradecimiento
                exit();
            } else {
                // Si no se pudo enviar el correo
                echo 'Error al enviar el correo.';
            }
        } catch (Exception $e) {
            echo "Error: {$mail->ErrorInfo}";
        }
    } else {
        // Si falta algún campo
        echo 'Faltan campos en el formulario.';
    }
}
?>


