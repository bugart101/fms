<?php
include '../server/db_connect.php';

$id = $_POST['id'] ?? 0;
$column = $_POST['column'] ?? '';
$value = $_POST['value'] ?? '';

if (!$id || !$column || !$value) {
  echo "error";
  exit;
}

$conn->query("UPDATE requests SET $column='$value' WHERE id=$id");

// Fetch current approvals
$q = $conn->query("SELECT status_adviser, status_principal, status_gso, status_vp FROM requests WHERE id=$id");
$row = $q->fetch_assoc();
$statuses = [$row['status_adviser'], $row['status_principal'], $row['status_gso'], $row['status_vp']];

// Determine overall status
if (in_array('denied', $statuses)) {
  $overall = 'Declined';
} elseif (count(array_unique($statuses)) === 1 && $statuses[0] === 'approved') {
  $overall = 'Approved';
} else {
  $overall = 'Pending';
}

$conn->query("UPDATE requests SET status='$overall' WHERE id=$id");

echo "success";
?>
