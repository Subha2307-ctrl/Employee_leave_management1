
<?php
session_start();
include("config.php");

if(isset($_POST['submit'])){

    $usermail = $_POST['usermail'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$usermail' AND password='$password'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);
    if($result){
        if(mysqli_num_rows($result) > 0){
            $_SESSION['user_id']=$user['user_id'];
            $_SESSION['user_name']=$user['Name'];
            $_SESSION['user_role']=$user['role'];
            header('Location:dashboard.php');
            
        } else {
            echo "Invalid Email or Password";
        }
    } else {
        echo "error"; 
    }
}
?>

<form method="post">
    <input type="email" name="usermail" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <input type="submit" name="submit" value="Login">
</form>
 