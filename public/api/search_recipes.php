<?php
session_start();
require_once '../app/config/database.php';
require_once '../app/helpers/auth.php';

requireAuth();

$db = (new Database())->connect();

$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    $stmt = $db->prepare("
        SELECT id, title 
        FROM recipes 
        WHERE title LIKE :search 
        ORDER BY title ASC
        LIMIT 50
    ");
    $stmt->execute([':search' => "%$search%"]);
} else {
    $stmt = $db->query("
        SELECT id, title 
        FROM recipes 
        ORDER BY created_at DESC 
        LIMIT 50
    ");
}

$recipes = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($recipes);
