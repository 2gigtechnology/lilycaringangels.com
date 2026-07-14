<?php
$title = "Players List";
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
					<th>#</th>
					<th>Picture</th>
					<th>Basic Info</th>
					<th>More Info</th>
					<th>Former Clubs</th>
					<th>Actions</th>
				</thead>

				<tbody>
<?php
	$sql = "SELECT * FROM players";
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
		$former_clubs = nl2br($player_array['former_clubs']) ;
		$PlayerID = $player_array['PlayerID'];
		$goals = $player_array['goals'];

		echo '
					<tr>
						<td>'.$PlayerID.'</td>
						<td><img src=../Pictures/'.$picture.' width=100px></td>
						<td>'.$name.' '.$surname.'</br>
							'.$dob.' <br/>
							'.$nationality.' <br/>
							<b>Nick Name:</b> '.$nick_name.'
						</td>
						
						<td>'.$position.'<br/>
							<b>Natural Foot:</b> '.$foot.'<br/>
							<b>Height:</b> '.$height.' <br/>
							<b>Weight:</b> '.$weight.'
						</td>
						<td>'.$former_clubs.'<br/>
							 <b>Goals:</b> '.$goals.'
						</td>
						
						<td>
							<form action="players_edit.php" method="GET">
								<input type="hidden" name="ThePlayer" value="'.$PlayerID.'">
								<button class="btn btn-success" type="submit" name="edit_player">Edit</button>
							</form>	
						
							<!--<form action="../scripts/players.script.php" method="GET">
								<input type="hidden" name="PlayerID" value="'.$PlayerID.'">
								<button class="btn btn-danger" type="submit" name="delete_player">Delete</button>
							</form> -->
							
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