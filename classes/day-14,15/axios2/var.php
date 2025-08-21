<?php

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    // print_r($_POST);

    // print_r($_FILES);

    $allowed_ext = ["jpg"=>1,"jpeg"=>1,"png"=>1];

    $file_ext = pathinfo($_FILES['fileToUpload']['name'],PATHINFO_EXTENSION);


    $uploaddir = $_SERVER['DOCUMENT_ROOT'].'/axios/uploads/';

    $uploadfile = $uploaddir . basename($_FILES['fileToUpload']['name']);
    $uploadfile = $uploaddir . 'user_'.time().'.'.$file_ext;

    echo '<pre>';
    echo $uploaddir;
    echo $uploadfile;
    exit;
    
    // echo $path_parts['dirname'], "\n";
    // echo $path_parts['basename'], "\n";
    // echo $path_parts['extension'], "\n";
    // echo $path_parts['filename'], "\n";
    // if(!$allowed_ext[$file_ext]){
    //      echo "Not Valid file !\n";
    // }

    if (move_uploaded_file($_FILES['fileToUpload']['tmp_name'], $uploadfile)) {
        echo "File is valid, and was successfully uploaded.\n";
    } else {
        echo "Possible file upload attack!\n";
    }

    echo 'Here is some more debugging info:';
    print_r($_FILES);

    print "</pre>";

}
?>
<html>
<body>

<form action=" var.php" method="post" enctype="multipart/form-data">
  <label for="fname">First name:</label>
  <input type="text" id="fname" name="fname"><br><br>
  <label for="lname">Last name:</label>
  <input type="text" id="lname" name="lname"><br><br>
  Select image to upload:
  <input type="file" name="fileToUpload" id="fileToUpload">
  <input type="submit" value="Upload Image" name="submit">
</form>

</body>
</html>