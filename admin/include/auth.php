<?php 
error_reporting(0);
session_start();
if(!isset($_SESSION['user_name'])){
header('Location: logout.php');
exit();
}
?>