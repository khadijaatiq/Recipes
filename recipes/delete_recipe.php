<?php
session_start();
require "c:/xampp/htdocs/Recipes-main/config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: " . BASE_URL . "auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$recipe_id = isset($_POST['recipe_id']) ? (int)$_POST['recipe_id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $recipe_id > 0) {
    // Verify user owns this recipe
    $check = $conn->prepare("SELECT RECIPE_ID FROM recipes WHERE RECIPE_ID = ? AND user_id = ? AND source = 'user'");
    $check->bind_param("ii", $recipe_id, $user_id);
    $check->execute();
    
    if ($check->get_result()->num_rows > 0) {
        // Delete from bookmarks first
        $conn->query("DELETE FROM bookmarks WHERE recipe_id = $recipe_id");
        
        // Then delete the recipe
        $delete = $conn->prepare("DELETE FROM recipes WHERE RECIPE_ID = ?");
        $delete->bind_param("i", $recipe_id);
        
        if ($delete->execute()) {
            header("Location: " . BASE_URL . "recipes/bookmarks.php?error=Delete+failed");
            exit();
        }
    }
    
    header("Location: " . BASE_URL . "recipes/bookmarks.php?error=Delete+failed");
    exit();
}

header("Location: " . BASE_URL . "recipes/bookmarks.php");
?>