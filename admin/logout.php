<?php
session_start();
$_SESSION['admin_login']='';
$_SESSION['admin_id']='';
session_destroy();
header('location:index.php');
exit;
?>
