<?php
include 'connect.php';
include 'admin_header.php';

$q = "";
$results = [];

if (isset($_GET['q'])) {
    $q = mysqli_real_escape_string($con, $_GET['q']);

    // Search Breeds
    $sqlBreeds = "SELECT 'Breed' AS type, bname AS name, b_id AS id FROM tbl_breed WHERE bname LIKE '%$q%'";

    // Search Pets (by pet name)
    $sqlPets = "SELECT 'Pet' AS type, aname AS name, aid AS id FROM tbl_adoption WHERE aname LIKE '%$q%'";

    // Search Products
    $sqlProducts = "SELECT 'Product' AS type, pname AS name, pid AS id FROM tbl_product WHERE pname LIKE '%$q%'";

    // Search Blogs
    $sqlBlogs = "SELECT 'Blog' AS type, title AS name, blog_id AS id FROM tbl_blog WHERE title LIKE '%$q%'";

    // Execute queries
    $resBreeds = mysqli_query($con, $sqlBreeds);
    $resPets = mysqli_query($con, $sqlPets);
    $resProducts = mysqli_query($con, $sqlProducts);
    $resBlogs = mysqli_query($con, $sqlBlogs);

    // Merge results
    if ($resBreeds) while ($row = mysqli_fetch_assoc($resBreeds)) $results[] = $row;
    if ($resPets) while ($row = mysqli_fetch_assoc($resPets)) $results[] = $row;
    if ($resProducts) while ($row = mysqli_fetch_assoc($resProducts)) $results[] = $row;
    if ($resBlogs) while ($row = mysqli_fetch_assoc($resBlogs)) $results[] = $row;
}
?>

<div class="container mt-4">
    <h3 class="mb-4">
        Search Results for: <span class="fw-bold text-success"><?= htmlspecialchars($q) ?></span>
    </h3>

    <?php if (!empty($results)): ?>
        <div class="row g-3">
            <?php foreach ($results as $row): ?>
                <?php
                    // Choose icon and link based on type
                    if ($row['type'] === 'Pet') {
                        $icon = '🐾';
                        $link = "pet.php?id=" . $row['id'];
                    } elseif ($row['type'] === 'Product') {
                        $icon = '🛒';
                        $link = "product.php?id=" . $row['id'];
                    } elseif ($row['type'] === 'Breed') {
                        $icon = '🏷️';
                        $link = "breed.php?id=" . $row['id'];
                    } else { // Blog
                        $icon = '📝';
                        $link = "blog.php?id=" . $row['id'];
                    }
                ?>
                <div class="col-md-5">
                    <a href="<?= $link ?>" class="text-decoration-none">
                        <div class="card shadow-sm border-0 h-100 hover-shadow">
                            <div class="card-body d-flex flex-column">
                                <h6 class="text-muted mb-2"><?= $icon ?> <?= htmlspecialchars($row['type']) ?></h6>
                                <h5 class="card-title text-dark"><?= htmlspecialchars($row['name']) ?></h5>
                                <span class="mt-auto btn btn-sm btn-outline-success">View Details</span>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-warning text-center">
            <i class="bi bi-exclamation-circle"></i> No results found
        </div>
    <?php endif; ?>
</div>

<?php include 'admin_footer.php'; ?>
