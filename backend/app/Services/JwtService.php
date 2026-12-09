<?php

namespace App\Services;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtService
{
    public const COOKIE = 'token';
    private const TTL = 3600;
    public const TTL_API = 604800;           

    private static ?array $user = null;

    private static function kunci(): string
    {
        $k = (string) env('jwt.secret');
        if (strlen($k) < 32) {
            throw new \RuntimeException('jwt.secret belum diatur di .env (minimal 32 karakter).');
        }

        return $k;
    }

    public function buat(array $user, int $ttl = self::TTL): string
    {
       $now = time();
       
       return JWT::encode(['sub' => (int) $user['id'], 'iat' => $now, 'exp' => $now + $ttl], self::kunci(), 'HS256');

    }

    // Mengembalikan payload, atau null kalau token rusak/kedaluwarsa
    public function verifikasi(string $token): ?array
    {
        try {
            return (array) JWT::decode($token, new Key(self::kunci(), 'HS256'));
        } catch (\Throwable $e) {
            return null;
        }
    }

    public static function opsiCookie(string $token): array
    {
        return [
            'name'     => self::COOKIE,
            'value'    => $token,
            'expire'   => self::TTL,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
            'secure'   => service('request')->isSecure(),
        ];
    }

    public static function setUser(array $user): void
    {
        self::$user = $user;
    }

    public static function user(): ?array
    {
        return self::$user;
    }
}