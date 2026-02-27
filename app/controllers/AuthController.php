<?php

require_once __DIR__ . '/../models/User.php';

class AuthController {
    private User $user;

    public function __construct(PDO $db) {
        $this->user = new User($db);
    }

    public function register(array $data): bool {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        return $this->user->create($data);
    }

    public function login(string $email, string $password): bool {
        $user = $this->user->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            return false;
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        return true;
    }
}
