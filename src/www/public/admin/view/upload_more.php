<?php
$title = "Upload Match Pictures";
	require '../includes/header.php';
?>
	<section class="row ">
		<div class="col-lg-8">
			
<?php
	if (isset($_GET['message'])) {
		#notification
		echo $_GET['message'];

	}
?>

<?php 
	if (isset($_GET['TheMatchDay'])) {
		// code...
		#$MatchDay = $_GET['TheMatchDay'];
		$TheMatch = mysqli_real_escape_string($conn, $_GET['TheMatchDay']);

		$sql = "SELECT * FROM match_pictures WHERE MatchDay = '$TheMatch'";
		
		


	}
?>




<div class="row">
		
		<div class="col-lg-6">
			<h3>Update the Log</h3>
				<form action="../scripts/fixtures.script.php" method="POST" enctype="multipart/form-data">
					<input type="hidden" name="UserID" value="<?php echo $UserID  ?>">
					<div class="form-group">
						<label>Season</label>
						<select name="Season" required="" class="form-control">
							<option value="2021/22">2021/22</option>
							<option value="2022/23">2022/23</option>
							<option value="2023/24">2023/24</option>
						</select>


						<label>Match Day</label>
						<select name="MatchDay" required="" class="form-control">
							<option><?php echo $TheMatch ?></option>
						
						</select>

						

						<label>Picture</label>
						<input type="file" name="picture" class="form-control" required="">

						
					</div>
					<button type="submit" class="btn btn-primary form-control" name="upload_match_pictures">Upload Picture</button>
				</form>
		

		</div>


		<div class="col-lg-6">
<?php
	$sql = "SELECT * FROM log ORDER BY MatchDay DESC Limit 1 ";
	$log = mysqli_query($conn , $sql);

	while ($log_array = mysqli_fetch_assoc($log)) {
		# user info
		$LogID = $log_array['LogID'];
		$MatchDay = $log_array['MatchDay'];

		$Picture = $log_array['Picture'];
		
		/* $Home = $fixture_array['Home'];
		$AwayScore = $fixture_array['AwayScore'];
		$HomeScore = $fixture_array['HomeScore'];
		$Away = $fixture_array['Away'];
		$Stadium = $fixture_array['Stadium'];
		$Status = $fixture_array['Status'];  */
	
		

		
	}
?>			
			<h3>Match Day <?php echo $MatchDay; ?> Log Standing</h3>
			<img src="../Pictures/<?php echo $Picture ?>" height="300px" class="">

			

			<div class="row ">
				

					

					
				
			</div>
	

		</div>
	</div>



<?php
	require_once '../includes/footer.php';
?>