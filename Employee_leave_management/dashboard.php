<?php
include("auth.php");

if($_SESSION['user_role']=='admin'){
         echo "<a class='approve_btn' href='approve.php'>Approve leave</a>";
         echo "<a class='approve_btn' href='leave_remain.php'>Remain leave</a>";
}

if($_SESSION['user_role']=='user'){
        echo "<a class='apply_btn' href='apply_leave.php'>Apply leave</a>";
        echo "<a class='approve_btn' href='userleave_remain.php'>Remain leave</a>";

}
?>
<br>
<br>
<form action="logout.php" method="post">
    <button type="submit">Logout</button>
</form>

 <style>
    .approve_btn{
        padding:5px 10px;
        background:green;
        color:white;
        border-radius:5px;

    }
    .apply_btn{
        padding:5px 10px;
        background:blue;
        color:white;
        border-radius:5px;

    }
</style>