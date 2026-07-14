<?php
	require_once 'scripts/conn.php';
	$sql = "SELECT UserID FROM users ";
	$result = mysqli_query($conn, $sql);

	$count = mysqli_num_rows($result);

	if ($count > 0) {
		# do this for first time logins
		header("Location: index.php/message='Login First'");
	}
?>
<!DOCTYPE html>
<html>
<head>
	<title>Lily Caring Angels | Adminstration Panel</title>
	<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="css/cars.css">
</head>
<body class="container-fluid">
	
		<div class="row">
		<div class="col-lg-1"></div>
		<div class="col-lg-4">
			<h3>Create Your Account for The System</h3>
				<form action="scripts/users.script.php" method="POST">
					<div class="form-group">
						<label>Name</label>
						<input type="text" name="name" placeholder="Enter Name" required="" class="form-control">

						<label>Surname</label>
						<input type="text" name="surname" placeholder="Enter Surname" class="form-control" required="">

						<label>Email</label>
						<input type="email" name="email" placeholder="Enter Email" class="form-control" required="">
						<label>Role</label>
						<select name="role" required="" class="form-control">
							<option value="">Select</option>
							<option value="Admin">Admin</option>
							<option value="Author">Author</option>
						</select>

						<label>Password</label>
						<input type="password" name="password" placeholder="Enter Password" class="form-control" required="">
					</div>
					<button type="submit" class="btn btn-primary form-control" name="register_user">Save User</button>
				</form>
		

		</div>
	</div>


</body>
</html>