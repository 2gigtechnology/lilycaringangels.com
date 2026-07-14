<?php
	require_once '../scripts/conn.php';
	session_start();
	if (!isset($_SESSION['UserID'])) {
		#no session has been identified, do this
		header("Location: ../index.php?message=You are not logged in");
	}else{
		$UserID = $_SESSION['UserID'];
		$name = $_SESSION['name'];
		
	}
?>
<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" type="text/css" href="../css/cars.css">
	<link rel="stylesheet" type="text/css" href="../css/bootstrap.min.css">
	<link rel="icon" type="images/png" href="../images/icon.png">
	<title><?php echo $title; ?> | Lily Caring Angels Ltd Admin</title>
</head>
<body class="container-fluid">
	
		

		<div class="top-right">
			<img src="../images/web_logo.png" height="50px">
			Website Administration<br/>
			You are Logged in as <b><?php  echo $name; ?></b>
		</div>
	
	<section class="nav">
		<button class="btn btn-primary" onclick="window.location='../view/reviews.php'">Reviews</button>



	
		
		<button class="btn btn-success" onclick="window.location='../view/users.php'">Users</button>
		<button class="btn btn-success" onclick="window.location='../view/users_new.php'">Add New User</button>
		
		<button class="btn btn-danger" onclick="window.location='../scripts/users.script.php?LogoutID=<?php echo $UserID; ?>'">Log Out</button>
	

	</section>

	