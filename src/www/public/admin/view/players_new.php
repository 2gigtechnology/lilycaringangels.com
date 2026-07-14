<?php
	$title = "Add New Vehicle";
	require_once '../includes/header.php';
?>
	<div class="row">
		<div class="col-lg-3"></div>
		<div class="col-lg-4">
			<h3>Add New Player to The Records</h3>
				<form action="../scripts/players.script.php" method="POST" enctype="multipart/form-data">
					<input type="hidden" name="UserID" value="<?php echo $UserID  ?>">
					<div class="form-group">
						<label>First Name(s)</label>
						<input type="text" name="name" placeholder="Enter Player Name" required="" class="form-control">

						<label>Surname</label>
						<input type="text" name="surname" placeholder="Enter Surname" class="form-control" required="">

						<label>Nick Name</label>
						<input type="text" name="nick_name" placeholder="Enter Nick Name" class="form-control">

						<label>Date of Birth</label>
						<input type="date" name="dob" placeholder="Enter Nick Name" class="form-control" required="">

						<label>Player Position</label>
						<select name="position" required="" class="form-control">
							<option value="">Position</option>
							<option value="Goal Keeper">Goal Keeper</option>
							<option value="Defender">Defender</option>
							<option value="Midfielder">Midfielder</option>
							<option value="Forward">Forward</option>
						</select>

						<label>Nationality</label>
						<input type="text" name="nationality" placeholder="Enter Nationality" class="form-control" required="">

						<label>Weight (Kg)</label>
						<input type="text" name="weight" placeholder="Enter Weight eg 74.8" class="form-control" required="">

						<label>Height (metres)</label>
						<input type="text" name="height" placeholder="Enter Height eg 1.70" class="form-control" required="">


						<label>Natural Foot</label>
						<select name="foot" required="" class="form-control">
							<option value="">Select</option>
							<option value="Right">Right</option>
							<option value="Left">Left</option>
							<option value="both">Both</option>
						</select>

						<label>Goals</label>
						<input type="number" name="goals" placeholder="Enter Number of goals" class="form-control">

						<label>Former Clubs</label>
						<textarea name="former_clubs" class="form-control" rows="4" placeholder="Enter Former Clubs"></textarea>
						

						<label>Picture</label>
						<input type="file" name="picture" class="form-control" required="">
						
					</div>
					<button type="submit" class="btn btn-primary form-control" name="add_player">Save Player</button>
				</form>
		

		</div>
	</div>
<?php
	require_once '../includes/footer.php';
?>	