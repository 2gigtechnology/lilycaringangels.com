<?php
	require_once 'scripts/conn.php';
	$sql = "SELECT UserID FROM users ";
	$result = mysqli_query($conn, $sql);

	$count = mysqli_num_rows($result);

	if ($count < 1) {
		# do this for first time logins
		header("Location: fy_uuyahhjapppyayy.php");
	}
?>
<!DOCTYPE html>
<html>
<head>
	<title>Lily Caring Angels | Admin</title>
	<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="css/cars.css">
</head>
<body class="container-fluid">
	
		<div class="row">
			<div class="col-md-4"></div>
			<div class="col-md-4 col-xs-12 col-md-offset-6">
				<img src="images/web_logo.png" height="70px" class="logo">
				<form method="POST" action="scripts/users.script.php">
					<div class="form-group">
						<label>Email</label>
						<input type="email" name="email" placeholder="Enter Email" class="form-control" required="">
						<label>Password</label>
						<input type="password" name="password" placeholder="Enter Pasword" class="form-control" required="">
						

					</div>
					<button class="btn btn-primary form-control" type="submit" name="login">Signin</button>
				</form>
			</div>
		</div>


</body>
</html>
