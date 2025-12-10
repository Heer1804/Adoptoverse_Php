<?php
include 'admin_header.php';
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
    .form-control, input[type="file"] {
        border-radius: 25px;
        border: 1px solid #22c55e;
    }
    .btn-success {
        background-color: #1e6b3aff;
        border: none;
        padding: 8px 20px;
    }
    .btn-success:hover {
        background-color: #16a34a;
    }
</style>

<div class="container mt-4">
    <div class="card card-border-green">
        <div class="card-body p-4">
            <h4 class="mb-4 text-success fw-bold ">Add Pet</h4>
            <form action="" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Pet Name</label>
                    <input type="text" class="form-control" name="txtCatName" placeholder="Enter pet name" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pet Image</label>
                    <input type="file" class="form-control" name="txtCatPic" accept="image/*" required>
                </div>

                <button class="btn btn-success p-2" name="btnSubmit">
                    <i class="bi bi-plus-lg"></i> Add Pet
                </button>
            </form>
        </div>
    </div>
</div>

<?php
include 'connect.php';

if (isset($_POST['btnSubmit'])) {
    $catname = mysqli_real_escape_string($con, $_POST['txtCatName']);
    $tmp_name = $_FILES['txtCatPic']['tmp_name'];
    $img_name = time() . "_" . basename($_FILES['txtCatPic']['name']); 
    $img_path = "assets/images/" . $img_name;

    $check = mysqli_query($con, "SELECT * FROM tbl_cat WHERE cat_name = '$catname'");
    if (mysqli_num_rows($check) > 0) {
        echo "<script>alert('Pet already exists');</script>";
    } elseif (move_uploaded_file($tmp_name, $img_path)) {
        $query = "INSERT INTO tbl_cat (cat_name, cat_image) VALUES ('$catname', '$img_path')";
        if (mysqli_query($con, $query)) {
            echo "<script>alert('Inserted successfully'); window.location.href='pet.php';</script>";
        } else {
            echo "<script>alert('Database insert failed');</script>";
        }
    } else {
        echo "<script>alert('Image upload failed');</script>";
    }
}
?>

<?php
include 'admin_footer.php';
?>
