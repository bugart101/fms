<?php
include '../server/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username    = $_POST['username'] ?? '';
  $password    = $_POST['password'] ?? '';
  $fullname    = $_POST['fullname'] ?? '';
  $role        = $_POST['role'] ?? '';
  $eduLevel    = $_POST['eduLevel'] ?? '';
  $category    = $_POST['category'] ?? '';
  $subcategory = $_POST['subcategory'] ?? '';

  // ✅ If role doesn't require these fields, set defaults
  if (in_array($role, ['prospective_client', 'gym', 'admin'])) {
    $eduLevel    = 'N/A';
    $category    = 'N/A';
    $subcategory = 'N/A';
  }

  // ✅ Validate required fields (now eduLevel isn't required for those roles)
  if ($username && $password && $fullname && $role) {

    // Optional: hash password for security (recommended)
    // $password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("
      INSERT INTO users (username, password, fullname, role, education_level, category, subcategory)
      VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("sssssss", $username, $password, $fullname, $role, $eduLevel, $category, $subcategory);

    if ($stmt->execute()) {
      echo "success";
    } else {
      echo "error: " . $conn->error;
    }

    $stmt->close();
  } else {
    echo "error: missing required fields";
  }
}
?>
