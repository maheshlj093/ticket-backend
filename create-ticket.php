<?php
include "cors.php";
include "db.php";
include "sendEmail.php";

$data = json_decode(file_get_contents("php://input"), true);
$data['subject']     = $data['subject'] ?? '';
$data['student']     = $data['student'] ?? '';
$data['mobile']      = $data['mobile'] ?? '';
$data['reg']         = $data['reg'] ?? '';
$data['description'] = $data['description'] ?? '';

mysqli_query($conn,
 "INSERT INTO tickets (ticket_type,subject_name,student_name,student_mobile,registration_no,remarks)
  VALUES (
   '{$data['ticketType']}',
   '{$data['subject']}',
   '{$data['student']}',
   '{$data['mobile']}',
   '{$data['reg']}',
   '{$data['remarks']}'
  )"
);

$data = json_decode(file_get_contents("php://input"), true);


// sendEmailAlert([
//     "ticketType"   => $data['ticketType'],
//     "student"      => $data['student'],
//     "mobile"       => $data['mobile'],
//     "reg"       => $data['reg'],
//     "description"  => $data['remarks']
// ]);

echo json_encode(["message" => "✅ Ticket Raised Successfully"]);
