<?php
$title = "Users";
	require '../includes/header.php';
?>
	<section class="row ">
		<div class="col-lg-8">
			<h3>System Users</h3>

<?php
	if (isset($_GET['message'])) {
		#notification
		echo $_GET['message'];
	}
?>
			<table class="table table-striped">
				<thead>
					<th>#</th>
					<th>Name</th>
					<th>Role</th>
					<th>Email</th>
					<th>Actions</th>
				</thead>

				<tbody>
<?php
	$sql = "SELECT * FROM users";
	$users = mysqli_query($conn , $sql);

	while ($user_array = mysqli_fetch_assoc($users)) {
		# user info
		$name = $user_array['surname'];
		$role = $user_array['role'];
		$email = $user_array['email'];
		$uid = $user_array['UserID'];
		$name = $user_array['name'];

		echo '
					<tr>
						<td>'.$uid.'</td>
						<td>'.$name.'</td>
						<td>'.$role.'</td>
						<td>'.$email.'</td>
						<td>
							<form action="../scripts/users.script.php" method="POST">
								<input type="hidden" name="uid" value="'.$uid.'">
								<button class="btn btn-danger" type="submit" name="delete_user">Delete</button>
							</form>
						</td>

					</tr>
		';
	}
?>					
					
				</tbody>
			</table>
		</div>
	</section>
<?php
	require_once '../includes/footer.php';
?>