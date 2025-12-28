<?php
require_once __DIR__ . '/includes/db.php';

$hotel_id = $_GET['hotel_id'];

$result = $conn->query("SELECT * FROM rooms WHERE hotel_id='$hotel_id'");

echo "<option>Select Room</option>";

while ($row = $result->fetch_assoc()) {
    echo "<option>{$row['room_name']}</option>";
}
?>
<? echo $hotel_id; ?>