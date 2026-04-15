<?php

namespace App\Controllers;

use App\Database\Database;
use App\Middleware\AuthMiddleware;

class AdminController
{
    public function stats(): void
    {
        AuthMiddleware::requireAdmin();
        $db = Database::connect();

        $today = date('Y-m-d');

        $totalBookings = $db->query("SELECT COUNT(*) FROM bookings")->fetchColumn();

        $todayBookings = $db->prepare("SELECT COUNT(*) FROM bookings WHERE date = ?");
        $todayBookings->execute([$today]);
        $todayCount = $todayBookings->fetchColumn();

        $pendingStmt = $db->query("SELECT COUNT(*) FROM bookings WHERE status = 'pending'");
        $pendingCount = $pendingStmt->fetchColumn();

        $revenueStmt = $db->query("
            SELECT COALESCE(SUM(s.price), 0)
            FROM bookings b
            JOIN services s ON b.service_id = s.id
            WHERE b.status = 'completed'
        ");
        $revenue = $revenueStmt->fetchColumn();

        $recentStmt = $db->query("
            SELECT b.id, b.date, b.start_time, b.status,
                   u.name AS client_name, s.name AS service_name, st.name AS staff_name
            FROM bookings b
            LEFT JOIN users    u  ON b.user_id    = u.id
            LEFT JOIN services s  ON b.service_id = s.id
            LEFT JOIN staff    st ON b.staff_id   = st.id
            ORDER BY b.created_at DESC
            LIMIT 10
        ");

        $popularStmt = $db->query("
            SELECT s.name, COUNT(b.id) AS total
            FROM bookings b
            JOIN services s ON b.service_id = s.id
            WHERE b.status != 'cancelled'
            GROUP BY s.id, s.name
            ORDER BY total DESC
            LIMIT 5
        ");

        echo json_encode([
            'total_bookings' => (int) $totalBookings,
            'today_bookings' => (int) $todayCount,
            'pending' => (int) $pendingCount,
            'revenue' => (float) $revenue,
            'recent_bookings' => $recentStmt->fetchAll(),
            'popular_services' => $popularStmt->fetchAll(),
        ]);
    }

    public function users(): void
    {
        AuthMiddleware::requireAdmin();
        $db = Database::connect();
        $stmt = $db->query("
            SELECT u.id, u.name, u.email, u.phone, u.role, u.created_at,
                   COUNT(b.id) AS bookings_count
            FROM users u
            LEFT JOIN bookings b ON b.user_id = u.id
            GROUP BY u.id, u.name, u.email, u.phone, u.role, u.created_at
            ORDER BY u.created_at DESC
        ");
        echo json_encode($stmt->fetchAll());
    }
}