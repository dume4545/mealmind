<?php

class Recipe
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Create recipe (image + video optional)
     */
    public function create(array $data): bool
    {
        $sql = "INSERT INTO recipes 
                (user_id, title, category, difficulty, prep_time, ingredients, instructions, image, video_url)
                VALUES 
                (:user_id, :title, :category, :difficulty, :prep_time, :ingredients, :instructions, :image, :video_url)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'user_id'      => $data['user_id'],
            'title'        => $data['title'],
            'category'     => $data['category'],
            'difficulty'   => $data['difficulty'],
            'prep_time'    => $data['prep_time'],
            'ingredients'  => $data['ingredients'],
            'instructions' => $data['instructions'],
            'image'        => $data['image'] ?? null,
            'video_url'    => $data['video_url'] ?? null
        ]);
    }

    public function getAllByUser(int $user_id): array
    {
        $sql = "SELECT * FROM recipes WHERE user_id = :id ORDER BY created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $user_id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

  public function getAllPublic()
{
    $sql = "
        SELECT * FROM recipes
        ORDER BY
            CASE
                WHEN LOWER(title) LIKE '%nigerian jollof rice%' THEN 0
                WHEN LOWER(title) LIKE '%rice%' THEN 1
                WHEN LOWER(title) LIKE '%soup%' THEN 2
                ELSE 3
            END,
            CASE
                WHEN LOWER(title) LIKE '%jollof rice%' THEN 0
                ELSE 1
            END,
            created_at DESC
    ";

    $stmt = $this->db->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM recipes WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }
public function searchPublic($search)
{
    $sql = "
        SELECT * FROM recipes
        WHERE title LIKE :search
           OR category LIKE :search
           OR ingredients LIKE :search
        ORDER BY
            CASE
                WHEN LOWER(title) LIKE '%nigerian jollof rice%' THEN 0
                WHEN LOWER(title) LIKE '%rice%' THEN 1
                WHEN LOWER(title) LIKE '%soup%' THEN 2
                ELSE 3
            END,
            CASE
                WHEN LOWER(title) LIKE '%jollof rice%' THEN 0
                ELSE 1
            END,
            created_at DESC
    ";

    $stmt = $this->db->prepare($sql);

    $searchTerm = "%$search%";
    $stmt->bindParam(':search', $searchTerm);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}
