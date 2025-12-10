<?php
include 'connect.php';

$id = $_GET['id'];

$query = "DELETE FROM tbl_product WHERE pid = $id";
$result = mysqli_query($con, $query);

if ($result) {
    header("Location: product.php");
} else {
    echo "Sorry! Not Deleted";
}
?>
