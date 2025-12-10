<?php
include 'connect.php';

// Fetch adoption records with category name
$query = "SELECT a.*, c.cat_name 
          FROM tbl_adoption a
          JOIN tbl_cat c ON a.acat = c.cat_id";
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
    .adopt-img {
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
        border-radius: 6px;
    }

    .btn-success, .btn-primary {
        background-color: #0d7834ff; /* Green */
        border: none;
        color: #fff;
    }

    .btn-success:hover, .btn-primary:hover {
        background-color: #16a34a;
    }

    .btn-warning {
        background-color: #10b981; /* Greenish */
        border: none;
        color: #fff;
    }

    .btn-warning:hover {
        background-color: #059669;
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

    /* Table container */
    .table-responsive {
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        border-radius: 8px;
    }
</style>

<div class="container mt-4">
    <div class="page-header">
        <h3 class="fw-bold">Manage Adoption Pets</h3>
        <a href="add_adoption.php" class="btn btn-success p-2">
            <i class="bi bi-plus-lg"></i> Add Adoption Pet
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead>
                <tr>
                    <th width="70">#</th>
                    <th>Pet Name</th>
                    <th>Category</th>
                    <th>Breed</th>
                    <th>Description</th>
                    <th>Age</th>
                    <th width="150">Image</th>
                    <th width="230">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($arr) > 0): 
                    $i = 1; 
                    foreach ($arr as $a): ?>
                        <tr>
                            <td class="text-center"><?= $i++ ?></td>
                            <td><?= htmlspecialchars($a['aname']) ?></td>
                            <td><?= htmlspecialchars($a['cat_name']) ?></td>
                            <td><?= htmlspecialchars($a['breed']) ?></td>
                            <td><?= htmlspecialchars($a['adesc']) ?></td>
                            <td><?= htmlspecialchars($a['age']) ?></td>
                            <td class="text-center">
                                <img src="<?= htmlspecialchars($a['apic']) ?>" class="adopt-img">
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="update_adoption.php?id=<?= $a['aid'] ?>" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <a href="delete_adoption.php?id=<?= $a['aid'] ?>" 
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Are you sure you want to delete this pet?');">
                                        <i class="bi bi-trash"></i> Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; 
                else: ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted">No adoption pets found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'admin_footer.php'; ?>
