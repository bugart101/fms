<?php
include '../server/db_connect.php';

$id = $_POST['id'] ?? null;
if (!$id) exit('invalid');

$stmt = $conn->prepare("DELETE FROM requests WHERE id=?");
$stmt->bind_param("i", $id);

echo $stmt->execute() ? 'success' : 'error';
?>
