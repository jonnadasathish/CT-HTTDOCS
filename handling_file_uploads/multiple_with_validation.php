<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Upload</title>
</head>
<body>
    <h2>IMAGE UPLOAD</h2>
    <form action="multiple.php" method="post" enctype="multipart/form-data">
        <input type="file" name="files[]" id="upfile" multiple accept="image/*">
        <input type="submit" value="Upload Images">
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_FILES['files'])) {
        $uploaddir = 'C:\xampp\htdocs\images\\';
        // Allowed image MIME types and extensions
        $allowed_types = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp'
        ];
        $max_size = 5 * 1024 * 1024; // 5MB max file size
        for ($i = 0; $i < count($_FILES['files']['name']); $i++) {
            $filename = $_FILES['files']['name'][$i];
            $filetype = $_FILES['files']['type'][$i];
            $filesize = $_FILES['files']['size'][$i];
            $filetmp = $_FILES['files']['tmp_name'][$i];
            $fileerror = $_FILES['files']['error'][$i];

            // Get file extension
            $file_ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

            // Validate file
            $errors = [];
            if ($fileerror === UPLOAD_ERR_NO_FILE) {
                continue; // Skip if no file was uploaded
            }
            if ($fileerror !== UPLOAD_ERR_OK) {
                $errors[] = "Error uploading $filename: Upload error code $fileerror";
            }
            if (!array_key_exists($filetype, $allowed_types) || !in_array($file_ext, array_values($allowed_types))) {
                $errors[] = "$filename is not a valid image file. Only JPG, PNG, GIF, and WebP are allowed.";
            }
            if ($filesize > $max_size) {
                $errors[] = "$filename exceeds the maximum file size of 5MB.";
            }
            // Additional MIME type check using finfo
            if (empty($errors)) {
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime = finfo_file($finfo, $filetmp);
                finfo_close($finfo);
                if (!array_key_exists($mime, $allowed_types)) {
                    $errors[] = "$filename has an invalid MIME type.";
                }
            }

            if (empty($errors)) {
                $uploadfile = $uploaddir . basename($filename);
                if (move_uploaded_file($filetmp, $uploadfile)) {
                    echo "File '$filename' uploaded successfully to: " . realpath($uploadfile) . "<br>";
                } else {
                    echo "Failed to upload '$filename'.<br>";
                }
            } else {
                foreach ($errors as $error) {
                    echo $error . "<br>";
                }
            }
        }

        // Debug output
        echo "<br><pre>";
        print_r($_FILES);
        echo "</pre>";
    }
    ?>
</body>
</html>