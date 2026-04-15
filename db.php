<?php
$conn = new mysqli("localhost", "root", "", "track_clock_hr");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>