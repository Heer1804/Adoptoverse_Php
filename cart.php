<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'connect.php';

$username = $_SESSION['username'];
$esc_user = mysqli_real_escape_string($con, $username);

// Fetch cart items (tbl_order has: oid, pid, pname, pic, status, qty, price, username)
$query = "SELECT * FROM tbl_order WHERE username='$esc_user' AND status=0";
$result = mysqli_query($con, $query);

$arr = [];
$total_amount = 0;

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $arr[] = $row;
        $total_amount += floatval($row['price']) * intval($row['qty']);
    }
}
?>

<?php include 'UHeader.php'; ?>

<style>
    .cart-container {
        padding: 2rem;
        max-width: 1200px;
        margin: 0 auto;
    }

    .cart-title {
        text-align: center;
        margin-bottom: 2rem;
        color: #333;
        font-weight: 600;
    }

    .cart-table {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        width: 100%;
    }

    .product-image {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 8px;
    }

    .price-column {
        font-weight: 600;
        color: #28a745;
    }

    .empty-cart {
        text-align: center;
        padding: 3rem;
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
</style>

<div class="cart-container">
    <h2 class="cart-title">Your Shopping Cart</h2>

    <?php if (count($arr) > 0): ?>
    <div class="table-responsive">
        <table class="table cart-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($arr as $a): 
                        $product_total = floatval($a['price']) * intval($a['qty']);
                    ?>
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:12px;">
                            <img src="<?= htmlspecialchars($a['pic']) ?>" class="product-image"
                                alt="<?= htmlspecialchars($a['pname']) ?>">
                            <span>
                                <?= htmlspecialchars($a['pname']) ?>
                            </span>
                        </div>
                    </td>
                    <td class="price-column">₹
                        <?= number_format($a['price'], 2) ?>
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;gap:6px;">
                            <form action="update_cart.php" method="POST" style="display:inline;">
                                <input type="hidden" name="oid" value="<?= $a['oid'] ?>">
                                <input type="hidden" name="action" value="decrease">
                                <button type="submit" class="btn btn-outline-secondary btn-sm"
                                    style="padding:2px 8px;font-size:14px;">−</button>
                            </form>

                            <span
                                style="font-size:15px;font-weight:600;min-width:30px;text-align:center;display:inline-block;">
                                <?= intval($a['qty']) ?>
                            </span>

                            <form action="update_cart.php" method="POST" style="display:inline;">
                                <input type="hidden" name="oid" value="<?= $a['oid'] ?>">
                                <input type="hidden" name="action" value="increase">
                                <button type="submit" class="btn btn-outline-secondary btn-sm"
                                    style="padding:2px 8px;font-size:14px;">+</button>
                            </form>
                        </div>
                    </td>

                    <td class="price-column">₹
                        <?= number_format($product_total, 2) ?>
                    </td>
                    <td>
                        <a href="del_cart.php?id=<?= urlencode($a['oid']) ?>" class="btn btn-danger">Remove</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="cart-summary" style="margin-top:1.5rem; padding:1rem; background:#fff; border-radius:8px;">
        <div style="display:flex;justify-content:space-between;padding:6px 0;">
            <span>Subtotal:</span><span>₹
                <?= number_format($total_amount, 2) ?>
            </span>
        </div>
        <div style="display:flex;justify-content:space-between;padding:6px 0;">
            <span>Shipping:</span><span>₹
                <?= number_format(50, 2) ?>
            </span>
        </div>
        <div style="display:flex;justify-content:space-between;padding:6px 0;">
            <span>Tax (12%):</span><span>₹
                <?= number_format($total_amount * 0.12, 2) ?>
            </span>
        </div>
        <div style="display:flex;justify-content:space-between;padding:10px 0;font-weight:600;">
            <span>Total:</span><span>₹
                <?= number_format($total_amount + 50 + ($total_amount * 0.12), 2) ?>
            </span>
        </div>

        <div style="display:flex;justify-content:space-between;margin-top:12px;">
            <a href="User_Product.php" class="btn btn-outline-primary">Continue Shopping</a>
            <a href="done.php" class="btn btn-success">Confirm Order</a>
        </div>
    </div>
    <?php else: ?>
    <div class="empty-cart">
        <i class="fa fa-shopping-cart" style="font-size:48px;color:#ddd;"></i>
        <h3>Your cart is empty</h3>
        <p>Looks like you haven't added any items yet.</p>
        <a href="User_Product.php" class="btn btn-primary mt-3">Start Shopping</a>
    </div>
    <?php endif; ?>
</div>

<?php include 'UFooter.php'; ?>