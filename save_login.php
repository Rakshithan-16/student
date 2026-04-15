<?php
include 'db.php';

$image = $_POST['image'];
$location = $_POST['location'];

$image = str_replace('data:image/png;base64,', '', $image);
$image = str_replace(' ', '+', $image);

$imageName = "uploads/login_" . time() . ".png";
file_put_contents($imageName, base64_decode($image));

$date = date("Y-m-d");
$time = date("H:i:s");

$sql = "INSERT INTO attendance
(user_id, login_photo, login_time, login_location, date)
VALUES
(1, '$imageName', '$time', '$location', '$date')";

$conn->query($sql);
?>