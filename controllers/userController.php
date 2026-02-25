<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if(isset($_POST['enviar'])){
    require_once 'C:/xampp/vendor/autoload.php';

    $email = $_POST['email'];
    $nombre = $_POST['nombre'];
    $apellidos = $_POST['apellidos'];
    $localidad = $_POST['localidad'];


    // Instanciar el objeto mpdf
    $mpdf = new \Mpdf\Mpdf();

    // Formatear el contenido que se agregará al documento PDF
    $html = "
        <h2>Datos enviados</h2>
        
        <p><strong>Nombre:</strong> $nombre</p>
        <p><strong>Apellidos:</strong> $apellidos</p>
        <p><strong>Localidad:</strong> $localidad</p>
        <p><strong>Email recibido:</strong> $email</p>
    ";

    // Agregar el contenido al documento PDF
    $mpdf->WriteHTML($html);

    // Generar el PDF como cadena binaria
    $pdfString = $mpdf->Output('', 'S');

    // Enviar el correo utilizando phpmailer
    $mail = new PHPMailer(true);

    try {
        $mail->CharSet = 'UTF-8';
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'fjcv2gs@gmail.com';
        $mail->Password = 'zzms nwmd mzcj wdjf';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Destino y remitente
        $mail->setFrom('tarea31@gmail.com', 'Formulario Web');
        $mail->addAddress($email);

        // Contenido del correo
        $mail->isHTML(true);
        $mail->Subject = 'Datos recibidos y PDF adjunto';
        $mail->Body = "Se adjunta un PDF con la información enviada.";

        // Adjuntar al correo el PDF generado con mpdf
        $mail->addStringAttachment($pdfString, 'datos.pdf');

        // Enviar el correo
        $mail->send();
        return $datos = "Correo enviado correctamente.";
    }
    catch (Exception $e) {
        return $datos = "Error al enviar el correo: {$mail->ErrorInfo}";
    }
}

require_once './views/usuarioLogeadoView.php';
exit;