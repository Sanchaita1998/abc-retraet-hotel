<?php
include '../includes/db.php';

$username = $_POST['username'];
$password = md5($_POST['password']); // same as DB

$sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) === 1) {
    $_SESSION['admin'] = $username;
    header("Location: dashboard.php");
    exit;
} else {
    echo "Invalid Username or Password";
}
