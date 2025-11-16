<?php
include '../server/db_connect.php';

$id = $_POST['id'] ?? null;
$requester = $_POST['requester'] ?? '';
$request_title = $_POST['request_title'] ?? '';
$date_of_use = $_POST['date_of_use'] ?? '';
$purpose = $_POST['purpose'] ?? '';

if (!$id) {
  exit('invalid');
}

$stmt = $conn->prepare("UPDATE requests SET requester=?, request_title=?, date_of_use=?, description=? WHERE id=?");
$stmt->bind_param("ssssi", $requester, $request_title, $date_of_use, $purpose, $id);

echo $stmt->execute() ? 'success' : 'error';
?>
