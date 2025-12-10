<?php
include 'UHeader.php';
include 'connect.php';

// Fetch all categories
$query = "SELECT * FROM tbl_cat ORDER BY cat_name ASC";
$result = mysqli_query($con, $query);

$arr = [];
while ($row = mysqli_fetch_assoc($result)) {
    $arr[] = $row;
}
?>

<style>
/* Gallery Cards */
.gallery-card {
  position: relative;
  overflow: hidden;
  border-radius: 15px;
  height: 250px;
  cursor: pointer;
  transition: transform 0.3s, box-shadow 0.3s;
  background-size: cover;
  background-position: center;
}

.gallery-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 25px rgba(0,0,0,0.2);
}

.gallery-overlay {
  position: absolute;
  bottom: 0;
  width: 100%;
  background: rgba(0,0,0,0.55);
  color: #fff;
  padding: 10px;
  text-align: center;
  transition: background 0.3s;
}

.gallery-card:hover .gallery-overlay {
  background: rgba(0,0,0,0.75);
}

.gallery-overlay h5 {
  margin: 0;
  font-size: 1.2rem;
}

.gallery-overlay a {
  color: #fff;
  font-size: 0.9rem;
  text-decoration: none;
}

.gallery-overlay a:hover {
  text-decoration: underline;
}

.image-popup-icon {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  color: #fff;
  font-size: 2rem;
  opacity: 0;
  transition: opacity 0.3s;
}

.gallery-card:hover .image-popup-icon {
  opacity: 1;
}
</style>

<section class="ftco-section py-5">
  <div class="container">
    <div class="row justify-content-center mb-5">
      <div class="col-md-8 text-center">
<h2 style="font-weight: 900;">Pets Gallery</h2>
        <p>Explore our wide range of pet categories and find your perfect companion.</p>
      </div>
    </div>
    <div class="row g-4">
      <?php if(count($arr) > 0): ?>
        <?php foreach($arr as $a): ?>
          <div class="col-md-4 mb-4">
            <div class="gallery-card" style="background-image: url('<?=$a['cat_image']?>');">
              <a href="<?=$a['cat_image']?>" class="image-popup-icon"><i class="fa fa-expand"></i></a>
              <div class="gallery-overlay" style="color: white;">
    <h5 style="color: white;"><?=$a['cat_name']?></h5>
    <a href="User_Breed.php?cat=<?=$a['cat_id']?>" style="color: white; text-decoration: none;">
        <?=$a['cat_name']?> Breeds
    </a>
</div>

            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="text-center text-muted">No categories found.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php
include 'UFooter.php';
?>
