<?php
// Load the centralized CORS configuration
require_once __DIR__ . '/cors_config.php';

header('Content-Type: application/json');

// Load the central mailer configuration
require_once __DIR__ . '/mailer_config.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method Not Allowed']);
    exit;
}

// --- 1. Sanitize and Validate Inputs ---
function sanitize_input($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

$reviewer_name = sanitize_input($_POST['Reviewer_Name'] ?? '');
$reviewer_location = sanitize_input($_POST['Reviewer_Location'] ?? '');
$reviewer_email = filter_var(trim($_POST['Reviewer_Email'] ?? ''), FILTER_SANITIZE_EMAIL);
$rating = filter_var($_POST['rating'] ?? '', FILTER_SANITIZE_NUMBER_INT);
$message = sanitize_input($_POST['Review_Message'] ?? '');
$consent = isset($_POST['Disclaimer_Consent']) && $_POST['Disclaimer_Consent'] === 'true';

// --- Basic Validation ---
if (!filter_var($reviewer_email, FILTER_VALIDATE_EMAIL) || empty($rating) || empty($message) || !$consent) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please fill out all required fields and agree to the disclaimer.']);
    exit;
}

// If reviewer name is empty, set it to "Anonymous"
if (empty($reviewer_name)) {
    $reviewer_name = 'Anonymous';
}

// --- Additional Validation ---
if ($reviewer_name !== 'Anonymous' && preg_match('/\d/', $reviewer_name)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Full name must not contain numbers.']);
    exit;
}

$disposable_domains = ['mailinator.com', 'guerrillamail.com', 'temp-mail.org', 'yopmail.com'];
$email_domain = strtolower(substr(strrchr($reviewer_email, "@"), 1));
if (in_array($email_domain, $disposable_domains)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Disposable email addresses are not allowed.']);
    exit;
}

// --- 2. Send Emails ---
$receiving_email_address = 'bokskiewafo@gmail.com';
$mail = create_mailer(); // Gumawa ng ISANG mailer instance lang

try {
    // --- A. SEND TO ADMIN ---
    $mail->setFrom('bokskiewafo@gmail.com', 'RMCI Website Review');
    $mail->addAddress($receiving_email_address, 'RMCI Admin');
    $mail->addReplyTo($reviewer_email, $reviewer_name);
    $mail->isHTML(true);
    $mail->Subject = "New Patient Review (" . $rating . "-Star)";
    
    $email_body = "<h2>New Patient Review</h2>" .
                  "<p><strong>Reviewer Name:</strong> " . $reviewer_name . "</p>" .
                  "<p><strong>Location:</strong> " . $reviewer_location . "</p>" .
                  "<p><strong>Email:</strong> " . $reviewer_email . "</p>" .
                  "<p><strong>Rating:</strong> " . str_repeat('⭐', (int)$rating) . " (" . $rating . "/5)</p>" .
                  "<h3>Review Message:</h3><p>" . nl2br($message) . "</p>";

    $mail->Body = $email_body;
    $mail->send();

    // --- B. SEND AUTO-REPLY TO PATIENT ---
    // Linisin ang recipients at reply-to para sa susunod na email
    $mail->clearAllRecipients();
    $mail->clearReplyTos();

    $mail->setFrom('bokskiewafo@gmail.com', 'Rever Medical Center Inc.');
    $mail->addAddress($reviewer_email, $reviewer_name);
    $mail->Subject = 'Thank you for your feedback! - Rever Medical Center Inc.';

    $autoreply_body = "<h2>Thank You!</h2>" .
                      "<p>Dear " . $reviewer_name . ",</p>" .
                      "<p>We have received your feedback. Thank you for taking the time to share your experience with us.</p>" .
                      "<p>Your input is valuable as we continuously strive to improve our services.</p>" .
                      "<p>Sincerely,<br>The Rever Medical Center Inc. Team</p>";

    $mail->Body = $autoreply_body;
    $mail->send();

    echo json_encode(['success' => true, 'message' => 'Review submitted successfully!']);

} catch (\PHPMailer\PHPMailer\Exception $e) {
    // Log the detailed error to the server's error log for debugging
    error_log("Mailer Error: " . $e->getMessage() . " | ErrorInfo: " . $mail->ErrorInfo);
    
    // Send a generic error message to the user
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'We encountered a problem sending your review. Please try again later.']);
}
?>
