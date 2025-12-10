<?php
include 'connect.php';
include 'admin_header.php';

if (!isset($_GET['username']) || empty($_GET['username'])) {
    die("Invalid user.");
}

$username = mysqli_real_escape_string($con, $_GET['username']);

// Fetch user details
$userQuery = "SELECT * FROM tbl_user WHERE username = '$username'";
$userResult = mysqli_query($con, $userQuery);

if (!$userResult || mysqli_num_rows($userResult) == 0) {
    die("User not found.");
}

$user = mysqli_fetch_assoc($userResult);

// Fetch user's orders
$orderQuery = "SELECT * FROM tbl_order WHERE username = '$username'";
$orderResult = mysqli_query($con, $orderQuery);

$orders = [];
while ($row = mysqli_fetch_assoc($orderResult)) {
    $orders[] = $row;
}
?>

<style>
    .page-header h4 {
        font-weight: 700;
        font-size: 1.7rem;
        color: #14532d;
    }
    .user-info, .orders-table {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        background: #f9fafb;
        box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    }
    .user-info h5 {
        margin-bottom: 15px;
        font-weight: 600;
    }
    .user-info img {
        max-width: 120px;
        border-radius: 50%;
        margin-bottom: 15px;
    }
    .orders-table table thead th {
        background: #e2f3e9;
        color: #065f46;
        font-weight: 600;
        text-align: center;
    }
    .orders-table table tbody td {
        vertical-align: middle;
        text-align: center;
    }
</style>

<div class="container mt-4" style="max-width: 1000px;">
    <div class="page-header mb-4">
        <h4>👤 User Details: <?= htmlspecialchars($username) ?></h4>
    </div>

    <!-- User Info -->
    <div class="user-info">
        <h5>Personal Information</h5>
        <?php if (!empty($user['profile'])): ?>
            <img src="<?= htmlspecialchars($user['profile']) ?>" alt="Profile Picture">
        <?php endif; ?>
        <p><strong>User ID:</strong> <?= $user['user_id'] ?></p>
        <p><strong>Username:</strong> <?= htmlspecialchars($user['username']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($user['email_id']) ?></p>
        <p><strong>Mobile No:</strong> <?= htmlspecialchars($user['mobile_no']) ?></p>
    </div>

    <!-- Orders -->
    <div class="orders-table">
        <h5>Orders</h5>
        <?php if (count($orders) > 0): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead>
                        <tr>
                            <th width="50">#</th>
                            <th>Product Name</th>
                            <th>Quantity</th>
                            <th>Price (₹)</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; $total = 0; foreach ($orders as $order): $total += $order['price']; ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= htmlspecialchars($order['pname']) ?></td>
                                <td><?= htmlspecialchars($order['qty']) ?></td>
                                <td><?= number_format($order['price'], 2) ?></td>
                                <td><?= $order['status'] == 1 ? 'Active' : 'Completed' ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr class="table-success fw-bold">
                            <td colspan="3" class="text-end">Total</td>
                            <td>₹<?= number_format($total, 2) ?></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-center mt-3">🚫 No orders found for this user.</p>
        <?php endif; ?>
    </div>

    <a href="active_orders.php" class="btn btn-secondary mt-3">← Back to Orders</a>
</div>

<?php include 'admin_footer.php'; ?>
