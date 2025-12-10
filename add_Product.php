<?php
include 'admin_header.php';
include 'connect.php';

// Fetch categories
$query = "SELECT * FROM tbl_cat ORDER BY cat_name";
$result = mysqli_query($con, $query);
$carr = [];
while ($row = mysqli_fetch_assoc($result)) {
    $carr[] = $row;
}

if (isset($_POST['btnSubmit'])) {
    $pname  = mysqli_real_escape_string($con, $_POST['pname']);
    $pdesc  = mysqli_real_escape_string($con, $_POST['pdesc']);
    $pprice = mysqli_real_escape_string($con, $_POST['pprice']);
    $pcat   = mysqli_real_escape_string($con, $_POST['category']);

    $tmp_name = $_FILES['ppic']['tmp_name'];
    $img_name = time() . "_" . basename($_FILES['ppic']['name']);
    $img_path = "assets/images/" . $img_name;

    if (move_uploaded_file($tmp_name, $img_path)) {
        $insert = "INSERT INTO tbl_product (pname, ppic, pdesc, pprice, pcat) 
                   VALUES ('$pname', '$img_path', '$pdesc', '$pprice', '$pcat')";
        $res = mysqli_query($con, $insert);

        if ($res) {
            echo "<script>alert('Product inserted successfully'); window.location.href='product.php';</script>";
        } else {
            echo "<script>alert('Failed to insert product');</script>";
        }
    } else {
        echo "<script>alert('Image upload failed');</script>";
    }
}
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
    .form-control, .form-select, textarea, input[type="file"], input[type="number"] {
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
    h4 {
        font-weight: 700;
        color: #166534;
    }
</style>

<div class="container mt-4" style="max-width: 900px;">
    <div class="card card-border-green">
        <div class="card-body p-4">
            <h4 class="mb-4">Add Product</h4>
            <form action="" method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" class="form-control" name="pname" placeholder="Enter product name" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Product Image</label>
                    <input type="file" class="form-control" name="ppic" accept="image/*" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Product Description</label>
                    <textarea class="form-control" name="pdesc" rows="3" placeholder="Enter product description" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Product Price (₹)</label>
                    <input type="number" step="0.01" class="form-control" name="pprice" placeholder="Enter price" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select" required>
                        <option value="">-- Select Category --</option>
                        <?php foreach ($carr as $c): ?>
                            <option value="<?= $c['cat_id'] ?>"><?= htmlspecialchars($c['cat_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button class="btn btn-primary" name="btnSubmit">
                    <i class="bi bi-plus-lg"></i> Add Product
                </button>
            </form>
        </div>
    </div>
</div>

<?php include 'admin_footer.php'; ?>
