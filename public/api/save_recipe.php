<?php
session_start();

require_once __DIR__ . '/../../app/config/database.php';
require_once __DIR__ . '/../../app/models/SavedRecipe.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$user_id = $_SESSION['user_id'];
$recipe_id = $data['recipe_id'] ?? null;

if (!$recipe_id) {
    echo json_encode(['success' => false]);
    exit;
}

$db = (new Database())->connect();
$model = new SavedRecipe($db);

$model->save($user_id, $recipe_id);

echo json_encode(['success' => true]);
