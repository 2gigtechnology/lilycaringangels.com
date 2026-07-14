<?php
if (isset($_POST['book_staff'])) {
	// code...

$z = $_REQUEST['z'];
    $total = $_REQUEST['total'];
	
    if ($z != $total) {
    	// code...
    	
    	echo $z." total:".$total;

    	header("Location: ../contact.php?message=Human verification failed please try again.");
    }else {
    	// code...
   
    $to = "bookings@lilycaringangels.com";
    $from = "no-reply@lilycaringangels.com";
    $email = $_REQUEST['email'];
    $full_name = $_REQUEST['full_name'];
    $job_title = $_REQUEST['job_title'];
    $department = $_REQUEST['department'];
    $cell = $_REQUEST['cell'];
    $message = nl2br($_REQUEST['message']);
    $duties = nl2br($_REQUEST['duties']);
    $proposed_start = $_REQUEST['start_time'];
    $proposed_finish = $_REQUEST['finish_time'];
    $staff_needed = $_REQUEST['staff_needed'];

    $headers = "From: $from";
	$headers = "From: " . $from . "\r\n";
	$headers .= "Reply-To: ". $email . "\r\n";
	$headers .= "MIME-Version: 1.0\r\n";
	$headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";

    $subject = "NEW STAFF BOOKING: from ".$full_name;

    $logo = 'web_img/logo.png';
    $link = '#';

	$body = "<!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'><title>Lily Caring Angels | Website Email</title></head><body>";
	$body .= "<table style='width: 100%;'>";
	$body .= "<thead style='text-align: center;'><tr><td style='border:none;' colspan='2'>";
	$body .= "<a href='{$link}'><img src='{$logo}' alt=''></a><br><br>";
	$body .= "</td></tr></thead><tbody><tr>";
	$body .= "<td style='border:none;'><strong>Full Name:</strong> {$full_name}</td> 
			<tr/>";
	$body .= "<td style='border:none;'><strong>Job Title:</strong> {$job_title}</td> 
			<tr/>";
	$body .= "<td style='border:none;'><strong>Department:</strong> {$department}</td> 
			<tr/>";
	$body .= "<tr><td style='border:none;'><strong>Phone Number:</strong> {$cell}</td></tr>";
	$body .= "<tr><td></td></tr>";
	$body .= "<tr><td style='border:none;'><strong>Email:</strong> {$email}</td>";
	$body .= "</tr>";
	$body .= "<tr><td colspan='2' style='border:none;'><strong>Message:</strong><br/> {$message}</td></tr>";
	$body .= "<tr><td colspan='2' style='border:none;'><strong>Duties:</strong><br/> {$duties}</td></tr>";
	$body .= "<tr><td colspan='2' style='border:none;'><strong>Proposed Start Time:</strong> {$proposed_start}</td></tr>";
	$body .= "<tr><td style='border:none;'><strong>Proposed Finish Time:</strong> {$proposed_finish}</td></tr>";
	$body .= "<tr><td></td></tr>";
	$body .= "<tr><td colspan='2' style='border:none;'><strong>Number of staff needed:</strong> {$staff_needed}</td></tr>";
	$body .= "</tbody></table>";
	
	$body .= "</body></html>";

    $send = mail($to, $subject, $body, $headers);

    if ($send) {
    	# code...
    	header("Location: contact.php?message= Your details have been received. Thank you for contacting us. We will respond to you as soon as possible");
    }
}
} else {
	header("Location: staff-booking.php?message=Please fill in the booking form first");
}

?>