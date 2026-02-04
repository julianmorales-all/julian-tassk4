<?php
include 'db.php';

$sql = "SELECT NOW() AS now_time";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

echo "<h3>Current Date & Time: " . $row['now_time'] . "</h3>";
?>
