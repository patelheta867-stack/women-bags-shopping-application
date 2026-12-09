<?php
include("connection.php");

$cid = $_GET['catid'];

// Set is_deleted back to 0 to restore the record
$q = "UPDATE category_table SET is_deleted=0 WHERE category_id='$cid'";
$d = mysqli_query($conn, $q);

if($d) {
    echo "<script>alert('Record Restored')</script>";
    header('location:adcatevw.php');
} else {
    echo "<script>alert('Record not Restored')</script>";
}
?>
