<?php
declare(strict_types=1);

final class User
{
    public function __construct(
        public readonly string $login,
        public readonly string $password = '',
        public readonly string $email = '',
        public readonly ?int $id = null,
        public readonly ?string $created = null,
    ) {
    }

    public static function validLogin(string $login): bool
    {
        return preg_match('/\A[a-z0-9_.-]{1,64}\z/i', $login) === 1;
    }

    public static function validPassword(string $password): bool
    {
        return $password !== '' && strlen($password) <= 72 && !str_contains($password, "\0");
    }
}
