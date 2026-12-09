<html>
<head>
    <meta charset="uft-8">
    <meta name="viewpoint" content="width=device-width,initial-scale=1.0">
    <title>Exam program file upload</title>
</head>
<body>
    <form action="#" method="POST" enctype="multipart/form-data">
        <input type="file" name="upfile"><br><br>
        <input type="submit" name="submit" value="Upload File">
    </form>
</body>
</html>

<?php

$filename = $_FILES["upfile"]["name"];
$tempname = $_FILES["upfile"]["tmp_name"];

$folder = "images/".$filename;
//echo $folder;
move_uploaded_file($tempname,$folder);


?>