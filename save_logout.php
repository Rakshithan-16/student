<?php
include 'db.php';

$image = $_POST['image'];
$location = $_POST['location'];

$image = str_replace('data:image/png;base64,', '', $image);
$image = str_replace(' ', '+', $image);

$imageName = "uploads/logout_" . time() . ".png";
file_put_contents($imageName, base64_decode($image));

$date = date("Y-m-d");
$time = date("H:i:s");

$sql = "UPDATE attendance
SET logout_photo='$imageName',
    logout_time='$time',
    logout_location='$location'
WHERE user_id=1 AND date='$date'";

$conn->query($sql);
?>