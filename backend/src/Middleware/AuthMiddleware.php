<?php

namespace App\Middleware;

use App\Auth\JWT;

class AuthMiddleware
{
    private static function secret(): string
    {
        return $_ENV['JWT_SECRET'];
    }

    public static function generateToken(array $payload): string
    {
        $payload['iat'] = time();
        $payload['exp'] = time() + (int) ($_ENV['JWT_TTL'] ?? 86400);
        return JWT::encode($payload, self::secret());
    }

    public static function verify(): array
    {
        $headers = getallheaders();
        $auth = $headers['Authorization'] ?? $headers['authorization'] ?? '';

        if (!str_starts_with($auth, 'Bearer ')) {
            http_response_code(401);
            echo json_encode(['error' => 'Brak tokenu autoryzacji']);
            exit;
        }

        $token = substr($auth, 7);

        try {
            return JWT::decode($token, self::secret());
        } catch (\RuntimeException $e) {
            http_response_code(401);
            echo json_encode(['error' => $e->getMessage()]);
            exit;
        }
    }

    public static function requireAdmin(): array
    {
        $user = self::verify();
        if (($user['role'] ?? '') !== 'admin') {
            http_response_code(403);
            echo json_encode(['error' => 'Brak uprawnień administratora']);
            exit;
        }
        return $user;
    }
}