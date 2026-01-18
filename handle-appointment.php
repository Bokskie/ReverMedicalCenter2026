<?php
// Load the centralized CORS configuration
require_once __DIR__ . '/cors_config.php';

header('Content-Type: application/json');

// Load the central mailer configuration
require_once __DIR__ . '/mailer_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Create a PHPMailer instance from our central config
    $mail = create_mailer();

    try {
        // --- Sender ---
        // The sender's email is now set in mailer_config.php via env.php.
        // We use a generic 'no-reply' for the From address to look more professional.
        $mail->setFrom('no-reply@rmci.com.ph', 'RMCI Appointment Request');

        // --- Sanitize and Validate Inputs ---
        $patientName = filter_var(trim($_POST['Patient_Name']), FILTER_UNSAFE_RAW);
        $patientEmail = filter_var(trim($_POST['Patient_Email']), FILTER_SANITIZE_EMAIL);
        $patientPhone = filter_var(trim($_POST['Patient_Phone']), FILTER_UNSAFE_RAW);
        $doctorName = filter_var(trim($_POST['Doctor_Name']), FILTER_UNSAFE_RAW);
        $preferredDate = filter_var(trim($_POST['Preferred_Date']), FILTER_UNSAFE_RAW);
        $message = filter_var(trim($_POST['MESSAGE']), FILTER_UNSAFE_RAW);
        $doctorCategory = isset($_POST['Doctor_Category']) ? strtolower(trim($_POST['Doctor_Category'])) : 'general';

        // Basic Validation
        if (!filter_var($patientEmail, FILTER_VALIDATE_EMAIL) || empty($doctorName) || empty($preferredDate)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Please fill out all required fields with valid information.']);
            exit;
        }

        // --- 1. SEND EMAIL TO THE SECRETARY/DEPARTMENT ---

        // --- Dynamic Recipient Logic ---

        // I-define dito ang mga email para sa bawat category
        // *** PALITAN MO 'TO NG MGA TOTOONG EMAIL ADDRESS ***
        $recipientEmails = [
            'ent'        => 'bokskiewafo@gmail.com',
            'surgery'    => 'daelevelyn23@gmail.com',
            'pediatrics' => 'pedia.secretary@example.com',
            'cardiology' => 'daelleann@gmail.com',
            'obgyne'     => 'ob.secretary@example.com',
            'general'    => GMAIL_USER // Default/Fallback email is now the sender's email
        ];

        // Kunin ang email base sa category, kung wala, gamitin ang 'general'
        $recipientEmail = $recipientEmails[$doctorCategory] ?? $recipientEmails['general'];

        $mail->addAddress($recipientEmail);

        // Add a reply-to address
        $mail->addReplyTo($patientEmail, $patientName);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'New Appointment Request for ' . htmlspecialchars($doctorName);
        
        $messageBody = "<h2>New Appointment Request</h2>" .
                       "<p><strong>Doctor:</strong> " . htmlspecialchars($doctorName) . "</p>" .
                       "<p><strong>Patient Name:</strong> " . htmlspecialchars($patientName) . "</p>" .
                       "<p><strong>Patient Email:</strong> " . htmlspecialchars($patientEmail) . "</p>" .
                       "<p><strong>Patient Phone:</strong> " . htmlspecialchars($patientPhone) . "</p>" .
                       "<p><strong>Preferred Date:</strong> " . htmlspecialchars($preferredDate) . "</p>" .
                       "<p><strong>Message:</strong><br>" . nl2br(htmlspecialchars($message)) . "</p>";

        $mail->Body    = $messageBody;
        $mail->AltBody = strip_tags($messageBody);

        $mail->send();

        // --- 2. SEND AUTO-REPLY TO THE PATIENT ---
        $mail->clearAllRecipients();
        $mail->clearReplyTos();

        $mail->setFrom('no-reply@rmci.com.ph', 'Rever Medical Center Inc.');
        $mail->addAddress($patientEmail, $patientName);
        $mail->Subject = 'Your Appointment Request has been Received - Rever Medical Center Inc.';

        $autoreply_body = "<h2>We've Received Your Request!</h2>" .
                          "<p>Dear " . htmlspecialchars($patientName) . ",</p>" .
                          "<p>Thank you for choosing Rever Medical Center Inc. We have received your appointment request for <strong>" . htmlspecialchars($doctorName) . "</strong> on <strong>" . htmlspecialchars($preferredDate) . "</strong>.</p>" .
                          "<p>Our staff will review your request and will contact you via email or phone to confirm the final schedule. Please wait for our confirmation call or message.</p>" .
                          "<p>For urgent concerns, please contact us directly.</p>" .
                          "<p>Sincerely,<br>The Rever Medical Center Inc. Team</p>";

        $mail->Body = $autoreply_body;
        $mail->send();

        echo json_encode(['success' => true, 'message' => 'Message has been sent']);
    } catch (\PHPMailer\PHPMailer\Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => "Message could not be sent. Mailer Error: {$mail->ErrorInfo}"]);
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method Not Allowed']);
}
?>
