<?php 
	$title = "Our Services";
	$keywords = "Lily Caring Angels limited can offer specialized care for clients with the following needs:	Adults aged 18+ with Sensory Impairment, Mental Health Needs, Physical disability, Palliative care, Elderly care, Personal care, Live in care ,Learning difficulties, Dementia, End of Life care – terminal illness";
	require_once 'includes/header.php';
?>
<section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_1.jpg');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
          <div class="col-md-9 ftco-animate text-center">
            <h1 class="mb-2 bread">Our Services</h1>
            <p class="breadcrumbs"><span class="mr-2"><a href="index">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Our Services <i class="ion-ios-arrow-forward"></i></span></p>
          </div>
        </div>
      </div>
    </section>

<?php
	require_once 'includes/services.inc.php';
?>    

		

    
    <section class="ftco-section intro" style="background-image: url(images/bg_3.jpg);" data-stellar-background-ratio="0.5">
    	<div class="container">
    		<div class="row">
    			<div class="col-md-6">
    				<h3 class="mb-4">SERVICES AVAILABLE</h3>
    				<p>
    					These include tailor made packages designed to meet each individual’s needs, with a commitment to supporting people in their own homes with whatever care is required to enable them to feel independent, safe, and cared for.
    				</p>
    			</div>
    		</div>
    	</div>
    </section>
		
<?php 
	require_once 'includes/packages.inc.php'; 
	require_once 'includes/footer.php';
?>