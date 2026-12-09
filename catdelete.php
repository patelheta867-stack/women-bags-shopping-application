<?php
include("connection.php");

$cid = $_GET['catid'];

// Set is_deleted to 1 instead of deleting the record
$q = "UPDATE category_table SET is_deleted=1 WHERE category_id='$cid'";
$d = mysqli_query($conn, $q);

if($d) {
    echo "<script>alert('Record Deleted (Soft Delete)')</script>";
    header('location:adcatevw.php');
} else {
    echo "<script>alert('Record not Deleted')</script>";
}
?>
