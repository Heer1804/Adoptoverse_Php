<?php
include 'connect.php';
include 'admin_header.php';

// Fetch active orders (status = 1), grouped by username
$query = "SELECT * FROM tbl_order WHERE status = 1 ORDER BY username";
$result = mysqli_query($con, $query);

$ordersByUser = [];
while ($row = mysqli_fetch_assoc($result)) {
    $ordersByUser[$row['username']][] = $row;
}
?>

<style>
    /* Page header */
    .page-header h3 {
        font-weight: 700;
        font-size: 1.9rem;
        color: #166534;
    }

    /* User card styling */
    .user-card {
        border-radius: 8px;
        margin-bottom: 20px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        border: 1px solid #e5e7eb;
    }

    .user-card-header {
        background-color: #166534; /* Dark green */
        color: #fff;
        padding: 12px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .user-card-header h5 {
        margin: 0;
        font-size: 1.1rem;
        font-weight: 600;
    }

    .btn-toggle {
        background-color: #16a34a; /* Green */
        color: #fff;
        border: none;
        font-weight: 600;
        transition: background-color 0.2s ease;
    }

    .btn-toggle:hover {
        background-color: #059669;
    }

    .btn-light {
        background-color: #0d7834ff;
        border: none;
        color: #fff;
    }

    .btn-light:hover {
        background-color: #16a34a;
        color: #fff;
    }

    /* Table styling */
    .table thead th {
        text-align: center;
        background-color: #166534; /* Dark green */
        color: #fff;
        border-radius: 8px 8px 0 0;
    }

    .table tbody td {
        vertical-align: middle;
        text-align: center;
    }

    .table-hover tbody tr {
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .table-hover tbody tr:hover {
        background-color: #dcfce7; /* Light green on hover */
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .table-responsive {
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        border-radius: 8px;
        overflow: hidden;
    }

    .no-orders {
        text-align: center;
        padding: 40px;
        font-size: 1.1rem;
        color: #6b7280;
    }
</style>

<div class="container mt-4" style="max-width: 1100px;">
    <div class="page-header mb-4">
        <h3 class="fw-bold">Active Order</h3>
    </div>

    <?php if (count($ordersByUser) > 0): ?>
        <?php foreach ($ordersByUser as $username => $orders): ?>
            <div class="user-card">
                <!-- Header -->
                <div class="user-card-header">
                    <h5>👤 <?= htmlspecialchars($username) ?></h5>
                    <div>
                        <a href="user_details.php?username=<?= urlencode($username) ?>" class="btn btn-light btn-sm me-2">
                            <i class="fa-solid fa-user"></i> View Details
                        </a>
                        <button class="btn btn-toggle btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#orders-<?= md5($username) ?>">
                            <i class="fa-solid fa-chevron-down"></i> Orders
                        </button>
                    </div>
                </div>

                <!-- Collapsible Orders -->
                <div class="collapse" id="orders-<?= md5($username) ?>">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover mb-0">
                            <thead>
                                <tr>
                                    <th width="50">#</th>
                                    <th>Product Name</th>
                                    <th>Quantity</th>
                                    <th>Price (₹)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1; $total = 0; foreach ($orders as $order): $total += $order['price']; ?>
                                    <tr>
                                        <td><?= $i++ ?></td>
                                        <td><?= htmlspecialchars($order['pname']) ?></td>
                                        <td><?= htmlspecialchars($order['qty']) ?></td>
                                        <td><?= number_format($order['price'], 2) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr class="table-success fw-bold">
                                    <td colspan="3" class="text-end">Total</td>
                                    <td>₹<?= number_format($total, 2) ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="no-orders">No active orders found</div>
    <?php endif; ?>
</div>

<?php include 'admin_footer.php'; ?>
