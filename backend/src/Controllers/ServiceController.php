<?php

namespace App\Controllers;

use App\Database\Database;
use App\Middleware\AuthMiddleware;

class ServiceController
{
    public function index(): void
    {
        $db = Database::connect();
        $stmt = $db->query('SELECT * FROM services WHERE active = TRUE ORDER BY name');
        echo json_encode($stmt->fetchAll());
    }

    public function store(): void
    {
        AuthMiddleware::requireAdmin();
        $data = json_decode(file_get_contents('php://input'), true);

        $name = trim($data['name'] ?? '');
        $desc = trim($data['description'] ?? '');
        $duration = (int) ($data['duration_min'] ?? 30);
        $price = (float) ($data['price'] ?? 0);

        if (!$name || $price <= 0) {
            http_response_code(422);
            echo json_encode(['error' => 'Nazwa i cena są wymagane']);
            return;
        }

        $db = Database::connect();
        $stmt = $db->prepare(
            'INSERT INTO services (name, description, duration_min, price) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$name, $desc, $duration, $price]);

        $serviceId = $db->lastInsertId();
        $stmt = $db->prepare('SELECT * FROM services WHERE id = ?');
        $stmt->execute([$serviceId]);

        http_response_code(201);
        echo json_encode($stmt->fetch());
    }

    public function update(array $params): void
    {
        AuthMiddleware::requireAdmin();
        $data = json_decode(file_get_contents('php://input'), true);
        $db = Database::connect();

        $stmt = $db->prepare('SELECT * FROM services WHERE id = ?');
        $stmt->execute([$params['id']]);
        $service = $stmt->fetch();
        if (!$service) {
            http_response_code(404);
            echo json_encode(['error' => 'Usługa nie istnieje']);
            return;
        }

        $name = $data['name'] ?? $service['name'];
        $desc = $data['description'] ?? $service['description'];
        $duration = $data['duration_min'] ?? $service['duration_min'];
        $price = $data['price'] ?? $service['price'];
        $active = $data['active'] ?? $service['active'];

        $stmt = $db->prepare(
            'UPDATE services SET name = ?, description = ?, duration_min = ?, price = ?, active = ? WHERE id = ?'
        );
        $stmt->execute([$name, $desc, $duration, $price, $active ? 1 : 0, $params['id']]);

        $stmt = $db->prepare('SELECT * FROM services WHERE id = ?');
        $stmt->execute([$params['id']]);
        echo json_encode($stmt->fetch());
    }

    public function destroy(array $params): void
    {
        AuthMiddleware::requireAdmin();
        $db = Database::connect();
        $stmt = $db->prepare('UPDATE services SET active = FALSE WHERE id = ?');
        $stmt->execute([$params['id']]);
        echo json_encode(['message' => 'Usługa usunięta']);
    }
}