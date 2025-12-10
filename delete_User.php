<?php
include 'connect.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "DELETE FROM tbl_user WHERE user_id = $id";
    if (mysqli_query($con, $query)) {
        header("Location: user.php?msg=deleted");
        exit;
    } else {
        echo "Error deleting user: " . mysqli_error($con);
    }
} else {
    echo "Invalid request.";
}
?>
