<?php
	
	#PLAYERS UPLOAD
	session_start();
	require 'conn.php';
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


	#DELETING VEHICLE
	if (isset($_POST['delete_player'])) {
		$PlayerID = $_POST['ThePlayer'];

		echo $PlayerID;

		$sql = "DELETE from players WHERE PlayerID = '$PlayerID'";
		$result = mysqli_query($conn, $sql);

		if ($result) {
			# here
			header("Location: ../view/players.php?message=Player Deleted");
		}else{
			header("Location: ../view/players.php?message=Error Deleting Player Please try again");
		}
	}

	#EDITING PLAYER DETAILS
	if (isset($_POST['edit_player'])) {
		// code...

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
					$PlayerID = mysqli_real_escape_string($conn, $_POST['ThePlayer']);
					/*$formatted = nl2br($description); */
					$clubs = mysqli_real_escape_string($conn, $_POST['former_clubs']);
					$former_clubs = nl2br($clubs);

					echo $PlayerID.$name.$weight.$surname.$goals.$position.$height.$foot.$dob.$former_clubs;
					

		$sql = "
			UPDATE players SET
			name = '$name' , surname = '$surname', nick_name = '$nick_name',
			dob = '$dob' , nationality = '$nationality', position = '$position',
			weight = '$weight' , height = '$height', foot = '$foot',
			goals = '$goals', former_clubs = '$former_clubs' 

			WHERE PlayerID = '$PlayerID'

		"; 

		$ex = mysqli_query($conn , $sql);

		if ($ex) {
						# code...
				header("Location: ../view/players_edit.php?ThePlayer=".$PlayerID."message=Changes Saved");
			}else{
				header("Location: ../view/players_edit.php?ThePlayer=".$PlayerID."message=Error saving changes");
			} 



	}


	#CHANGE PLAYER PROFILE PICTURE
	if (isset($_POST['change_picture'])) {

		$PlayerID = mysqli_real_escape_string($conn, $_POST['ThePlayer']);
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
						UPDATE players SET picture = '$pictureNameNew' WHERE PlayerID = $PlayerID
					";

					$result = mysqli_query($conn , $sql);
					
					if ($result) {
						# code...
						header("Location: ../view/players.php?message=Picture Changed successfully");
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

	#UPLOADING MORE VEHICLE PICTURES
	if (isset($_POST['more_pictures_button'])) {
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
					$VehicleID = mysqli_real_escape_string($conn, $_POST['VehicleID']);
					$UserID = mysqli_real_escape_string($conn, $_POST['UserID']);
					

					$sql = "INSERT INTO vehicle_pictures (VehicleID , UserID , picture) VALUES  ('$VehicleID', '$UserID' , '$pictureNameNew')";

					$result = mysqli_query($conn , $sql);
					
					if ($result) {
						# code...
						header("Location: ../view/vehicles_edit.php?TheVehicle=".$VehicleID."message=Picture Added");
					}
					
					}else{
						
					}

					
					# code...
				}else{
					header("location: ../view/vehicles_new.php?message=Picture is too big!");
				}

			}else{
				#error with file
				header("location: ../view/vehicles_new.php?message=Error uploading image");
				
			}

		}else{
			#file not existing in the allowed type
			header("location: ../view/vehicles_new.php?message=File type not allowed!");
		}

	
		//echo $fileActualExt;


	}

	#DELETE PICTURE
	if (isset($_POST['delete_picture_button'])) {
		# code...
		$VehicleID = mysqli_real_escape_string($conn , $_POST['VehicleID']);
		$PictureID = mysqli_real_escape_string($conn , $_POST['PictureID']);

		$delete = "DELETE from vehicle_pictures WHERE PictureID = '$PictureID'";
		$result = mysqli_query($conn , $delete);
		if ($result) {
						# code...
						header("Location: ../view/vehicles_edit.php?TheVehicle=".$VehicleID."message=Picture Deleted");
					}
	}