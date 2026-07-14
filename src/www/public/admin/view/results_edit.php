<?php
	$title = "Add New Result";
	require_once '../includes/header.php';
?>
	<div class="row">
		<div class="col-lg-3"></div>
		<div class="col-lg-4">

			<h3>Edit Result/Fixtures</h3>				
<?php
	if (isset($_POST['TheMatch'])) {
		// code...
		$TheMatch = mysqli_real_escape_string($conn, $_POST['TheMatch']);
	
		$sql = "SELECT * FROM fixtures WHERE MatchID = '$TheMatch'";
		$fixtures = mysqli_query($conn , $sql);

		while ($fixture_array = mysqli_fetch_assoc($fixtures)) {
			# user info
			$MatchDay = $fixture_array['MatchDay'];
			$MatchDate = $fixture_array['MatchDate'];
			$Home = $fixture_array['Home'];
			$AwayScore = $fixture_array['AwayScore'];
			$HomeScore = $fixture_array['HomeScore'];
			$Away = $fixture_array['Away'];
			$Status = $fixture_array['Status'];
			$Season = $fixture_array['Season'];
			$Stadium = $fixture_array['Stadium'];


		}
	}else{
		header('Location: results.php?message=Select Fixture/Result fixtures');
	}

?>

				<form action="../scripts/fixtures.script.php" method="POST" enctype="multipart/form-data">
					<input type="hidden" name="UserID" value="<?php echo $UserID  ?>">
					<input type="hidden" name="TheMatch" value="<?php echo $_POST['TheMatch']  ?>">
					<div class="form-group">

						<label>Played/ To Be Played</label>
						<select name="Status" required="" class="form-control">
							<option value="<?php echo $Status ?>"><?php echo $Status ?></option>
							<option value="To Be Played">To Be Played</option>
							<option value="Played">Played</option>
							
						</select>

						<label>Season</label>
						<select name="Season" required="" class="form-control">		
							<option value="<?php echo $Season ?>"><?php echo $Season ?></option>
							<option value="2021/22">2021/22</option>
							<option value="2022/23">2022/23</option>
							<option value="2023/24">2023/24</option>
						</select>

						<!--
						<label>Simba Bhora is playing from Home or Away</label>
						<select name="home_away" required="" class="form-control">
							<option value="">Select</option>
							<option value="Home">Home</option>
							<option value="Away">Away</option>
						</select> -->

						<label>Home Team</label>
						<input type="text" value="<?php echo $Home ?>" name="Home" class="form-control" >

						<label>Away Team</label>
						<input type="text" value="<?php echo $Away ?>" name="Away" class="form-control" >

						<label>Home Score</label>
						<input type="text" name="HomeScore" value="<?php echo $HomeScore ?>"  class="form-control">

						<label>Away Score</label>
						<input type="text" name="AwayScore" placeholder="Enter Away Score" value="<?php echo $AwayScore ?>" class="form-control">

						<label>Match Day</label>
						<input type="text" name="MatchDay" placeholder="Enter MatchDay" class="form-control" value="<?php echo $MatchDay ?>">


						<label>Stadium</label>
						<input type="text" name="Stadium" class="form-control" value="<?php echo $Stadium ?>">

						<label>Match Date</label>
						<input type="date" value="<?php echo $MatchDate ?>" name="MatchDate"   class="form-control">

						

						
						
					</div>
					<button type="submit" class="btn btn-primary form-control" name="edit_fixture">Save Fixture/Result</button>
				</form>
		

		</div>
	</div>
<?php
	require_once '../includes/footer.php';
?>	