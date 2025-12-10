<?php
include 'admin_header.php';
include 'connect.php';

// ✅ Products Count
$res = mysqli_query($con, "SELECT COUNT(*) AS total FROM tbl_product");
$row = mysqli_fetch_assoc($res);
$productCount = $row['total'];

// ✅ Pets Count
$res = mysqli_query($con, "SELECT COUNT(*) AS total FROM tbl_adoption");
$row = mysqli_fetch_assoc($res);
$petCount = $row['total'];

// ✅ Adoption Requests Count
$res = mysqli_query($con, "SELECT COUNT(*) AS total FROM tbl_adoption_request");
$row = mysqli_fetch_assoc($res);
$adoptionCount = $row['total'];

// ✅ Users Count
$res = mysqli_query($con, "SELECT COUNT(*) AS total FROM tbl_user");
$row = mysqli_fetch_assoc($res);
$userCount = $row['total'];

// ✅ Categories Count
$res = mysqli_query($con, "SELECT COUNT(*) AS total FROM tbl_cat");
$row = mysqli_fetch_assoc($res);
$catCount = $row['total'];

// ✅ Orders Count
$res = mysqli_query($con, "SELECT COUNT(*) AS total FROM tbl_order");
$row = mysqli_fetch_assoc($res);
$orderCount = $row['total'];
?>

<style>
.carousel-control-prev-icon,
.carousel-control-next-icon {
    background-color: darkgreen;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    background-size: 60% 60%;
}

/* Card Hover Effect */
.card:hover {
    transform: translateY(-8px);
    transition: all 0.3s ease-in-out;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2) !important;
}

/* Quick Actions Hover Effect */
.quick-action {
    flex: 1;
    min-width: 160px;
    text-decoration: none;
    text-align: center;
    background-color: #cfc8b5;
    padding: 18px;
    border-radius: 10px;
    color: #4B5320;
    font-weight: bold;
    font-size: 15px;
    box-shadow: 0 3px 6px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.quick-action:hover {
    background-color: #bfb59e;
    transform: scale(1.05);
    box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    color: #2E3D20;
}

/* Table Hover */
.table-hover tbody tr:hover {
    background-color: #e6e2da !important;
    transform: scale(1.01);
    transition: all 0.5s ease;
}
</style>

<div class="container mt-4">

    <!-- Slider Section -->
    <div id="adminSlider" class="carousel slide mb-5 shadow rounded" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="images/banner1.jpg" class="d-block w-100 rounded" alt="Pet Care">
            </div>
            <div class="carousel-item">
                <img src="images/ad.png" class="d-block w-100 rounded" alt="Adoption">
            </div>
            <div class="carousel-item">
                <img src="images/abanner.png" class="d-block w-100 rounded" alt="Products">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#adminSlider" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#adminSlider" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <!-- Dashboard Stats Section -->
    <div class="row g-4 mb-5 mt-2 text-center">
        <?php
        $stats = [
            ['title'=>'Categories','count'=>$catCount],
            ['title'=>'Products','count'=>$productCount],
            ['title'=>'Pets','count'=>$petCount],
            ['title'=>'Adoptions','count'=>$adoptionCount],
            ['title'=>'Users','count'=>$userCount],
            ['title'=>'Orders','count'=>$orderCount],
        ];
        foreach($stats as $stat){
            echo '<div class="col-md col-6">
                    <div class="card shadow-sm border-0 rounded-3 h-100" style="background:#507752; color:#fff; min-height:150px;">
                        <div class="card-body d-flex flex-column justify-content-center">
                            <h5 class="card-title">'.$stat['title'].'</h5>
                            <h2 class="fw-bold">'.$stat['count'].'</h2>
                        </div>
                    </div>
                  </div>';
        }
        ?>
    </div>

    <!-- Quick Actions Section -->
    <div style="margin:40px 0; padding:20px; background:#FAFAF6; border-radius:12px; box-shadow:0 4px 8px rgba(0,0,0,0.05);">
        <h2 style="color:#4B5320; font-size:24px; margin-bottom:20px;">Quick Actions</h2>
        <div style="display:flex; gap:20px; flex-wrap:wrap;">
            <a href="add_Pet.php" class="quick-action">🐾 Add New Pet</a>
            <a href="add_Product.php" class="quick-action">📦 Add New Product</a>
            <a href="add_Breed.php" class="quick-action">Add New Breed</a>
            <a href="add_Adoption.php" class="quick-action">🐶 Manage Adoptions</a>
        </div>
    </div>

    <!-- Recent Adoption Requests Section -->
    <div class="card mt-5 shadow-sm border-0 rounded-3">
        <div class="card-header d-flex justify-content-between align-items-center" 
            style="background:#4A5D42; color:#fff; border-top-left-radius: .5rem; border-top-right-radius: .5rem;">
            <h5 class="mt-1 mb-0">Recent Adoption Requests</h5>
            <span class="mb-0 fw-bold">Total Requests: <?= $adoptionCount ?></span>
        </div>
        <div class="card-body" style="background:#F2EFE7;">
            <table class="table table-bordered table-hover align-middle mb-0" style="background:#F9F7F3;">
                <thead style="background:#D9D2C7;">
                    <tr>
                        <th>Full Name</th>
                        <th>Pet Name</th>
                        <th>Category</th>
                        <th>Request Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT ar.fullname, ar.request_date, a.aname, c.cat_name AS category_name
                            FROM tbl_adoption_request ar
                            JOIN tbl_adoption a ON ar.aid = a.aid
                            JOIN tbl_cat c ON a.acat = c.cat_id
                            ORDER BY ar.request_date DESC
                            LIMIT 5";
                    $result = mysqli_query($con, $query);
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>
                                <td>{$row['fullname']}</td>
                                <td>{$row['aname']}</td>
                                <td>{$row['category_name']}</td>
                                <td>{$row['request_date']}</td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' class='text-center text-muted'>No recent requests</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Orders Section -->
    <div class="card mt-5 shadow-sm border-0 rounded-3">
        <div class="card-header d-flex justify-content-between align-items-center" 
            style="background:#4A5D42; color:#fff; border-top-left-radius: .5rem; border-top-right-radius: .5rem;">
            <h5 class="mt-1 mb-0">Recent Orders</h5>
            <span class="mb-0 fw-bold">Total Orders: <?= $orderCount ?></span>
        </div>
        <div class="card-body" style="background:#F2EFE7;">
            <table class="table table-bordered table-hover align-middle mb-0" style="background:#F9F7F3;">
                <thead style="background:#D9D2C7;">
                    <tr>
                        <th>Username</th>
                        <th>Product Name</th>
                        <th>Quantity</th>
                        <th>Price (₹)</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $orderQuery = "SELECT username, pname, qty, price, status
                                   FROM tbl_order
                                   ORDER BY oid DESC
                                   LIMIT 5";
                    $orderResult = mysqli_query($con, $orderQuery);
                    if (mysqli_num_rows($orderResult) > 0) {
                        while ($row = mysqli_fetch_assoc($orderResult)) {
                            $statusText = $row['status'] == 1 ? 'Active' : 'Completed';
                            echo "<tr>
                                <td>{$row['username']}</td>
                                <td>{$row['pname']}</td>
                                <td>{$row['qty']}</td>
                                <td>₹" . number_format($row['price'], 2) . "</td>
                                <td>{$statusText}</td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' class='text-center text-muted'>No recent orders</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php include 'admin_footer.php'; ?>
