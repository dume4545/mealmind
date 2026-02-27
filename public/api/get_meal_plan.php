<?php
session_start();

require_once '../../app/config/database.php';
require_once '../../app/helpers/auth.php';

requireAuth();

$db = (new Database())->connect();

$user_id = $_SESSION['user_id'];

$week_start = $_GET['week_start'];

$sql = "SELECT day, meal_type, meal_text
        FROM meal_plans
        WHERE user_id = :user_id
        AND week_start = :week_start";

$stmt = $db->prepare($sql);

$stmt->execute([
    'user_id' => $user_id,
    'week_start' => $week_start
]);

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
