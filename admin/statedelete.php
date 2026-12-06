<?php
session_start();
include("config.php");
if(!isset($_SESSION['auser']))
{
	header("location:index.php");
	exit;
}
$sid = $_GET['id'];
$sql = "DELETE FROM state WHERE sid = {$sid}";
$result = mysqli_query($con, $sql);
if($result == true)
{
	$msg="<p class='alert alert-success'>State Deleted</p>";
	header("Location:stateadd.php?msg=$msg");
}
else{
	$msg="<p class='alert alert-warning'>State Not Deleted</p>";
	header("Location:stateadd.php?msg=$msg");
}
mysqli_close($con);
?>
