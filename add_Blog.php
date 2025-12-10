<?php
include 'admin_header.php';
include 'connect.php';

// Form submission
if (isset($_POST['btnSubmit'])) {
    $title = mysqli_real_escape_string($con, $_POST['title']);
    $author = mysqli_real_escape_string($con, $_POST['author']);
    $content = mysqli_real_escape_string($con, $_POST['content']);
    $date_posted = mysqli_real_escape_string($con, $_POST['date_posted']);

    // Handle image upload
    $tmp_name = $_FILES['image']['tmp_name'];
    $img_name = time() . "_" . basename($_FILES['image']['name']); 
    $img_path = "uploads/" . $img_name;

    if (!is_dir('uploads')) {
        mkdir('uploads', 0777, true);
    }

    if (move_uploaded_file($tmp_name, $img_path)) {
        $insert = "INSERT INTO tbl_blog (title, author, content, image, date_posted) 
                   VALUES ('$title', '$author', '$content', '$img_path', '$date_posted')";
        $res = mysqli_query($con, $insert);

        if ($res) {
            echo "<script>alert('Blog inserted successfully'); window.location.href='blog.php';</script>";
        } else {
            echo "<script>alert('Failed to insert blog');</script>";
        }
    } else {
        echo "<script>alert('Image upload failed');</script>";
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
    .form-control, textarea, input[type="date"], input[type="file"] {
        border-radius: 25px;
        border: 1px solid #22c55e;
        padding: 8px 12px;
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

<div class="container mt-4" style="max-width: 1200px;">
    <div class="card card-border-green">
        <div class="card-body p-4">
            <h4 class="mb-4">Add Blog Post</h4>
            <form action="" method="post" enctype="multipart/form-data">

                <!-- Blog Title -->
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" class="form-control" name="title" placeholder="Enter blog title" required>
                </div>

                <!-- Author -->
                <div class="mb-3">
                    <label class="form-label">Author</label>
                    <input type="text" class="form-control" name="author" placeholder="Author name" required>
                </div>

                <!-- Date -->
                <div class="mb-3">
                    <label class="form-label">Date</label>
                    <input type="date" class="form-control" name="date_posted" required>
                </div>

                <!-- Blog Content -->
                <div class="mb-3">
                    <label class="form-label">Content</label>
                    <textarea class="form-control" name="content" rows="5" placeholder="Write your blog content..." required></textarea>
                </div>

                <!-- Blog Image -->
                <div class="mb-3">
                    <label class="form-label">Image</label>
                    <input type="file" class="form-control" name="image" accept="image/*" required>
                </div>

                <!-- Submit -->
                <button class="btn btn-success" name="btnSubmit">
                    <i class="bi bi-plus-lg"></i> Add Blog
                </button>
            </form>
        </div>
    </div>
</div>

<?php include 'admin_footer.php'; ?>
