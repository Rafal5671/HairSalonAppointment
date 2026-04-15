<?php

namespace App\Auth;

class JWT
{
    private static function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private static function base64UrlDecode(string $data): string
    {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $data .= str_repeat('=', 4 - $remainder);
        }
        return base64_decode(strtr($data, '-_', '+/'));
    }

    public static function encode(array $payload, string $secret): string
    {
        $header = self::base64UrlEncode(json_encode([
            'alg' => 'HS256',
            'typ' => 'JWT',
        ]));

        $payload = self::base64UrlEncode(json_encode($payload));

        $signature = self::base64UrlEncode(
            hash_hmac('sha256', "$header.$payload", $secret, true)
        );

        return "$header.$payload.$signature";
    }

    public static function decode(string $token, string $secret): array
    {
        $parts = explode('.', $token);

        if (count($parts) !== 3) {
            throw new \RuntimeException('Nieprawidłowy format tokenu');
        }

        [$header, $payload, $signature] = $parts;

        $expected = self::base64UrlEncode(
            hash_hmac('sha256', "$header.$payload", $secret, true)
        );

        if (!hash_equals($expected, $signature)) {
            throw new \RuntimeException('Nieprawidłowy podpis tokenu');
        }

        $data = json_decode(self::base64UrlDecode($payload), true);

        if (!is_array($data)) {
            throw new \RuntimeException('Nie można zdekodować payload');
        }

        if (isset($data['exp']) && $data['exp'] < time()) {
            throw new \RuntimeException('Token wygasł');
        }

        if (isset($data['nbf']) && $data['nbf'] > time()) {
            throw new \RuntimeException('Token jeszcze nieaktywny');
        }

        return $data;
    }
}
