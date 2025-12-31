<?php
include "cors.php";
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);
mysqli_query($conn, "DELETE FROM tickets WHERE id='{$data['id']}'");
echo json_encode(["message"=>"Deleted"]);
