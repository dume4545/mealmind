<?php
session_start();

header('Content-Type: application/json');

require_once __DIR__ . '/../../app/config/database.php';
require_once __DIR__ . '/../../app/helpers/auth.php';


requireAuth();

try {

    $db = (new Database())->connect();

    $user_id = $_SESSION['user_id'];

    $data = json_decode(file_get_contents("php://input"), true);

    if (!$data) {
        echo json_encode([
            'success' => false,
            'error' => 'No data received'
        ]);
        exit;
    }

    $sql = "INSERT INTO meal_plans
            (user_id, week_start, day, meal_type, meal_text)
            VALUES
            (:user_id, :week_start, :day, :meal_type, :meal_text)

            ON DUPLICATE KEY UPDATE
            meal_text = VALUES(meal_text)";

    $stmt = $db->prepare($sql);

    $stmt->execute([
        ':user_id' => $user_id,
        ':week_start' => $data['week_start'],
        ':day' => $data['day'],
        ':meal_type' => $data['meal_type'],
        ':meal_text' => $data['meal_text']
    ]);

    echo json_encode([
        'success' => true
    ]);

} catch (PDOException $e) {

    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);

}
