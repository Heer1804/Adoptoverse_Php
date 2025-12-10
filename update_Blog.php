<?php
include 'connect.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid blog ID.");
}

$id = intval($_GET['id']);

// Fetch blog details
$blogQuery = "SELECT * FROM tbl_blog WHERE blog_id = $id";
$blogResult = mysqli_query($con, $blogQuery);
if (!$blogResult || mysqli_num_rows($blogResult) == 0) {
    die("Blog not found.");
}
$blog = mysqli_fetch_assoc($blogResult);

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
.form-control, textarea, input[type="file"] {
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

<div class="container mt-4" style="max-width: 900px;">
    <div class="card card-border-green">
        <div class="card-body p-4">
            <h4 class="mb-4">Update Blog</h4>
            <form action="" method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Blog Title</label>
                    <input type="text" class="form-control" name="title" value="<?= htmlspecialchars($blog['title']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Author</label>
                    <input type="text" class="form-control" name="author" value="<?= htmlspecialchars($blog['author']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Content</label>
                    <textarea class="form-control" name="content" rows="5" required><?= htmlspecialchars($blog['content']); ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Blog Image</label>
                    <input type="file" class="form-control" name="image" accept="image/*">
                    <img src="<?= htmlspecialchars($blog['image']); ?>" height="120" width="200" class="current-image mb-2" alt="Current Blog Image">
                    <div class="form-text">Leave blank if you don’t want to change the image</div>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-success" name="btnUpdate">
                        <i class="bi bi-pencil-square"></i> Update Blog
                    </button>
                    <a href="blog.php" class="btn btn-secondary">Back</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'admin_footer.php'; ?>

<?php
if (isset($_POST['btnUpdate'])) {
    $title   = mysqli_real_escape_string($con, $_POST['title']);
    $author  = mysqli_real_escape_string($con, $_POST['author']);
    $content = mysqli_real_escape_string($con, $_POST['content']);
    $date_posted = date('Y-m-d');

    $newImagePath = $blog['image'];
    $tmp_name = $_FILES['image']['tmp_name'];
    $filename = $_FILES['image']['name'];

    if (!empty($tmp_name)) {
        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }

        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
        $fileType = mime_content_type($tmp_name);

        if (!in_array($fileType, $allowedTypes)) {
            echo "<script>alert('Invalid file type. Only JPG and PNG are allowed.');</script>";
            exit;
        }

        $filename = time() . "_" . basename($filename);
        $newImagePath = "uploads/" . $filename;
        move_uploaded_file($tmp_name, $newImagePath);
    }

    $updateQuery = "UPDATE tbl_blog SET 
                        title = '$title', 
                        author = '$author', 
                        content = '$content', 
                        image = '$newImagePath', 
                        date_posted = '$date_posted'
                    WHERE blog_id = $id";

    if (mysqli_query($con, $updateQuery)) {
        echo "<script>alert('Blog updated successfully'); window.location.href='blog.php';</script>";
    } else {
        echo "<script>alert('Update failed: " . mysqli_error($con) . "');</script>";
    }
}
?>
