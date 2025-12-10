<?php
include 'admin_header.php';
include 'connect.php';

// Get pet id
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>alert('Invalid Request'); window.location.href='adoption.php';</script>";
    exit;
}

$id = intval($_GET['id']);

// Fetch categories
$catQuery = "SELECT * FROM tbl_cat";
$catResult = mysqli_query($con, $catQuery);
$carr = [];
while ($row = mysqli_fetch_assoc($catResult)) {
    $carr[] = $row;
}

// Fetch breeds
$breedQuery = "SELECT * FROM tbl_breed";
$breedResult = mysqli_query($con, $breedQuery);
$barr = [];
while ($row = mysqli_fetch_assoc($breedResult)) {
    $barr[] = $row;
}

// Fetch adoption pet details
$petQuery = "SELECT * FROM tbl_adoption WHERE aid='$id'";
$petResult = mysqli_query($con, $petQuery);
$pet = mysqli_fetch_assoc($petResult);

if (!$pet) {
    echo "<script>alert('Pet not found'); window.location.href='adoption.php';</script>";
    exit;
}

// Update record
if (isset($_POST['btnUpdate'])) {
    $aname = trim(mysqli_real_escape_string($con, $_POST['aname']));
    $adesc = trim(mysqli_real_escape_string($con, $_POST['adesc']));
    $acat  = intval($_POST['category']); 
    $breed = intval($_POST['breed']); // store breed id instead of name
    $age   = max(0, intval($_POST['age']));
    $img_path = $pet['apic']; // default old image

    // Validation
    if ($aname === '' || $adesc === '') {
        echo "<script>alert('Pet name and description cannot be empty.');</script>";
    } else {
        // Handle image if uploaded
        if (!empty($_FILES['apic']['name']) && is_uploaded_file($_FILES['apic']['tmp_name'])) {
            $tmp_name = $_FILES['apic']['tmp_name'];
            $img_name = time() . "_" . basename($_FILES['apic']['name']); 
            $img_path = "assets/images/" . $img_name;
            move_uploaded_file($tmp_name, $img_path);
        }

        $update = "UPDATE tbl_adoption 
                   SET aname='$aname', adesc='$adesc', acat='$acat', breed='$breed', age='$age', apic='$img_path'
                   WHERE aid='$id'";
        $res = mysqli_query($con, $update);

        if ($res) {
            echo "<script>alert('Adoption pet updated successfully'); window.location.href='adoption.php';</script>";
        } else {
            echo "<script>alert('Failed to update pet');</script>";
        }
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
.form-control, .form-select, input[type="file"], input[type="number"], textarea {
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
            <h4 class="mb-4">Update Adoption Pet</h4>
            <form action="" method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Pet Name</label>
                    <input type="text" class="form-control" name="aname" value="<?= htmlspecialchars($pet['aname']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pet Image</label><br>
                    <img src="<?= htmlspecialchars($pet['apic']) ?>" height="120" class="current-image mb-2"><br>
                    <input type="file" class="form-control" name="apic" accept="image/*">
                </div>

                <div class="mb-3">
                    <label class="form-label">Pet Description</label>
                    <textarea class="form-control" name="adesc" rows="3" required><?= htmlspecialchars($pet['adesc']) ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select" required>
                        <?php foreach ($carr as $c): ?>
                            <option value="<?= $c['cat_id'] ?>" <?= ($c['cat_id'] == $pet['acat']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['cat_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Breed</label>
                    <select name="breed" class="form-select" required>
                        <?php foreach ($barr as $b): ?>
                            <option value="<?= $b['b_id'] ?>" <?= ($b['b_id'] == $pet['breed']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($b['bname']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pet Age</label>
                    <input type="number" class="form-control" name="age" value="<?= htmlspecialchars($pet['age']) ?>" min="0" required>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-success" name="btnUpdate">
                        <i class="bi bi-pencil-square"></i> Update Adoption
                    </button>
                    <a href="adoption.php" class="btn btn-secondary">Back</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'admin_footer.php'; ?>
