<?php 
session_start();

// Show errors for debugging (remove in production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

/**
 * Base URL for links and assets
 */
define('BASE_URL', '/mealmind/public');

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
 * Redirect guests to login page
 */
if (!isAuthenticated()) {
    header('Location: ' . BASE_URL . '/views/auth/login.php');
    exit;
}

/**
 * Fetch recipes (with search support)
 */
$recipeModel = new Recipe($db);

$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    $recipes = $recipeModel->searchPublic($search);
} else {
    $recipes = $recipeModel->getAllPublic();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
   <link rel="icon" href="/mealmind/public/assets/images/favicon.svg">
    <title>MealMind | Home</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            background: #f9fafb;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 1.5rem 1rem 3rem;
        }

        h1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-align: center;
        }

        /* 🔍 Search Bar */
        .search-bar {
            max-width: 550px;
            margin: 1rem auto 2.5rem;
            display: flex;
            gap: .6rem;
            background: white;
            padding: .5rem;
            border-radius: 14px;
            box-shadow: 0 6px 20px rgba(0,0,0,.05);
            
        }

        .search-bar input {
            flex: 1;
            padding: .75rem 1rem;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
            font-size: 1rem;
            outline: none;
        }

        .search-bar button {
            padding: .75rem 1.4rem;
            border-radius: 10px;
            border: none;
            background: #4f46e5;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: background .2s ease;
            height: 40px;
        }

        .search-bar button:hover {
            background: #4338ca;
        }

        /* 🧩 Recipe Grid */
        .recipe-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 1.5rem;
        }

        .recipe-card {
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0,0,0,.06);
            display: flex;
            flex-direction: column;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .recipe-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 40px rgba(0,0,0,.1);
        }

        .recipe-image-wrapper {
            width: 100%;
            height: 180px;
            overflow: hidden;
            background: #f3f4f6;
        }

        .recipe-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .recipe-content {
            padding: 1.1rem 1.2rem 1.3rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .recipe-content h3 {
            font-size: 1.15rem;
            font-weight: 700;
            margin-bottom: .25rem;
            color: #111827;
        }

        .recipe-content p {
            font-size: .9rem;
            color: #6b7280;
            margin-bottom: .3rem;
        }

        .recipe-content .btn {
            margin-top: auto;
            display: inline-block;
            text-align: center;
            background: #4f46e5;
            color: white;
            padding: .7rem 1rem;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            transition: background .2s ease;
        }

        .recipe-content .btn:hover {
            background: #4338ca;
        }

        .empty-state {
            text-align: center;
            margin-top: 2rem;
            color: #6b7280;
            font-size: 1rem;
        }

        /* 📱 Mobile tweaks */
        @media (max-width: 480px) {
            h1 {
                font-size: 1.6rem;
            }

            .search-bar {
                flex-direction: column;
            }

            .search-bar button {
                width: 100%;
            }
        }
        .save-container {
    text-align: center;
    margin-top: 10px;
}

.heart-icon {
    width: 22px;
    height: 22px;

    stroke: #ef4444;
    stroke-width: 2;

    fill: transparent;

    cursor: pointer;

    transition: 0.2s;
}

.heart-icon.saved {
    fill: #ef4444;
}

.heart-icon:hover {
    transform: scale(1.15);
}
.navbar a.logout {
            color: #ef4444;
        }

    </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
   <a href="/mealmind/public/home.php"> <strong>🍽 MealMind</strong></a>
    <div>
        <a href="/mealmind/public/home.php">Home</a>
        <a href="/mealmind/views/dashboard.php">Dashboard</a>
        <a href="/mealmind/views/planner/index.php">Planner</a>
        <a href="/mealmind/public/logout.php" class="logout">Logout</a>
    </div>
</div>


<div class="container">
    <h1>All Recipes</h1>

    <!-- 🔍 Search Bar -->
    <form method="GET" class="search-bar">
        <input 
            type="text" 
            name="search" 
            placeholder="Search for a recipe, ingredient, or category..." 
            value="<?= htmlspecialchars($search) ?>"
        >
        <button type="submit">Search</button>
    </form>

    <section class="recipes">
        <?php if (empty($recipes)): ?>
            <p class="empty-state">
                No recipes found for "<strong><?= htmlspecialchars($search) ?></strong>".
            </p>
        <?php else: ?>
            <div class="recipe-grid">
                <?php foreach ($recipes as $recipe): ?>
                    <div class="recipe-card">
                        <div class="recipe-image-wrapper">
                            <img 
                                src="<?= BASE_URL ?>/assets/images/recipes/<?= htmlspecialchars($recipe['image'] ?? 'placeholder.jpg') ?>" 
                                alt="<?= htmlspecialchars($recipe['title']) ?>" 
                                class="recipe-image">
                        </div>

                        <div class="recipe-content">
                            <h3><?= htmlspecialchars($recipe['title']) ?></h3>
                            <p><?= htmlspecialchars($recipe['category']) ?></p>
                            <p>⏱ <?= substr($recipe['prep_time'], 0, 5) ?> mins</p> 
</span>



                            <a href="/mealmind/views/recipes/recipes_show.php?id=<?= $recipe['id'] ?>" class="btn">
                                View Recipe →
                            </a>
                            <div class="save-container">
    <svg class="heart-icon" viewBox="0 0 24 24" data-id="<?= $recipe['id'] ?>">
         <path d="M12 21s-6.7-4.35-9.33-7.06C-0.8 10.36.14 5.97 3.6 4.4c2.04-.92 4.36-.28 5.9 1.44L12 8.09l2.5-2.25c1.54-1.72 3.86-2.36 5.9-1.44 3.46 1.57 4.4 5.96.93 9.54C18.7 16.65 12 21 12 21z"/>
    </svg>
</div>

                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>

<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
<script>
document.querySelectorAll('.heart-icon').forEach(icon => {

    icon.addEventListener('click', () => {

        const recipeId = icon.dataset.id;

        fetch('/mealmind/public/api/save_recipe.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ recipe_id: recipeId })
        })
        .then(res => res.json())
        .then(() => {

            icon.classList.toggle('saved');

            alert("Recipe saved successfully");

        });

    });

});
const searchInput = document.querySelector('input[name="search"]');

searchInput.addEventListener('input', function () {

    // If empty → reload page without search parameter
    if (this.value.trim() === "") {

        // Redirect to home without search query
        window.location.href = "/mealmind/public/home.php";

    }

});
</script>
</body>
</html>
