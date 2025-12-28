<?php
require_once __DIR__ . '/includes/db.php';

$sql = "INSERT INTO bookings 
(checkin, checkout, hotel_id, room_id, rooms, adults, children, full_name, phone, email, address, message)
VALUES (?,?,?,?,?,?,?,?,?,?,?,?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "ssiiiissssss",
    $_POST['checkin'],
    $_POST['checkout'],
    $_POST['hotel_id'],
    $_POST['room_id'],
    $_POST['rooms'],
    $_POST['adults'],
    $_POST['children'],
    $_POST['full_name'],
    $_POST['phone'],
    $_POST['email'],
    $_POST['address'],
    $_POST['message']
);

if ($stmt->execute()) {
    echo "success";
} else {
    echo "error";
}
