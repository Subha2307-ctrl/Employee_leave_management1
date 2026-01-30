<?php
include("auth.php");
if($_SESSION['user_role']!=='admin'){
    echo "access denied";
    exit;
}
?>