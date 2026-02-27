<?php

class SavedRecipe
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function save(int $user_id, int $recipe_id): bool
    {
        $sql = "INSERT IGNORE INTO saved_recipes (user_id, recipe_id)
                VALUES (:user_id, :recipe_id)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'user_id' => $user_id,
            'recipe_id' => $recipe_id
        ]);
    }

    public function unsave(int $user_id, int $recipe_id): bool
    {
        $sql = "DELETE FROM saved_recipes
                WHERE user_id = :user_id AND recipe_id = :recipe_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'user_id' => $user_id,
            'recipe_id' => $recipe_id
        ]);
    }

    public function isSaved(int $user_id, int $recipe_id): bool
    {
        $sql = "SELECT id FROM saved_recipes
                WHERE user_id = :user_id AND recipe_id = :recipe_id";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'user_id' => $user_id,
            'recipe_id' => $recipe_id
        ]);

        return $stmt->fetch() ? true : false;
    }

    public function getUserSavedRecipes(int $user_id): array
    {
        $sql = "SELECT r.*
                FROM saved_recipes s
                JOIN recipes r ON s.recipe_id = r.id
                WHERE s.user_id = :user_id
                ORDER BY s.created_at DESC";

        $stmt = $this->db->prepare($sql);

        $stmt->execute(['user_id' => $user_id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
