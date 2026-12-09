<?php
include("connection.php");

$proid = $_GET['proid'];

$q = "DELETE FROM product_table WHERE product_id='$proid'";
$d = mysqli_query($conn,$q);
if($d)
{
    echo "<script>alert('Record Deleted')</script>";
    header('location:adprovw.php');
}
else{
    echo "<script>alert('Record not Deleted')</script>";
}
?>