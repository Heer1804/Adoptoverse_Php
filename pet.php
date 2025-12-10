<?php
include 'connect.php';

$query = "SELECT * FROM tbl_cat";
$result = mysqli_query($con, $query);
$arr = [];
while ($row = mysqli_fetch_assoc($result)) {
    $arr[] = $row;
}
?>

<?php include 'admin_header.php'; ?>

<style>
    /* Table header and general styles */
    .table thead th {
        text-align: center;
        background-color: #166534;
        /* Dark green */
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
        background-color: #dcfce7;
        /* Light green on hover */
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    /* Image styling */
    .cat-img {
        border-radius: 8px;
        border: 1px solid #bbf7d0;
        object-fit: cover;
        width: 70px;
        height: 70px;
    }

    /* Buttons */
    .btn-sm {
        padding: 6px 12px;
        font-weight: 500;
    }

    /* Add Pet button */
    .btn-primary {
        background-color: #0d7834ff;
        /* Green */
        border: none;
    }

    .btn-primary:hover {
        background-color: #16a34a;
    }

    /* Edit button */
    .btn-warning {
        background-color: #10b981;
        /* Teal/greenish */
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

    .btn-primary:focus,
    .btn-primary:active {
        background-color: #0d7834ff !important;
    }

    .btn-warning:focus,
    .btn-warning:active {
        background-color: #10b981 !important;
    }

    .btn-danger:focus,
    .btn-danger:active {
        background-color: #ef4444 !important;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .page-header h3 {
        font-weight: 7x00;
        font-size: 1.9rem;
        color: #166534;
    }
       .page-header h4 {
        font-weight: 700;
        font-size: 1.5rem;
        color: #166534;
    }

    .table-responsive {
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        border-radius: 8px;
    }
</style>

<div class="container mt-4">
    <div class="page-header">
        <h3 class="fw-bold">Manage Pets</h3>
        <a href="add_Pet.php" class="btn btn-primary ps-2">
            <i class="bi bi-plus-lg"></i> Add Pet
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead>
                <tr>
                    <th width="70">#</th>
                    <th>Pet Name</th>
                    <th width="150">Image</th>
                    <th width="180">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($arr) > 0) {
                    $i = 1;
                    foreach ($arr as $a) { ?>
                <tr>
                    <td class="text-center">
                        <?= $i++ ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($a['cat_name']) ?>
                    </td>
                    <td class="text-center">
                        <img src="<?= htmlspecialchars($a['cat_image']) ?>" class="cat-img">
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-2">
                            <a href="update_Pet.php?id=<?= $a['cat_id'] ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <a href="delete_Pet.php?id=<?= $a['cat_id'] ?>" class="btn btn-danger btn-sm"
                                onclick="return confirm('Are you sure you want to delete this pet data?');">
                                <i class="bi bi-trash"></i> Delete
                            </a>
                        </div>
                    </td>

                </tr>
                <?php }
                } else { ?>
                <tr>
                    <td colspan="4" class="text-center text-muted">No Pets found</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'admin_footer.php'; ?>