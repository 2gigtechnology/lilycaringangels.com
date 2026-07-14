<?php
	$title = "Add New Article";
	require_once '../includes/header.php';
?>
	<div class="row">
		<div class="col-lg-2"></div>
		<div class="col-lg-8">
			<h3>Add New Article</h3>
				<form action="../scripts/articles.script.php" method="POST" enctype="multipart/form-data">
					<input type="hidden" name="UserID" value="<?php echo $UserID  ?>">
					<div class="form-group">
						<label>Article Title</label>
						<input type="text" name="title" placeholder="Enter Article Title" required="" class="form-control">


						<!--<label>Natural Foot</label>
						<select name="foot" required="" class="form-control">
							<option value="">Select</option>
							<option value="Right">Right</option>
							<option value="Left">Left</option>
							<option value="both">Both</option>
						</select> -->

						<label>The Article</label>
						<textarea name="article" required rows="20" class="form-control"></textarea>
						

						<label>Article Picture</label>
						<input type="file" name="picture" class="form-control" required="">

						<label>Article Source if any</label>
						<input type="text" name="source" placeholder="Article source eg. The Chronicle, Herald" class="form-control">

						<label>Article Link if any</label>
						<input type="text" name="link" class="form-control">
						
					</div>
					<button type="submit" class="btn btn-primary form-control" name="save_article">Save and Publish Article</button>
				</form>
		

		</div>
	</div>
<?php
	require_once '../includes/footer.php';
?>	