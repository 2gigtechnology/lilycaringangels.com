<?php
	$title = "Edit Article";
	require_once '../includes/header.php';

		if (isset($_GET['TheArticle'])) {
		# code...
		$ArticleID = mysqli_real_escape_string($conn , $_GET['TheArticle']);
		$sql = "SELECT * FROM articles WHERE ArticleID='$ArticleID'";
		$articles = mysqli_query($conn , $sql);

	while ($article_array = mysqli_fetch_assoc($articles)) {
		# PLAYER
		$ArticleID = $article_array['ArticleID'];
		$article_title = $article_array['article_title'];
		$article = $article_array['article'];
		$author = $article_array['author'];
		$UserID = $article_array['UserID'];
		$picture = $article_array['picture'];
		$picture = $article_array['picture'];
		$views = $article_array['views'];
		$source = $article_array['source'];
		$link = $article_array['link'];
	
		
	}

	}

	if (isset($_GET['edit_article'])) {
		# code...
		$ArticleID = $_GET['TheArticle'];
		
		$sql = "SELECT * FROM articles WHERE ArticleID='$ArticleID'";
		$articles = mysqli_query($conn , $sql);

	while ($article_array = mysqli_fetch_assoc($articles)) {
		# article info
		$ArticleID = $article_array['ArticleID'];
		$article_title = $article_array['article_title'];
		$article = $article_array['article'];
		$author = $article_array['author'];
		$UserID = $article_array['UserID'];
		$picture = $article_array['picture'];
		$views = $article_array['views'];
		$source = $article_array['source'];
		$link = $article_array['link'];
		
	}
}



?>
	<div class="row">
		
		<div class="col-lg-8 col-sm-12">
			<h3>Edit the article titled "<?php echo $article_title ?>"</h3>
				<form action="../scripts/articles.script.php" method="POST">
					<input type="hidden" name="TheArticle" value="<?php echo $ArticleID  ?>">
					<input type="hidden" name="UserID" value="<?php echo $UserID  ?>">
					<div class="form-group">
						<label>Article</label>
						<input type="text" name="article_title" placeholder="Enter Player Name" value="<?php echo $article_title ?>" required="" class="form-control">


						<!--  <label>Date of Birth</label>
						<input type="date" name="dob" value="<?php echo $dob ?>" placeholder="Enter Nick Name" class="form-control" required=""> 

						<label>Natural Foot</label>
						<select name="foot" required="" class="form-control">
							<option value="<?php echo $foot ?>"><?php echo $foot ?></option>
							<option value="Right">Right</option>
							<option value="Left">Left</option>
							<option value="both">Both</option>
						</select> -->

						<label>The Article</label>
						<textarea name="article" class="form-control" rows="20" placeholder="Enter Article"><?php echo $article ?></textarea>

						<label>Article source if applicable</label>
						<input type="text" name="source" placeholder="Enter Source Name" value="<?php echo $source ?>" class="form-control">

						<label>Article link if applicable</label>
						<input type="text" name="link" placeholder="Enter Link Address" value="<?php echo $link ?>" class="form-control">
						

						
						
					</div>

					<button type="edit" class="btn btn-primary form-control" name="edit_article">Save Changes</button> <br/><br/>
					<button type="submit" class="btn btn-danger " name="delete_article">Delete Article</button>
				</form>
	

		</div>

		<div class="col-lg-4">
			<h3><?php echo $title; ?></h3>
			<img src="../Pictures/<?php echo $picture ?>" height="300px" class="">

			<form action="../scripts/articles.script.php" enctype="multipart/form-data" method="POST">
				<input type="hidden" name="TheArticle" value="<?php echo $ArticleID; ?>">

				<label>Change Article Picture</label>
				<input type="file" name="picture" class="form-control" required="">	
				<input type="submit" name="change_picture" class="btn btn-primary" value="Change Picture">		
			</form>

			<div class="row ">
				

					

					
				
			</div>
	

		</div>
	</div>
<?php
	require_once '../includes/footer.php';
?>	