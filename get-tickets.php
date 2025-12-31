<?php
include "cors.php";
include "db.php";

$res = mysqli_query($conn, "SELECT * FROM tickets ORDER BY created_at DESC");
$data = [];
while($row = mysqli_fetch_assoc($res)){
  $data[] = $row;
}
echo json_encode($data);
