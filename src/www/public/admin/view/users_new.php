<?php
	$title = "Create New User";
	require_once '../includes/header.php';
?>
	<div class="row">
		<div class="col-lg-1"></div>
		<div class="col-lg-4">
			<h3>Add New User to The System</h3>
				<form action="../scripts/users.script.php" method="POST">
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
							<option value="Clerk">Clerk</option>
						</select>

						<label>Password</label>
						<input type="text" name="password" placeholder="Enter Password" class="form-control" required="">
					</div>
					<button type="submit" class="btn btn-primary form-control" name="register_user">Save User</button>
				</form>
		

		</div>
	</div>
<?php
	require_once '../includes/footer.php';
?>	