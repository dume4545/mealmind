<?php
session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../../app/config/database.php';
require_once __DIR__ . '/../../app/helpers/auth.php';

requireAuth();

$db = (new Database())->connect();

$user_id = $_SESSION['user_id'];

$week_start = $_GET['week_start'] ?? null;

if (!$week_start) {
    die("Week not specified.");
}

/**
 * Fetch planner data
 */
$sql = "SELECT day, meal_type, meal_text
        FROM meal_plans
        WHERE user_id = :user_id
        AND week_start = :week_start
        ORDER BY FIELD(day,'Mon','Tue','Wed','Thu','Fri','Sat','Sun'),
                 FIELD(meal_type,'Breakfast','Lunch','Dinner')";

$stmt = $db->prepare($sql);
$stmt->execute([
    'user_id' => $user_id,
    'week_start' => $week_start
]);

$plans = $stmt->fetchAll(PDO::FETCH_ASSOC);

/**
 * Organize into grid
 */
$days = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
$meals = ['Breakfast','Lunch','Dinner'];

$grid = [];

foreach ($days as $day) {
    foreach ($meals as $meal) {
        $grid[$day][$meal] = '';
    }
}

foreach ($plans as $plan) {
    $grid[$plan['day']][$plan['meal_type']] = $plan['meal_text'];
}


/**
 * Excel headers
 */
$filename = "MealMind_Planner_" . $week_start . ".xls";

header("Content-Type: application/vnd.ms-excel; charset=UTF-8");

header("Content-Disposition: attachment; filename=\"$filename\"");
header("Pragma: no-cache");
header("Expires: 0");
echo "\xEF\xBB\xBF"; // UTF-8 BOM


/**
 * Output Excel table
 */
echo "<table border='1'>";

echo "<tr>
        <th>Day</th>
        <th>Breakfast</th>
        <th>Lunch</th>
        <th>Dinner</th>
      </tr>";

foreach ($days as $day) {

    echo "<tr>";

    echo "<td><strong>$day</strong></td>";

    foreach ($meals as $meal) {

        $value = htmlspecialchars($grid[$day][$meal]);

        echo "<td>$value</td>";
    }

    echo "</tr>";
}

echo "</table>";
