<?php
include 'UHeader.php';
?>

<style>
/* Hero Section */
.hero-wrap {
  position: relative;
  height: 80vh;
  background-image: url('images/bg_2.jpg');
  background-size: cover;
  background-position: center;
  display: flex;
  align-items: flex-end;
  border-bottom-left-radius: 20px;
  border-bottom-right-radius: 20px;
  color: white;
  overflow: hidden;
}

.hero-wrap .overlay {
  position: absolute;
  top:0; left:0; right:0; bottom:0;
  background-color: rgba(57, 92, 17, 0.71);
  z-index: 1;
  border-bottom-left-radius: 20px;
  border-bottom-right-radius: 20px;
}

.hero-wrap .text-container {
  position: relative;
  z-index: 2;
  padding: 30px;
}

.hero-wrap h1 {
  font-size: 3rem;
  font-weight: 700;
  margin: 0;
}

.hero-wrap p {
  margin-bottom: 10px;
  font-size: 1rem;
}

/* About Section */
.about-section {
  padding: 60px 15px;
  background-color: #f8f9fa;
}

.about-section h2 {
  color: #006400;
  margin-bottom: 20px;
}

.about-section ul {
  list-style: none;
  padding-left: 0;
}

.about-section ul li {
  margin-bottom: 8px;
}

/* Buttons */
.btn-custom {
  border-radius: 50px;
  padding: 10px 25px;
  font-weight: 600;
  margin-right: 10px;
  margin-top: 10px;
}

/* Adoption Cards */
.adoption-section {
  background-color: #f0fff0;
  padding: 60px 15px;
}

.adoption-card {
  transition: transform 0.3s, box-shadow 0.3s;
  border-radius: 20px;
  overflow: hidden;
  background-color: #fff;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  padding: 15px;
  height: 100%;
}

.adoption-card img {
  width: 100%;
  height: 180px;
  object-fit: cover;
  border-radius: 15px;
}

.adoption-card h4 {
  margin-top: 15px;
  color: #228B22;
  font-weight: 600;
}

.adoption-card p {
  color: #4b5563;
  font-size: 0.95rem;
}

.adoption-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 25px rgba(0,0,0,0.2);
}
</style>

<!-- Hero Section -->
<section class="hero-wrap">
  <div class="overlay"></div>
  <div class="text-container">
    <p><a href="UHome.php" style="color:white;">Home</a> &raquo; About Us</p>
    <h1 style="color:white;">About Us</h1>
  </div>
</section>

<!-- About Section -->
<section class="about-section">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6 mb-4 mb-md-0">
        <img src="images/abt_india.jpg" alt="About Image" style="width:100%; border-radius:20px; box-shadow:0px 4px 20px rgba(0,0,0,0.2);">
      </div>
      <div class="col-md-6">
        <h2>Welcome to Adoptoverse India</h2>
        <p><strong>Adoptoverse</strong> is your trusted destination for pets and pet products across India. We specialize in healthy, vet-checked <b>dogs, cats, rabbits, birds</b> for loving families.</p>
        <p>We actively support <b>pet adoption</b>, giving homeless animals safe and caring homes. By adopting, you’re saving a life and making India kinder. ❤️</p>
        <ul>
          <li>✅ Trusted Pet Marketplace in India</li>
          <li>✅ Wide range of pets – Dogs, Cats, Rabbits, Birds</li>
          <li>✅ Adoption Programs for Stray & Rescued Animals</li>
          <li>✅ Delivery & Services across major cities</li>
          <li>✅ 24/7 Customer Support</li>
        </ul>
        <a href="User_Pet.php" class="btn btn-success btn-custom">Explore Pets</a>
        <a href="User_Adoption.php" class="btn btn-outline-success btn-custom">Adopt a Pet</a>
      </div>
    </div>
  </div>
</section>

<!-- Adoption Awareness Section -->
<section class="adoption-section">
  <div class="container">
    <div class="row justify-content-center mb-5">
      <div class="col-md-8 text-center">
        <h2 style="color: #228B22;">Adoption in India</h2>
        <p>Millions of stray dogs, cats, and other animals live on the streets. We promote <b>responsible adoption</b> so every animal finds a loving home.</p>
      </div>
    </div>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="adoption-card text-center">
          <img src="images/dog.jpg" alt="Dog">
          <h4>Adopt a Dog</h4>
          <p>Many Indian street dogs are loyal, smart, and waiting for homes.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="adoption-card text-center">
          <img src="images/cat.jpg" alt="Cat">
          <h4>Adopt a Cat</h4>
          <p>Indian cats are playful, independent, and perfect family companions.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="adoption-card text-center">
          <img src="images/rabbit.jpg" alt="Rabbit">
          <h4>Adopt a Rabbit</h4>
          <p>Gentle and adorable, rabbits are gaining popularity as pets in India.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
include 'UFooter.php';
?>
