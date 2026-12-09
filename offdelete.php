<?php
include("connection.php");

$offid = $_GET['offid'];

$q = "DELETE FROM offer_table WHERE offer_id='$offid'";
$d = mysqli_query($conn,$q);
if($d)
{
    echo "<script>
                alert('offer Deleted Successfully!');
                window.open('http://localhost/adminfinal/adoffvw.php', '_self');
              </script>";
}
else{
    echo "<script>
                alert('offer not deleted Successfully!');
                window.open('http://localhost/adminfinal/adoffvw.php', '_self');
              </script>";
}
?>