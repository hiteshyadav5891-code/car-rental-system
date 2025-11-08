<?php
// db.php - database connection and session
session_start();
$conn = new mysqli("localhost", "root", "", "car_rental_hitesh");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>