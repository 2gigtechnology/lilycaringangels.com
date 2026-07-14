<?php
$title = "Fixtures and Results";
	require '../includes/header.php';
?>
	<section class="row ">
		<div class="col-lg-8">
			<h3>Players</h3>
<?php
	if (isset($_GET['message'])) {
		#notification
		echo $_GET['message'];
	}
?>

			<table class="table table-hover table-striped">
				<thead>
					<th>Match Day</th>
					<th>Result/Fixture</th>
					<th class="text-center">Date</th>
					<th>Actions</th>
				</thead>

				<tbody>
<?php
	$sql = "SELECT * FROM fixtures";
	$fixtures = mysqli_query($conn , $sql);

	while ($fixture_array = mysqli_fetch_assoc($fixtures)) {
		# user info
		$MatchID = $fixture_array['MatchID'];
		$MatchDay = $fixture_array['MatchDay'];
		$MatchDate = $fixture_array['MatchDate'];
		$Home = $fixture_array['Home'];
		$AwayScore = $fixture_array['AwayScore'];
		$HomeScore = $fixture_array['HomeScore'];
		$Away = $fixture_array['Away'];
		$Stadium = $fixture_array['Stadium'];
		$Status = $fixture_array['Status'];
	
		

		echo '
					<tr>
						<td>'.$MatchDay.'</td>
						<td>'.$Home.' <b> '.$HomeScore.'  :  '.$AwayScore.' </b> '.$Away.' </br>
							'.$Stadium.' ('.$Status.') <br/>
						</td>
						
						<td class="text-center">
							'.$MatchDate.'
						</td>
						
						
						<td>
							<form action="results_edit.php" method="POST">
								<input type="hidden" name="TheMatch" value="'.$MatchID.'">
								<button class="btn btn-success" type="submit" name="edit_fixture">Edit</button>
							</form>	
						
							<form action="../scripts/fixtures.script.php" method="POST">
								<input type="hidden" name="MatchID" value="'.$MatchID.'">
								<button class="btn btn-danger" type="submit" name="delete_result">Delete</button>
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