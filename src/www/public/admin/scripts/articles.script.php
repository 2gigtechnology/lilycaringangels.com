<?php 
	session_start();
	require 'conn.php';

	#NEW ARTICLE
	if (isset($_POST['save_article'])) {

		# the code
		$file = $_FILES['picture']; #we get the name we named the file in the form and in this case its file

		$pictureName = $_FILES['picture']['name'];
		$pictureTmpName = $_FILES['picture']['tmp_name'];
		$pictureSize = $_FILES['picture']['size'];
		$pictureError = $_FILES['picture']['error'];
		$pictureType = $_FILES['picture']['type'];

		
		$fileExt = explode('.', $pictureName);
		$fileActualExt = strtolower(end($fileExt));

		$allowed = array('jpg' , 'jpeg' , 'png');

		if (in_array($fileActualExt, $allowed)) {
			# code...
			if ($pictureError === 0) {
				# code...
				if ($pictureSize < 5000000) {
					#successfull picture upload



					$pictureNameNew = uniqid('', true).".".$fileActualExt;
					$pictureDestination = '../Pictures/'.$pictureNameNew;

					$article_title = mysqli_real_escape_string($conn, $_POST['title']);
					$the_art = mysqli_real_escape_string($conn, $_POST['article']);
					$article = nl2br($the_art);
					$source = mysqli_real_escape_string($conn, $_POST['source']);
					$link = mysqli_real_escape_string($conn, $_POST['link']);
					$UserID = mysqli_real_escape_string($conn, $_POST['UserID']);

					$upload = move_uploaded_file($pictureTmpName, $pictureDestination);
					if ($upload) {
						# code...
					
					$sql = "INSERT into articles (article_title, article, picture, UserID, source, link ) VALUES ('$article_title', '$article', '$pictureNameNew' , '$UserID', '$source', '$link')";

					$result = mysqli_query($conn , $sql);
					
					if ($result) {
						# code...
						header("Location: ../view/articles.php?message=Article Saved Successfully");
					}
					
					}else{
						
					}

					
					# code...
				}else{
					header("location: ../view/articles_new.php?message=Picture is too big!");
				}

			}else{
				#error with file
				header("location: ../view/articles_new.php?message=Error uploading image");
				
			}

		}else{
			#file not existing in the allowed type
			header("location: ../view/articles_new.php?message=File type not allowed!");
		}

	
		//echo $fileActualExt;


	}

	#EDIT THE ARTICLE
	if (isset($_POST['edit_article'])) {
		// code...

		$ArticleID = mysqli_real_escape_string($conn, $_POST['TheArticle']);
		$article_title = mysqli_real_escape_string($conn, $_POST['article_title']);
		$article = mysqli_real_escape_string($conn, $_POST['article']);
		$source = mysqli_real_escape_string($conn, $_POST['source']);
		$link = mysqli_real_escape_string($conn, $_POST['link']);
		$UserID = nl2br($article_array['UserID']) ;
		

		echo $ArtileID.$article_title.$article.$UserID.$views;
					

		$sql = "
			UPDATE articles SET
			article_title = '$article_title' , article = '$article' , 
			link = '$link' , source = '$source'

			WHERE ArticleID = '$ArticleID'

		"; 

		$ex = mysqli_query($conn , $sql);

		if ($ex) {
						# code...
				header("Location: ../view/articles_edit.php?TheArticle=".$ArticleID."message=Changes Saved");
			}else{
				header("Location: ../view/articles_edit.php?TheArticle=".$ArticleD."message=Error saving changes");
			} 



	}


	#CHANGE PLAYER PROFILE PICTURE
	if (isset($_POST['change_picture'])) {

		$ArticleID = mysqli_real_escape_string($conn, $_POST['TheArticle']);
		# the code
		$file = $_FILES['picture']; #we get the name we named the file in the form and in this case its file

		$pictureName = $_FILES['picture']['name'];
		$pictureTmpName = $_FILES['picture']['tmp_name'];
		$pictureSize = $_FILES['picture']['size'];
		$pictureError = $_FILES['picture']['error'];
		$pictureType = $_FILES['picture']['type'];

		
		$fileExt = explode('.', $pictureName);
		$fileActualExt = strtolower(end($fileExt));

		$allowed = array('jpg' , 'jpeg' , 'png');

		if (in_array($fileActualExt, $allowed)) {
			# code...
			if ($pictureError === 0) {
				# code...
				if ($pictureSize < 5000000) {
					#successfull picture upload



					$pictureNameNew = uniqid('', true).".".$fileActualExt;
					$pictureDestination = '../Pictures/'.$pictureNameNew;


					$upload = move_uploaded_file($pictureTmpName, $pictureDestination);
					if ($upload) {
						# code...
					
					$sql = "
						UPDATE articles SET picture = '$pictureNameNew' WHERE ArticleID = $ArticleID
					";

					$result = mysqli_query($conn , $sql);
					
					if ($result) {
						# code...
						$message = "Picture Changed successfully";
						header("Location: ../view/articles_edit.php?TheArticle=".$ArticleID."message=".$message."");
					}
					
					}else{
						
					}

					
					# code...
				}else{
					header("location: ../view/players_new.php?message=Picture is too big!");
				}

			}else{
				#error with file
				header("location: ../view/articles_edit.php?TheArticle=".$ArticleID."");
				
			}

		}else{
			#file not existing in the allowed type
			header("location: ../view/players_new.php?message=File type not allowed!");
		}

	
		//echo $fileActualExt;


	}
	#DELETING ARTICLE
	if (isset($_POST['delete_article'])) {
		$ArticleID = $_POST['TheArticle'];

		echo $PlayerID;

		$sql = "DELETE from articles WHERE ArticleID = '$ArticleID'";
		$result = mysqli_query($conn, $sql);

		if ($result) {
			# here
			header("Location: ../view/articles.php?message=Article Deleted");
		}else{
			header("Location: ../view/articles.php?message=Error Deleting Article Please try again");
		}
	}
