<?php
session_start();
include "config.php";

if(!isset($_SESSION['username'])){
    header("Location: login.php");
}

$result = mysqli_query($conn,"SELECT * FROM activity_logs ORDER BY date_time DESC");
?>

<h2>Activity Logs</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Username</th>
    <th>Action</th>
    <th>Date & Time</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
    <td><?php echo $row['username']; ?></td>
    <td><?php echo $row['action']; ?></td>
    <td><?php echo $row['date_time']; ?></td>
</tr>
<?php } ?>

</table>