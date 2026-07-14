<?php
	require_once 'conn.php';
	session_start();
	#new user registration in to the system
	if (isset($_POST['register_user'])) {
		# form submission
		$email = mysqli_real_escape_string($conn , $_POST['email']);
		$name = mysqli_real_escape_string($conn , $_POST['name']);
		$surname = mysqli_real_escape_string($conn , $_POST['surname']);
		$role = mysqli_real_escape_string($conn , $_POST['role']);
		$password = mysqli_real_escape_string($conn , $_POST['password']);

		$pwd = password_hash($password, PASSWORD_DEFAULT);



		$sql = "INSERT INTO users (name , surname , email , role , password)
				VALUES ('$name', '$surname' , '$email' , '$role' , '$pwd')
		";
		$result = mysqli_query($conn , $sql);

		if ($result) {
			header("Location: ../view/users.php?message=User Added Successfully");
		}else{
			header("Location: ../view/users_new.php?message=Error Saving User");
		}
		
	}

	#LOGGING INTO TO THE SYSTEM
	if (isset($_POST['login'])) {
		# logging in script
		$email = mysqli_real_escape_string($conn , $_POST['email']);
		$password = mysqli_real_escape_string($conn , $_POST['password']);

		$sql = "SELECT * FROM users WHERE email = '$email'";
		$result = mysqli_query($conn , $sql);
		$count = mysqli_num_rows($result);

		if ($count == 1) {
			# code...
			while ($user_array = mysqli_fetch_assoc($result)) {
				# getting_encrypted password amd other details relating to that email
				$pwd = $user_array['password'];
				$role = $user_array['role'];

				$pwd_check = password_verify($password, $pwd);

				if ($pwd_check == "TRUE") {
					#password and email checks out
					session_start();
					$_SESSION['role'] = $user_array['role'];
					$_SESSION['name'] = $user_array['name'];
					$_SESSION['UserID'] = $user_array['UserID'];


					header("Location: ../view/reviews.php?message=Logged in Successfully");
				}else{
					#
					header("Location: ../index.php?message=Check Email/Password");
				}
			}
		}else{
			#email not existing in the database
			header("Location: ../index.php?message=Error Logging");
			
		}
	}

	#LOGGING OUT OF THE SYSTEM
	if (isset($_GET['LogoutID'])) {
		# code...
		$UserID = $_GET['LogoutID'];

		session_unset();
		session_destroy();
		header("Location: ../index.php?message=You Are Logged Out Now");
	}

	#DELETE USER QUERY
	if (isset($_POST['delete_user'])) {
		# code...
		$uid = $_POST['uid'];

		$sql = "DELETE FROM users WHERE UserID = '$uid'";
		$result = mysqli_query($conn , $sql);

		if ($result) {

			header("Location: ../view/users.php?message=User Deleted Successfully");
		}else{
			header("Location: ../view/users.php?message=Delete operation failed Please Try again");
		}

	}