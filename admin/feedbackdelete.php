<?php
session_start();
include("config.php");
if(!isset($_SESSION['auser']))
{
	header("location:index.php");
	exit;
}
$fid = $_GET['id'];
$sql = "DELETE FROM feedback WHERE fid = {$fid}";
$result = mysqli_query($con, $sql);
if($result == true)
{
	$msg="<p class='alert alert-success'>Feedback Deleted</p>";
	header("Location:feedbackview.php?msg=$msg");
}
else{
	$msg="<p class='alert alert-warning'>Feedback Not Deleted</p>";
	header("Location:feedbackview.php?msg=$msg");
}
mysqli_close($con);
?>
