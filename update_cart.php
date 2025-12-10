<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'connect.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['oid'], $_POST['action'])) {
    $oid = intval($_POST['oid']);
    $action = $_POST['action'];
    $username = mysqli_real_escape_string($con, $_SESSION['username']);

    // Ensure the order belongs to this user
    $query = "SELECT qty FROM tbl_order WHERE oid = $oid AND username = '$username' AND status = 0";
    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $current_qty = intval($row['qty']);

        if ($action === 'increase') {
            $new_qty = $current_qty + 1;
        } elseif ($action === 'decrease' && $current_qty > 1) {
            $new_qty = $current_qty - 1;
        } else {
            $new_qty = $current_qty;
        }

        $update_query = "UPDATE tbl_order SET qty = $new_qty WHERE oid = $oid AND username = '$username' AND status = 0";
        mysqli_query($con, $update_query);
    }
}

header("Location: cart.php");
exit();
?>
