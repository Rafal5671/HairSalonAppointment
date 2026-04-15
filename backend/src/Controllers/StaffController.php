<?php

namespace App\Controllers;

use App\Database\Database;
use App\Middleware\AuthMiddleware;

class StaffController
{
    public function index(): void
    {
        $db = Database::connect();

        $staffStmt = $db->query("SELECT * FROM staff WHERE active = TRUE ORDER BY name");
        $staffList = $staffStmt->fetchAll();

        if (empty($staffList)) {
            echo json_encode([]);
            return;
        }

        $ids = implode(',', array_column($staffList, 'id'));
        $hoursStmt = $db->query("
            SELECT staff_id, day_of_week, start_time, end_time
            FROM staff_hours
            WHERE staff_id IN ($ids)
            ORDER BY staff_id, day_of_week
        ");
        $allHours = $hoursStmt->fetchAll();

        $hoursByStaff = [];
        foreach ($allHours as $row) {
            $hoursByStaff[$row['staff_id']][] = [
                'day' => $row['day_of_week'],
                'start' => $row['start_time'],
                'end' => $row['end_time'],
            ];
        }

        foreach ($staffList as &$staff) {
            $staff['hours'] = $hoursByStaff[$staff['id']] ?? null;
        }
        unset($staff);

        echo json_encode($staffList);
    }

    public function show(array $params): void
    {
        $db = Database::connect();
        $stmt = $db->prepare("SELECT * FROM staff WHERE id = ? AND active = TRUE");
        $stmt->execute([$params['id']]);
        $staff = $stmt->fetch();
        if (!$staff) {
            http_response_code(404);
            echo json_encode(['error' => 'Pracownik nie znaleziony']);
            return;
        }
        echo json_encode($staff);
    }

    public function store(): void
    {
        AuthMiddleware::requireAdmin();
        $data = json_decode(file_get_contents('php://input'), true);
        $name = trim($data['name'] ?? '');
        $bio = trim($data['bio'] ?? '');

        if (!$name) {
            http_response_code(422);
            echo json_encode(['error' => 'Imię pracownika jest wymagane']);
            return;
        }

        $db = Database::connect();
        $stmt = $db->prepare('INSERT INTO staff (name, bio) VALUES (?, ?)');
        $stmt->execute([$name, $bio]);

        $staffId = $db->lastInsertId();
        $stmt = $db->prepare('SELECT * FROM staff WHERE id = ?');
        $stmt->execute([$staffId]);

        http_response_code(201);
        echo json_encode($stmt->fetch());
    }

    public function destroy(array $params): void
    {
        AuthMiddleware::requireAdmin();
        $db = Database::connect();
        $stmt = $db->prepare('UPDATE staff SET active = FALSE WHERE id = ?');
        $stmt->execute([$params['id']]);
        echo json_encode(['message' => 'Pracownik usunięty']);
    }
}