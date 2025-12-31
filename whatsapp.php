<?php
include "cors.php";
function sendWhatsAppAlert($data){
  $msg = "📢 New Ticket\nType: {$data['ticketType']}\nStudent: {$data['student']}";
  // Integrate Twilio / Meta API here
}
