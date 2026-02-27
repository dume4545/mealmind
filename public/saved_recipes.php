<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

define('BASE_URL', '/mealmind/public');
require_once '../app/config/database.php';
require_once '../app/helpers/auth.php';

requireAuth();

$db = (new Database())->connect();

$user_id = $_SESSION['user_id'];

$query = "
SELECT r.*
FROM saved_recipes s
JOIN recipes r ON s.recipe_id = r.id
WHERE s.user_id = :user_id
ORDER BY s.created_at DESC
";

$stmt = $db->prepare($query);
$stmt->execute(['user_id' => $user_id]);
$recipes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <link rel="icon" href="/mealmind/public/assets/images/favicon.svg">
     <title>Saved Recipes</title>
     <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">


<style>

body{

    background:#f9fafb;
    margin:0;
}

/* Header */
.page-header{
    background:#4f46e5;
    color:white;
    padding:20px;
}

.page-header h1{
    margin:0;
}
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

/* Grid */
.recipes-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(280px,1fr));
    gap:20px;
    padding:20px;
}

/* Card */
.recipe-card{
    background:white;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
    overflow:hidden;
    position:relative;
}

/* Image */
.recipe-card img{
    width:100%;
    height:180px;
    object-fit:cover;
}

/* Content */
.recipe-content{
    padding:15px;
}

.recipe-title{
    font-size:18px;
    font-weight:bold;
    margin-bottom:5px;
}

.recipe-meta{
    color:#6b7280;
    font-size:14px;
}

/* Heart button */
.save-btn{
    position:absolute;
    top:10px;
    right:10px;
    background:white;
    border:none;
    border-radius:50%;
    width:40px;
    height:40px;
    cursor:pointer;
    font-size:20px;
    box-shadow:0 2px 6px rgba(0,0,0,0.2);
}

.save-btn.saved{
    color:red;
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
/* Alert */
.alert{
    position:fixed;
    top:20px;
    right:20px;
    background:#4f46e5;
    color:white;
    padding:12px 18px;
    border-radius:8px;
    display:none;
}

.empty{
    padding:40px;
    text-align:center;
    color:#6b7280;
}
.navbar a.logout {
            color: #ef4444;
        }
      

</style>

</head>
<body>

<!-- Navbar -->
<div class="navbar">
   <a><strong>Saved recipes</strong></a>
    <div>
        <a href="/mealmind/public/home.php">Home</a>
        <a href="/mealmind/views/dashboard.php">Dashboard</a>
        <a href="/mealmind/views/planner/index.php">Planner</a>
        <a href="/mealmind/public/logout.php" class="logout">Logout</a>
    </div>
</div>


<div class="alert" id="alertBox"></div>

<div class="recipes-grid" id="recipesGrid">

<?php if(empty($recipes)): ?>

<div class="empty">
No saved recipes yet.
</div>

<?php else: ?>

<?php foreach($recipes as $recipe): ?>

<div class="recipe-card" id="recipe-<?= $recipe['id'] ?>">

    <button class="save-btn saved"
        onclick="toggleSave(<?= $recipe['id'] ?>, this)">
        ♥
    </button>
<img src="<?= BASE_URL ?>/assets/images/recipes/<?= htmlspecialchars($recipe['image']) ?>">

    <div class="recipe-content">

        <div class="recipe-title">
            <?= htmlspecialchars($recipe['title']) ?>
        </div>

        <div class="recipe-meta">
            <?= $recipe['category'] ?> • <?= $recipe['difficulty'] ?>
            <p>⏱ <?= substr($recipe['prep_time'], 0, 5) ?> mins</p> 

        </div>

    </div>

                            <a href="/mealmind/views/recipes/recipes_show.php?id=<?= $recipe['id'] ?>" class="btn">
                                View Recipe →
                            </a>
</div>

<?php endforeach; ?>
<?php endif; ?>

</div>

<script>

function showAlert(message)
{
    const alertBox = document.getElementById("alertBox");

    alertBox.innerText = message;
    alertBox.style.display = "block";

    setTimeout(()=>{
        alertBox.style.display="none";
    },2000);
}

function toggleSave(recipeId, btn)
{
    fetch('/mealmind/public/api/toggle_save_recipe.php', {

        method:'POST',
        headers:{
            'Content-Type':'application/x-www-form-urlencoded'
        },

        body:'recipe_id='+recipeId

    })
    .then(res=>res.json())
    .then(data=>{

        if(data.removed)
        {
            document.getElementById('recipe-'+recipeId).remove();

            showAlert("Recipe removed from saved recipes");
        }

    });
}

</script>

</body>
</html>