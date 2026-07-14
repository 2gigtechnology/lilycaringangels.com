
		<section class="ftco-section ftco-no-pt ftco-no-pb">
			<div class="container-fluid px-md-0">
				<div class="row no-gutters">
					<div class="col-md-3 d-flex align-items-stretch">
						<div class="consultation w-100 text-center px-4 px-md-5">
							<h3 class="mb-4">Reviews</h3>
							<p>
								We have served a lot of clients over the year and received some reviews and feedback about our services. You can see them in the link below.
							</p>
							<a href="reviews" class="btn-custom">See Reviews</a>
						</div>
					</div>
					<div id="review" class="col-md-6 d-flex align-items-stretch">
						<div class="consultation consul w-100 px-4 px-md-5">
							<div class="text-center">
								<h3 class="mb-4">Write a Review</h3>
								<p>
									<?php
										if (isset($_GET['reviewed'])) {
											// code..
											echo $_GET['reviewed'];
										}
									?>
								</p>
							</div>
							<form action="reviews.script.php" method="POST" class="appointment-form">
								<div class="row">
									<div class="col-md-12 col-lg-12 col-xl-12">
										<div class="form-group">
				    						<input type="text" name="name" class="form-control" placeholder="Your Name" required>
				    						<textarea name="review" class="form-control" rows="4" placeholder="Leave your Review here" minlength="15"></textarea>

				    						<br/>
						                      <select name="rating" id="" style="background: blue !important;" class="form-control" required>
						                      	<option value="">Rate Us out of 5</option>
						                        <option>1</option>
						                        <option>2</option>
						                        <option>3</option>
						                        <option>4</option>
						                        <option>5</option>
						                      </select>

						                    <br/>  

						                    <div class="form-group form-check">
											    <input type="checkbox" class="form-check-input" id="exampleCheck1" required>
											    <label class="form-check-label" for="exampleCheck1">This review is based on my own experience and is my genuine opinion.</label>
  											</div>

  											<div class="col-md-12 col-lg-6 col-xl-4">
												<div class="form-group">
						              				<input type="submit" name="submit_review" value="Submit Review" class="btn btn-secondary py-2 px-4">
						            			</div>
											</div>
								    	</div>
									</div>
									
									
									
									
									
									
								</div>
		    			</form>
		    	  </div>
					</div>
					<div class="col-md-3 d-flex align-items-stretch">
						<div class="consultation w-100 text-center px-4 px-md-5">
							<h3 class="mb-4">What we do with the Review</h3>
							<p>We encourage that you share your honest feedback and reviews in this platform then they can be displayed on this website to help others understand the type of services we offer.</p>
							<!--<a href="#" class="btn-custom">--</a> -->
						</div>
					</div>
				</div>
			</div>
		</section>