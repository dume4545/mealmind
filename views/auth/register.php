<?php
session_start();
ob_start();

require_once '../../app/config/database.php';
require_once '../../app/controllers/AuthController.php';

$db = (new Database())->connect();
$auth = new AuthController($db);

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name && $email && $password) {

        // 1️⃣ Register user
        $registered = $auth->register([
            'name' => $name,
            'email' => $email,
            'password' => $password
        ]);

        if ($registered) {
            // 2️⃣ Auto-login user
            $auth->login($email, $password);

            // 3️⃣ Redirect to home/dashboard
            header('Location: /mealmind/public/home.php');
            exit;
        } else {
            $error = 'Registration failed. Email may already exist.';
        }
    } else {
        $error = 'All fields are required.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="icon" href="/mealmind/public/assets/images/favicon.svg">
    <title>Register | MealMind</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/mealmind/public/assets/css/style.css">
</head>
<body>

<div class="auth-wrapper">
    <div class="card auth-card shadow-sm">
   <h2 class="text-center mb-2"><strong>🍽 MealMind</strong></h2>
        <p class="text-center text-muted mb-4">
            Register and Start planning meals smarter
        </p>

        <?php if ($error): ?>
            <div class="alert alert-danger text-center">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" novalidate>
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input
                    type="text"
                    name="name"
                    class="form-control"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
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
                Create Account
            </button>
        </form>

        <p class="text-center mt-3 text-muted">
            Already have an account?
            <a href="/mealmind/views/auth/login.php">Login</a>
        </p>

    </div>
</div>

<?php ob_end_flush(); ?>
</body>
</html>
