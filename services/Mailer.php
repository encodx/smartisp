<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// This will not work if you have not run 'composer require phpmailer/phpmailer'
if (!file_exists(__DIR__ . '/../vendor/autoload.php')) {
    die('Please run \'composer require phpmailer/phpmailer\' in your terminal');
}

require __DIR__ . '/../vendor/autoload.php';

class Mailer {
    private $mailer;

    public function __construct() {
        $this->mailer = new PHPMailer(true);

        // --- SMTP SERVER SETTINGS ---
        // Replace the values below with your own SMTP server details.
        // You can get these from your email provider (e.g., Gmail, SendGrid, etc.)
        $this->mailer->isSMTP();
        $this->mailer->Host = 'smtp.example.com';       // Your SMTP server host
        $this->mailer->SMTPAuth = true;
        $this->mailer->Username = 'your_email@example.com'; // Your SMTP username
        $this->mailer->Password = 'your_smtp_password';     // Your SMTP password
        $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $this->mailer->Port = 587;

        // --- SENDER DETAILS ---
        // This is the email address that will appear in the 'From' field
        $this->mailer->setFrom('no-reply@yourdomain.com', 'ISP Signup Portal');
    }

    /**
     * Send an email notifying the user of their signup status change.
     *
     * @param string $to The recipient's email address.
     * @param string $name The recipient's name.
     * @param string $status The new status ('Approved' or 'Rejected').
     * @return bool True on success, false on failure.
     */
    public function sendSignupStatusEmail($to, $name, $status) {
        try {
            // Recipient
            $this->mailer->addAddress($to, $name);

            // Email Content
            $this->mailer->isHTML(true);
            $this->mailer->Subject = 'Your Signup Status Update';

            $body = "<h1>Signup Status Update</h1>";
            $body .= "<p>Hello " . htmlspecialchars($name) . ",</p>";
            $body .= "<p>We are writing to inform you that your signup request has been <strong>" . htmlspecialchars($status) . "</strong>.</p>";

            if ($status === 'Approved') {
                $body .= "<p>Our team will contact you shortly to schedule the installation. Welcome aboard!</p>";
            } else {
                $body .= "<p>If you have any questions, please feel free to contact our support team.</p>";
            }

            $body .= "<p>Thank you,<br>The ISP Team</p>";

            $this->mailer->Body = $body;
            $this->mailer->AltBody = "Hello " . htmlspecialchars($name) . ", Your signup request has been " . htmlspecialchars($status) . ".";

            $this->mailer->send();
            return true;
        } catch (Exception $e) {
            // For debugging purposes. In a production environment, you should log this error.
            error_log("Message could not be sent. Mailer Error: {$this->mailer->ErrorInfo}");
            return false;
        }
    }
}
