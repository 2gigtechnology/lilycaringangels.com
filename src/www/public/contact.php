<?php
  $title = "Contact Us"; 
  $keywords = "Contact us on 0146092090 or enquiries@lilycaringangels.com ";
  require_once 'includes/header.php';
?>
    <!-- END nav -->
    
    <section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_1.jpg');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
          <div class="col-md-9 ftco-animate text-center">
            <h1 class="mb-2 bread">Contact Us</h1>
            <p class="breadcrumbs"><span class="mr-2"><a href="index">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Contact <i class="ion-ios-arrow-forward"></i></span></p>
          </div>
        </div>
      </div>
    </section>
		
		<section class="ftco-section ftco-no-pt ftco-no-pb contact-section">
			<div class="container">
				<div class="row d-flex align-items-stretch no-gutters">
					<div class="col-md-6 p-4 p-md-5 order-md-last bg-light">
						<form action="contact_process.php" method="">
              <h2>Send Us a message</h2>
              <div class="form-group">
                <input type="text" class="form-control" placeholder="Your Name" required>
              </div>
              <div class="form-group">
                <input type="text" class="form-control" placeholder="Your Email" required>
              </div>

              <div class="form-group">
                <input type="text" name="number" class="form-control" placeholder="Your Contact Number" required>
              </div>

              <div class="form-group">
                <input type="text" name="the_subject" class="form-control" placeholder="Subject" required>
              </div>
              <div class="form-group">
                <textarea name="" id="" cols="30" rows="7" class="form-control" placeholder="Message" required minlength="10"></textarea>
              </div>

              <div class="col-xl-12">
                                    <div class="input_field">

                                            <?php
                                              $x = rand(0, 4);
                                              $y = rand(2, 5);
                                              $total = $x + $y;

                                            ?>

                                        <label class="" for="fname"><em>Confirm you are not a robot</em> <br/>
                                            <input type="hidden" name="total" value="<?php echo($total); ?>">
                                            <?php echo $x." + ".$y." = "; ?> <input type="number" name="z" required="">
                                        </label>
                                    </div>
                                </div>

              <div class="form-group">
                <input type="submit" value="Send Message" class="btn btn-primary py-3 px-5">
              </div>
            </form>
					</div>
					<div class="col-md-6 d-flex align-items-stretch" style="border: 2px solid blue;">
						<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2517.795154105275!2d-2.967855484871477!3d50.871991964782616!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x48727692c0d2578b%3A0x2825d08526bd0f14!2sHolyrood%20St%2C%20Chard%20TA20%202AH%2C%20UK!5e0!3m2!1sen!2szw!4v1666281529363!5m2!1sen!2szw" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
					</div>
				</div>
			</div>


		</section>
		
		<section class="ftco-section contact-section">
      <div class="container">
        <div class="row d-flex mb-5 contact-info">
          <div class="col-md-12 mb-4">
            <h2 class="h4">Contact Information</h2>
          </div>
          <div class="w-100"></div>
          <div class="col-md-3 d-flex">
          	<div class="bg-light d-flex align-self-stretch box p-4">
	            <p><span><b>Address:</b></span>
                <br/>
              Lily Caring Angels Ltd<br/>
            Ground floor Offices,<br />3 Holyrood Street,<br />Chard, TA20 2AH     </p>
	          </div>
          </div>
          <div class="col-md-3 d-flex">
          	<div class="bg-light d-flex align-self-stretch box p-4">
	            <p><span>Phone:</span><br/> <a href="tel://+441460929090"> 01460 929090</a></p>
	          </div>
          </div>
          <div class="col-md-3 d-flex">
          	<div class="bg-light d-flex align-self-stretch box p-4">
	            <p><span>Email:</span> <a href="#">enquiries@lilycaringangels.com</a> <br/><a href="#">admin@lilycaringangels.com</a></p>

	          </div>
          </div>
          <div class="col-md-3 d-flex">
          	<div class="bg-light d-flex align-self-stretch box p-4">
	            <p><span>Website: </span><br/>
               <a href="https://lilycaringangels.com">lilycaringangels.com</a></p>
	          </div>
          </div>
        </div>
      </div>
    </section>
<?php 
    require_once 'includes/footer.php';
?>