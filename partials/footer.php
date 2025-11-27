<?php
    require_once __DIR__ . '/../config/config.php';
    require_once ROOT_PATH . 'config/db.php';
?>
<footer class="footer">
    <div class="container">
        <div class="footer-content">
                <div class="footer-logo">
                    <h2>CookCraft</h2>
                    <p>Find recipes based on what you have</p>
                </div>
                <div class="footer-links">
                    <h3>Quick Links</h3>
                 <ul>
                    <li><a href="<?= BASE_URL ?>index.php">Home</a></li>
                    <li><a href="<?= BASE_URL ?>recipes/all_recipes.php">All Recipes</a></li>
                    <li><a href="<?= BASE_URL ?>recipes/add_recipe.php">Add Recipe</a></li>
                    <li><a href="<?= BASE_URL ?>auth/logout.php">Logout</a></li>
                    <li><a href="<?= BASE_URL ?>auth/register.php">Register</a></li>
                 </ul>

                </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 CookCraft. All rights reserved.</p>
        </div>
    </div>
</footer>
