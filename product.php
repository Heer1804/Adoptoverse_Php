<?php
include 'admin_header.php';
include 'connect.php';

$sql = "SELECT p.*, c.cat_name 
        FROM tbl_product p
        JOIN tbl_cat c ON p.pcat = c.cat_id
        ORDER BY p.pid DESC";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<style>
    /* Table header and general styles */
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
        background-color: #dcfce7; /* Light green on hover */
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    /* Product image styling */
    .product-img {
        border-radius: 8px;
        border: 1px solid #bbf7d0;
        object-fit: cover;
        width: 70px;
        height: 70px;
    }

    .desc-cell {
        max-width: 300px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Buttons */
    .btn-sm {
        padding: 6px 12px;
        border-radius: 6px;
        font-weight: 500;
    }

    .btn-success, .btn-primary {
        background-color: #0d7834ff; /* Green */
        border: none;
        color: #fff;
    }

    .btn-success:hover, .btn-primary:hover {
        background-color: #16a34a;
        color: #fff;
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
        background-color: #ef4444; /* Red */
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

    .btn-success:focus,
    .btn-success:active {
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

    /* Page header */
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

    /* Table container shadow */
    .table-responsive {
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        border-radius: 8px;
    }
</style>

<div class="container mt-4">
    <div class="page-header">
        <h3 class="fw-bold">Manage Products</h3>
        <a href="add_Product.php" class="btn btn-success p-2">
            <i class="bi bi-plus-lg"></i> Add Product
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead>
                <tr>
                    <th width="70">#</th>
                    <th>Product Name</th>
                    <th width="150">Image</th>
                    <th width="300">Description</th>
                    <th>Price</th>
                    <th>Category</th>
                    <th width="230">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (mysqli_num_rows($result) > 0):
                    $i = 1;
                    while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td class="text-center"><?= $i++ ?></td>
                            <td><?= htmlspecialchars($row['pname']) ?></td>
                            <td class="text-center">
                                <img src="<?= htmlspecialchars($row['ppic']) ?>" class="product-img" alt="Product">
                            </td>
                            <td class="desc-cell" title="<?= htmlspecialchars($row['pdesc']) ?>">
                                <?= htmlspecialchars($row['pdesc']) ?>
                            </td>
                            <td class="text-end fw-semibold">₹<?= number_format($row['pprice'], 2) ?></td>
                            <td><?= htmlspecialchars($row['cat_name']) ?></td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="update_Product.php?id=<?= $row['pid'] ?>" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <a href="delete_Product.php?id=<?= $row['pid'] ?>" 
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Are you sure you want to delete <?= htmlspecialchars($row['pname']) ?>?');">
                                        <i class="bi bi-trash"></i> Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                <?php 
                    endwhile;
                else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            No products found. <a href="add_product.php">Add one now</a>.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'admin_footer.php'; ?>
