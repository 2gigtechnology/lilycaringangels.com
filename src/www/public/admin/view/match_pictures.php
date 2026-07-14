<?php
$title = "Match Day Pictures";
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
					<th>Season</th>
					<th>Picture</th>
					<th>Actions</th>
				</thead>

				<tbody>
<?php
	$sql = "SELECT * FROM match_pictures ORDER BY PictureID desc";
	$pictures = mysqli_query($conn , $sql);

	while ($picture_array = mysqli_fetch_assoc($pictures)) {
		# user info
		$MatchDay = $picture_array['MatchDay'];
		$PictureID = $picture_array['PictureID'];
		$Season = $picture_array['Season'];
		$Picture = $picture_array['Picture'];
		$PictureID = $picture_array['PictureID'];
		
	
		

		echo '
					<tr>
						<td>'.$MatchDay.'</td>
						<td>'.$Season.'</td>
						<td>
							<img src=../Pictures/'.$Picture.' width=100px>
							
						</td>
						
						
						
						
						<td>
							
							<form action="../scripts/fixtures.script.php" method="POST">
								<input type="hidden" name="MatchDay" value="'.$MatchDay.'">
								<input type="hidden" name="Picture" value="'.$Picture.'">
								<input type="hidden" name="Season" value="'.$Season.'">
								<button class="btn btn-success" type="submit" name="match_day_picture">Make Match Day Picture</button>
								<br/>
							</form>	 
						
							<form action="../scripts/fixtures.script.php" method="POST">
								<input type="hidden" name="ThePicture" value="'.$PictureID.'">
								<button class="btn btn-danger" type="submit" name="delete_picture">Delete</button>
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