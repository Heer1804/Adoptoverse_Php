<?php
include 'connect.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "DELETE FROM tbl_breed WHERE b_id = $id";
    if (mysqli_query($con, $query)) {
        header("Location: breed.php?msg=deleted");
        exit;
    } else {
        echo "Error deleting record: " . mysqli_error($con);
    }
} else {
    echo "Invalid request.";
}
?>
