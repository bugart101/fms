<?php
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "facility_db");
if ($conn->connect_error) {
  die(json_encode(["error" => "Database connection failed."]));
}

$sql = "SELECT id, requester, request_title, facility, other_facility, date_of_use, start_time, end_time, description, status FROM requests";
$result = $conn->query($sql);

$events = [];
while ($row = $result->fetch_assoc()) {
  $facility_name = ($row["facility"] === "OTHER" && !empty($row["other_facility"]))
    ? $row["other_facility"]
    : $row["facility"];

  // Color code by status
  $color = "#007bff"; // default blue
  if ($row["status"] === "Approved") $color = "green";
  if ($row["status"] === "Pending")  $color = "orange";
  if ($row["status"] === "Declined") $color = "red";

  $events[] = [
    "id" => $row["id"],
    "title" => $row["request_title"] . " (" . date("h:i A", strtotime($row["start_time"])) . ")",
    "start" => $row["date_of_use"],
    "color" => $color,
    "textColor" => "white",
    "extendedProps" => [
      "requester" => $row["requester"],
      "facility" => $facility_name,
      "start_time" => date("h:i A", strtotime($row["start_time"])),
      "end_time" => date("h:i A", strtotime($row["end_time"])),
      "description" => $row["description"],
      "status" => $row["status"]
    ]
  ];
}

echo json_encode($events);
$conn->close();
?>
