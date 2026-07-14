<?php
  $title = "Book Staff"; 
  $keywords = "Contact us on 0146092090 or enquiries@lilycaringangels.com "; 
  require_once 'includes/header.php';
?>
    <!-- END nav -->
    
    <section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_1.jpg');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
          <div class="col-md-9 ftco-animate text-center">
            <h1 class="mb-2 bread">Book Staff</h1>
            <p class="breadcrumbs"><span class="mr-2"><a href="index">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Contact <i class="ion-ios-arrow-forward"></i></span></p>
          </div>
        </div>
      </div>
    </section>
		
		<section class="ftco-section ftco-no-pt ftco-no-pb contact-section">
			<div class="container">
				<div class="row d-flex align-items-stretch no-gutters">

          <div class="col-md-6 order-md-last" style="">
            <img src="images/staff_booking.jpg" class="img-fluid">
          </div>

					<div class="col-md-6 p-4 p-md-5 bg-light">
						<form action="booking.script.php" method="POST">
              <h2>Staff Booking form</h2>
              <p>May you fill in the details required below so that we can process your booking request for staff</p>
              <div class="form-group">
                <input type="text" name="full_name" class="form-control" placeholder="Your Full Name *" required>
              </div>
              <div class="form-group">
                <input type="text" name="job_title" class="form-control" placeholder="Your Job Title *" required>
              </div>

              <div class="form-group">
                <input type="text" name="department" class="form-control" placeholder="Department"  >
              </div>

              <div class="form-group">
                <input type="email" name="email" class="form-control" placeholder="Email Address *" required>
              </div>

              <div class="form-group">
                <input type="text" name="cell" class="form-control" placeholder="Your Contact Number *" required>
              </div>

              <div class="form-group">
                <textarea name="message" id="" cols="30" rows="7" class="form-control" placeholder="Message" required minlength="10"></textarea>
              </div>

              <div class="form-group">
                <textarea name="duties" id="" cols="30" rows="3" class="form-control" placeholder="Duties for staff needed" required minlength="10"></textarea>
              </div>

              <div class="form-group">
                <input type="text" name="start_time" class="form-control" placeholder="Proposed start time *" required>
              </div>

              <div class="form-group">
                <input type="text" name="finish_time" class="form-control" placeholder="Proposed finish time *" required>
              </div>

              <div class="form-group">
                <input type="number" name="staff_needed" class="form-control" placeholder="Number of Staff Needed *" required>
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
                <input name="book_staff" type="submit" value="Send Message" class="btn btn-primary py-3 px-5">
              </div>
            </form>
					</div>
					
				</div>
			</div>


		</section>
		
<?php 
    require_once 'includes/footer.php';
?>