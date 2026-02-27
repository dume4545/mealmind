<?php
session_start();
ob_start();

require_once '../../app/config/database.php';
require_once '../../app/controllers/AuthController.php';

$db = (new Database())->connect();
$auth = new AuthController($db);

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email !== '' && $password !== '') {
        if ($auth->login($email, $password)) {
            header('Location: /mealmind/public/home.php');
            exit;
        }
    }

    $error = 'Invalid email or password. Please try again.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="icon" href="/mealmind/public/assets/images/favicon.svg">
    <title>Login | MealMind</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/mealmind/public/assets/css/style.css">
</head>
<body>

<div class="auth-wrapper">
    <div class="card auth-card shadow-sm">
        <h2 class="text-center mb-2"><strong>🍽 MealMind</strong></h2>
        <p class="text-center text-muted mb-4">
            Login to continue managing your recipes
        </p>

        <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && $error): ?>
            <div class="alert alert-danger text-center">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" novalidate>
            <div class="mb-3">
                <label class="form-label">Email address</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="you@example.com"
                    value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    required
                >
            </div>

            <button type="submit" class="btn w-100">
                Login
            </button>
        </form>

        <p class="text-center mt-3 text-muted">
            Don’t have an account?
            <a href="/mealmind/views/auth/register.php">Sign up</a>
        </p>

    </div>
</div>

</body>
</html>
