<?php
    require_once __DIR__ . '/../config/config.php';
    require_once ROOT_PATH . 'config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipe App</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>partials/styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://cdn.gpteng.co/gptengineer.js" type="module"></script>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="navbar">
                <a href="<?= BASE_URL ?>index.php" class="logo">CookCraft</a>
              <ul class="nav-links">
                <li><a href="<?= BASE_URL ?>index.php">Home</a></li>
                <li><a href="<?= BASE_URL ?>recipes/add_recipe.php">Add Recipes</a></li>
                <li><a href="<?= BASE_URL ?>recipes/all_recipes.php">View Recipes</a></li>
                <li><a href="<?= BASE_URL ?>recipes/pantry.php">Pantry</a></li>
                <li><a href="<?= BASE_URL ?>recipes/bookmarks.php">Bookmarks</a></li>
                <li><a href="<?= BASE_URL ?>recipes/profile.php">My Profile</a></li>
                <li><a href="<?= BASE_URL ?>auth/register.php">Sign Up</a></li>
               </ul>

                <div class="nav-actions">
                    <a href="<?= BASE_URL ?>recipes/all_recipes.php" class="icon-button">
                        <i class="fas fa-search"></i>
                    </a>
                    <a href="<?= BASE_URL ?>recipes/pantry.php" class="icon-button hide-mobile">
                        <i class="fas fa-utensils"></i>
                    </a>
                    <a href="<?= BASE_URL ?>recipes/bookmarks.php" class="icon-button hide-mobile">
                        <i class="fas fa-bookmark"></i>
                    </a>
                    <a href="<?= BASE_URL ?>recipes/profile.php" class="icon-button hide-mobile">
                        <i class="fas fa-user"></i>
                    </a>
                    <a href="<?= BASE_URL ?>auth/login.php" class="icon-button hide-mobile">
                        <i class="fas fa-user-lock"></i>
                    </a>
                    <button class="icon-button mobile-menu-toggle">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </nav>
        </div>
    </header>
</body>

