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

	#PUBLISH REVIEW
	if (isset($_POST['publish_review'])) {
		// code...

		$ReviewID = mysqli_real_escape_string($conn, $_POST['ReviewID']);
		
		
		
		

		echo $ReviewID;
					

		$sql = "UPDATE reviews SET publish = True WHERE ReviewID = '$ReviewID'"; 

		$ex = mysqli_query($conn , $sql);

		
		if ($ex) {
						# code...
				header("Location: ../view/reviews.php?message=The Review Has been submitted to the website successfully");
			}else{
				header("Location: ../view/reviews.php?message=Error Publishing the review please try again changes");
			} 



	}


	#CHANGE PLAYER PROFILE P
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
	#DELETING REVIEW
	if (isset($_POST['delete_review'])) {
		$ReviewID = $_POST['TheReview'];

		echo $ReviewID;

		$sql = "DELETE from reviews WHERE ReviewID = '$ReviewID'";
		$result = mysqli_query($conn, $sql);

		if ($result) {
			# here
			header("Location: ../view/reviews.php?message=The Review has been Deleted");
		}else{
			header("Location: ../view/reviews.php?message=Error Deleting Review Please try again");
		}
	}
