<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$ptitle='Growise';
$fromemail='kmehakpreet041@gmail.com'; 
$password='rceh ynrr endd txby';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/SMTP.php';        
$mail = new PHPMailer(true);
    try { 
    $mail->isSMTP();  
    $mail->SMTPDebug = 0;
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;                                  
    $mail->Username   = $fromemail;                  
    $mail->Password   = $password;                    
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;  
    $mail->Port       = 587;                                  
    $mail->setFrom($fromemail,$ptitle);
    $mail->addAddress($toId,$toName);
    $mail->addReplyTo($fromemail,'Information');
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body    = $message;  
    $mail->send();                  
    echo $successmsg;
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>