<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require('./modules/PHPMailer2/src/PHPMailer.php');
require('./modules/PHPMailer2/src/SMTP.php');
require('./modules/PHPMailer2/src/Exception.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


//require('./modules/PHPMailer/PHPMailerAutoload.php');

$mail = new PHPMailer;

$mail->isSMTP();                                    // Zet PHPMailer in SMTP-modus
$mail->Host = 'smtp.ionline.nl';                     // SMTP-server van Gmail
$mail->SMTPAuth = true;                             // Inschakelen SMTP-authenticatie
$mail->Username = 'test@api.atc-comm.com';       // Jouw Gmail-adres
$mail->Password = '17M@ud818';            // Jouw Gmail-wachtwoord
$mail->SMTPSecure = 'ssl';                          // Beveiliging: TLS (SSL kan ook)
$mail->Port = 465;                                  // TCP-poort voor TLS

$mail->setFrom('test@api.atc-comm.com', 'Test api');  // Verstuurder e-mail
$mail->addAddress('maxvanwijnen@gmail.com', 'Max van Wijnen');      // Ontvanger e-mail

$mail->Subject = 'Testen of dit werkt vanuit php';               // Onderwerp van de e-mail
$mail->Body = 'Dit is mijn test bericht';                  // Inhoud van de e-mail
$mail->AltBody = 'Dit is de tekstversie voor niet-HTML e-mailclients';

if(!$mail->send()) {
    echo 'Mailer Error: ' . $mail->ErrorInfo;        // Foutmelding bij falen
} else {
    echo 'E-mail succesvol verzonden!';
}
?>