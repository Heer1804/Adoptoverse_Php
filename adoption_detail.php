<?php
include 'UHeader.php';
include 'connect.php';

// Check if aid is passed
if (!isset($_GET['aid']) || empty($_GET['aid'])) {
    echo "<div class='container mt-5'><h3 class='text-danger'>Invalid request.</h3></div>";
    exit;
}

$aid = intval($_GET['aid']);

// Fetch pet details with category and breed
$query = "
    SELECT a.*, c.cat_name, b.bname AS breed_name
    FROM tbl_adoption a
    JOIN tbl_cat c ON a.acat = c.cat_id
    LEFT JOIN tbl_breed b ON a.breed = b.b_id
    WHERE a.aid = $aid
";
$result = mysqli_query($con, $query);

if (mysqli_num_rows($result) == 0) {
    echo "<div class='container mt-5'><h3 class='text-danger'>Pet not found.</h3></div>";
    exit;
}

$pet = mysqli_fetch_assoc($result);
$imagePath = !empty($pet['apic']) ? $pet['apic'] : 'images/default.png';
if (!preg_match("/\//", $imagePath)) {
    $imagePath = "uploads/" . $imagePath;
}
?>

<style>
.detail-card {
    border-radius: 18px;
    background: #fff;
    box-shadow: 0 6px 25px rgba(0,0,0,0.1);
    overflow: hidden;
    margin-bottom: 30px;
}
.detail-img {
    height: 400px;
    background-size: cover;
    background-position: center;
}
.detail-body {
    padding: 25px;
}
.detail-title {
    font-size: 1.8rem;
    font-weight: bold;
    color: #2e7d32;
}
.detail-badge, .detail-badge-breed {
    font-size: 0.85rem;
    padding: 7px 15px;
    border-radius: 20px;
    color: #fff;
    display: inline-block;
    margin-bottom: 10px;
}
.detail-badge { background: linear-gradient(135deg, #43a047, #2e7d32); }
.detail-badge-breed { background: linear-gradient(135deg, #0cdc77ff, #009408ff); }
.detail-age, .detail-desc {
    font-size: 1rem;
    color: #444;
    margin: 10px 0;
}
.btn-back {
    background: #ccc;
    border: none;
    padding: 8px 18px;
    border-radius: 25px;
    text-decoration: none;
    color: #333;
    margin-right: 10px;
}
.btn-back:hover {
    background: #aaa;
    color: #fff;
}
.btn-adopt-detail {
    background: linear-gradient(135deg, #43a047, #2e7d32);
    border: none;
    padding: 10px 22px;
    border-radius: 25px;
    color: #fff;
    font-weight: bold;
    text-decoration: none;
    transition: all 0.3s ease;
}
.btn-adopt-detail:hover {
    background: linear-gradient(135deg, #388e3c, #1b5e20);
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 6px 15px rgba(0,0,0,0.15);
}
</style>

<section class="ftco-section bg-light">
    <div class="container">
        <div class="detail-card">
            <!-- Pet Image -->
            <div class="detail-img" style="background-image: url('<?php echo $imagePath; ?>');"></div>

            <!-- Pet Info -->
            <div class="detail-body">
                <h2 class="detail-title"><?php echo htmlspecialchars($pet['aname']); ?></h2>

                <span class="detail-badge"><?php echo htmlspecialchars($pet['cat_name']); ?></span>
                <?php if (!empty($pet['breed_name'])): ?>
                    <span class="detail-badge-breed">Breed :
                        <?php echo htmlspecialchars($pet['breed_name']); ?></span>
                <?php endif; ?>

                <p class="detail-age"><strong>Age:</strong> <?php echo htmlspecialchars($pet['age']); ?> years</p>
                <p class="detail-desc"><strong>About:</strong> <?php echo nl2br(htmlspecialchars($pet['adesc'])); ?></p>

                <div class="mt-4">
                    <a href="User_Adoption.php" class="btn-back">⬅ Back</a>
                    <a href="adoption_form.php?aid=<?php echo $pet['aid']; ?>" class="btn-adopt-detail">🏡 Adopt Me</a>
                </div>
            </div>
        </div>
    </div>
</section>
