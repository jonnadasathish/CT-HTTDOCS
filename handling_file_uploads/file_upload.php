<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>IMAGE UPLOAD</h2>
    <form action="file_upload.php" method="post" enctype="multipart/form-data">
        <input type="file" name="upfile" id="upfile">
        <input type="submit" value="fileupload">
    </form>
</body>
</html>
<?php
// if(isset($_POST['action'])){
//     echo "truE";
// }
// else{
//     echo "false"
// }
//  print_r($_POST);
$uploaddir='C:\xampp\htdocs\uploads\\';
$uploadfile=$uploaddir.basename($_FILES['upfile']['name']);
 
if(move_uploaded_file($_FILES['upfile']['tmp_name'],$uploadfile)){
    echo "file uploaded to the location" ;
}
else{
    echo "unsuccessfull upload";
}
print_r($_FILES);
?>