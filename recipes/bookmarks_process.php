<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: " . BASE_URL . "auth/login.php");
    exit();
}

require __DIR__ . '/../config/db.php';

$user_id = $_SESSION['user_id'];
$redirect_url = isset($_POST['redirect']) ? $_POST['redirect'] : BASE_URL . "recipes/bookmarks.php";

// Unbookmark system recipe
if (isset($_POST['unbookmark']) && isset($_POST['recipe_id'])) {
    $recipe_id = intval($_POST['recipe_id']);
    $stmt = $conn->prepare("DELETE FROM bookmarks WHERE user_id = ? AND recipe_id = ?");
    $stmt->bind_param("ii", $user_id, $recipe_id);
    $stmt->execute();
    $stmt->close();
    header("Location: " . $redirect_url . "?success=unbookmarked");
    exit();
}

// Bookmark recipe
if (isset($_POST['bookmark']) && isset($_POST['recipe_id'])) {
    $recipe_id = intval($_POST['recipe_id']);
    $stmt = $conn->prepare("INSERT IGNORE INTO bookmarks (user_id, recipe_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $user_id, $recipe_id);
    if ($stmt->execute()) {
        header("Location: " . $redirect_url . "?success=bookmarked");
    } else {
        header("Location: " . $redirect_url . "?error=bookmark_failed");
    }
    $stmt->close();
    exit();
}

// Delete user-submitted recipe (only by owner)
if (isset($_POST['delete_recipe']) && isset($_POST['recipe_id'])) {
    $recipe_id = intval($_POST['recipe_id']);
    // Check ownership
    $check = $conn->prepare("SELECT * FROM recipes WHERE recipe_id = ? AND user_id = ? AND source = 'user'");
    $check->bind_param("ii", $recipe_id, $user_id);
    $check->execute();
    $result = $check->get_result();
    if ($result->num_rows > 0) {
        // Delete from bookmarks (if exists)
        $del_bm = $conn->prepare("DELETE FROM bookmarks WHERE recipe_id = ?");
        $del_bm->bind_param("i", $recipe_id);
        $del_bm->execute();
        $del_bm->close();
        // Delete the recipe itself
        $del = $conn->prepare("DELETE FROM recipes WHERE RECIPE_ID = ?");
        $del->bind_param("i", $recipe_id);
        $del->execute();
        $del->close();
        header("Location: " . BASE_URL . "recipes/bookmarks.php?success=deleted");
        exit();
    } else {
        header("Location: " . BASE_URL . "recipes/bookmarks.php?error=not_owner");
        exit();
    }
}

// Fallback
header("Location: " . BASE_URL . "recipes/bookmarks.php");
exit();
?>