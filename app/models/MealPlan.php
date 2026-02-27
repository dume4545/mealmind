<?php

class MealPlan {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function save(array $data): bool {
        $sql = "INSERT INTO meal_plans 
                (user_id, recipe_id, meal_date, meal_type)
                VALUES (:user_id, :recipe_id, :meal_date, :meal_type)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }
}
