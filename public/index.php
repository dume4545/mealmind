<?php
/**
 * Public Landing Page
 * No sessions
 * No authentication
 * No database
 */

define('BASE_URL', '/mealmind/public');

/**
 * Add your food image filenames here
 */
$foodImages = [
    'Bouffet.jpg',
    'continental 1.png', 
    'egusi-soup-i.jpeg',
    'European.jpg',
    'Greens.jpg',
    'Huge brekkie.jpg',
    'Ofada.jpg',
    'Pepper soup.jpg',
    'Plantain and beans.jpg',
    'Suya.jpg'


];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="icon" href="/mealmind/public/assets/images/favicon.svg">
    <title>MealMind | Smart Meal Planning</title>

    <style>
        :root {
            --primary: #4f46e5;
            --secondary: #22c55e;
            --dark: #0f172a;
            --light: #f8fafc;
            --muted: #64748b;
            --radius: 14px;
        }

        * {
            box-sizing: border-box;
            font-family: "Inter", system-ui, sans-serif;
        }

        body {
            margin: 0;
            background: linear-gradient(135deg, #eef2ff, #f8fafc);
            color: var(--dark);
            overflow-x: hidden;
        }

        /* NAVBAR */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.2rem 2rem;
            background: white;
            box-shadow: 0 8px 30px rgba(0,0,0,.05);
            animation: slideDown .8s ease;
        }

        .navbar a {
            text-decoration: none;
            margin-left: 1.5rem;
            font-weight: 500;
            color: var(--dark);
            transition: color .3s ease;
        }

        .navbar a:hover {
            color: var(--primary);
        }

        .navbar .btn {
            padding: .55rem 1.1rem;
            border-radius: 8px;
            background: var(--primary);
            color: white;
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .navbar .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(79,70,229,.35);
        }

        /* HERO */
        .hero {
            max-width: 1100px;
            margin: 5rem auto;
            padding: 0 2rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }

        .hero-text {
            animation: fadeInLeft 1s ease;
        }

        .hero h1 {
            font-size: 3rem;
            line-height: 1.2;
            margin-bottom: 1rem;
        }

        .hero p {
            font-size: 1.1rem;
            color: var(--muted);
            margin-bottom: 2rem;
        }

        .hero-actions a {
            display: inline-block;
            margin-right: 1rem;
            padding: .8rem 1.6rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 500;
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .hero-actions .primary {
            background: var(--primary);
            color: white;
        }

        .hero-actions .secondary {
            background: white;
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .hero-actions a:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 35px rgba(0,0,0,.15);
        }

        /* FOOD SLIDESHOW */
        .food-slider {
            position: relative;
            width: 100%;
            max-width: 420px;
            height: 420px;
            border-radius: 50%;
            overflow: hidden;
            margin: auto;
            box-shadow: 0 30px 80px rgba(0,0,0,.15);
            animation: fadeInRight 1s ease;
        }

        .food-slider img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0;
            transition: opacity 1s ease, transform 1s ease;
        }

        .food-slider img.active {
            opacity: 1;
            transform: scale(1.05);
        }

        /* FEATURES */
        .features {
            background: white;
            padding: 5rem 2rem;
        }

        .features-grid {
            max-width: 1100px;
            margin: auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            padding: 2rem;
            border-radius: var(--radius);
            box-shadow: 0 10px 30px rgba(0,0,0,.05);
            transition: transform .3s ease, box-shadow .3s ease;
        }

        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 45px rgba(0,0,0,.12);
        }

        .feature-card h3 {
            margin-top: 0;
        }
 footer {
            background: #0f172a;
            color: #cbd5f5;
            padding: 3rem 2rem;
        }

        .footer-container {
            max-width: 1100px;
            margin: auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
        }

        footer h4 {
            color: white;
            margin-bottom: 1rem;
        }

        footer a {
            color: #cbd5f5;
            text-decoration: none;
            display: block;
            margin-bottom: .5rem;
            font-size: .95rem;
        }

        footer a:hover {
            color: white;
        }

        .footer-bottom {
            text-align: center;
            margin-top: 2rem;
            font-size: .9rem;
            color: #94a3b8;
        }
        /* ANIMATIONS */
        @keyframes slideDown {
            from { transform: translateY(-30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        @keyframes fadeInLeft {
            from { transform: translateX(-40px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes fadeInRight {
            from { transform: translateX(40px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .hero {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .hero-actions a {
                margin-bottom: 1rem;
            }

            .food-slider {
                margin-top: 2rem;
            }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <strong>🍽 MealMind</strong>
    <div>
        <a href="/mealmind/views/auth/login.php">Login</a>
        <a href="/mealmind/views/auth/register.php" class="btn">Sign Up</a>
    </div>
</nav>


<section class="hero">
    <div class="hero-text">
        <h1>Plan meals smarter.<br>Eat better every day.</h1>
        <p>
            MealMind helps you organize recipes, plan meals, and stay consistent
            all in one simple, powerful app.
        </p>

        <div class="hero-actions">
            <a href="/mealmind/views/auth/login.php" class="primary">Get Started</a>
            <a href="/mealmind/views/auth/login.php" class="secondary">Explore Features</a>
        </div>
    </div>

    
    <div class="food-slider">
        <?php foreach ($foodImages as $index => $image): ?>
            <img 
                src="<?= BASE_URL ?>/assets/images/carousel images/<?= htmlspecialchars($image) ?>" 
                alt="Delicious food" 
                class="<?= $index === 0 ? 'active' : '' ?>">
        <?php endforeach; ?>
    </div>
</section>

<!-- FEATURES -->
<section class="features">
    <div class="features-grid">
        <div class="feature-card">
            <h3>📖 Recipe Manager</h3>
            <p>Save, organize, and discover recipes in one place.</p>
        </div>

        <div class="feature-card">
            <h3>🗓 Meal Planner</h3>
            <p>Plan your meals weekly and stay on track effortlessly.</p>
        </div>

        <div class="feature-card">
            <h3>🎯 Smart Choices</h3>
            <p>Make healthier and consistent food decisions.</p>
        </div>
    </div>
</section>
<footer>
    <div class="footer-container">
        <div>
            <h4>MealMind</h4>
            <p>Smarter meal planning for a healthier lifestyle.</p>
        </div>

        <div>
            <h4>Product</h4>
            <a href="#">Features</a>
            <a href="#">Pricing</a>
            <a href="#">Updates</a>
        </div>

        <div>
            <h4>Company</h4>
            <a href="#">About Us</a>
            <a href="#">Careers</a>
            <a href="#">Contact</a>
        </div>

        <div>
            <h4>Support</h4>
            <a href="#">Help Center</a>
            <a href="#">Terms of Service</a>
            <a href="#">Privacy Policy</a>
        </div>
    </div>

    <div class="footer-bottom">
        © <?= date('Y') ?> MealMind. All rights reserved.
    </div>
</footer>

<script>
    const slides = document.querySelectorAll('.food-slider img');
    let currentSlide = 0;

    setInterval(() => {
        slides[currentSlide].classList.remove('active');
        currentSlide = (currentSlide + 1) % slides.length;
        slides[currentSlide].classList.add('active');
    }, 3000);
</script>

</body>
</html>
