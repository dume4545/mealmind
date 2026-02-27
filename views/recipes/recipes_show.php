<?php
session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);

define('BASE_URL', '/mealmind/public');

require_once __DIR__ . '/../../app/config/database.php';
require_once __DIR__ . '/../../app/helpers/auth.php';
require_once __DIR__ . '/../../app/models/Recipe.php';

if (!isAuthenticated()) {
    header('Location: ' . BASE_URL . '/views/auth/login.php');
    exit;
}

$database = new Database();
$db = $database->connect();

$recipeModel = new Recipe($db);

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: ' . BASE_URL . '/home.php');
    exit;
}

$recipe = $recipeModel->getById($id);
if (!$recipe) {
    die('Recipe not found.');
}
function formatPrepTime($time)
{
    if (!$time) return '';

    // Split HH:MM
    $parts = explode(':', $time);

    $hours = (int)$parts[0];
    $minutes = (int)$parts[1];

    // Case 1: less than 1 hour
    if ($hours === 0) {
        return $minutes . ' mins';
    }

    // Case 2: exact hour (no minutes)
    if ($minutes === 0) {
        return $hours === 1
            ? '1 hr'
            : $hours . ' hrs';
    }

    // Case 3: hour + minutes
    return sprintf('%02d:%02d mins', $hours, $minutes);
}

function extractYouTubeID($url) {
    parse_str(parse_url($url, PHP_URL_QUERY), $params);
    return $params['v'] ?? '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="icon" href="/mealmind/public/assets/images/favicon.svg">
    <title><?= htmlspecialchars($recipe['title']) ?> | MealMind</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <style>
        .recipe-page {
            max-width: 1100px;
            margin: 3rem auto;
            padding: 0 1.5rem;
        }

        .recipe-hero {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
            margin-bottom: 3rem;
        }

        .recipe-hero img {
            width: 100%;
            border-radius: 18px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.12);
            object-fit: cover;
            max-height: 420px;
        }

        .recipe-meta h1 {
            font-size: 2.5rem;
            margin-bottom: .5rem;
        }

        .recipe-meta .category {
            color: #6366f1;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .recipe-meta .meta-row {
            display: flex;
            gap: 1.5rem;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }

        .meta-pill {
            background: #eef2ff;
            color: #1e1b4b;
            padding: .45rem .9rem;
            border-radius: 999px;
            font-size: .9rem;
            font-weight: 500;
        }

        .recipe-actions {
            margin-top: 1.5rem;
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .recipe-actions .btn {
            padding: .7rem 1.4rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 500;

        }

        .btn-primary {
            background: #4f46e5;
            color: white;
        }

        .btn-outline {
            border: 2px solid #4f46e5;
            color: #4f46e5;
            background: transparent;
        }
        .btn-outline:hover {
    background: #4f46e5;
    color: #ffffff;
}

        .recipe-content-section {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 3rem;
            margin-bottom: 3rem;
        }

        .ingredients, .instructions {
            background: white;
            padding: 2rem;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        .ingredients h2,
        .instructions h2,
        .video-section h2 {
            margin-top: 0;
            margin-bottom: 1rem;
        }

        .ingredients ul {
            padding-left: 1.2rem;
        }

        .ingredients li {
            margin-bottom: .6rem;
        }

        .instructions p {
            line-height: 1.7;
            margin-bottom: .8rem;
        }

        .video-section {
            max-width: 900px;
            margin: 0 auto 4rem;
            text-align: center;
        }

        .video-wrapper {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
            border-radius: 16px;
            box-shadow: 0 12px 40px rgba(0,0,0,0.12);
        }

        .video-wrapper iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        @media (max-width: 900px) {
            .recipe-hero,
            .recipe-content-section {
                grid-template-columns: 1fr;
            }

            .recipe-meta h1 {
                font-size: 2rem;
            }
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



<div class="recipe-page">

    <!-- HERO SECTION -->
    <section class="recipe-hero">
        <div class="recipe-meta">
            <h1><?= htmlspecialchars($recipe['title']) ?></h1>
            <p class="category"><?= htmlspecialchars($recipe['category']) ?></p>
              <p class="description"><?= htmlspecialchars($recipe['description']) ?></p>

            <div class="meta-row">
              <span class="meta-pill">⏱ <?= formatPrepTime($recipe['prep_time']) ?></span>

                <span class="meta-pill">🔥 <?= htmlspecialchars($recipe['difficulty']) ?></span>
            </div>

            <div class="recipe-actions">
                <a href="<?= BASE_URL ?>/home.php" class="btn btn-outline">← Back to Recipes</a>
                <?php if (!empty($recipe['video_url'])): ?>
                    <a href="<?= htmlspecialchars($recipe['video_url']) ?>" target="_blank" class="btn btn-primary">
                        ▶ Watch on YouTube
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <div>
            <img 
                src="<?= BASE_URL ?>/assets/images/recipes/<?= htmlspecialchars($recipe['image'] ?? 'placeholder.jpg') ?>" 
                alt="<?= htmlspecialchars($recipe['title']) ?>">
        </div>
    </section>

    <!-- INGREDIENTS + INSTRUCTIONS -->
    <section class="recipe-content-section">
        <div class="ingredients">
            <h2>🧾 Ingredients</h2>
            <ul>
                <?php foreach (explode("\n", $recipe['ingredients']) as $ingredient): ?>
                    <?php if (trim($ingredient)): ?>
                        <li><?= htmlspecialchars($ingredient) ?></li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="instructions">
            <h2>👨‍🍳 Instructions</h2>
            <?php foreach (explode("\n", $recipe['instructions']) as $step): ?>
                <?php if (trim($step)): ?>
                    <p><?= htmlspecialchars($step) ?></p>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- VIDEO SECTION -->
    <?php if (!empty($recipe['video_url'])): ?>
        <section class="video-section">
            <h2>🎥 Cooking Video</h2>
            <div class="video-wrapper">
                <iframe 
                    src="https://www.youtube.com/embed/<?= extractYouTubeID($recipe['video_url']) ?>" 
                    frameborder="0" 
                    allowfullscreen>
                </iframe>
                
            </div>
        </section>
    <?php endif; ?>

</div>

<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
</body>
</html>
