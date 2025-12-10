<?php
include 'UHeader.php';
include 'connect.php';

// Fetch categories (id + name) that have pets
$catQuery = "
    SELECT DISTINCT c.cat_id, c.cat_name 
    FROM tbl_adoption a
    JOIN tbl_cat c ON a.acat = c.cat_id
";
$catResult = mysqli_query($con, $catQuery);

$categories = [];
while ($row = mysqli_fetch_assoc($catResult)) {
    $categories[$row['cat_id']] = $row['cat_name'];
}

// Handle filter
$selectedCat = isset($_GET['category']) ? $_GET['category'] : '';

// Fetch adoption pets with category + breed name (avoid duplicates)
if ($selectedCat && array_key_exists($selectedCat, $categories)) {
    $query = "
        SELECT a.aid, a.aname, a.apic, a.adesc, a.age, c.cat_name, 
               GROUP_CONCAT(b.bname SEPARATOR ', ') AS breed_name
        FROM tbl_adoption a
        JOIN tbl_cat c ON a.acat = c.cat_id
        LEFT JOIN tbl_breed b ON a.breed = b.b_id
        WHERE a.acat = '$selectedCat'
        GROUP BY a.aid
    ";
} else {
    $query = "
        SELECT a.aid, a.aname, a.apic, a.adesc, a.age, c.cat_name, 
               GROUP_CONCAT(b.bname SEPARATOR ', ') AS breed_name
        FROM tbl_adoption a
        JOIN tbl_cat c ON a.acat = c.cat_id
        LEFT JOIN tbl_breed b ON a.breed = b.b_id
        GROUP BY a.aid
    ";
}

$result = mysqli_query($con, $query);

$arr = [];
while ($row = mysqli_fetch_assoc($result)) {
    $arr[] = $row;
}
?>

<style>
/* --- Card Styling --- */
.pet-card { 
    transition: all 0.35s ease; 
    border-radius: 20px; 
    overflow: hidden; 
    border: none; 
    background: #fff; 
    box-shadow: 0 6px 16px rgba(0,0,0,0.1);
}
.pet-card:hover { 
    transform: translateY(-12px); 
    box-shadow: 0 14px 35px rgba(34,139,34,0.25);
}

/* --- Image Section --- */
.pet-img { 
    height: 240px; 
    background-size: cover; 
    background-position: center; 
    position: relative;
}
.pet-img::after { 
    content: ""; 
    position: absolute; 
    top:0; left:0; width:100%; height:100%; 
    background: linear-gradient(to bottom, rgba(0,0,0,0.1), rgba(0,0,0,0.55)); 
    opacity:0.45; 
    transition: opacity 0.3s ease;
}
.pet-card:hover .pet-img::after { opacity:0.65; }

/* --- Heart Button --- */
.heart-btn {
    background: #fff;
    border: none;
    color: #e63946;
    font-size: 20px;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.heart-btn:hover {
    transform: scale(1.2);
    box-shadow: 0 4px 12px rgba(230,57,70,0.4);
}

/* --- Titles & Text --- */
.pet-title { font-size: 1.3rem; font-weight: 700; color: #2e7d32; margin-bottom: 8px;}
.pet-age { font-weight: 500; color: #444; margin: 6px 0;}
.pet-desc { font-size: 0.92rem; color: #555; min-height: 65px; line-height: 1.45;}

/* --- Badges --- */
.badge-category { 
    background: linear-gradient(135deg, #43a047, #2e7d32); 
    font-size: 0.75rem; 
    padding: 5px 12px; 
    border-radius: 20px; 
    color: #fff; 
    margin: 2px; 
}
.badge-breed { 
    background: linear-gradient(135deg, #0cdc77ff, #009408ff); 
    font-size: 0.75rem; 
    padding: 5px 12px; 
    border-radius: 20px; 
    color: #fff; 
    margin: 2px;
}

/* --- Buttons --- */
.btn-adopt { 
    background: linear-gradient(135deg, #43a047, #2e7d32); 
    border: none; 
    padding: 9px 20px; 
    font-size: 0.95rem; 
    border-radius: 30px; 
    color: #fff; 
    font-weight: 600; 
    transition: all 0.3s ease;
}
.btn-adopt:hover { 
    background: linear-gradient(135deg, #388e3c, #1b5e20); 
    transform: translateY(-3px) scale(1.05); 
    box-shadow: 0 6px 18px rgba(0,0,0,0.18);
}

/* --- Filter --- */
.filter-form { margin-bottom: 40px; text-align: center;}
.filter-form select { padding: 10px 14px; border-radius: 8px; border: 1px solid #bbb; font-size: 15px; }
</style>

<section class="ftco-section pt-4 bg-light">
<div class="container">

    <!-- Hero Section -->
    <div class="row justify-content-center mb-5">
        <div class="col-md-10 text-center heading-section">
            <h2 class="mb-4" style="color: #006400;">🐾 Adopt a Friend Today</h2>
            <p class="text-muted">Find your new best friend among our loving pets waiting for a forever home.</p>
            <img src="images/adoptbanner.png" class="img-fluid rounded shadow-sm mt-3 w-100" alt="Adopt Pets">
        </div>
    </div>

    <!-- Filter Form -->
    <form method="GET" class="filter-form">
        <label for="category" class="fw-bold me-2">Filter by Category:</label>
        <select name="category" id="category" onchange="this.form.submit()">
            <option value="">All Categories</option>
            <?php foreach($categories as $id => $name): ?>
                <option value="<?= htmlspecialchars($id) ?>" <?= $selectedCat==$id?'selected':'' ?>>
                    <?= htmlspecialchars($name) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>

    <!-- Pet Cards -->
    <div class="row">
        <?php foreach ($arr as $pet): ?>
            <?php 
                $imagePath = !empty($pet['apic']) ? $pet['apic'] : 'images/default.png';
                if (!preg_match("/\//", $imagePath)) { 
                    $imagePath = "uploads/" . $imagePath;
                }
            ?>
            <div class="col-md-6 col-lg-3 mb-4 d-flex">
                <div class="card pet-card w-100">
                    
                    <div class="pet-img position-relative" style="background-image: url('<?php echo $imagePath; ?>');">
                        <button class="heart-btn position-absolute top-0 end-0 m-2">
                            ❤️
                        </button>
                    </div>

                    <div class="card-body text-center">
                        <h5 class="pet-title"><?php echo htmlspecialchars($pet['aname']); ?></h5>
                        <div class="mb-2">
                            <span class="badge-category">Category: <?= htmlspecialchars($pet['cat_name']); ?></span><br>
                            <span class="badge-breed">Breed: <?= htmlspecialchars($pet['breed_name'] ?? 'Unknown'); ?></span>
                        </div>

                        <p class="pet-age">
                            <strong>Age:</strong> <?php echo htmlspecialchars($pet['age']); ?> years
                        </p>
                        
                        <p class="pet-desc">
                            <?php 
                            $words = explode(" ", $pet['adesc']);
                            echo count($words) > 20 ? implode(" ", array_slice($words, 0, 20)) . "..." : $pet['adesc'];
                            ?>
                        </p>
                        
                        <a href="adoption_detail.php?aid=<?php echo $pet['aid']; ?>" class="btn btn-adopt mt-2">
                             See Me
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

</div>
</section>
