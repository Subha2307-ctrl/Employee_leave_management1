<!DOCTYPE html>
<html>
<body>

<?php
session_start();
include("config.php");

if(isset($_POST['submit'])){

     $user_id = $_SESSION['user_id'];
     $name = $_SESSION['user_name'];
     $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $reason = $_POST['reason'];
    $leave_type = $_POST['leave_type'];
   

    $sql = "INSERT INTO leave_request (user_id, name, start_date, end_date, reason, leave_type)
            VALUES ('$user_id','$name','$start_date','$end_date','$reason','$leave_type')";

    $result = mysqli_query($conn, $sql);

    if($result){
        echo "Leave Applied Successfully";
    }else{
        echo "Error: " . mysqli_error($conn);
    }
}
?>


<form method="post">


 
    <input type="date" name="start_date" required><br><br>

    <input type="date" name="end_date" required><br><br>

    <textarea name="reason" placeholder="Reason for leave"></textarea><br><br>

    <select name="leave_type">
        <option value="Vacation">Vacation</option>
        <option value="Sick Leave">Sick Leave</option>
    </select><br><br>

    <input type="submit" name="submit" value="Apply Leave">

</form>

</body>
</html>
