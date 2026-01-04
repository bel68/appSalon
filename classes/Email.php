<?php

namespace Classes;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Email {
    public $email;
    public $nombre;
    public $token;

    public function __construct($nombre, $email, $token) {
       
        $this->nombre = $nombre;
        $this->email = $email;
        $this->token = $token;
    }

    public function enviarConfirmacion() {
        try {
            $email = new PHPMailer();

            $email->SMTPDebug;  // Habilitar salida de depuración detallada 
            $email->isSMTP();       // Enviar usando SMTP
            $email->Host = $_ENV['EMAIL_HOST'];  // Establecer el servidor SMTP
            $email->SMTPAuth = true;   // Habilitar autenticación SMTP
            $email->Username = $_ENV['EMAIL_USER'];   // Nombre de usuario SMTP
            $email->Password = $_ENV['EMAIL_PASS'];   // Contraseña SMTP yovn wjip dvrl xqfs
            $email->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // Habilitar cifrado SMTPS
            $email->Port = $_ENV['EMAIL_PORT'];  // Puerto SMTP (puede ser 587 si usas TLS)

            // Destinatarios
            $email->setFrom('belfer6868@gmail.com', 'BelcyF');
            $email->addAddress('belfer6868@gmail.com', 'Belcy Fernando');
            //$email->addAddress('ellen@example.com');
            //$email->addReplyTo('info@example.com', 'Información');
            //$email->addCC('cc@example.com');

            // Contenido
            $email->isHTML(true);  // Establecer formato HTML
            $email->CharSet = 'UTF-8';
            $email->Subject = 'Confirma tu cuenta';

            $contenido = "<html>";
            $contenido .= "<p><strong> Hola ". $this->email . "</strong> Has creado tu cuenta en App Salon, solo debes confirmala presionando el siguiente enlace </p>";
            $contenido .= "<p>Presiona Aqui: <a href='" . $_ENV['PROJECT_URL'] . "/confirmar-cuenta?token=". $this->token."'>Confirmar Cuenta </a>";
            $contenido .= "<p>Si tu no solicitaste este cambio, puedes ignorar el mensaje </p>";
            $contenido .= '</html>';

            $email->Body = $contenido;
            $email->AltBody = 'Este es el cuerpo en texto simple para clientes que no soportan HTML';

            // Enviar el correo
            if($email->send()) {
                echo 'El mensaje ha sido enviado.';
            } else {
                echo 'No se pudo enviar el mensaje.';
            }
        } catch (Exception $e) {
            echo "No se pudo enviar el mensaje. Error de correo: {$email->ErrorInfo}";
        }
    }

    public function enviarInstrucciones(){
        try {
            $email = new PHPMailer();

            $email->SMTPDebug;  // Habilitar salida de depuración detallada 
            $email->isSMTP();       // Enviar usando SMTP
            $email->Host = $_ENV['EMAIL_HOST'];  // Establecer el servidor SMTP
            $email->SMTPAuth = true;   // Habilitar autenticación SMTP
            $email->Username = $_ENV['EMAIL_USER'];   // Nombre de usuario SMTP
            $email->Password = $_ENV['EMAIL_PASS'];   // Contraseña SMTP yovn wjip dvrl xqfs
            $email->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // Habilitar cifrado SMTPS
            $email->Port = $_ENV['EMAIL_PORT'];  // Puerto SMTP (puede ser 587 si usas TLS)

            // Destinatarios
            $email->setFrom('belfer6868@gmail.com', 'BelcyF');
            $email->addAddress('belfer6868@gmail.com', 'Belcy Fernando');
            //$email->addAddress('ellen@example.com');
            //$email->addReplyTo('info@example.com', 'Información');
            //$email->addCC('cc@example.com');

            // Contenido
            $email->isHTML(true);  // Establecer formato HTML
            $email->CharSet = 'UTF-8';
            $email->Subject = 'Restablecer tu Password';

            $contenido = "<html>";
            $contenido .= "<p><strong> Hola ". $this->nombre . "</strong> Has solicitado reestablecer tu password, sigue el siguiente enlace </p>";
            $contenido .= "<p>Presiona Aqui: <a href='" . $_ENV['PROJECT_URL'] . "/recuperar?token=". $this->token."'>Reestablecer Password</a>";
            $contenido .= "<p>Si tu no solicitaste este cambio, puedes ignorar el mensaje </p>";
            $contenido .= '</html>';

            $email->Body = $contenido;
            $email->AltBody = 'Este es el cuerpo en texto simple para clientes que no soportan HTML';

            // Enviar el correo
            if($email->send()) {
                echo 'El mensaje ha sido enviado.';
            } else {
                echo 'No se pudo enviar el mensaje.';
            }
        } catch (Exception $e) {
            echo "No se pudo enviar el mensaje. Error de correo: {$email->ErrorInfo}";
        }

    }
}
