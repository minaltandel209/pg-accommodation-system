

<!-- ✅ CSS for Banner Messages -->
<style>
   .carousel-item img {
      width: 100vw;
      height: 100vh;
      object-fit: cover;
      display: block;
   }

   

   .carousel-caption h1 {
      font-size: 2.5rem;
      font-weight: bold;
   }

   .carousel-caption p {
      font-size: 1.2rem;
      margin-top: 10px;
   }
</style>

<!-- banner -->
<section class="banner_main">
   <div id="myCarousel" class="carousel slide banner" data-ride="carousel">
      <ol class="carousel-indicators">
         <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
         <li data-target="#myCarousel" data-slide-to="1"></li>
         <li data-target="#myCarousel" data-slide-to="2"></li>
      </ol>
      <div class="carousel-inner">
         <div class="carousel-item active">
            <img class="first-slide" src="img1/banner.jpg" alt="First slide"  style="width: 100vw; height: 100vh; object-fit: cover; display: block;">
            <div class="container">
               <div class="carousel-caption">
                  <h1 style="font-weight: bold;  ">Welcome to Our Paying Guest Accommodation</h1>
                  <p>Find the best PGs at affordable prices.</p>
               </div>
            </div>
         </div>
         <div class="carousel-item">
            <img class="second-slide" src="img1/banner1.jpg" alt="Second slide" style="width: 100vw; height: 100vh; object-fit: cover; display: block;">
            <div class="container">
               <div class="carousel-caption">
                  <h1>Comfort & Convenience</h1>
                  <p>Fully furnished rooms with top amenities.</p>
               </div>
            </div>
         </div>
         <div class="carousel-item">
            <img class="third-slide" src="img1/banner2.jpg" alt="Third slide" style="width: 100vw; height: 100vh; object-fit: cover; display: block;">
            <div class="container">
               <div class="carousel-caption">
                  <h1>Easy Booking Process</h1>
                  <p>Book your stay in just a few clicks!</p>
               </div>
            </div>
         </div>
      </div>
      <a class="carousel-control-prev" href="#myCarousel" role="button" data-slide="prev">
         <span class="carousel-control-prev-icon" aria-hidden="true"></span>
         <span class="sr-only">Previous</span>
      </a>
      <a class="carousel-control-next" href="#myCarousel" role="button" data-slide="next">
         <span class="carousel-control-next-icon" aria-hidden="true"></span>
         <span class="sr-only">Next</span>
      </a>
   </div>
</section>
<!-- end banner -->
