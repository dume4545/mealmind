<?php
session_start();

require_once '../../app/config/database.php';
require_once '../../app/helpers/auth.php';

requireAuth();

$db = (new Database())->connect();

$user_id = $_SESSION['user_id'];

$data = json_decode(file_get_contents("php://input"), true);

$week_start = $data['week_start'];
$planner = $data['planner'];

foreach ($planner as $meal) {

    $sql = "INSERT INTO meal_plans
            (user_id, day, meal_type, meal_text, week_start)
            VALUES (:user_id, :day, :meal_type, :meal_text, :week_start)

            ON DUPLICATE KEY UPDATE
            meal_text = :meal_text_update";

    $stmt = $db->prepare($sql);

    $stmt->execute([
        'user_id' => $user_id,
        'day' => $meal['day'],
        'meal_type' => $meal['meal_type'],
        'meal_text' => $meal['meal_text'],
        'week_start' => $week_start,
        'meal_text_update' => $meal['meal_text']
    ]);
}

echo json_encode([
    "success" => true
]);
