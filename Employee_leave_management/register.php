<!DOCTYPE html>
<html>
<body>

<?php
include("config.php");

if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $sql = "INSERT INTO users (name,email,phone,password,role) 
            VALUES ('$name','$email','$phone','$password','$role')";

    $result = mysqli_query($conn, $sql);

    if($result){
         $user_id = mysqli_insert_id($conn);
         $total_leave = 12;  
        $approve_leave = 0;

        $sql2 = "INSERT INTO leave_balance (user_id, total_leave, approve_leave)
                 VALUES ('$user_id','$total_leave','$approve_leave')";
        mysqli_query($conn, $sql2);

        echo "User Registered  Successfully";
    }else{
        echo "failed";
    }
}
?>

<form method="post">
    <input type="text" name="name" placeholder="Name"><br><br>
    <input type="email" name="email" placeholder="Email"><br><br>
    <input type="text" name="phone" placeholder="Phone"><br><br>
    <input type="password" name="password" placeholder="Password"><br><br>
    
    <select name="role" id="">
        <option value="admin">Manager</option>
        <option value="user">User</option>
    </select>
    <input type="submit" name="submit" value="Register">
</form>

</body>
</html>
