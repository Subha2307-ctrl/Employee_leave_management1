<?php
session_start();
include("config.php");

$user_id = $_SESSION['user_id'];  

$sql = "SELECT * FROM leave_balance WHERE user_id='$user_id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

$total_leave = $row['total_leave'];
$approve_leave = $row['approve_leave'];
$available_leave = $total_leave - $approve_leave;
?>

<h2>My Leave Balance</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Total Leave</th>
    <th>Approved Leave</th>
    <th>Available Leave</th>
</tr>
<tr>
    <td><?php echo $total_leave; ?></td>
    <td><?php echo $approve_leave; ?></td>
    <td><?php echo $available_leave; ?></td>
</tr>
</table>
