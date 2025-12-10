<?php
include 'connect.php';

// Fetch all blogs
$query = "SELECT * FROM tbl_blog ORDER BY blog_id DESC";
$result = mysqli_query($con, $query);

$arr = [];
while ($row = mysqli_fetch_assoc($result)) {
    $arr[] = $row;
}

include 'admin_header.php';
?>

<style>
    /* Table header */
    .table thead th {
        text-align: center;
        background-color: #166534; /* Dark green */
        color: #fff;
        border-radius: 8px 8px 0 0;
    }

    .table tbody td {
        vertical-align: middle;
    }

    .table-hover tbody tr {
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .table-hover tbody tr:hover {
        background-color: #dcfce7; /* Light green hover */
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    /* Image styling */
    .blog-img {
        border-radius: 8px;
        border: 1px solid #bbf7d0;
        object-fit: cover;
        width: 100px;
        height: 70px;
    }

    /* Buttons */
    .btn-sm {
        padding: 6px 12px;
        font-weight: 500;
        border-radius: 6px;
    }

    .btn-primary {
        background-color: #0d7834ff;
        border: none;
        color: #fff;
    }
    .btn-primary:hover {
        background-color: #16a34a;
    }

       .btn-warning {
        background-color: #10b981; /* Teal/greenish */
        border: none;
        color: #fff;
    }

    .btn-warning:hover {
        background-color: #059669;
        color: #fff;
    }

    .btn-danger {
        background-color: #ef4444;
        border: none;
        color: #fff;
    }
    .btn-danger:hover {
        background-color: #b91c1c;
    }

    .btn:focus,
    .btn:active,
    .btn:focus:active {
        box-shadow: none !important;
        outline: none !important;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .page-header h3 {
        font-weight: 700;
        font-size: 1.9rem;
        color: #166534;
    }

    .table-responsive {
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        border-radius: 8px;
    }
</style>

<div class="container mt-4" style="max-width: 1200px;">
    <div class="page-header">
        <h3 class="fw-bold">Manage Blogs</h3>
        <a href="add_blog.php" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Add Blog
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead>
                <tr>
                    <th width="50">#</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Date</th>
                    <th>Comments</th>
                    <th width="150">Image</th>
                    <th width="230">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($arr) > 0) {
                    $i = 1;
                    foreach ($arr as $a) { ?>
                        <tr>
                            <td class="text-center"><?= $i++ ?></td>
                            <td><?= htmlspecialchars($a['title']) ?></td>
                            <td><?= htmlspecialchars($a['author']) ?></td>
                            <td><?= htmlspecialchars($a['date_posted']) ?></td>
                            <td class="text-center"><?= (int)$a['comments_count'] ?></td>
                            <td class="text-center">
                                <img src="<?= htmlspecialchars($a['image']) ?>" class="blog-img">
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="update_Blog.php?id=<?= $a['blog_id'] ?>" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <a href="delete_Blog.php?id=<?= $a['blog_id'] ?>" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Are you sure you want to delete this blog?');">
                                        <i class="bi bi-trash"></i> Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                <?php }
                } else { ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">No blogs found</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'admin_footer.php'; ?>
