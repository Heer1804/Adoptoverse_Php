<?php
$id=$_GET['id'];
include 'connect.php';
$query="DELETE FROM tbl_order WHERE oid=$id";
$result=mysqli_query($con,$query);
if($result>0){
    echo "<script>alert('DELETED ')</script>";
    header("location:cart.php");
}

?>