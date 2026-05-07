<?php
require_once 'config/auth.php';
if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: share_recipe.php");
    exit();
}

$name = trim($_POST['name'] ?? '');
$category = trim($_POST['category'] ?? '');
$area = trim($_POST['area'] ?? '');
$youtubeLink = trim($_POST['youtube_link'] ?? '');
$instructions = trim($_POST['instructions'] ?? '');
$ingredients = $_POST['ingredients'] ?? [];
$measures = $_POST['measures'] ?? [];

// Basic validation
if (empty($name) || empty($category) || empty($area) || empty($instructions)) {
    header("Location: share_recipe.php?error=" . urlencode("Please fill all required fields."));
    exit();
}

// 1. Handle Image Upload
$uploadDir = 'images/user_uploads/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$thumbnailUrl = '';
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $fileTmpPath = $_FILES['image']['tmp_name'];
    $fileName = $_FILES['image']['name'];
    $fileSize = $_FILES['image']['size'];
    $fileType = $_FILES['image']['type'];
    
    // Check file extension
    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowedfileExtensions = array('jpg', 'jpeg', 'png');
    
    if (in_array($fileExtension, $allowedfileExtensions)) {
        // Create unique name
        $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
        $dest_path = $uploadDir . $newFileName;
        
        if (move_uploaded_file($fileTmpPath, $dest_path)) {
            // Success
            $thumbnailUrl = $dest_path; // relative to root
        } else {
            header("Location: share_recipe.php?error=" . urlencode("There was an error moving the uploaded file."));
            exit();
        }
    } else {
        header("Location: share_recipe.php?error=" . urlencode("Upload failed. Allowed file types: jpg, jpeg, png."));
        exit();
    }
} else {
    header("Location: share_recipe.php?error=" . urlencode("Please upload an image."));
    exit();
}

// 2. Determine New ID
$newId = 9000000;
$idResult = $conn->query("SELECT MAX(id) as max_id FROM meals WHERE id >= 9000000");
if ($idResult && $idResult->num_rows > 0) {
    $row = $idResult->fetch_assoc();
    if (!empty($row['max_id'])) {
        $newId = $row['max_id'] + 1;
    }
}

// 3. Insert into `meals` table
$stmt = $conn->prepare("INSERT INTO meals (id, name, category, area, instructions, thumbnail, youtube_link) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("issssss", $newId, $name, $category, $area, $instructions, $thumbnailUrl, $youtubeLink);

if (!$stmt->execute()) {
    header("Location: share_recipe.php?error=" . urlencode("Database error: could not insert meal."));
    exit();
}
$stmt->close();

// 4. Insert into `meal_ingredients` table
$maxLen = min(count($ingredients), count($measures), 20); // API allows up to 20
for ($i = 0; $i < $maxLen; $i++) {
    $ing = trim($ingredients[$i]);
    $mes = trim($measures[$i]);
    
    if (!empty($ing)) { // measure can be empty theoretically, but ingredient shouldn't
        $stmtIng = $conn->prepare("INSERT INTO meal_ingredients (meal_id, ingredient, measure) VALUES (?, ?, ?)");
        $stmtIng->bind_param("iss", $newId, $ing, $mes);
        $stmtIng->execute();
        $stmtIng->close();
        
        // Optionally insert into ingredients table to keep them suggested later
        $stmtCheck = $conn->prepare("INSERT IGNORE INTO ingredients (name) VALUES (?)");
        $stmtCheck->bind_param("s", $ing);
        $stmtCheck->execute();
        $stmtCheck->close();
    }
}

// Redirect to the new recipe page
header("Location: meal.php?id=" . $newId);
exit();
