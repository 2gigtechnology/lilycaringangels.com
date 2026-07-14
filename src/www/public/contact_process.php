<?php
$z = $_REQUEST['z'];
    $total = $_REQUEST['total'];
	
    if ($z != $total) {
    	// code...
    	
    	echo $z." total:".$total;

    	header("Location: ../contact.php?message=Human verification failed please try again.");
    }else {
    	// code...
   
    $to = "enquiries@lilycaringangels.com";
    $from = "no-reply@lilycaringangels.com";
    $email = $_REQUEST['email'];
    $name = $_REQUEST['name'];
    $the_subject = $_REQUEST['the_subject'];
    $number = $_REQUEST['number'];
    $message = nl2br($_REQUEST['message']);

    $headers = "From: $from";
	$headers = "From: " . $from . "\r\n";
	$headers .= "Reply-To: ". $email . "\r\n";
	$headers .= "MIME-Version: 1.0\r\n";
	$headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";

    $subject = $name." left message on your website Contact form";

    $logo = 'web_img/logo.png';
    $link = '#';

	$body = "<!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'><title>Lily Caring Angels | Website Email</title></head><body>";
	$body .= "<table style='width: 100%;'>";
	$body .= "<thead style='text-align: center;'><tr><td style='border:none;' colspan='2'>";
	$body .= "<a href='{$link}'><img src='{$logo}' alt=''></a><br><br>";
	$body .= "</td></tr></thead><tbody><tr>";
	$body .= "<td style='border:none;'><strong>Full Name:</strong> {$name}</td> 
			<tr/>
	";
	$body .= "<tr><td style='border:none;'><strong>Email:</strong> {$email}</td>";
	$body .= "</tr>";
	$body .= "<tr><td style='border:none;'><strong>Phone Number:</strong> {$number}</td></tr>";
	$body .= "<tr><td></td></tr>";
	$body .= "<tr><td style='border:none;'><strong>Subject:</strong> {$the_subject}</td></tr>";
	$body .= "<tr><td></td></tr>";
	$body .= "<tr><td colspan='2' style='border:none;'><strong>Message:</strong><br/>{$message}</td></tr>";
	$body .= "</tbody></table>";
	$body .= "</body></html>";

    $send = mail($to, $subject, $body, $headers);

    if ($send) {
    	# code...
    	header("Location: contact.php?message=We have received your message. Thank you for contacting us. We will respond to you as soon as possible");
    }
}

?>