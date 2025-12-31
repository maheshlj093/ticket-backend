<?php
// require_once "PHPMailer/src/PHPMailer.php";
// require_once "PHPMailer/src/SMTP.php";
// require_once "PHPMailer/src/Exception.php";

// use PHPMailer\PHPMailer\PHPMailer;
// use PHPMailer\PHPMailer\Exception;

// function sendEmailAlert($data)
// {
//     $mail = new PHPMailer(true);

//     try {
//         // SMTP CONFIG
//         $mail->isSMTP();
//         $mail->Host       = 'smtp.gmail.com';
//         $mail->SMTPAuth   = true;
//         $mail->Username   = 'maheshlj093@gmail.com'; 
//         $mail->Password   = 'YOUR_16_DIGIT_APP_PASSWORD'; 
//         $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
//         $mail->Port       = 587;

//         // HEADERS
//         $mail->setFrom('maheshlj093@gmail.com', 'Ticket Alert System');
//         $mail->addAddress('admin@gmail.com');

//         // CONTENT
//         $mail->isHTML(true);
//         $mail->Subject = '📢 New Ticket Raised';

//         $mail->Body = "
//             <h3>New Ticket Raised</h3>
//             <p><b>Type:</b> {$data['ticketType']}</p>
//             <p><b>Student:</b> {$data['student']}</p>
//             <p><b>Mobile:</b> {$data['mobile']}</p>
//             <p><b>Registration:</b> {$data['reg']}</p>
//             <p><b>Description:</b> {$data['description']}</p>
//         ";

//         $mail->send();
//         return true;

//     } catch (Exception $e) {
//         return $mail->ErrorInfo;
//     }
// }
