<?php
$conn = new mysqli("localhost", "root", "", "facility_db");
if ($conn->connect_error) {
  die("Database connection failed: " . $conn->connect_error);
}

$requester = $_POST['requester'];
$request_title = $_POST['request-title'];
$facility = $_POST['facility'];
$other_facility = $_POST['other-facility'];
$date_of_use = $_POST['date-of-use'];
$time_slot = $_POST['time-slot'];
$start_time = $_POST['start-time'];
$end_time = $_POST['end-time'];
$description = $_POST['description'];
$status = 'Pending'; // Default status

$sql = "INSERT INTO requests (requester, request_title, facility, other_facility, date_of_use, time_slot, start_time, end_time, description, status)
VALUES ('$requester', '$request_title', '$facility', '$other_facility', '$date_of_use', '$time_slot', '$start_time', '$end_time', '$description', '$status')";

if ($conn->query($sql) === TRUE) {
  echo "success";
} else {
  echo "error: " . $conn->error;
}

$conn->close();
?>
