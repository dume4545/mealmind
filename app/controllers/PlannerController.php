<?php

require_once __DIR__ . '/../models/MealPlan.php';

class PlannerController {
    private MealPlan $plan;

    public function __construct(PDO $db) {
        $this->plan = new MealPlan($db);
    }

    public function save(array $data): bool {
        return $this->plan->save($data);
    }
}
