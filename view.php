<?php
include 'db.php';
$result = $conn->query("SELECT * FROM attendance ORDER BY id DESC");
?>

<h2>Attendance Records</h2>

<?php while($row = $result->fetch_assoc()) { ?>

<b>Date:</b> <?php echo $row['date']; ?><br>
<b>Login Time:</b> <?php echo $row['login_time']; ?><br>
<b>Login Location:</b> <?php echo $row['login_location']; ?><br>
<img src="<?php echo $row['login_photo']; ?>" width="150"><br><br>

<b>Logout Time:</b> <?php echo $row['logout_time']; ?><br>
<b>Logout Location:</b> <?php echo $row['logout_location']; ?><br>
<img src="<?php echo $row['logout_photo']; ?>" width="150"><br>

<hr>

<?php } ?>