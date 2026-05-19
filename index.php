<?php
 
session_start();
 
$_SESSION['user_id']=1;
$_SESSION['role']='admin';
 
header("Location: controllers/AdminController.php");
 
?>