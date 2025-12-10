<?php include 'UHeader.php'; ?>

<style>
  .lm {
    background: linear-gradient(135deg, #3fbb0eff, #addabeff);
    color: #000;
    font-weight: 600;
    border-radius: 30px;
    transition: all 0.5s ease;
  }

  .lm:hover {
    background: linear-gradient(135deg, #328d19ff, #afd5a1ff);
    transform: scale(1.05);
  }

  .hero-wrap {
    min-height: 90vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background-size: cover;
    background-position: center;
    position: relative;
    text-align: center;
  }

  .hero-wrap h1 {
    font-size: 3rem;
    font-weight: 700;
    animation: fadeInDown 1s ease;
  }

  .testimonial {
    background: #fff;
    border-radius: 20px;
    padding: 30px 25px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    height: 100%;
  }

  .testimonial:hover {
    transform: translateY(-8px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.12);
  }

  .testimonial img {
    width: 120px;
    height: 120px;
    object-fit: cover;
    border-radius: 50%;
    border: 5px solid #f8f9fa;
    margin-bottom: 15px;
  }

  .feature-card {
    transition: all 0.3s ease;
    border-radius: 20px;
  }

  .feature-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.15);
  }

  @keyframes fadeInDown {
    from {opacity: 0; transform: translateY(-20px);}
    to {opacity: 1; transform: translateY(0);}
  }
</style>

<!-- Hero Section -->
<div class="hero-wrap" style="background-image: url('images/bg_1.jpg');">
  <div class="overlay" style="background:rgba(0,0,0,0.55); position:absolute; top:0; left:0; right:0; bottom:0;"></div>
  <div class="container position-relative text-white">
    <h1 class="mb-4 text-light">Highest Quality Care For Pets You'll Love</h1>
    <p><a href="User_Aboutus.php" class="btn lm py-3 px-5 shadow">Learn more <span class="ion-ios-arrow-forward"></span></a></p>
  </div>
</div>

<!-- Features Section -->
<section class="ftco-section bg-light py-5">
  <div class="container">
    <div class="row justify-content-center mb-5">
      <div class="col-md-8 text-center">
        <h2 class="mb-3 fw-bold">Why Choose Us?</h2>
        <p class="text-muted">We provide love, care, and the best products for your furry friends.</p>
      </div>
    </div>
    <div class="row g-4">
      <div class="col-md-4 text-center">
        <div class="p-4 bg-white shadow feature-card h-100">
          <span class="fa fa-paw fa-3x mb-3 text-primary"></span>
          <h4 class="fw-bold">Pet Adoption</h4>
          <p>Find your perfect furry companion and give them a forever home.</p>
          <a href="User_Adoption.php" class="btn btn-outline-primary rounded-pill btn-sm mt-2 px-3">Adopt Now</a>
        </div>
      </div>
      <div class="col-md-4 text-center">
        <div class="p-4 bg-white shadow feature-card h-100">
          <span class="fa fa-heart fa-3x mb-3 text-danger"></span>
          <h4 class="fw-bold">Pet Breeds</h4>
          <p>Explore a wide range of pet breeds with detailed information.</p>
          <a href="User_Breed.php" class="btn btn-outline-danger rounded-pill btn-sm mt-2 px-3">Explore Breeds</a>
        </div>
      </div>
      <div class="col-md-4 text-center">
        <div class="p-4 bg-white shadow feature-card h-100">
          <span class="fa fa-shopping-bag fa-3x mb-3 text-success"></span>
          <h4 class="fw-bold">Pet Products</h4>
          <p>Shop high-quality pet food, toys, and accessories at great prices.</p>
          <a href="User_Product.php" class="btn btn-outline-success rounded-pill btn-sm mt-2 px-3">Shop Now</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Testimonials -->
<section class="ftco-section bg-light py-5">
  <div class="container">
    <div class="row justify-content-center mb-5">
      <div class="col-md-8 text-center">
        <h2 class="section-title fw-bold">Happy Pet Owners</h2>
        <p class="text-muted">See what our adopters have to say.</p>
      </div>
    </div>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="testimonial text-center">
          <img src="images/t1.jpeg" alt="Priya Sharma">
          <p class="fst-italic">"Adopting Bella was the best decision ever. She is now part of our family!"</p>
          <h6 class="fw-bold text-primary">- Priya Sharma</h6>
        </div>
      </div>
      <div class="col-md-4">
        <div class="testimonial text-center">
          <img src="images/t2.jpg" alt="Rahul Mehta">
          <p class="fst-italic">"Great service and wonderful support. Max has brought us so much joy."</p>
          <h6 class="fw-bold text-danger">- Rahul Mehta</h6>
        </div>
      </div>
      <div class="col-md-4">
        <div class="testimonial text-center">
          <img src="images/t3.jpg" alt="Aditi Verma">
          <p class="fst-italic">"The adoption process was smooth and transparent. Thank you team!"</p>
          <h6 class="fw-bold text-success">- Aditi Verma</h6>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'UFooter.php'; ?>
