<?php
session_start();
require_once __DIR__ . '/config/db.php';

// Fetch top 4 rated recipes
$sql = "
    SELECT 
        r.RECIPE_ID as recipe_id, 
        r.name, 
        r.image_url, 
        IFNULL(AVG(rt.rating), 0) AS rating,
        COUNT(rt.rating) AS num_ratings,
        r.source,
        r.user_id as owner_id
    FROM recipes r
    LEFT JOIN ratings rt ON r.RECIPE_ID = rt.recipe_id
    WHERE r.source = 'system' OR (r.source = 'user' AND r.status = 'public')
    GROUP BY r.RECIPE_ID, r.name, r.image_url, r.source, r.user_id
    ORDER BY rating DESC, num_ratings DESC
    LIMIT 4"; 
$result = $conn->query($sql);
if (!$result) {
    die("Query Failed: " . $conn->error);
}

// Fetch user bookmarks if logged in
$user_bookmarks = [];
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $bm_sql = "SELECT recipe_id FROM bookmarks WHERE user_id = ?";
    $bm_stmt = $conn->prepare($bm_sql);
    $bm_stmt->bind_param("i", $user_id);
    $bm_stmt->execute();
    $bm_result = $bm_stmt->get_result();
    while ($row = $bm_result->fetch_assoc()) {
        $user_bookmarks[] = $row['recipe_id'];
    }
    $bm_stmt->close();
}
?>
<?php include __DIR__ . '/partials/header.php'; ?>

<main class="main-content">
    <section class="hero-section" style="text-align: center; padding: 4rem 2rem; background-color: #f8f9fa; margin-bottom: 2rem; border-radius: 1rem;">
        <h1 style="font-size: 2.5rem; color: #2c3e50; margin-bottom: 1rem;">Welcome to Recipe Manager</h1>
        <p style="font-size: 1.2rem; color: #666; margin-bottom: 2rem;">Discover, share, and organize your favorite recipes.</p>
        <a href="<?= BASE_URL ?>recipes/all_recipes.php" class="btn btn-primary" style="padding: 0.8rem 2rem; font-size: 1.1rem;">Browse All Recipes</a>
    </section>

    <section class="popular-recipes">
        <h2 style="margin-bottom: 1.5rem; color: #2c3e50;">Popular Recipes</h2>
        <div class="recipes-grid">
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="recipe-card">
                        <div class="recipe-image">
                            <img src="<?= htmlspecialchars($row['image_url']) ?: BASE_URL . 'images/default.jpg' ?>" alt="<?= htmlspecialchars($row['name']) ?>">
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <?php 
                                    $is_bookmarked = in_array($row['recipe_id'], $user_bookmarks);
                                    $is_owner = ($row['source'] === 'user' && $row['owner_id'] == $_SESSION['user_id']);
                                ?>
                                <?php if (!$is_owner): ?>
                                    <form action="<?= BASE_URL ?>recipes/bookmarks_process.php" method="POST" style="position: absolute; top: 10px; right: 10px;">
                                        <input type="hidden" name="recipe_id" value="<?= $row['recipe_id'] ?>">
                                        <input type="hidden" name="recipe_source" value="<?= $row['source'] ?>">
                                        <input type="hidden" name="redirect" value="<?= $_SERVER['PHP_SELF'] ?>">
                                        <button type="submit" name="<?= $is_bookmarked ? 'unbookmark' : 'bookmark' ?>" class="bookmark-btn <?= $is_bookmarked ? 'active' : '' ?>" title="<?= $is_bookmarked ? 'Remove Bookmark' : 'Bookmark' ?>">
                                            <i class="<?= $is_bookmarked ? 'fas' : 'far' ?> fa-bookmark"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                        <div class="recipe-content">
                            <h3 class="recipe-title">
                                <a href="<?= BASE_URL ?>recipes/recipe_detail.php?id=<?= $row['recipe_id'] ?>&source=<?= $row['source'] ?>">
                                    <?= htmlspecialchars($row['name']) ?>
                                </a>
                            </h3>
                            <div class="recipe-meta">
                                <div class="rating">
                                    <i class="fas fa-star"></i>
                                    <span><?= number_format($row['rating'], 1) ?> (<?= $row['num_ratings'] ?>)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No popular recipes found.</p>
            <?php endif; ?>
        </div>
        <div style="text-align: center; margin-top: 2rem;">
            <a href="<?= BASE_URL ?>recipes/all_recipes.php" class="btn btn-outline">View All Recipes</a>
        </div>
    </section>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>