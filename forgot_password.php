<?php
require 'db.php';

// Include PHPMailer files
require 'phpMailer/src/PHPMailer.php';
require 'phpMailer/src/SMTP.php';
require 'phpMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    
    if ($email) {
        // Check if email exists in database
        $stmt = $pdo->prepare('SELECT id_utilizator FROM utilizatori WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user) {
            // Generate token
            $token = bin2hex(random_bytes(16));
            $token_hash = hash("sha256", $token);
            $expiry = date("Y-m-d H:i:s", time() + 60 * 30); // 30 minutes
            
            // Store token in database (replace existing if any)
            $stmt = $pdo->prepare('
                INSERT INTO password_resets (id_utilizator, reset_token_hash, token_expires_at) 
                VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE 
                reset_token_hash = VALUES(reset_token_hash),
                token_expires_at = VALUES(token_expires_at)
            ');
            $stmt->execute([$user['id_utilizator'], $token_hash, $expiry]);
            
            // Send email with reset link
            $reset_link = "http://localhost/MyFolder/practice/reset_password.php?token=" . $token;
            
            $mail = new PHPMailer(true);
            
            try {
                // Server settings
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 's3nd3r3mail@gmail.com';
                $mail->Password   = 'mvel fpfy afaz hyks';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                // Recipients
                $mail->setFrom('s3nd3r3mail@gmail.com', 'Practice App');
                $mail->addAddress($email);

                // Content
                $mail->isHTML(true);
                $mail->Subject = 'Password Reset Request';
                $mail->Body    = "
                    <h3>Password Reset Request</h3>
                    <p>You requested a password reset. Click the link below to reset your password:</p>
                    <p><a href='$reset_link'>Reset Password</a></p>
                    <p>This link will expire in 30 minutes.</p>
                    <p>If you didn't request this, please ignore this email.</p>
                ";
                $mail->AltBody = "You requested a password reset. Visit this link to reset your password: $reset_link (expires in 30 minutes)";

                $mail->send();
                echo "email_sent";
                
            } catch (Exception $e) {
                echo "email_failed";
            }
            
        } else {
            echo "email_not_found";
        }
    } else {
        echo "invalid_email";
    }
}
?>