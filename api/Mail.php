<?php
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    require 'PHPMailer/Exception.php';
    require 'PHPMailer/PHPMailer.php';
    require 'PHPMailer/SMTP.php';

class Mail {
    
    public static function sendEmail($receiverEmail, $subject, $messageBody) {
        
      	$mail = new PHPMailer(true);

            
            try {
                // Server settings
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com'; // your SMTP server
                $mail->SMTPAuth   = true;
                $mail->Username   = 'mahollandpc@gmail.com';
                $mail->Password   = 'xxxxx';
                $mail->SMTPSecure = 'tls';
                $mail->Port       = 587;
				
                $mail->setFrom('info@mahollandpc.com', 'Maholland PC');
                $mail->addReplyTo('info@mahollandpc.com', 'Maholland PC');
                // Recipients
                $mail->addAddress($receiverEmail);

                // Content
                $mail->isHTML(true);
                $mail->Subject = $subject;
                $mail->Body    = '<b>'.$messageBody.'</b>';

                $mail->send();
               
            } catch (Exception $e) {
                
            }
    }
}