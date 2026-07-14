<?php
$title = "Reviews List";
	require '../includes/header.php';
?>
	<section class="row ">
		<div class="col-lg-8">
			<h3>Articles</h3>
			
				
			
<?php
	if (isset($_GET['message'])) {
		#notification
		$message = $_GET['message'];
		echo "<span class='btn btn-info'> ".$message." </span>" ."<br/>";
	}
?>
			

			<table class="table table-hover table-striped">
				<thead>
					<th>#</th>
					<th>Picture</th>
					<th>Article Title</th>
					<th>Actions</th>
				</thead>

				<tbody>
<?php
	$sql = "SELECT * FROM reviews";
	$reviews = mysqli_query($conn , $sql);

	while ($review_array = mysqli_fetch_assoc($reviews)) {
		# Article info
		$name = $review_array['name'];
		$review = nl2br($review_array['review']);
		$time_saved = nl2br($review_array['time_saved']) ;
		$publish = $review_array['publish'];
		$ReviewID = $review_array['ReviewID'];
		$rating = $review_array['rating'];

		echo '
					<tr>
						<td>'.$ReviewID.'</td>
						<td>'.$name.'</td> 
						<td>'.$review.'</td>
						
						<td>
							<form action="../scripts/reviews.script.php" method="POST">
								<input type="hidden" name="ReviewID" value="'.$ReviewID.'">
								<button class="btn btn-success" type="submit" name="publish_review">Publish</button>
							</form>	
						
							<form action="../scripts/reviews.script.php" method="POST">
								<input type="hidden" name="TheReview" value="'.$ReviewID.'">
								<button class="btn btn-danger" type="submit" name="delete_review">Delete Review</button>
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