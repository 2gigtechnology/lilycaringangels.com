<?php
	
	#VEHICLES UPLOAD
	session_start();
	require 'conn.php';
	if (isset($_POST['add_vehicle'])) {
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
					$make = mysqli_real_escape_string($conn, $_POST['make']);
					$model = mysqli_real_escape_string($conn, $_POST['model']);
					$year = mysqli_real_escape_string($conn, $_POST['year']);
					$category = mysqli_real_escape_string($conn, $_POST['category']);
					$transmission = mysqli_real_escape_string($conn, $_POST['transmission']);
					$mileage = mysqli_real_escape_string($conn, $_POST['mileage']);
					$capacity = mysqli_real_escape_string($conn, $_POST['capacity']);
					$description = mysqli_real_escape_string($conn, $_POST['description']);
					$formatted = nl2br($description);
					$price = mysqli_real_escape_string($conn, $_POST['price']);
					$fuel = mysqli_real_escape_string($conn, $_POST['fuel']);
					

					$sql = "INSERT INTO vehicles (Make , model , year , transmission , mileage , capacity, description , Category , picture , price, fuel) VALUES 
					('$make', '$model' , '$year' , '$transmission' , '$mileage' , '$capacity' , '$formatted' , '$category', '$pictureNameNew', '$price', '$fuel')";

					$result = mysqli_query($conn , $sql);
					
					if ($result) {
						# code...
						header("Location: ../view/vehicles.php?message=Vehicle Added successfully");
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
	#DELETING VEHICLE
	if (isset($_GET['delete_vehicle'])) {
		$VehicleID = $_GET['VehicleID'];

		$sql = "DELETE from vehicles WHERE VehicleID = '$VehicleID'";
		$result = mysqli_query($conn, $sql);

		if ($result) {
			# here
			header("Location: ../view/vehicles.php?message=Vehicle Deleted");
		}else{
			header("Location: ../view/vehicles.php?message=Error Deleting Vehicle Please try again");
		}
	}

	#EDITING VEHICLE DETAILS
	if (isset($_GET['edit_vehicle'])) {
		// code...
		$VehicleID = mysqli_real_escape_string($conn , $_GET['VehicleID']);
		$description = mysqli_real_escape_string($conn , $_GET['description']);
		$make = mysqli_real_escape_string($conn , $_GET['make']);
		$model = mysqli_real_escape_string($conn , $_GET['model']);
		$year = mysqli_real_escape_string($conn , $_GET['year']);
		$transmission = mysqli_real_escape_string($conn , $_GET['transmission']);
		$mileage = mysqli_real_escape_string($conn , $_GET['mileage']);
		$category = mysqli_real_escape_string($conn , $_GET['category']);

		$fuel = mysqli_real_escape_string($conn , $_GET['fuel']);
		$price = mysqli_real_escape_string($conn , $_GET['price']);
		$availability = mysqli_real_escape_string($conn , $_GET['availability']);
		$capacity = mysqli_real_escape_string($conn , $_GET['capacity']);

		$sql = "
			UPDATE vehicles SET
			description = '$description' , make = '$make', model = '$model',
			year = '$year' , mileage = '$mileage', category = '$category',
			transmission = '$transmission' , fuel = '$fuel', capacity = '$capacity',
			availability = '$availability' , price = '$price'

			WHERE VehicleID = '$VehicleID'

		"; 

		$ex = mysqli_query($conn , $sql);

		if ($ex) {
						# code...
				header("Location: ../view/vehicles_edit.php?TheVehicle=".$VehicleID."message=Changes Saved");
			}else{
				header("Location: ../view/vehicles_edit.php?TheVehicle=".$VehicleID."message=Error saving changes");
			}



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