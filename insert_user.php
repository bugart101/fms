<?php
include 'server/db_connect.php';


foreach ($users as [$username, $password, $role]) {
  $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
  $stmt->bind_param("sss", $username, $password, $role);
  $stmt->execute();


}
echo "Users inserted.";
?>