<?php
include 'UHeader.php';
include 'connect.php';


// Fetch category IDs that have products
$catIdsQuery = "SELECT DISTINCT pcat FROM tbl_product";
$catIdsResult = mysqli_query($con, $catIdsQuery);

$catIds = [];
while ($row = mysqli_fetch_assoc($catIdsResult)) {
    $catIds[] = $row['pcat'];
}

// Fetch category names for these IDs
$categories = [];
if (!empty($catIds)) {
    $idsString = implode(",", array_map('intval', $catIds));
    $catQuery = "SELECT cat_id, cat_name FROM tbl_cat WHERE cat_id IN ($idsString)";
    $catResult = mysqli_query($con, $catQuery);
    while ($row = mysqli_fetch_assoc($catResult)) {
        $categories[$row['cat_id']] = $row['cat_name'];
    }
}

// Handle filter
$selectedCat = isset($_GET['category']) ? $_GET['category'] : '';

// Fetch products
if ($selectedCat && array_key_exists($selectedCat, $categories)) {
    $query = "SELECT * FROM tbl_product WHERE pcat='" . mysqli_real_escape_string($con, $selectedCat) . "'";
} else {
    $query = "SELECT * FROM tbl_product";
}
$result = mysqli_query($con, $query);

$arr = [];
while ($row = mysqli_fetch_assoc($result)) {
    $arr[] = $row;
}
?>

<style>
/* Filter Dropdown */
.filter-form {
    text-align: center;
    margin-bottom: 40px;
}
.filter-form select {
    padding: 8px 16px;
    font-size: 15px;
    border-radius: 8px;
    border: 1px solid #ccc;
    outline: none;
    transition: all 0.3s;
}
.filter-form select:hover, .filter-form select:focus {
    border-color: #28a745;
}

/* Product Card */
.product-card {
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    transition: transform 0.3s, box-shadow 0.3s;
    background: #fff;
    display: flex;
    flex-direction: column;
    height: 100%;
}
.product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.18);
}

.product-image {
    position: relative;
    width: 100%;
    height: 220px;
    overflow: hidden;
}
.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
}
.product-card:hover .product-image img {
    transform: scale(1.1);
}

/* Overlay Buy Button */
.overlay {
    position: absolute;
    bottom: 10px;
    right: 10px;
    opacity: 0;
    transition: opacity 0.3s;
}
.product-card:hover .overlay {
    opacity: 1;
}
.buy-btn {
    padding: 8px 18px;
    background-color: #28a745;
    color: #fff;
    font-weight: bold;
    border-radius: 25px;
    text-decoration: none;
    font-size: 14px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}
.buy-btn:hover {
    background-color: #218838;
}

/* Info */
.product-info {
    padding: 15px;
    text-align: center;
    flex-grow: 1;
}
.product-info h4 {
    font-weight: 600;
    color: #333;
    margin-bottom: 6px;
}
.product-info p {
    font-size: 14px;
    color: #555;
    margin: 4px 0;
}
.product-price {
    color: #e67e22;
    font-weight: bold;
    margin-bottom: 10px;
}

/* View More toggle */
.short-text, .more-text {
    font-size: 14px;
    color: #555;
}
.more-text.hidden {
    display: none;
}
.vm {
    font-size: 13px;
    color: #28a745;
    cursor: pointer;
    font-weight: 600;
    margin-left: 5px;
    text-decoration: none;
}
.vm:hover {
    text-decoration: underline;
}
</style>

<section class="hero-wrap hero-wrap-2 mt-3" style="background-image: url('images/pro.jpg');">
</section>

<div class="container mt-5 ">
    <form method="GET" class="filter-form">
        <label for="category">Filter by Category:</label>
        <select name="category" id="category" onchange="this.form.submit()">
            <option value="">All Categories</option>
            <?php foreach ($categories as $id => $name): ?>
                <option value="<?= htmlspecialchars($id) ?>" <?= $selectedCat==$id?'selected':'' ?>>
                    <?= htmlspecialchars($name) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>
</div>

<section class="ftco-section pt-2">
  <div class="container">
    <div class="row">
      <?php if (count($arr) > 0): ?>
        <?php foreach ($arr as $product): ?>
            <?php
            $imagePath = !empty($product['ppic']) ? $product['ppic'] : 'images/default.png';
            if (!preg_match('/\//', $imagePath)) {
                $imagePath = 'uploads/' . $imagePath;
            }
            $desc = trim((string)$product['pdesc']);
            $words = preg_split('/\s+/', $desc);
            $shortDesc = implode(' ', array_slice($words, 0, 12));
            $isLong = count($words) > 12;
            ?>
            <div class="col-md-6 col-lg-3 mb-4 d-flex">
                <div class="product-card w-100">
                    <div class="product-image">
                        <img src="<?= htmlspecialchars($imagePath) ?>" alt="<?= htmlspecialchars($product['pname']) ?>">
                        <div class="overlay">
                            <a href="Uproduct_detail.php?id=<?= (int)$product['pid'] ?>" class="buy-btn">View More</a>
                        </div>
                    </div>
                    <div class="product-info">
                        <h4><?= htmlspecialchars($product['pname']) ?></h4>
                        <p class="product-price">₹<?= number_format((float)$product['pprice'], 2) ?></p>
                        <p>
                            <span class="short-text"><?= nl2br(htmlspecialchars($shortDesc)) ?><?php if($isLong): ?>…<?php endif; ?></span>
                            <?php if ($isLong): ?>
                                <span class="more-text hidden"><?= nl2br(htmlspecialchars($desc)) ?></span>
                                <a href="#" class="vm">View More</a>
                            <?php endif; ?>
                        </p>
                        <p><small>Category: <?= isset($categories[$product['pcat']]) ? htmlspecialchars($categories[$product['pcat']]) : "Unknown"; ?></small></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12 text-center text-muted">
            <p>No products found</p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<script>
document.addEventListener('click', function(e){
    if(!e.target.classList.contains('vm')) return;
    e.preventDefault();
    const container = e.target.closest('p');
    if(!container) return;
    const shortText = container.querySelector('.short-text');
    const moreText  = container.querySelector('.more-text');
    if(!shortText || !moreText) return;
    const isHidden = moreText.classList.contains('hidden');
    if(isHidden){
        shortText.classList.add('hidden');
        moreText.classList.remove('hidden');
        e.target.textContent = ' Show Less';
    } else {
        moreText.classList.add('hidden');
        shortText.classList.remove('hidden');
        e.target.textContent = 'View More';
    }
});
</script>

<?php include 'UFooter.php'; ?>
