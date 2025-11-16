<?php
$servername = "localhost";
$username = "root"; // default for XAMPP
$password = ""; // leave blank unless you set one
$database = "facility_db"; // ← change to your database name

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
