

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>IMAGE UPLOAD</h2>
    <form action="multiple.php" method="post" enctype="multipart/form-data">
        <input type="file" name="files[]" id="upfile" multiple>
        <input type="submit" value="fileupload">
    </form>
</body>
</html>
<?php
$uploaddir='C:\xampp\htdocs\images\\';
for($i =0;$i<count($_FILES['files']['name']);$i++){
    
$uploadfile=$uploaddir.basename($_FILES['files']['name'][$i]);

if(move_uploaded_file($_FILES['files']['tmp_name'][$i],$uploadfile)){
    echo "file uploaded to the location <br> ". realpath($uploadfile) ;
    // echo $uploadfile;
}

else{
    echo "unsuccessfull upload";
}

}
echo "<br> <pre>";
print_r($_FILES);
?>