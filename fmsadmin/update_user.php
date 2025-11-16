<?php
require '../server/db_connect.php'; // adjust to your actual DB connection file

$username = $_POST['username'];
$password = $_POST['password'];
$fullname = $_POST['fullname'];
$role = $_POST['role'];
$eduLevel = $_POST['eduLevel'];
$category = $_POST['category'];
$subcategory = $_POST['subcategory'];

$sql = "UPDATE users SET 
  password = ?, 
  fullname = ?, 
  role = ?, 
  education_level = ?, 
  category = ?, 
  subcategory = ?
WHERE username = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssss", $password, $fullname, $role, $eduLevel, $category, $subcategory, $username);

if ($stmt->execute()) {
  echo "success";
} else {
  echo "error: " . $stmt->error;
}
?>