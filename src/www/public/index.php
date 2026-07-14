<?php 
	$title = "Home";
	$keywords = "Lily Caring Angels for healthcare services and recruitment";
	require_once 'includes/header.php';
?>

    <!-- END nav -->
    
    <section class="home-slider owl-carousel">
      <div class="slider-item" style="background-image:url(images/bg_1.jpg);" data-stellar-background-ratio="0.5">
      	<div class="overlay"></div>
        <div class="container">
          <div class="row no-gutters slider-text align-items-center justify-content-end" data-scrollax-parent="true">
          <div class="col-md-6 text ftco-animate">
            <h1 class="mb-4 text-white">Looking for Healthcare Workers <span class="text-white">to cover your Establishment?</span></h1>
            <h3 class="subheading text-white">Everyday We Bring Hope and Smile to the Patient We Serve</h3>
            <p><a href="contact" class="btn btn-secondary px-4 py-3 mt-3">Contact Us</a></p>
          </div>
        </div>
        </div>
      </div>

      <div class="slider-item" style="background-image:url(images/bg_5.jpg);">
      	<div class="overlay"></div>
        <div class="container">
          <div class="row no-gutters slider-text align-items-center justify-content-end" data-scrollax-parent="true">
          <div class="col-md-6 text ftco-animate">
            <h1 class="mb-4 text-white">Are you a Healthcare Assistant?

 <br></h1>
            <h3 class="subheading text-white">Looking for flexible working hours?</h3>
            <p><a href="tel:+44146092090" class="btn btn-secondary px-4 py-3 mt-3">Call Now</a></p>
          </div>
        </div>
        </div>
      </div>
    </section>
		
		<section class="ftco-section ftco-no-pt ftco-no-pb">
			<div class="container">
				<div class="row no-gutters">
					<div class="col-md-5 p-md-2 img img-2 mt-5 mt-md-0" style="background-image: url(images/about.jpg);">
					</div>
					<div class="col-md-7 wrap-about py-4 py-md-5 ftco-animate">
	          <div class="heading-section mb-1">
	          	<div class="pl-md-5 ml-md-5 pt-md-5">
		          	<span class="subheading mb-2">Welcome to our website</span>
	            </div>
	          </div>
	          <div class="pl-md-5 ml-md-5 mb-5">
							<p>The aim of Lily Caring Angels is to promote the dignity and self- worth of all those with personal care needs striving to provide the best possible quality of life with a bespoke package of care designed by each client, relevant health professionals and family and friends. Lily Caring Angels limited, is one of the fastest growing UK care provider agency services. Lily Caring Angels limited specialise in Complex care, Domiciliary care, live in care and Assisted living. </p>
							<p>The packages offered are of high quality at competitive rates and are provided by professional staff. Lily Caring Angels only employ competent, caring, and well-trained individuals who are responsive to the needs of the clients and their families. Every member of the team has a health care education and training to provide the services they are employed to do. Lily Caring Angels limited also supplies health care assistants to other care agencies.</p>
							
						</div>
					</div>
				</div>
			</div>
		</section>

<?php 
	require_once 'includes/packages.inc.php';
	require_once 'includes/reviews.inc.php';
	require_once 'includes/footer.php';
?>
