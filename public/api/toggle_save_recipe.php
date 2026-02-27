<?php

session_start();
require_once '../../app/config/database.php';

$db = (new Database())->connect();

$user_id = $_SESSION['user_id'];
$recipe_id = $_POST['recipe_id'];

/* Check if exists */
$check = $db->prepare("
SELECT id FROM saved_recipes
WHERE user_id = ? AND recipe_id = ?
");

$check->execute([$user_id,$recipe_id]);

if($check->rowCount()>0)
{
    /* Remove */
    $delete = $db->prepare("
    DELETE FROM saved_recipes
    WHERE user_id=? AND recipe_id=?
    ");

    $delete->execute([$user_id,$recipe_id]);

    echo json_encode([
        "removed"=>true
    ]);
}
else
{
    /* Add */
    $insert = $db->prepare("
    INSERT INTO saved_recipes(user_id,recipe_id)
    VALUES(?,?)
    ");

    $insert->execute([$user_id,$recipe_id]);

    echo json_encode([
        "added"=>true
    ]);
}