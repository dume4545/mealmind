<?php
session_start();

// Show errors for debugging (remove in production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

/**
 * Base URL for links and assets
 */
define('BASE_URL', '/mealmind');

/**
 * Autoload core files
 */
require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/helpers/auth.php';
require_once __DIR__ . '/../app/models/Recipe.php';

/**
 * Database connection
 */
$database = new Database();
$db = $database->connect();

/**
 * Check if user is logged in
 */
$isLoggedIn = isAuthenticated();

/**
 * Fetch user recipes if logged in
 */
$recipes = [];
if ($isLoggedIn) {
    $recipeModel = new Recipe($db);
    $recipes = $recipeModel->getAllByUser($_SESSION['user_id']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MealMind | Dashboard</title>
    <!-- CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/style.css">
</head>
<body>

<!-- Navbar -->
<?php include __DIR__ . '/../views/partials/navbar.php'; ?>

<div class="container">

    <h1>Welcome to MealMind 👋</h1>

    <?php if (!$isLoggedIn): ?>
        <p>You are browsing as a guest. Sign up or login to manage your recipes!</p>
        <div class="actions">
            <a href="<?= BASE_URL ?>/views/auth/login.php" class="btn">Login</a>
            <a href="<?= BASE_URL ?>/views/auth/register.php" class="btn">Sign Up</a>
        </div>
    <?php else: ?>
        <h2>Welcome back, <?= htmlspecialchars($_SESSION['user_name']) ?> 👋</h2>
    <?php endif; ?>

    <section class="actions">
        <!-- Add Recipe -->
        <a href="<?= $isLoggedIn ? BASE_URL.'/recipes_create.php' : BASE_URL.'/views/auth/login.php' ?>" class="btn">➕ Add Recipe</a>
        <!-- Meal Planner -->
        <a href="<?= $isLoggedIn ? BASE_URL.'/views/planner/index.php' : BASE_URL.'/views/auth/login.php' ?>" class="btn">📅 Meal Planner</a>
    </section>

    <section class="recipes">
        <h2>Your Recipes</h2>

        <?php if (!$isLoggedIn || empty($recipes)): ?>
            <p class="empty-state">
                <?php if (!$isLoggedIn): ?>
                    You need to log in to see your recipes.
                <?php else: ?>
                    You haven’t added any recipes yet.
                    <a href="<?= BASE_URL ?>/recipes_create.php">Create your first one</a>.
                <?php endif; ?>
            </p>
        <?php else: ?>
            <div class="recipe-grid">
                <?php foreach ($recipes as $recipe): ?>
                    <div class="recipe-card">
                        <h3><?= htmlspecialchars($recipe['title']) ?></h3>
                        <p><?= htmlspecialchars($recipe['category']) ?></p>
                        <p>⏱ <?= $recipe['prep_time'] ?> mins</p>

                        <a href="<?= $isLoggedIn ? BASE_URL.'/recipes_show.php?id='.$recipe['id'] : BASE_URL.'/login.php' ?>">
                            View Recipe →
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

</div>

<!-- JS -->
<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
</body>
</html>
