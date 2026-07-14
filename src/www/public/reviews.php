<?php
  $title = "Reviews"; 
  $keywords = "Read the testimonial from some of the people who know about us ";
  require_once 'includes/header.php';
?>
    <!-- END nav -->
    
    <section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_1.jpg');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
          <div class="col-md-9 ftco-animate text-center">
            <h1 class="mb-2 bread">Testimonials & Reviews</h1>
            <p class="breadcrumbs"><span class="mr-2"><a href="index">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Reviews <i class="ion-ios-arrow-forward"></i></span></p>
          </div>
        </div>
      </div>
    </section>
<section class="ftco-section bg-light">
			<div class="container">
				<div class="row justify-content-center mb-1 pb-2">
          <div class="col-md-8 text-center heading-section ftco-animate">
          	
            <p class="text-bold"><b>Here are some of the reviews and testimonials from people who have worked with us</b></p>
          </div>
        </div>
				<div class="row">
<?php 
                  require_once 'admin/scripts/conn.php';
                  $sql = "SELECT * FROM reviews WHERE publish=1";
                  $reviews = mysqli_query($conn , $sql);

                  while ($review_array = mysqli_fetch_assoc($reviews)) {
                    # Article info
                    $name = $review_array['name'];
                    $review = nl2br($review_array['review']);
                    $time_saved = nl2br($review_array['time_saved']) ;
                    $publish = $review_array['publish'];
                    $ReviewID = $review_array['ReviewID'];
                    $rating = $review_array['rating'];

                    echo '
                        <div class="col-md-8 offset-md-2 ftco-animate">
                          <div class="blog-entry">
                            
                            <div class="text bg-white p-4">
                      
                                    
                              <p><i class="icon-quote-left"></i>  '.$review.'</p>
                              <div class="d-flex align-items-center mt-4">
                               
                                <p class="ml-auto mb-0">
                                  <a href="#" class="mr-2"> ~ '.$name.'</a>
                                  
                                </p>
                              </div>
                            </div>
                          </div>
                        </div> 
                    ';
                  }
?>        
        <!--   
          <div class="col-md-4 ftco-animate">
            <div class="blog-entry">
              
              <div class="text bg-white p-4">
        
                      
                <p><i class="icon-quote-left"></i>  '.$review.'</p>
                <div class="d-flex align-items-center mt-4">
	               
	                <p class="ml-auto mb-0">
	                	<a href="#" class="mr-2"> ~ '.$name.'</a>
	                	
	                </p>
                </div>
              </div>
            </div>
          </div> -->
         
        </div>
			</div>
		</section>

<?php 
  require_once 'includes/footer.php';
?>    