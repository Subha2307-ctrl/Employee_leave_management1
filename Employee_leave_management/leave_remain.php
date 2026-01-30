<?php
include("config.php");
include("adminc.php");

$sql = "SELECT * FROM leave_balance";
$result = mysqli_query($conn, $sql);
?>

<table border="1">
<tr>
    <th>User ID</th>
    <th>Total Leave</th>
    <th>Approved Leave</th>
    <th>Available Leave</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
    $available = $row['total_leave'] - $row['approve_leave'];
?>
<tr>
    <td><?php echo $row['user_id']; ?></td>
    <td><?php echo $row['total_leave']; ?></td>
    <td><?php echo $row['approve_leave']; ?></td>
    <td><?php echo $available; ?></td>
</tr>
<?php } ?>
</table>
