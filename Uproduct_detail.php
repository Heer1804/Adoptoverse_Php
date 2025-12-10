<?php
include 'UHeader.php';
include 'connect.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $pid = (int)$_GET['id'];

    $query = "SELECT p.*, c.cat_name 
              FROM tbl_product p
              JOIN tbl_cat c ON p.pcat = c.cat_id
              WHERE p.pid = $pid";
    $result = mysqli_query($con, $query);

    $product = mysqli_fetch_assoc($result);
} else {
    $product = null;
}
?>

<section class="ftco-section py-5 bg-light">
    <div class="container">
        <?php if ($product): ?>
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="card shadow-lg rounded-4 overflow-hidden border-0 product-card">
                        <div class="row g-0">
                            <div class="col-md-6">
                                <?php 
                                    $imagePath = !empty($product['ppic']) ? $product['ppic'] : 'images/default.png';
                                    if (!preg_match("/\//", $imagePath)) { 
                                        $imagePath = "uploads/" . $imagePath;
                                    }
                                ?>
                                <div class="product-image position-relative overflow-hidden h-100">
                                    <img src="<?php echo htmlspecialchars($imagePath); ?>" 
                                         alt="<?php echo htmlspecialchars($product['pname']); ?>" 
                                         class="img-fluid w-100 h-100 object-fit-cover image-hover">
                                </div>
                            </div>
                            <div class="col-md-6 p-5 d-flex flex-column justify-content-center">
                                <h2 class="fw-bold mb-3"><?php echo htmlspecialchars($product['pname']); ?></h2>
                                <p class="text-muted mb-2"><strong>Category:</strong> <?php echo htmlspecialchars($product['cat_name']); ?></p>
                                <p class="mb-4 text-secondary"><?php echo nl2br(htmlspecialchars($product['pdesc'])); ?></p>
                                <h3 class="text-success fw-bold mb-4">₹<?php echo number_format($product['pprice'], 2); ?></h3>
                                
                                <div class="d-flex gap-3 flex-wrap">
                                    <a href="User_product.php" class="btn btn-outline-dark btn-lg mr-3 shadow-sm">Back to Products</a>
                                    <a href="addcart.php?id=<?=$product['pid']?>" class="btn btn-gradient btn-lg shadow-sm">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <p class="text-center fs-5 text-muted">Product not found.</p>
        <?php endif; ?>
    </div>
</section>

<style>
/* Product Card Styling */
.product-card {
    max-width: 1200px;  /* Increased max width */
    margin: 0 auto;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border-radius: 1rem;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.25); /* stronger shadow */
}

/* Image Hover Zoom */
.image-hover {
    transition: transform 0.5s ease;
    height: 500px; /* increased image height */
}

.image-hover:hover {
    transform: scale(1.1); /* stronger zoom */
}

/* Gradient Button */
.btn-gradient {
    background: linear-gradient(135deg, #8cdc9fff, #218838);
    color: #fff;
    border: none;
    border-radius: 10px;
    transition: background 0.3s ease, transform 0.3s ease;
    padding: 12px 30px; /* bigger button */
}

.btn-gradient:hover {
    background: linear-gradient(135deg, #8ab994ff, #1e7e34);
    transform: translateY(-3px);
}

/* Rounded and shadow buttons */
.btn-lg {
    border-radius: 10px;
    padding: 12px 25px;
}

/* Image object-fit */
.object-fit-cover {
    object-fit: cover;
    width: 100%;
}

/* Responsive adjustments */
@media (max-width: 1200px) {
    .image-hover {
        height: 400px; /* slightly smaller on medium screens */
    }
}

@media (max-width: 768px) {
    .ftco-section {
        padding: 3rem 1rem;
    }
    .product-card {
        flex-direction: column;
    }
    .image-hover {
        height: 300px; /* smaller for mobile */
    }
}
</style>

<?php include 'UFooter.php'; ?> 
