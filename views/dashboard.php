<?php
session_start();

require_once '../app/config/database.php';
require_once '../app/helpers/auth.php';
require_once '../app/models/SavedRecipe.php';

requireAuth();

/* CREATE DATABASE CONNECTION */
$db = (new Database())->connect();

/* NOW CREATE MODEL */
$model = new SavedRecipe($db);

/* FETCH SAVED RECIPES */
$savedRecipes = $model->getUserSavedRecipes($_SESSION['user_id']);

$userName = htmlspecialchars($_SESSION['user_name']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="icon" href="/mealmind/public/assets/images/favicon.svg">
    <title>Dashboard | MealMind</title>

    <style>
        :root {
            --primary: #4f46e5;
            --secondary: #22c55e;
            --bg: #f8fafc;
            --card: #ffffff;
            --text: #1f2937;
            --muted: #6b7280;
            --radius: 14px;
        }

        * {
            box-sizing: border-box;
            font-family: "Inter", system-ui, sans-serif;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
        }

        /* NAVBAR */
        .navbar {
            background: var(--card);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(0,0,0,.04);
        }

        .navbar a {
            text-decoration: none;
            color: var(--text);
            margin-left: 1.5rem;
            font-weight: 500;
        }

        .navbar a.logout {
            color: #ef4444;
        }

        /* LAYOUT */
        .container {
            max-width: 1200px;
            margin: 2.5rem auto;
            padding: 0 1.5rem;
        }

        h1 {
            font-size: 2rem;
            margin-bottom: .25rem;
        }

        .subtitle {
            color: var(--muted);
            margin-bottom: 2rem;
        }

        /* STATS */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: var(--card);
            padding: 1.5rem;
            border-radius: var(--radius);
            box-shadow: 0 8px 30px rgba(0,0,0,.05);
        }

        .stat-card h3 {
            font-size: 2rem;
            margin: 0;
            color: var(--primary);
        }

        .stat-card p {
            margin: .5rem 0 0;
            color: var(--muted);
        }

        /* ACTIONS */
        .actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .action-card {
            background: linear-gradient(135deg, var(--primary), #6366f1);
            color: white;
            padding: 2rem;
            border-radius: var(--radius);
            box-shadow: 0 12px 40px rgba(79,70,229,.35);
        }

        .action-card.secondary {
            background: linear-gradient(135deg, var(--secondary), #4ade80);
            box-shadow: 0 12px 40px rgba(34,197,94,.35);
        }

        .action-card h2 {
            margin-top: 0;
        }

        .action-card a {
            display: inline-block;
            margin-top: 1rem;
            padding: .7rem 1.2rem;
            background: rgba(255,255,255,.15);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
        }

        .action-card a:hover {
            background: rgba(255,255,255,.25);
        }

        /* RESPONSIVE */
        @media (max-width: 600px) {
            h1 {
                font-size: 1.6rem;
            }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <a href="/mealmind/public/home.php"> <strong>🍽 MealMind</strong></a>
    <div>
        <a href="/mealmind/public/home.php">Home</a>
        <a href="/mealmind/views/dashboard.php">Dashboard</a>
        <a href="/mealmind/views/planner/index.php">Planner</a>
        <a href="/mealmind/public/logout.php" class="logout">Logout</a>
    </div>
</div>

<!-- CONTENT -->
<div class="container">
    <h1>Welcome back, <?= $userName ?> 👋</h1>
    <p class="subtitle">Here’s a quick overview of your meal planning activity</p>

    <!-- STATS -->
    <!-- STATS -->
<div class="stats">

    <!-- Saved Recipes -->
    <div class="stat-card">
        <h3><?= count($savedRecipes) ?></h3>
        <p>Recipes Saved</p>
        <a href="/mealmind/public/saved_recipes.php"
           style="
           display:inline-block;
           margin-top:10px;
           color:#4f46e5;
           text-decoration:underline;
           font-weight:500;
           cursor:pointer;
           ">
           View
        </a>
    </div>

    <!-- Current Meal Plan -->
    <div class="stat-card">

        <h3>Current Meal Plan</h3>

        <p style="margin-top:10px;">
            Your weekly meals are ready.
        </p>
<?php
$monday = date('Y-m-d', strtotime('monday this week'));
?>

<p style="color:#6b7280; margin-top:5px;">
Week of <?= date('F j, Y', strtotime($monday)) ?>
</p>

        <a href="/mealmind/views/planner/editplan.php"
           style="
           display:inline-block;
           margin-top:10px;
           color:#4f46e5;
           text-decoration:underline;
           font-weight:500;
           cursor:pointer;
           ">
           Edit meal plan
        </a>

    </div>

</div>

    <!-- ACTIONS -->
    <div class="actions">
       
        <div class="action-card secondary">
            <h2>🗓 Weekly Planner</h2>
            <p>Plan your meals and stay consistent.</p>
            <a href="/mealmind/views/planner/index.php">Open Planner →</a>
        </div>
    </div>
</div>

</body>
</html>
