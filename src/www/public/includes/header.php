<!DOCTYPE html>
<html lang="en">
  <head>
    <title><?php echo $title; ?> | Lily Caring Angels</title>
    <link rel="icon" type="img/png" href="images/icon.png">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="keywords" content="<?php echo $keywords ?>" />
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" rel="stylesheet">

    <link rel="stylesheet" href="css/open-iconic-bootstrap.min.css">
    <link rel="stylesheet" href="css/animate.css">
    
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" href="css/magnific-popup.css">

    <link rel="stylesheet" href="css/aos.css">

    <link rel="stylesheet" href="css/ionicons.min.css">

    <link rel="stylesheet" href="css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="css/jquery.timepicker.css">

    
    <link rel="stylesheet" href="css/flaticon.css">
    <link rel="stylesheet" href="css/icomoon.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="lily.css">
  </head>
  <body>
    <div class="py-md-5 py-4 border-bottom">
    	<div class="container">
    		<div class="row no-gutters d-flex align-items-start align-items-center px-3 px-md-0">
    			<div class="col-md-4 order-md-2 mb-2 mb-md-0 align-items-center text-center">
		    		<a class="navbar-brand" href="index"><img src="images/web_logo.jpg" height="100px" alt="Lily Caring Angels Ltd"></a>
	    		</div>
	    		<div class="col-md-4 order-md-1 d-flex topper mb-md-0 mb-2 align-items-center text-md-right">
	    			<div class="icon d-flex justify-content-center align-items-center order-md-last">
	    				<span class="icon-map"></span>
	    			</div>
	    			<div class="pr-md-4 pl-md-0 pl-3 text">
					    <p class="con"><span>For Calls</span> <span>01460 929090</span></p>
					    <p class="con">Ground floor Offices, 3 Holyrood Street <br/>Chard, TA20 2AH</p>
				    </div>
			    </div>
			    <div class="col-md-4 order-md-3 d-flex topper mb-md-0 align-items-center">
			    	<div class="icon d-flex justify-content-center align-items-center"><span class="icon-paper-plane"></span></div>
			    	<div class="text pl-3 pl-md-3">
					    <p class="hr"><span>Business Hours</span></p>
					    <p class="time"><span>We are available 24/7</span></p>
					    <!-- <p class="time"><span>Mon - Sat:</span> <span>9:00am - 5:00pm</span> Sun: Closed</p> -->
				    </div>
			    </div>
		    </div>
		  </div>
    </div>
	  <nav class="navbar navbar-expand-lg navbar-dark bg-dark ftco-navbar-light" id="ftco-navbar">
	    <div class="container d-flex align-items-center">
				<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
	        <span class="oi oi-menu"></span> Menu
	      </button>
	      <div class="collapse navbar-collapse" id="ftco-nav">
	        <ul class="navbar-nav m-auto">
	        	<li class="nav-item<?php if($_SERVER['DOCUMENT_URI'] === "/index.php") { echo " active"; } ?>"><a href="/index.php" class="nav-link pl-0">Home</a></li>
	        	<li class="nav-item<?php if($_SERVER['DOCUMENT_URI'] === "/about.php") { echo " active"; } ?>"><a href="/about.php" class="nav-link">About Us</a></li>
	        	<li class="nav-item<?php if($_SERVER['DOCUMENT_URI'] === "/services.php") { echo " active"; } ?>"><a href="/services.php" class="nav-link">Our Services</a></li>
	        	<li class="nav-item<?php if($_SERVER['DOCUMENT_URI'] === "/join-us.php") { echo " active"; } ?>"><a href="/join-us.php" class="nav-link">Join Us</a></li>
	        	<li class="nav-item<?php if($_SERVER['DOCUMENT_URI'] === "/reviews.php") { echo " active"; } ?>"><a href="/reviews.php" class="nav-link">Reviews</a></li>
	        	<li class="nav-item<?php if($_SERVER['DOCUMENT_URI'] === "/contact.php") { echo " active"; } ?>"><a href="/contact.php" class="nav-link">Contact Us</a></li>

	          <!--
	          <li class="nav-item"><a href="https://ronecare.flexebee.co.uk/" target="_blank" class="nav-link"><button class="btn-out-line" style="">Training Portal</button></a></li> -->
	          
	          <li class="nav-item"><a href="https://portal.flexebee.co.uk/" target="_blank" class="nav-link"><button class="btn btn-danger text-white" style="font-size:85%">Training Portal</button></a></li>   
            <li class="nav-item"><a href="/staff-booking.php" target="_blank" class="nav-link"><button class="btn btn-danger text-white" style="font-size:85%">Staff Booking</button></a></li>
            <li class="nav-item"><a href="https://www.velocityfleet.com/en/accounts/login/" target="_blank" class="nav-link"><button class="btn btn-danger text-white" style="font-size:85%">Fleet Tracking</button></a></li>
	        </ul>
	      </div>
	    </div>
	  </nav>
