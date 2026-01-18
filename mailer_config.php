<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once 'Exception.php';
require_once 'PHPMailer.php';
require_once 'SMTP.php';

function create_mailer() {
    $mail = new PHPMailer(true);

    // Securely load environment variables.
    $env_path = __DIR__ . '/env.php';
    if (file_exists($env_path)) {
        require_once $env_path;
    }

    // Provide fallback values if env.php is missing to prevent fatal errors.
    if (!defined('GMAIL_USER')) define('GMAIL_USER', '');
    if (!defined('GMAIL_PASS')) define('GMAIL_PASS', '');

    // Server settings
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = GMAIL_USER; // Galing na sa env.php
    $mail->Password   = GMAIL_PASS;    // Galing na sa env.php
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;

    // === PARA SA LOCAL XAMPP DEVELOPMENT LAMANG ===
    // Ito ang nag-aayos ng "SSL certificate verify failed" error sa XAMPP.
    // Huwag itong gamitin sa live server.
    $mail->SMTPOptions = array(
        'ssl' => [
            'verify_peer' => false, // Huwag i-verify ang SSL certificate
            'verify_peer_name' => false, // Huwag i-verify ang hostname
            'allow_self_signed' => true, // Payagan ang self-signed certificates
        ],
    );

    // Set default character set
    $mail->CharSet = 'UTF-8';

    return $mail;
}
?>
