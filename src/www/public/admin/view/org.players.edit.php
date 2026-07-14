<?php
	$title = "Edit Player Details";
	require_once '../includes/header.php';

		if (isset($_GET['ThePlayer'])) {
		# code...
		$PlayerID = mysqli_real_escape_string($conn , $_GET['ThePlayer']);
		$sql = "SELECT * FROM players WHERE PlayerID='$PlayerID'";
		$players = mysqli_query($conn , $sql);

	while ($player_array = mysqli_fetch_assoc($players)) {
		# PLAYER
		$name = $player_array['name'];
		$surname = $player_array['surname'];
		$nick_name = $player_array['nick_name'];
		$position = $player_array['position'];
		$dob = $player_array['dob'];
		$foot = $player_array['foot'];
		$nationality = $player_array['nationality'];
		$picture = $player_array['picture'];
		$height = $player_array['height'];
		$weight = $player_array['weight'];
		$goals = $player_array['goals'];
		$former_clubs = $player_array['former_clubs'];
		$PlayerID = $player_array['PlayerID'];
		
	}

	}

	if (isset($_GET['edit_player'])) {
		# code...
		$PlayerID = $_GET['ThePlayer'];
		
		$sql = "SELECT * FROM players WHERE PlayerID='$PlayerID'";
		$players = mysqli_query($conn , $sql);

	while ($player_array = mysqli_fetch_assoc($players)) {
		# user info
		$name = $player_array['name'];
		$surname = $player_array['surname'];
		$nick_name = $player_array['nick_name'];
		$position = $player_array['position'];
		$dob = $player_array['dob'];
		$foot = $player_array['foot'];
		$nationality = $player_array['nationality'];
		$picture = $player_array['picture'];
		$height = $player_array['height'];
		$weight = $player_array['weight'];
		$goals = $player_array['goals'];
		$former_clubs = $player_array['former_clubs'];
		$PlayerID = $player_array['PlayerID'];
		
	}
}



?>
	<div class="row">
		
		<div class="col-lg-5 col-sm-12">
			<h3>Edit Player Details</h3>
				<form action="../scripts/players.script.php" method="GET">
					<input type="hidden" name="PlayerID" value="<?php echo $PlayerID  ?>">
					<input type="hidden" name="UserID" value="<?php echo $UserID  ?>">
					<div class="form-group">
						<label>First Name(s)</label>
						<input type="text" name="name" placeholder="Enter Player Name" value="<?php echo $name ?>" required="" class="form-control">

						<label>Surname</label>
						<input type="text" name="surname" placeholder="Enter Surname" value="<?php echo $surname ?>"  class="form-control" required="">

						<label>Nick Name</label>
						<input type="text" name="nick_name" placeholder="Enter Nick Name" value="<?php echo $nick_name ?>" class="form-control">

						<label>Date of Birth</label>
						<input type="date" name="dob" value="<?php echo $dob ?>" placeholder="Enter Nick Name" class="form-control" required="">

						<label>Player Position</label>
						<select name="position" class="form-control">
							<option value="<?php echo $position ?>"><?php echo $position ?></option>
							<option value="Goal Keeper">Goal Keeper</option>
							<option value="Defender">Defender</option>
							<option value="Midfielder">Midfielder</option>
							<option value="Forward">Forward</option>
						</select>

						<label>Nationality</label>
						<input type="text" name="nationality" placeholder="Enter Nationality" value="<?php echo $nationality ?>" class="form-control" required="">

						<label>Weight (Kg)</label>
						<input type="text" name="weight" placeholder="Enter Weight eg 74.8" value="<?php echo $weight ?>" class="form-control" required="">

						<label>Height (metres)</label>
						<input type="text" name="height" placeholder="Enter Height eg 1.70" value="<?php echo $height ?>" class="form-control" required="">


						<label>Natural Foot</label>
						<select name="foot" required="" class="form-control">
							<option value=""><?php echo $foot ?></option>
							<option value="Right">Right</option>
							<option value="Left">Left</option>
							<option value="both">Both</option>
						</select>

						<label>Goals</label>
						<input type="number" name="goals" value="<?php echo $goals ?>" placeholder="Enter Number of goals" class="form-control">

						<label>Former Clubs</label>
						<textarea name="former_clubs" class="form-control" rows="4" placeholder="Enter Former Clubs"><?php echo $former_clubs ?></textarea>
						

						
						
					</div>

					<button type="edit" class="btn btn-primary form-control" name="edit_player">Save Changes</button> <br/><br/>
					<button type="edit" class="btn btn-danger " name="edit_player">Delete Player</button>
				</form>
	

		</div>

		<div class="col-lg-6">
			<h3><?php echo $name." ".$surname." (".$year.")"; ?></h3>
			<img src="../Pictures/<?php echo $picture ?>" height="300px" class="">

			<form action="../scripts/players.script.php" enctype="multipart/form-data" method="POST">
				<input type="hidden" name="UserID" value="<?php echo $UserID; ?>">
				<input type="hidden" name="PictureID" value="<?php echo $PictureID; ?>">

				<label>Add more Pictures</label>
				<input type="file" name="picture" class="form-control" required="">	
				<input type="submit" name="change_picture" class="btn btn-primary" value="Upload">		
			</form>

			<div class="row ">
				

			<!--		<?php 
	$pics = "SELECT picture, PictureID FROM player_pictures WHERE PictureID = '$VehicleID'";
	$pictures = mysqli_query($conn , $pics);

	while ($pics_array = mysqli_fetch_assoc($pictures)) {
		# user info
		$picture = $pics_array['picture'];
		$PictureID = $pics_array['PictureID'];
		
		echo '
		<div class="col-6 col-lg-6 ">
			<img src="../Pictures/'.$picture.'" class="img-fluid">
			<form action="../scripts/players.script.php" method="POST">
				<input type="hidden" name="PictureID" value='.$PictureID.'>
				<input type="hidden" name="PictureID" value='.$PictureID.'>
				<button class="btn btn-danger" type="submit" name="delete_picture_button">Delete Picture</button>
	
			</form>
		</div>
			
		';	
	}
?> -->			

					
				
			</div>
	

		</div>
	</div>
<?php
	require_once '../includes/footer.php';
?>	