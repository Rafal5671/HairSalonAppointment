<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use App\Router\Router;
use App\Controllers\AuthController;
use App\Controllers\BookingController;
use App\Controllers\ServiceController;
use App\Controllers\StaffController;
use App\Controllers\AdminController;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->safeLoad();

$origin = $_SERVER['HTTP_ORIGIN'] ?? '*';
header("Access-Control-Allow-Origin: $origin");
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Credentials: true');
header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$router = new Router();

// --- Auth ---
$router->post('/api/auth/register', fn() => (new AuthController())->register());
$router->post('/api/auth/login', fn() => (new AuthController())->login());
$router->get('/api/auth/me', fn() => (new AuthController())->me());

// --- Services ---
$router->get('/api/services', fn() => (new ServiceController())->index());
$router->post('/api/services', fn() => (new ServiceController())->store());
$router->put('/api/services/{id}', fn($p) => (new ServiceController())->update($p));
$router->delete('/api/services/{id}', fn($p) => (new ServiceController())->destroy($p));

// --- Staff ---
$router->get('/api/staff', fn() => (new StaffController())->index());
$router->get('/api/staff/{id}', fn($p) => (new StaffController())->show($p));
$router->post('/api/staff', fn() => (new StaffController())->store());
$router->delete('/api/staff/{id}', fn($p) => (new StaffController())->destroy($p));

// --- Bookings ---
$router->get('/api/bookings', fn() => (new BookingController())->index());
$router->get('/api/bookings/{id}', fn($p) => (new BookingController())->show($p));
$router->post('/api/bookings', fn() => (new BookingController())->store());
$router->patch('/api/bookings/{id}/status', fn($p) => (new BookingController())->updateStatus($p));
$router->delete('/api/bookings/{id}', fn($p) => (new BookingController())->cancel($p));
$router->get('/api/slots', fn() => (new BookingController())->availableSlots());

// --- Admin ---
$router->get('/api/admin/stats', fn() => (new AdminController())->stats());
$router->get('/api/admin/users', fn() => (new AdminController())->users());

$router->dispatch();
