<?php
$conn = mysqli_connect("localhost", "root", "", "castor_retreat");

if (!$conn) {
  die("Database connection failed");
}
session_start();
?>