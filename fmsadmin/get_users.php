<?php
include '../server/db_connect.php';

$sql = "SELECT username, password, fullname, role, education_level, category, subcategory 
        FROM users 
        ORDER BY id DESC";

$result = $conn->query($sql);

$users = [];
if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $users[] = $row;
  }
}

header('Content-Type: application/json');
echo json_encode($users);
?>
