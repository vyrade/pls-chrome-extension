<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // Load Composer's autoloader

// function sendEmail($to, $subject, $body) {
//     $mail = new PHPMailer(true); // Enable exceptions

//     try {
//         // SMTP Server configuration
//         $mail->isSMTP();
//         $mail->Host       = 'mail.vyrade.ai'; // Replace with your SMTP server
//         $mail->SMTPAuth   = true;
//         $mail->Username   = 'info@vyrade.ai'; // SMTP username
//         $mail->Password   = '?9g8&qRc^yc{';          // SMTP password
//         $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Enable TLS encryption
//         $mail->Port       = 587;                      // TCP port for TLS (or 465 for SSL)

//         // Sender and recipient settings
//         $mail->setFrom('info@vyrade.ai', 'Vyrade Team');
//         $mail->addAddress($to); // Add a recipient

//         // Email content
//         $mail->isHTML(true); // Set email format to HTML
//         $mail->Subject = $subject;
//         $mail->Body    = $body;

//         $mail->send();
//         return 'Email sent successfully!';
//     } catch (Exception $e) {
//         return "Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
//     }
// }


function sendEmail($to, $subject, $message) {
    // Headers for the email
    $headers = "From: Your Name <info@vyrade.ai>\r\n";
    $headers .= "Reply-To: info@vyrade.ai\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

    // Send the email
    if (mail($to, $subject, $message, $headers)) {
        return "Email sent successfully!";
    } else {
        return "Failed to send email.";
    }
}

// Usage example
echo sendEmail('zeshanrehman@gmail.com', 'Test Subject', '<h1>This is a test email SEcond</h1>');
?>
