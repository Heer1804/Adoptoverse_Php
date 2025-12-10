<?php
include 'connect.php';

$id = $_GET['id'];

$query = "DELETE FROM tbl_cat WHERE cat_id = $id";
$result = mysqli_query($con, $query);

if ($result) {
    header("Location: pet.php");
} else {
    echo "Sorry! Not Deleted";
}
?>
