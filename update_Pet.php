<?php
include 'connect.php';
include 'admin_header.php';

// Validate ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>alert('Invalid Pet ID'); window.location.href='pet.php';</script>";
    exit;
}

$id = (int)$_GET['id'];

// Fetch pet details
$query = "SELECT * FROM tbl_cat WHERE cat_id = $id";
$result = mysqli_query($con, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "<script>alert('Pet not found'); window.location.href='pet.php';</script>";
    exit;
}

$row = mysqli_fetch_assoc($result);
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
    .form-control, input[type="file"] {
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
            <h4 class="mb-4">Update Pet</h4>
            <form action="" method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Pet Name</label>
                    <input type="text" class="form-control" name="txtCatName" 
                           value="<?= htmlspecialchars($row['cat_name']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pet Image</label>
                    <input type="file" class="form-control" name="txtCatPic" accept="image/*">
                    <img src="<?= htmlspecialchars($row['cat_image']); ?>" height="120" width="120" 
                         alt="Current Pet Image" class="current-image">
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-success" name="btnSubmit">
                        <i class="bi bi-pencil-square"></i> Update Pet
                    </button>
                    <a href="pet.php" class="btn btn-secondary">Back</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
if (isset($_POST['btnSubmit'])) {
    $catname = mysqli_real_escape_string($con, $_POST['txtCatName']);
    $tmp_name = $_FILES['txtCatPic']['tmp_name'];
    $filename = $_FILES['txtCatPic']['name'];

    // Keep old image unless new one is uploaded
    $newImagePath = $row['cat_image'];

    if (!empty($tmp_name)) {
        if (!is_dir('assets/images')) {
            mkdir('assets/images', 0777, true);
        }
        $filename = time() . "_" . basename($filename);
        $newImagePath = "assets/images/" . $filename;
        move_uploaded_file($tmp_name, $newImagePath);
    }

    // Update query
    $updateQuery = "UPDATE tbl_cat SET cat_name = '$catname', cat_image = '$newImagePath' WHERE cat_id = $id";
    $updateResult = mysqli_query($con, $updateQuery);

    if ($updateResult) {
        echo "<script>alert('Pet updated successfully'); window.location.href='pet.php';</script>";
    } else {
        echo "<script>alert('Update failed: " . mysqli_error($con) . "');</script>";
    }
}
?>

<?php include 'admin_footer.php'; ?>
