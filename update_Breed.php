<?php
include 'connect.php';
include 'admin_header.php';

// Validate ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>alert('Invalid Breed ID'); window.location.href='breed.php';</script>";
    exit;
}

$id = (int)$_GET['id'];

// Fetch breed details
$breedQuery = "SELECT * FROM tbl_breed WHERE b_id = $id";
$breedResult = mysqli_query($con, $breedQuery);
if (!$breedResult || mysqli_num_rows($breedResult) == 0) {
    echo "<script>alert('Breed not found'); window.location.href='breed.php';</script>";
    exit;
}
$breed = mysqli_fetch_assoc($breedResult);

// Fetch categories for dropdown
$catQuery = "SELECT * FROM tbl_cat ORDER BY cat_name";
$catResult = mysqli_query($con, $catQuery);
?>

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="card-title text-success mb-4 text-center">Update Breed</h4>
            <form action="" method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Breed Name</label>
                    <input type="text" class="form-control" name="bname" 
                           value="<?= htmlspecialchars($breed['bname']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="bdesc" rows="4" required><?= htmlspecialchars($breed['bdesc']); ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Price (₹)</label>
                    <input type="number" class="form-control" name="bprice" 
                           value="<?= htmlspecialchars($breed['bprice']); ?>" min="0" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="bcat" class="form-select" required>
                        <option value="">-- Select Category --</option>
                        <?php mysqli_data_seek($catResult, 0); 
                        while ($cat = mysqli_fetch_assoc($catResult)) { ?>
                            <option value="<?= $cat['cat_id']; ?>" 
                                <?= ($cat['cat_id'] == $breed['bcat']) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($cat['cat_name']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Breed Image</label>
                    <input type="file" class="form-control" name="bpic" accept="image/*">
                    <div class="mt-2">
                        <img src="<?= htmlspecialchars($breed['bpic']); ?>" height="120" width="120" alt="Current Breed Image" class="img-thumbnail" id="previewImage">
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <button class="btn btn-success" name="btnUpdate">
                        <i class="bi bi-pencil-square"></i> Update Breed
                    </button>
                    <a href="breed.php" class="btn btn-secondary">Back</a>
                </div>

            </form>
        </div>
    </div>
</div>

<?php
if (isset($_POST['btnUpdate'])) {
    $bname  = trim(mysqli_real_escape_string($con, $_POST['bname']));
    $bdesc  = trim(mysqli_real_escape_string($con, $_POST['bdesc']));
    $bprice = max(0, (float)$_POST['bprice']);
    $bcat   = mysqli_real_escape_string($con, $_POST['bcat']);

    if ($bname === '' || $bdesc === '') {
        echo "<script>alert('Breed name and description cannot be empty.');</script>";
    } else {
        $newImagePath = $breed['bpic'];
        $tmp_name = $_FILES['bpic']['tmp_name'];
        $filename = $_FILES['bpic']['name'];

        if (!empty($tmp_name) && is_uploaded_file($tmp_name)) {
            if (!is_dir('assets/images')) {
                mkdir('assets/images', 0777, true);
            }
            $filename = time() . "_" . basename($filename);
            $newImagePath = "assets/images/" . $filename;
            move_uploaded_file($tmp_name, $newImagePath);
        }

        $updateQuery = "UPDATE tbl_breed SET 
                            bname = '$bname', 
                            bdesc = '$bdesc', 
                            bprice = '$bprice', 
                            bcat = '$bcat', 
                            bpic = '$newImagePath'
                        WHERE b_id = $id";

        if (mysqli_query($con, $updateQuery)) {
            echo "<script>alert('Breed updated successfully'); window.location.href='breed.php';</script>";
        } else {
            echo "<script>alert('Update failed: " . mysqli_error($con) . "');</script>";
        }
    }
}
?>

<script>
    const input = document.querySelector('input[name="bpic"]');
    const preview = document.getElementById('previewImage');

    input.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    });
</script>

<?php
include 'admin_footer.php';
?>
