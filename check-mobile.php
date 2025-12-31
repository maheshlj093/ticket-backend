<?php
include "cors.php";
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);
$mobile = $data['mobile'];


$q = mysqli_query($conn, "SELECT id, role FROM users WHERE mobile='$mobile'");

if (mysqli_num_rows($q)) {
  echo json_encode([
    "exists" => true,
    "user" => mysqli_fetch_assoc($q)
  ]);
} else {
  echo json_encode(["exists" => false]);
}