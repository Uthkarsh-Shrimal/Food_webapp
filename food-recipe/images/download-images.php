<?php
// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Create directory structure if it doesn't exist
$dirs = ['categories', 'ingredients'];
foreach ($dirs as $dir) {
    if (!file_exists(__DIR__ . '/' . $dir)) {
        mkdir(__DIR__ . '/' . $dir, 0755, true);
    }
}

// Define common categories and ingredients to download
$categories = ['Beef', 'Chicken', 'Dessert', 'Lamb', 'Miscellaneous', 'Pasta', 'Pork', 'Seafood', 'Side', 'Starter', 'Vegan', 'Vegetarian', 'Breakfast', 'Goat'];
$ingredients = ['Chicken', 'Beef', 'Salmon', 'Pasta', 'Rice', 'Egg', 'Cheese', 'Tomato', 'Potato', 'Onion', 'Garlic', 'Butter', 'Flour', 'Sugar', 'Salt'];

// Function to download and save an image
function downloadImage($url, $savePath) {
    echo "Downloading: $url to $savePath<br>";
    
    if (file_exists($savePath)) {
        echo "File already exists, skipping.<br>";
        return;
    }
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_HEADER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $data = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode == 200) {
        file_put_contents($savePath, $data);
        echo "Download successful!<br>";
    } else {
        echo "Failed to download (HTTP Code: $httpCode)<br>";
    }
}

// Download category images
echo "<h2>Downloading Category Images</h2>";
foreach ($categories as $category) {
    $url = "https://themealdb.com/images/category/{$category}.png";
    $savePath = __DIR__ . "/categories/{$category}.png";
    downloadImage($url, $savePath);
}

// Download ingredient images
echo "<h2>Downloading Ingredient Images</h2>";
foreach ($ingredients as $ingredient) {
    $url = "https://themealdb.com/images/ingredients/{$ingredient}.png";
    $savePath = __DIR__ . "/ingredients/{$ingredient}.png";
    downloadImage($url, $savePath);
}

echo "<h2>Download Complete</h2>";
?> 