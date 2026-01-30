<?php
include("config.php");
include("adminc.php");

$id = $_GET['id'];
$status = $_GET['status'];

$sql = "UPDATE leave_request SET status='$status' WHERE id='$id'";
$result = mysqli_query($conn, $sql);
$sql2 = "SELECT * FROM leave_request WHERE id='$id'";
$request = mysqli_fetch_assoc(mysqli_query($conn, $sql2));
$user_id = $request['user_id'];
$days = (strtotime($request['end_date']) - strtotime($request['start_date'])) / 86400 + 1;
 
if($status == "approved") {
    $sql3 = "SELECT approve_leave FROM leave_balance WHERE user_id='$user_id'";
    $balance = mysqli_fetch_assoc(mysqli_query($conn, $sql3));

    $new_leave = $balance['approve_leave'] + $days;
    $sql4 = "UPDATE leave_balance SET approve_leave='$new_leave' WHERE user_id='$user_id'";
    mysqli_query($conn, $sql4);
}

if($result){
    header("Location: approve.php");
}
?>
