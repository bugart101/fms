<?php
include '../server/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');

  if (!empty($username)) {
    $stmt = $conn->prepare("DELETE FROM users WHERE username = ?");
    if (!$stmt) {
      echo "error: failed to prepare statement - " . $conn->error;
      exit;
    }

    $stmt->bind_param("s", $username);

    if ($stmt->execute()) {
      if ($stmt->affected_rows > 0) {
        echo "success";
      } else {
        echo "error: user not found";
      }
    } else {
      echo "error: " . $stmt->error;
    }

    $stmt->close();
  } else {
    echo "error: missing username";
  }
} else {
  echo "error: invalid request method";
}
?>
