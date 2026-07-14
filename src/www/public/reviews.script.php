<?php
	require_once 'admin/scripts/conn.php';
	if (isset($_POST['submit_review'])) {
		// code...
		$review = nl2br(mysqli_real_escape_string($conn, $_POST['review'])); 
		$name = mysqli_real_escape_string ($conn, $_POST['name']);
		$rating = mysqli_real_escape_string($conn, $_POST['rating']);

		$sql = "INSERT INTO reviews (review, name, rating) VALUES ('$review', '$name', '$rating')";
		$result = mysqli_query($conn, $sql);

		echo "Review: "." ".$review." <br/>Name: ".$name." <br/> Rating:  ".$rating;

		if ($result) {
						# code...
						header("Location: index.php#review?reviewed=Thank you for writing your review to us");
					}
	}
?>