<?php
include 'connect.php';

$id = $_GET['id'];

$query = "DELETE FROM tbl_blog WHERE blog_id = $id";
$result = mysqli_query($con, $query);

if ($result) {
    header("Location: blog.php");
    exit();
} else {
    echo "Sorry! Not Deleted";
}
?>
