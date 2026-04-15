<?php

namespace App\Controllers;

use App\Database\Database;
use App\Middleware\AuthMiddleware;

class AuthController
{
    public function register(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);

        $name = trim($data['name'] ?? '');
        $email = trim($data['email'] ?? '');
        $pass = $data['password'] ?? '';
        $phone = trim($data['phone'] ?? '');

        if (!$name || !$email || !$pass) {
            http_response_code(422);
            echo json_encode(['error' => 'Imię, email i hasło są wymagane']);
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(422);
            echo json_encode(['error' => 'Nieprawidłowy adres e-mail']);
            return;
        }

        if (strlen($pass) < 6) {
            http_response_code(422);
            echo json_encode(['error' => 'Hasło musi mieć minimum 6 znaków']);
            return;
        }

        $db = Database::connect();

        $stmt = $db->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            http_response_code(409);
            echo json_encode(['error' => 'Konto z tym e-mailem już istnieje']);
            return;
        }

        $hash = password_hash($pass, PASSWORD_BCRYPT);
        $stmt = $db->prepare(
            'INSERT INTO users (name, email, password, phone) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$name, $email, $hash, $phone ?: null]);

        $userId = $db->lastInsertId();
        $stmt = $db->prepare('SELECT id, name, email, role FROM users WHERE id = ?');
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        $token = AuthMiddleware::generateToken([
            'id' => $user['id'],
            'email' => $user['email'],
            'role' => $user['role'],
            'name' => $user['name'],
        ]);

        http_response_code(201);
        echo json_encode(['token' => $token, 'user' => $user]);
    }

    public function login(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);
        $email = trim($data['email'] ?? '');
        $pass = $data['password'] ?? '';

        if (!$email || !$pass) {
            http_response_code(422);
            echo json_encode(['error' => 'Email i hasło są wymagane']);
            return;
        }

        $db = Database::connect();
        $stmt = $db->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($pass, $user['password'])) {
            http_response_code(401);
            echo json_encode(['error' => 'Nieprawidłowy e-mail lub hasło']);
            return;
        }

        $token = AuthMiddleware::generateToken([
            'id' => $user['id'],
            'email' => $user['email'],
            'role' => $user['role'],
            'name' => $user['name'],
        ]);

        unset($user['password']);
        echo json_encode(['token' => $token, 'user' => $user]);
    }

    public function me(): void
    {
        $payload = AuthMiddleware::verify();
        $db = Database::connect();
        $stmt = $db->prepare('SELECT id, name, email, phone, role, created_at FROM users WHERE id = ?');
        $stmt->execute([$payload['id']]);
        $user = $stmt->fetch();

        if (!$user) {
            http_response_code(404);
            echo json_encode(['error' => 'Użytkownik nie znaleziony']);
            return;
        }

        echo json_encode($user);
    }
}