<?php
// models/MailService.php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/SimpleSMTP.php';

// Check if PHPMailer is available, if not, use SimpleSMTP or basic mail() function
class MailService
{
    private $smtp_host;
    private $smtp_port;
    private $smtp_secure;
    private $smtp_username;
    private $smtp_password;
    private $from_email;
    private $from_name;
    private $app_url;

    public function __construct()
    {
        $this->smtp_host = SMTP_HOST;
        $this->smtp_port = SMTP_PORT;
        $this->smtp_secure = SMTP_SECURE;
        $this->smtp_username = SMTP_USERNAME;
        $this->smtp_password = SMTP_PASSWORD;
        $this->from_email = FROM_EMAIL;
        $this->from_name = FROM_NAME;
        $this->app_url = APP_URL;
    }

    /**
     * Send password reset email
     */
    public function sendPasswordResetEmail($to_email, $to_name, $reset_token)
    {
        $reset_link = $this->app_url . "/view/reset_password.php?token=" . urlencode($reset_token);

        $subject = "Password Reset Request";

        $message = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #4CAF50; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f9f9f9; }
                .button { display: inline-block; padding: 12px 24px; background-color: #4CAF50; color: white; text-decoration: none; border-radius: 5px; margin: 20px 0; }
                .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>Password Reset Request</h2>
                </div>
                <div class='content'>
                    <p>Hello {$to_name},</p>
                    <p>We received a request to reset your password. Click the button below to reset it:</p>
                    <p style='text-align: center;'>
                        <a href='{$reset_link}' class='button'>Reset Password</a>
                    </p>
                    <p>Or copy and paste this link into your browser:</p>
                    <p style='word-break: break-all; color: #4CAF50;'>{$reset_link}</p>
                    <p><strong>This link will expire in 1 hour.</strong></p>
                    <p>If you didn't request this password reset, please ignore this email.</p>
                </div>
                <div class='footer'>
                    <p>This is an automated message, please do not reply.</p>
                </div>
            </div>
        </body>
        </html>
        ";

        return $this->sendEmail($to_email, $to_name, $subject, $message);
    }

    /**
     * Send application confirmation email
     */
    public function sendApplicationConfirmationEmail($to_email, $to_name, $offer_title)
    {
        $subject = "Application Confirmation - " . $offer_title;

        $message = "
        <html>
        <head>
            <style>
                body { font-family: 'Segoe UI', Arial, sans-serif; line-height: 1.6; color: #333; background-color: #f4f4f4; }
                .container { max-width: 600px; margin: 30px auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
                .header { background: linear-gradient(135deg, #3182ce, #2b6cb0); color: white; padding: 30px; text-align: center; }
                .header h2 { margin: 0; font-size: 24px; font-weight: 600; }
                .content { padding: 40px 30px; }
                .success-icon { font-size: 48px; text-align: center; margin-bottom: 20px; color: #38a169; }
                .details-box { background-color: #ebf8ff; border-left: 4px solid #3182ce; padding: 15px; margin: 20px 0; border-radius: 4px; }
                .button { display: inline-block; padding: 12px 24px; background-color: #3182ce; color: white; text-decoration: none; border-radius: 6px; margin: 25px 0; font-weight: 600; }
                .footer { background-color: #f7fafc; text-align: center; padding: 20px; font-size: 12px; color: #718096; border-top: 1px solid #edf2f7; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>Application Received!</h2>
                </div>
                <div class='content'>
                    <div class='success-icon'>✅</div>
                    <p>Hello <strong>{$to_name}</strong>,</p>
                    <p>Great news! We have successfully received your application for the position:</p>
                    
                    <div class='details-box'>
                        <h3 style='margin: 0; color: #2c5282;'>{$offer_title}</h3>
                    </div>

                    <p>Our recruitment team will review your profile and get back to you shortly. In the meantime, you can browse other opportunities on our platform.</p>
                    
                    <p style='text-align: center;'>
                        <a href='{$this->app_url}' class='button'>Browse More Offers</a>
                    </p>
                </div>
                <div class='footer'>
                    <p>InnovateMe Recruitment Team</p>
                    <p>&copy; " . date('Y') . " InnovateMe. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";

        return $this->sendEmail($to_email, $to_name, $subject, $message);
    }

    /**
     * Send decision email (Accepted or Refused)
     */
    public function sendDecisionEmail($to_email, $to_name, $offer_title, $is_approved)
    {
        $status = $is_approved ? "Approved" : "Update";
        $subject = "Application Status - " . $offer_title;
        $color = $is_approved ? "#38a169" : "#718096";
        $icon = $is_approved ? "🎉" : "ℹ️";

        $message_body = $is_approved
            ? "We are pleased to inform you that your application for the position of <strong>{$offer_title}</strong> has been <strong>ACCEPTED</strong>! <br><br>Our HR team will contact you shortly for the next steps."
            : "Thank you for your interest in the position of <strong>{$offer_title}</strong>. <br><br>After careful consideration, we regret to inform you that we have decided to proceed with other candidates at this time. We encourage you to apply for future openings.";

        $message = "
        <html>
        <head>
            <style>
                body { font-family: 'Segoe UI', Arial, sans-serif; line-height: 1.6; color: #333; background-color: #f4f4f4; }
                .container { max-width: 600px; margin: 30px auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
                .header { background: linear-gradient(135deg, {$color}, #2d3748); color: white; padding: 30px; text-align: center; }
                .header h2 { margin: 0; font-size: 24px; font-weight: 600; }
                .content { padding: 40px 30px; }
                .status-icon { font-size: 48px; text-align: center; margin-bottom: 20px; }
                .message-box { background-color: #f7fafc; border-left: 4px solid {$color}; padding: 20px; margin: 20px 0; border-radius: 4px; }
                .footer { background-color: #f7fafc; text-align: center; padding: 20px; font-size: 12px; color: #718096; border-top: 1px solid #edf2f7; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>Application Update</h2>
                </div>
                <div class='content'>
                    <div class='status-icon'>{$icon}</div>
                    <p>Hello <strong>{$to_name}</strong>,</p>
                    
                    <div class='message-box'>
                        {$message_body}
                    </div>

                    <p>Best regards,</p>
                    <p><strong>InnovateMe Recruitment Team</strong></p>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " InnovateMe. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";

        return $this->sendEmail($to_email, $to_name, $subject, $message);
    }

    /**
     * Send email using PHPMailer if available, otherwise use SimpleSMTP or mail()
     */
    private function sendEmail($to_email, $to_name, $subject, $message)
    {
        // Try to use PHPMailer if available
        if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
            return $this->sendWithPHPMailer($to_email, $to_name, $subject, $message);
        } else {
            // Try SimpleSMTP for SMTP authentication
            return $this->sendWithSimpleSMTP($to_email, $to_name, $subject, $message);
        }
    }

    /**
     * Send email using PHPMailer
     */
    private function sendWithPHPMailer($to_email, $to_name, $subject, $message)
    {
        try {
            $mail = new PHPMailer\PHPMailer\PHPMailer(true);

            // Server settings
            $mail->isSMTP();
            $mail->Host = $this->smtp_host;
            $mail->SMTPAuth = true;
            $mail->Username = $this->smtp_username;
            $mail->Password = $this->smtp_password;
            $mail->SMTPSecure = $this->smtp_secure;
            $mail->Port = $this->smtp_port;
            $mail->CharSet = 'UTF-8';

            // Recipients
            $mail->setFrom($this->from_email, $this->from_name);
            $mail->addAddress($to_email, $to_name);

            // Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $message;
            $mail->AltBody = strip_tags($message);

            $mail->send();
            return ['success' => true, 'message' => 'Email sent successfully'];
        } catch (Exception $e) {
            error_log("PHPMailer Error: " . $mail->ErrorInfo);
            return ['success' => false, 'message' => 'Failed to send email: ' . $mail->ErrorInfo];
        }
    }

    /**
     * Send email using SimpleSMTP (for SMTP authentication without PHPMailer)
     */
    private function sendWithSimpleSMTP($to_email, $to_name, $subject, $message)
    {
        try {
            $smtp = new SimpleSMTP(
                $this->smtp_host,
                $this->smtp_port,
                $this->smtp_secure,
                $this->smtp_username,
                $this->smtp_password
            );

            return $smtp->send(
                $this->from_email,
                $this->from_name,
                $to_email,
                $to_name,
                $subject,
                $message
            );
        } catch (Exception $e) {
            error_log("SimpleSMTP Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to send email: ' . $e->getMessage()];
        }
    }

    /**
     * Send email using basic PHP mail() function (last resort fallback)
     */
    private function sendWithBasicMail($to_email, $to_name, $subject, $message)
    {
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: " . $this->from_name . " <" . $this->from_email . ">" . "\r\n";
        $headers .= "Reply-To: " . $this->from_email . "\r\n";

        $result = mail($to_email, $subject, $message, $headers);

        if ($result) {
            return ['success' => true, 'message' => 'Email sent successfully'];
        } else {
            return ['success' => false, 'message' => 'Failed to send email'];
        }
    }
}
