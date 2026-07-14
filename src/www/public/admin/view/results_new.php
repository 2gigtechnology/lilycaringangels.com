<?php
	$title = "Add New Result";
	require_once '../includes/header.php';
?>
	<div class="row">
		<div class="col-lg-3"></div>
		<div class="col-lg-4">
			<h3>Add New Result/Fixtures</h3>
				<form action="../scripts/fixtures.script.php" method="POST" enctype="multipart/form-data">
					<input type="hidden" name="UserID" value="<?php echo $UserID  ?>">
					<div class="form-group">

						<label>Played/ To Be Played</label>
						<select name="status" required="" class="form-control">
							<option value="">Select</option>
							<option value="To Be Played">To Be Played</option>
							<option value="Played">Played</option>
						</select>

						<label>Season</label>
						<select name="Season" required="" class="form-control">
							<option value="2021/22">2021/22</option>
							<option value="2022/23">2022/23</option>
							<option value="2023/24">2023/24</option>
						</select>

						<label>Simba Bhora is playing from Home or Away</label>
						<select name="home_away" required="" class="form-control">
							<option value="">Select</option>
							<option value="Home">Home</option>
							<option value="Away">Away</option>
						</select>

						<label>Oppostion Team</label>
						<input type="text" name="Oposition" placeholder="Enter Oposition Team" required="" class="form-control" required>

						<label>Home Score</label>
						<input type="text" name="HomeScore" placeholder="Enter Home Score" required="" class="form-control">

						<label>Away Score</label>
						<input type="text" name="AwayScore" placeholder="Enter Away Score" required="" class="form-control">

						<label>Match Day</label>
						<input type="text" name="MatchDay" placeholder="Enter MatchDay" class="form-control" required="">

						<label>Match Date</label>
						<input type="date" name="MatchDate" placeholder="Enter Nick Name" class="form-control">

						<label>Stadium</label>
						<input type="text" name="Stadium" placeholder="Enter Stadium Name" class="form-control">

						<!--
						<label>Match Picture (If Available)</label>
						<input type="file" name="picture" class="form-control" required=""> -->

						

						
						
					</div>
					<button type="submit" class="btn btn-primary form-control" name="add_fixture">Save Fixture/Result</button>
				</form>
		

		</div>
	</div>
<?php
	require_once '../includes/footer.php';
?>	