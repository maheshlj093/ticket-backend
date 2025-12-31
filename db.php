<?php
$conn = mysqli_connect("localhost", "root", "", "ticket_system");
if (!$conn) {
  die("DB Connection Failed");
}
