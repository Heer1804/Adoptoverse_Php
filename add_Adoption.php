<?php
include 'admin_header.php';
include 'connect.php';

// Fetch categories for dropdown
$query = "SELECT * FROM tbl_cat";
$result = mysqli_query($con, $query);
$carr = [];
while ($row = mysqli_fetch_assoc($result)) {
    $carr[] = $row;
}

$query = "SELECT * FROM tbl_breed";
$result = mysqli_query($con, $query);
$barr = [];
while ($row = mysqli_fetch_assoc($result)) {
    $barr[] = $row;
}

// Form submission
if (isset($_POST['btnSubmit'])) {
    $aname = mysqli_real_escape_string($con, $_POST['aname']);
    $adesc = mysqli_real_escape_string($con, $_POST['adesc']);
    $acat  = mysqli_real_escape_string($con, $_POST['category']); 
    $age   = mysqli_real_escape_string($con, $_POST['age']);
    $breed   = mysqli_real_escape_string($con, $_POST['breed']);

    if (!ctype_digit($age) || $age < 0) {
        echo "<script>alert('Age must be a valid number');</script>";
    } else {
        $tmp_name = $_FILES['apic']['tmp_name'];
        $img_name = time() . "_" . basename($_FILES['apic']['name']); 
        $img_path = "assets/images/" . $img_name;

        if (move_uploaded_file($tmp_name, $img_path)) {
            $insert = "INSERT INTO tbl_adoption (aname, apic, adesc, acat, age,breed) 
                       VALUES ('$aname', '$img_path', '$adesc', '$acat', '$age','$breed')";
            $res = mysqli_query($con, $insert);

            if ($res) {
                echo "<script>alert('Adoption pet inserted successfully'); window.location.href='adoption.php';</script>";
            } else {
                echo "<script>alert('Failed to insert adoption pet');</script>";
            }
        } else {
            echo "<script>alert('Image upload failed');</script>";
        }
    }
}
?>

<style>
    .card-border-green {
        border: 2px solid #16a34a;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    .form-label {
        font-weight: 600;
    }
    .form-control, .form-select, input[type="file"], textarea {
        border-radius: 25px;
        border: 1px solid #22c55e;
    }
    .btn-success {
        background-color: #1e6b3aff;
        border: none;
        padding: 8px 20px;
        font-weight: 500;
        border-radius: 25px;
    }
    .btn-success:hover {
        background-color: #16a34a;
    }
    h4 {
        color: #166534;
        font-weight: 700;
    }
</style>

<div class="container mt-4">
    <div class="card card-border-green">
        <div class="card-body p-4">
            <h4 class="mb-4">Add Adoption Pet</h4>
            <form action="" method="post" enctype="multipart/form-data">

                <!-- Pet Name -->
                <div class="mb-3">
                    <label class="form-label">Pet Name</label>
                    <input type="text" class="form-control" name="aname" placeholder="Enter pet name" required>
                </div>

                <!-- Pet Image -->
                <div class="mb-3">
                    <label class="form-label">Pet Image</label>
                    <input type="file" class="form-control" name="apic" accept="image/*" required>
                </div>

                <!-- Pet Description -->
                <div class="mb-3">
                    <label class="form-label">Pet Description</label>
                    <textarea class="form-control" name="adesc" rows="3" placeholder="Enter pet description" required></textarea>
                </div>

                <!-- Category -->
                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select" required>
                        <option value="">-- Select Category --</option>
                        <?php foreach ($carr as $c): ?>
                            <option value="<?= $c['cat_id'] ?>"><?= htmlspecialchars($c['cat_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Breed -->
                <div class="mb-3">
                    <label class="form-label">Breed</label>
                    <select name="breed" class="form-select" required>
                        <option value="">-- Select Breed --</option>
                        <?php foreach ($barr as $b): ?>
                            <option value="<?= htmlspecialchars($b['bname']) ?>"><?= htmlspecialchars($b['bname']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Pet Age -->
                <div class="mb-3">
                    <label class="form-label">Pet Age</label>
                    <input type="number" class="form-control" name="age" min="0" placeholder="Enter age in years" required>
                </div>

                <!-- Submit -->
                <button class="btn btn-success" name="btnSubmit">
                    <i class="bi bi-plus-lg"></i> Add Adoption
                </button>
            </form>
        </div>
    </div>
</div>

<?php include 'admin_footer.php'; ?>
