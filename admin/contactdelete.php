<?php
session_start();
include("config.php");
if(!isset($_SESSION['auser']))
{
	header("location:index.php");
	exit;
}
$cid = $_GET['id'];
$sql = "DELETE FROM contact WHERE cid = {$cid}";
$result = mysqli_query($con, $sql);
if($result == true)
{
	$msg="<p class='alert alert-success'>Contact Deleted</p>";
	header("Location:contactview.php?msg=$msg");
}
else{
	$msg="<p class='alert alert-warning'>Contact Not Deleted</p>";
	header("Location:contactview.php?msg=$msg");
}
mysqli_close($con);
?>
