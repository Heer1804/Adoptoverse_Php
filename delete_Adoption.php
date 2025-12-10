<?php
include 'connect.php';

$id = $_GET['id'];

$query = "DELETE FROM tbl_adoption WHERE aid = $id";
$result = mysqli_query($con, $query);

if ($result) {
    header("Location: adoption.php");
    exit();
} else {
    echo "Sorry! Not Deleted";
}
?>
