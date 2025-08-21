<?php
// header('Content-Type: image/png');
// $image = imagecreatetruecolor(300, 200);
// $bgColor = imagecolorallocate($image, 0, 255, 0); // Green background
// imagefill($image, 0, 0, $bgColor);
// imagepng($image);
// imagedestroy($image);
?>
<?php
// header('Content-Type: image/png');
// $image = imagecreatetruecolor(900, 800);
// $bgColor = imagecolorallocate($image, 220, 125, 110); // Green background
// $circleColor = imagecolorallocate($image, 0, 1, 0); // Yellow circle
// imagefill($image, 0, 0, $bgColor); // Fill background
// imageellipse($image, 450, 400, 200, 200, $circleColor); // Circle at center
// imagepng($image);
// imagedestroy($image);
?>
<?php
header('Content-Type: image/jpeg');
$source = imagecreatefromjpeg('uploadswp6046733-shiva-for-pc-wallpapers.jpg'); // Replace with a real image
$newWidth = 200;
$newHeight = 150;
$thumb = imagecreatetruecolor($newWidth, $newHeight);
imagecopyresampled($thumb, $source, 0, 0, 0, 0, $newWidth, $newHeight, imagesx($source), imagesy($source));
imagejpeg($thumb);
imagedestroy($source);
imagedestroy($thumb);

?>
<?php
// // Set the content type to PNG
// header('Content-Type: image/png');

// // Create a new image (200x100 pixels)
// $image = imagecreatetruecolor(200, 100);

// // Allocate colors (RGB)
// $white = imagecolorallocate($image, 255, 255, 255); // Background
// $red = imagecolorallocate($image, 255, 0, 0);       // Red for rectangle
// $black = imagecolorallocate($image, 0, 0, 0);       // Black for text

// // Fill the background with white
// imagefill($image, 100, 100, $white);

// // Draw a red rectangle
// imagerectangle($image, 10, 10, 190, 90, $red);

// // Add text using a TrueType font (ensure the font file exists)
// // $font = 'text.ttf'; // Replace with a valid font path
// // // imagettftext($image, 20, 0, 50, 50, $black, $font, 'Hello, GD!');
// // imagestring($image, $font, 50, 50, $string, $color);

// // Output the image as PNG
// imagepng($image);

// // Free memory
// imagedestroy($image);
?>