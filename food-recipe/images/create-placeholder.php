<?php
// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Create the placeholder image file
$imagePath = __DIR__ . '/placeholder.jpg';

// If the placeholder already exists, don't recreate it
if (file_exists($imagePath)) {
    echo "Placeholder image already exists at: $imagePath";
    exit;
}

// Create a 300x300 image
$image = imagecreatetruecolor(300, 300);

// Set the background color (light gray)
$bgColor = imagecolorallocate($image, 240, 240, 240);
imagefill($image, 0, 0, $bgColor);

// Add a border
$borderColor = imagecolorallocate($image, 200, 200, 200);
imagerectangle($image, 0, 0, 299, 299, $borderColor);

// Set the text color (dark gray)
$textColor = imagecolorallocate($image, 100, 100, 100);

// Add text
$text = "Image Not Available";
$font = 4; // Built-in font
$textWidth = imagefontwidth($font) * strlen($text);
$x = (300 - $textWidth) / 2;
$y = 140;
imagestring($image, $font, $x, $y, $text, $textColor);

// Save the image
if (imagejpeg($image, $imagePath, 90)) {
    echo "Placeholder image created successfully at: $imagePath";
} else {
    echo "Failed to create placeholder image";
}

// Free memory
imagedestroy($image);
?> 