<?php
	require_once 'conn.php';
	session_start();
	#new user registration in to the system
	if (isset($_POST['add_fixture'])) {
		# form submission
		$UserID = mysqli_real_escape_string($conn , $_POST['UserID']);
		$MatchDay = mysqli_real_escape_string($conn , $_POST['MatchDay']);
		$Season = mysqli_real_escape_string($conn , $_POST['Season']);
		$HomeScore = mysqli_real_escape_string($conn , $_POST['HomeScore']);
		$AwayScore = mysqli_real_escape_string($conn , $_POST['AwayScore']);
		$home_away = mysqli_real_escape_string($conn , $_POST['home_away']);
		$status = mysqli_real_escape_string($conn , $_POST['status']);
		$MatchDate = mysqli_real_escape_string($conn , $_POST['MatchDate']);
		$Oposition = mysqli_real_escape_string($conn , $_POST['Oposition']);
		$Stadium = mysqli_real_escape_string($conn , $_POST['Stadium']);

		$simba = "Simba Bhora";

		if ($home_away == "Home") {
			$home = $simba;
			$away = $Oposition;
		}else if ($home_away == "Away") {
			// code...
			$home = $Oposition;
			$away = $simba;
		}


		$sql = "INSERT INTO fixtures (MatchDay , MatchDate , Season , HomeScore , AwayScore, status, Home, Away, UserID, Stadium)
				VALUES ('$MatchDay', '$MatchDate' , '$Season' , '$HomeScore' , '$AwayScore' , '$status' , '$home' , '$away', '$UserID', '$Stadium')
		";
		$result = mysqli_query($conn , $sql);

		if ($result) {
			header("Location: ../view/results.php?message=Fixture/Result Added Successfully");
		}else{
			header("Location: ../view/results_new.php?message=Error Saving Fixture/Result");
		}
		
	}

	if (isset($_POST['add_player'])) {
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
					$name = mysqli_real_escape_string($conn, $_POST['name']);
					$surname = mysqli_real_escape_string($conn, $_POST['surname']);
					$nick_name = mysqli_real_escape_string($conn, $_POST['nick_name']);
					$dob = mysqli_real_escape_string($conn, $_POST['dob']);
					$nationality = mysqli_real_escape_string($conn, $_POST['nationality']);
					$position = mysqli_real_escape_string($conn, $_POST['position']);
					$weight = mysqli_real_escape_string($conn, $_POST['weight']);
					$height = mysqli_real_escape_string($conn, $_POST['height']);
					$foot = mysqli_real_escape_string($conn, $_POST['foot']);
					$goals = mysqli_real_escape_string($conn, $_POST['goals']);
					/*$formatted = nl2br($description); */
					$clubs = mysqli_real_escape_string($conn, $_POST['former_clubs']);
					$former_clubs = nl2br($clubs);
					$UserID = mysqli_real_escape_string($conn, $_POST['UserID']);
					

					$sql = "INSERT INTO players (name , surname , nick_name , dob , nationality , position, weight , height , foot , former_clubs, picture, UserID, goals) VALUES 
					('$name', '$surname' , '$nick_name' , '$dob' , '$nationality' , '$position' , '$weight' , '$height', '$foot', '$former_clubs', '$pictureNameNew', '$UserID', '$goals')";

					$result = mysqli_query($conn , $sql);
					
					if ($result) {
						# code...
						header("Location: ../view/players.php?message=Player Added successfully");
					}
					
					}else{
						
					}

					
					# code...
				}else{
					header("location: ../view/players_new.php?message=Picture is too big!");
				}

			}else{
				#error with file
				header("location: ../view/players_new.php?message=Error uploading image");
				
			}

		}else{
			#file not existing in the allowed type
			header("location: ../view/players_new.php?message=File type not allowed!");
		}

	
		//echo $fileActualExt;


	}

	#EDITING FIXTURE/ RESULTS
	if (isset($_POST['edit_fixture'])) {
		// code...
		$TheMatch = mysqli_real_escape_string($conn , $_POST['TheMatch']);

		$UserID = mysqli_real_escape_string($conn , $_POST['UserID']);
		$MatchDay = mysqli_real_escape_string($conn , $_POST['MatchDay']);
		$Season = mysqli_real_escape_string($conn , $_POST['Season']);
		$Home = mysqli_real_escape_string($conn , $_POST['Home']);
		$Away = mysqli_real_escape_string($conn , $_POST['Away']);
		$HomeScore = mysqli_real_escape_string($conn , $_POST['HomeScore']);
		$AwayScore = mysqli_real_escape_string($conn , $_POST['AwayScore']);
		$Status = mysqli_real_escape_string($conn , $_POST['Status']);
		$MatchDate = mysqli_real_escape_string($conn , $_POST['MatchDate']);
		$Stadium = mysqli_real_escape_string($conn , $_POST['Stadium']);
		

		#echo $PlayerID.$name.$weight.$surname.$goals.$position.$height.$foot.$dob.$former_clubs;			

		$sql = "
			UPDATE fixtures SET
			UserID = '$UserID' , MatchDay = '$MatchDay', Stadium = '$Stadium',
			Season = '$Season', Away = '$Away', Home = '$Home',
			Status = '$Status', AwayScore = '$AwayScore', HomeScore = '$HomeScore',
			MatchDate = '$MatchDate'

			WHERE MatchID = '$TheMatch'

		"; 

		$ex = mysqli_query($conn , $sql);

		if ($ex) {
						# code...
				header("Location: ../view/results.php?message=Changes Saved");
			}else{
				header("Location: ../view/results_edit.php?TheMatch=".$TheMatch."message=Error saving changes");
			}  



	}


	#DELETE MATCH/ Result
	if (isset($_POST['delete_result'])) {
		# code...
		$MatchID = $_POST['MatchID'];

		$sql = "DELETE FROM fixtures WHERE MatchID = '$MatchID'";
		$result = mysqli_query($conn , $sql);

		if ($result) {

			header("Location: ../view/results.php?message=Match Results/Fixture Deleted");
		}else{
			header("Location: ../view/results.php?message=Delete operation failed Please Try again");
		}

	}

	#UPDATING OOF LOG TABLES

	if (isset($_POST['update_log'])) {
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
					$Season = mysqli_real_escape_string($conn, $_POST['Season']);
					$MatchDay = mysqli_real_escape_string($conn, $_POST['MatchDay']);
					
					
					$UserID = mysqli_real_escape_string($conn, $_POST['UserID']);
					

					$sql = "INSERT INTO log (Season , Picture, MatchDay ,UserID) VALUES 
					('$Season' , '$pictureNameNew', '$MatchDay' , '$UserID')";

					$result = mysqli_query($conn , $sql);
					
					if ($result) {
						# code...
						header("Location: ../view/log_update.php?message=Log Updated successfully");
					}
					
					}else{
						
					}

					
					# code...
				}else{
					header("location: ../view/log_update.php?message=Picture is too big!");
				}

			}else{
				#error with file
				header("location: ../view/log_update.php?message=Error uploading image");
				
			}

		}else{
			#file not existing in the allowed type
			header("location: ../view/log_update.php?message=File type not allowed!");
		}

	
		//echo $fileActualExt;


	}

	#UPLOAD MATCHDAY PICTURES

		if (isset($_POST['upload_match_pictures'])) {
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
					$Season = mysqli_real_escape_string($conn, $_POST['Season']);
					$MatchDay = mysqli_real_escape_string($conn, $_POST['MatchDay']);
					
					
					
					
					$UserID = mysqli_real_escape_string($conn, $_POST['UserID']);
					

					$sql = "INSERT INTO match_pictures (Season , Picture, MatchDay ,UserID) VALUES 
					('$Season' , '$pictureNameNew', '$MatchDay' , '$UserID')";

					$result = mysqli_query($conn , $sql);
					
					if ($result) {
						# code...
						header("Location: ../view/upload_match_pictures.php?TheMatchDay=".$MatchDay."message=Match Picture Saved");
					}
					
					}else{
						
					}

					
					# code...
				}else{
					header("location: ../view/upload_match_pictures.php?message=Picture is too big!");
				}

			}else{
				#error with file
				header("location: ../view/upload_match_pictures.php?message=Error uploading image");
				
			}

		}else{
			#file not existing in the allowed type
			header("location: ../view/upload_match_pictures.php?message=File type not allowed!");
		}

	
		//echo $fileActualExt;


	}


	#DELETE PCTURE
	if (isset($_POST['delete_picture'])) {
		# code...
		$PictureID = $_POST['ThePicture'];

		$sql = "DELETE FROM match_pictures WHERE PictureID = '$PictureID'";
		$result = mysqli_query($conn , $sql);

		if ($result) {

			header("Location: ../view/match_pictures.php?message=Match Results/Picture Deleted");
		}else{
			header("Location: ../view/match_pictures.php?message=Delete operation failed Please Try again");
		}

	}

	#MAKE MATCHDAY PROFILE PICTURE
	if (isset($_POST['match_day_picture'])) {
		#echo $_POST['MatchDay']. " - ".$_POST['Season']." - ".$_POST['Picture'];
		
		$MatchDay = mysqli_real_escape_string($conn, $_POST['MatchDay']);
		$Season = mysqli_real_escape_string($conn, $_POST['Season']);
		$Picture = mysqli_real_escape_string($conn, $_POST['Picture']);

		$sql = "UPDATE fixtures SET Picture = '$Picture' WHERE Season = '$Season' AND MatchDay = '$MatchDay'";
		$result = mysqli_query($conn, $sql);

		#echo $sql;

		if ($result) {

			header("Location: ../view/match_pictures.php?message=Match Picture Updated");
		}else{
			header("Location: ../view/match_pictures.php?message=Operation failed Please Try again");
		}
	}