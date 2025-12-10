<?php
include 'connect.php';

// Fetch categories that have at least one breed
$catQuery = "
    SELECT DISTINCT c.cat_id, c.cat_name
    FROM tbl_cat c
    JOIN tbl_breed b ON b.bcat = c.cat_id
    ORDER BY c.cat_name
";
$catResult = mysqli_query($con, $catQuery);

$categories = [];
while ($row = mysqli_fetch_assoc($catResult)) {
    $categories[$row['cat_id']] = $row['cat_name'];
}

// Handle category filter
$selectedCat = isset($_GET['category']) ? $_GET['category'] : '';

if ($selectedCat && in_array($selectedCat, $categories)) {
    $cat_id = array_search($selectedCat, $categories);
    $query = "SELECT * FROM tbl_breed WHERE bcat='$cat_id' ORDER BY b_id DESC";
} else {
    $query = "SELECT * FROM tbl_breed ORDER BY b_id DESC";
}

$result = mysqli_query($con, $query);
$arr = [];
while ($row = mysqli_fetch_assoc($result)) {
    $arr[] = $row;
}

// Include the header with navbar
include 'UHeader.php';
?>

<style>
/* Card image */
.card-img-top {
    width: 100%;
    height: 250px;
    object-fit: cover;
    border-top-left-radius: 0.25rem;
    border-top-right-radius: 0.25rem;
}

/* Card hover effect */
.card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 30px rgba(0,0,0,0.15);
    transition: all 0.3s ease-in-out;
}

/* Card body */
.card-body {
    display: flex;
    flex-direction: column;
    padding: 20px;
}

/* Breed name */
.card-title {
    font-weight: 700;
    font-size: 1.25rem;
    color: #2e7d32; 
    margin-bottom: 10px;
}

/* Price */
.text-primary {
    color: #3a6d38;
    font-weight: bold;
}

/* Description */
.card-text {
    color: #4f7942; 
    flex-grow: 1;
    margin-bottom: 10px;
}

/* Category badge */
.badge-category {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 20px;
    color: #fff;
    font-size: 0.8rem;
    background: linear-gradient(135deg, #3a6d38, #4f7942); 
    margin-bottom: 10px;
}

/* Buy button */
.btn-success {
    background: linear-gradient(135deg, #6fa273ff, #5a9960);/
    border: none;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-success:hover {
    background: linear-gradient(135deg, #5a9960, #3f9145);
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 10px 20px rgba(0,0,0,0.15);
}

/* Filter select */
.form-select {
    border-radius: 10px;
    border: 1px solid #4f7942; 
    padding: 8px 12px;
    font-size: 14px;
}
</style>

<section class="py-5 bg-light">
    <div class="container text-center">
        <h1 class="mb-4 fw-bold text-success">Available Breeds</h1>

        <!-- Filter -->
        <form method="GET" class="mb-4 d-flex justify-content-center">
            <select name="category" class="form-select w-25" onchange="this.form.submit()">
                <option value="">All Categories</option>
                <?php foreach($categories as $id => $name): ?>
                    <option value="<?= htmlspecialchars($name) ?>" <?= ($selectedCat === $name) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($name) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>

        <div class="row">
            <?php if(count($arr) > 0): ?>
                <?php foreach($arr as $a): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <img src="<?= htmlspecialchars($a['bpic']) ?>" class="card-img-top" alt="<?= htmlspecialchars($a['bname']) ?>">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?= htmlspecialchars($a['bname']) ?></h5>
                                <p class="text-success fw-bold mb-2">₹<?= number_format($a['bprice'], 2) ?></p>
                                <p class="card-text"><?= htmlspecialchars($a['bdesc']) ?></p>
                                <span class="badge-category"><?= isset($categories[$a['bcat']]) ? htmlspecialchars($categories[$a['bcat']]) : "Unknown" ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center text-muted">
                    <p>No breeds found</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'UFooter.php'; ?>
