<?php
include 'connect.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid product ID.");
}

$id = intval($_GET['id']);

$productQuery = "SELECT * FROM tbl_product WHERE pid = $id";
$productResult = mysqli_query($con, $productQuery);
if (!$productResult || mysqli_num_rows($productResult) == 0) {
    die("Product not found.");
}
$product = mysqli_fetch_assoc($productResult);

$catResult = mysqli_query($con, "SELECT * FROM tbl_cat");
$categories = [];
while ($row = mysqli_fetch_assoc($catResult)) {
    $categories[] = $row;
}

include 'admin_header.php';
?>

<style>
.card-border-green {
    border: 2px solid #16a34a;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.08);
}
.form-label {
    font-weight: 600;
    color: #166534;
}
.form-control, input[type="file"], .form-select, textarea {
    border-radius: 25px;
    border: 1px solid #22c55e;
    padding: 8px 12px;
}
.btn-success, .btn-primary {
    background-color: #0d7834ff;
    border: none;
    padding: 10px 22px;
    font-weight: 600;
    border-radius: 25px;
    transition: 0.3s;
    color: #fff;
}
.btn-success:hover, .btn-primary:hover {
    background-color: #16a34a;
}
.btn-secondary {
    border-radius: 25px;
    padding: 10px 22px;
    border: 1px solid #6b7280;
    background-color: #f3f4f6;
    color: #111827;
    font-weight: 500;
    transition: 0.3s;
    text-decoration: none;
}
.btn-secondary:hover {
    background-color: #a0a3a8ff;
}
.current-image {
    border-radius: 12px;
    border: 1px solid #bbf7d0;
    margin-top: 8px;
}
</style>

<div class="container mt-4" style="max-width: 700px;">
    <div class="card card-border-green">
        <div class="card-body p-4">
            <h4 class="mb-4">Update Product</h4>
            <form action="" method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" class="form-control" name="pname" value="<?= htmlspecialchars($product['pname']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Product Image</label>
                    <input type="file" class="form-control" name="ppic" accept="image/*">
                    <img src="<?= htmlspecialchars($product['ppic']); ?>" height="120" width="120" alt="Current Product Image" class="current-image">
                </div>

                <div class="mb-3">
                    <label class="form-label">Product Description</label>
                    <textarea class="form-control" name="pdesc" rows="3" required><?= htmlspecialchars($product['pdesc']); ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Product Price (₹)</label>
                    <input type="number" step="0.01" class="form-control" name="pprice" value="<?= htmlspecialchars($product['pprice']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select" required>
                        <option value="">-- Select Category --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['cat_id']; ?>" <?= ($cat['cat_id'] == $product['pcat']) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($cat['cat_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-success" name="btnUpdate">Update Product</button>
                    <a href="product.php" class="btn btn-secondary">Back</a>
                </div>

            </form>
        </div>
    </div>
</div>

<?php include 'admin_footer.php'; ?>

<?php
if (isset($_POST['btnUpdate'])) {
    $pname = mysqli_real_escape_string($con, $_POST['pname']);
    $pdesc = mysqli_real_escape_string($con, $_POST['pdesc']);
    $pprice = mysqli_real_escape_string($con, $_POST['pprice']);
    $pcat = mysqli_real_escape_string($con, $_POST['category']);

    $newImagePath = $product['ppic']; 
    $tmp_name = $_FILES['ppic']['tmp_name'];
    $filename = $_FILES['ppic']['name'];

    if (!empty($tmp_name)) {
        if (!is_dir('assets/images')) {
            mkdir('assets/images', 0777, true);
        }
        $filename = time() . "_" . basename($filename);
        $newImagePath = "assets/images/" . $filename;
        move_uploaded_file($tmp_name, $newImagePath);
    }

    $updateQuery = "UPDATE tbl_product SET 
                    pname = '$pname', 
                    ppic = '$newImagePath', 
                    pdesc = '$pdesc', 
                    pprice = '$pprice', 
                    pcat = '$pcat' 
                    WHERE pid = $id";

    if (mysqli_query($con, $updateQuery)) {
        echo "<script>alert('Product updated successfully'); window.location.href='product.php';</script>";
    } else {
        echo "<script>alert('Update failed: " . mysqli_error($con) . "');</script>";
    }
}
?>
