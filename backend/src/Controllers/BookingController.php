<?php

namespace App\Controllers;

use App\Database\Database;
use App\Middleware\AuthMiddleware;

class BookingController
{
    public function index(): void
    {
        $user = AuthMiddleware::verify();
        $db = Database::connect();

        if ($user['role'] === 'admin') {
            $stmt = $db->query("
                SELECT b.*, u.name AS client_name, u.email AS client_email,
                       s.name AS service_name, st.name AS staff_name,
                       s.price, s.duration_min
                FROM bookings b
                LEFT JOIN users    u  ON b.user_id    = u.id
                LEFT JOIN services s  ON b.service_id = s.id
                LEFT JOIN staff    st ON b.staff_id   = st.id
                ORDER BY b.date DESC, b.start_time DESC
            ");
        } else {
            $stmt = $db->prepare("
                SELECT b.*, s.name AS service_name, st.name AS staff_name,
                       s.price, s.duration_min
                FROM bookings b
                LEFT JOIN services s  ON b.service_id = s.id
                LEFT JOIN staff    st ON b.staff_id   = st.id
                WHERE b.user_id = ?
                ORDER BY b.date DESC, b.start_time DESC
            ");
            $stmt->execute([$user['id']]);
        }

        echo json_encode($stmt->fetchAll());
    }

    public function show(array $params): void
    {
        $user = AuthMiddleware::verify();
        $db = Database::connect();

        $stmt = $db->prepare("
            SELECT b.*, s.name AS service_name, s.price, s.duration_min,
                   st.name AS staff_name, u.name AS client_name, u.email AS client_email
            FROM bookings b
            LEFT JOIN services s  ON b.service_id = s.id
            LEFT JOIN staff    st ON b.staff_id   = st.id
            LEFT JOIN users    u  ON b.user_id    = u.id
            WHERE b.id = ?
        ");
        $stmt->execute([$params['id']]);
        $booking = $stmt->fetch();

        if (!$booking) {
            http_response_code(404);
            echo json_encode(['error' => 'Rezerwacja nie znaleziona']);
            return;
        }

        if ($user['role'] !== 'admin' && $booking['user_id'] != $user['id']) {
            http_response_code(403);
            echo json_encode(['error' => 'Brak dostępu']);
            return;
        }

        echo json_encode($booking);
    }

    public function store(): void
    {
        $user = AuthMiddleware::verify();
        $data = json_decode(file_get_contents('php://input'), true);

        $serviceId = $data['service_id'] ?? null;
        $staffId = $data['staff_id'] ?? null;
        $date = $data['date'] ?? null;
        $startTime = $data['start_time'] ?? null;
        $notes = $data['notes'] ?? null;

        if (!$serviceId || !$staffId || !$date || !$startTime) {
            http_response_code(422);
            echo json_encode(['error' => 'Wymagane pola: service_id, staff_id, date, start_time']);
            return;
        }

        $db = Database::connect();

        $stmt = $db->prepare('SELECT duration_min FROM services WHERE id = ? AND active = TRUE');
        $stmt->execute([$serviceId]);
        $service = $stmt->fetch();
        if (!$service) {
            http_response_code(404);
            echo json_encode(['error' => 'Usługa nie istnieje']);
            return;
        }

        $endTime = date('H:i', strtotime($startTime) + $service['duration_min'] * 60);

        $stmt = $db->prepare("
            SELECT id FROM bookings
            WHERE staff_id = ? AND date = ? AND status != 'cancelled'
            AND start_time < ? AND end_time > ?
        ");
        $stmt->execute([$staffId, $date, $endTime, $startTime]);
        if ($stmt->fetch()) {
            http_response_code(409);
            echo json_encode(['error' => 'Ten termin jest już zajęty']);
            return;
        }

        $stmt = $db->prepare("
            INSERT INTO bookings (user_id, service_id, staff_id, date, start_time, end_time, notes)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$user['id'], $serviceId, $staffId, $date, $startTime, $endTime, $notes]);

        $bookingId = $db->lastInsertId();
        $stmt = $db->prepare('SELECT * FROM bookings WHERE id = ?');
        $stmt->execute([$bookingId]);
        $booking = $stmt->fetch();

        http_response_code(201);
        echo json_encode($booking);
    }
    public function updateStatus(array $params): void
    {
        AuthMiddleware::requireAdmin();
        $data = json_decode(file_get_contents('php://input'), true);
        $status = $data['status'] ?? null;

        $allowed = ['pending', 'confirmed', 'cancelled', 'completed'];
        if (!in_array($status, $allowed)) {
            http_response_code(422);
            echo json_encode(['error' => 'Nieprawidłowy status']);
            return;
        }

        $db = Database::connect();
        $stmt = $db->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        $stmt->execute([$status, $params['id']]);

        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode(['error' => 'Rezerwacja nie znaleziona']);
            return;
        }

        $stmt = $db->prepare('SELECT * FROM bookings WHERE id = ?');
        $stmt->execute([$params['id']]);
        echo json_encode($stmt->fetch());
    }

    public function cancel(array $params): void
    {
        $user = AuthMiddleware::verify();
        $db = Database::connect();

        $stmt = $db->prepare('SELECT * FROM bookings WHERE id = ?');
        $stmt->execute([$params['id']]);
        $booking = $stmt->fetch();

        if (!$booking) {
            http_response_code(404);
            echo json_encode(['error' => 'Rezerwacja nie znaleziona']);
            return;
        }

        if ($user['role'] !== 'admin' && $booking['user_id'] != $user['id']) {
            http_response_code(403);
            echo json_encode(['error' => 'Brak dostępu']);
            return;
        }

        $stmt = $db->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ?");
        $stmt->execute([$params['id']]);

        echo json_encode(['message' => 'Rezerwacja anulowana']);
    }

    public function availableSlots(): void
    {
        $staffId = $_GET['staff_id'] ?? null;
        $serviceId = $_GET['service_id'] ?? null;
        $date = $_GET['date'] ?? null;

        if (!$staffId || !$serviceId || !$date) {
            http_response_code(422);
            echo json_encode(['error' => 'Wymagane parametry: staff_id, service_id, date']);
            return;
        }

        $db = Database::connect();

        $stmt = $db->prepare('SELECT duration_min FROM services WHERE id = ?');
        $stmt->execute([$serviceId]);
        $service = $stmt->fetch();
        if (!$service) {
            echo json_encode([]);
            return;
        }
        $duration = $service['duration_min'];

        $dayOfWeek = (int) date('N', strtotime($date)) - 1;

        $stmt = $db->prepare('SELECT start_time, end_time FROM staff_hours WHERE staff_id = ? AND day_of_week = ?');
        $stmt->execute([$staffId, $dayOfWeek]);
        $hours = $stmt->fetch();

        if (!$hours) {
            echo json_encode([]);
            return;
        }

        $stmt = $db->prepare("
            SELECT start_time, end_time FROM bookings
            WHERE staff_id = ? AND date = ? AND status != 'cancelled'
        ");
        $stmt->execute([$staffId, $date]);
        $takenSlots = $stmt->fetchAll();

        $slots = [];
        $current = strtotime($date . ' ' . $hours['start_time']);
        $workEnd = strtotime($date . ' ' . $hours['end_time']);

        while ($current + $duration * 60 <= $workEnd) {
            $slotStart = date('H:i', $current);
            $slotEnd = date('H:i', $current + $duration * 60);

            $isTaken = false;
            foreach ($takenSlots as $taken) {
                $takenStart = strtotime($date . ' ' . $taken['start_time']);
                $takenEnd = strtotime($date . ' ' . $taken['end_time']);
                if ($current < $takenEnd && ($current + $duration * 60) > $takenStart) {
                    $isTaken = true;
                    break;
                }
            }

            if (!$isTaken) {
                $slots[] = ['start' => $slotStart, 'end' => $slotEnd];
            }

            $current += 30 * 60;
        }

        echo json_encode($slots);
    }
}