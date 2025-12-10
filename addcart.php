<?php
session_start();
$loggedin=$_SESSION['loggedin'] ?? false;
if(!$loggedin){
    echo "<script>alert('Please login first');</script>";
    echo "<script>window.location.href='login.php';</script>";
    exit;;  

}  
$id=$_GET['id'];


include 'connect.php';
$query="SELECT * FROM tbl_product WHERE pid=$id";
$result=mysqli_query($con,$query);
$product=mysqli_fetch_assoc($result);
$pid=$product['pid'];
$pname=$product['pname'];
$pic=$product['ppic'];
$price=$product['pprice'];

$ins_query="INSERT INTO tbl_order (oid, pid, pname, pic, status, qty, price,username) 
VALUES (NULL, '$pid', '$pname', '$pic', '0', '1', '$price', '{$_SESSION['username']}')";
$result=mysqli_query($con,$ins_query);
if($result){
    header("location:cart.php");
}
else{
    echo "Error";
}
?>