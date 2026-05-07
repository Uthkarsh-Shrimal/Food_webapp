<?php
require_once 'config/auth.php';
if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($id < 9000000) {
    header("Location: index.php?error=" . urlencode("Cannot delete system recipes."));
    exit();
}

$stmt = $conn->prepare("SELECT thumbnail FROM meals WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $thumbnail = $row['thumbnail'];
    
    if (!empty($thumbnail) && file_exists($thumbnail) && strpos($thumbnail, 'http') !== 0) {
        @unlink($thumbnail);
    }
    
    $stmtDeleteIng = $conn->prepare("DELETE FROM meal_ingredients WHERE meal_id = ?");
    $stmtDeleteIng->bind_param("i", $id);
    $stmtDeleteIng->execute();
    $stmtDeleteIng->close();
    
    $stmtDelete = $conn->prepare("DELETE FROM meals WHERE id = ?");
    $stmtDelete->bind_param("i", $id);
    $stmtDelete->execute();
    $stmtDelete->close();
    
    header("Location: index.php?success=" . urlencode("Recipe deleted successfully."));
    exit();
}

header("Location: index.php?error=" . urlencode("Recipe not found."));
exit();
