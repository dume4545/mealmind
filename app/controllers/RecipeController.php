<?php

require_once __DIR__ . '/../models/Recipe.php';

class RecipeController {
    private Recipe $recipe;

    public function __construct(PDO $db) {
        $this->recipe = new Recipe($db);
    }

    public function store(array $data): bool {
        return $this->recipe->create($data);
    }
}
