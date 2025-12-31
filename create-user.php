<?php
include "cors.php";
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);
$mobile = $data['mobile'];
$username = $data['username'];
$password = password_hash($data['password'], PASSWORD_BCRYPT);

mysqli_query($conn,
 "INSERT INTO users (mobile, username, password)
  VALUES (
    '$mobile',
    '$username',
    '$password'
  )"
);
echo json_encode(["message" => "Account created successfully!"]);
