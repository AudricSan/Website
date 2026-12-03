<?php

namespace App\Support;

use Illuminate\Support\Facades\Hash;

class AdminCredentials
{
    private const DEFAULT_USER = 'admin';

    private const DEFAULT_PASSWORD = 'admin';

    /**
     * Identifiants actifs, par priorité : fichier enregistré depuis « Paramètres »,
     * puis variables d'environnement, puis identifiants de test (local uniquement).
     *
     * @return array{user: string, hash: string}|null
     */
    public static function current(): ?array
    {
        return self::fromFile() ?? self::fromConfig() ?? self::defaults();
    }

    public static function verify(string $user, string $password): bool
    {
        $current = self::current();

        if ($current === null) {
            return false;
        }

        $userMatches = hash_equals($current['user'], $user);
        $passwordMatches = Hash::check($password, $current['hash']);

        return $userMatches && $passwordMatches;
    }

    public static function usesDefaults(): bool
    {
        return self::fromFile() === null && self::fromConfig() === null && self::defaults() !== null;
    }

    public static function save(string $user, string $password): void
    {
        $path = (string) config('admin.credentials_file');

        if (! is_dir(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }

        file_put_contents(
            $path,
            json_encode(['user' => $user, 'hash' => Hash::make($password)], JSON_PRETTY_PRINT),
            LOCK_EX,
        );
    }

    /**
     * @return array{user: string, hash: string}|null
     */
    private static function fromFile(): ?array
    {
        $path = (string) config('admin.credentials_file');

        if (! is_file($path)) {
            return null;
        }

        $data = json_decode((string) file_get_contents($path), true);

        return self::normalize($data['user'] ?? null, $data['hash'] ?? null);
    }

    /**
     * @return array{user: string, hash: string}|null
     */
    private static function fromConfig(): ?array
    {
        return self::normalize(config('admin.user'), config('admin.password_hash'));
    }

    /**
     * @return array{user: string, hash: string}|null
     */
    private static function defaults(): ?array
    {
        if (! config('admin.default_enabled')) {
            return null;
        }

        return ['user' => self::DEFAULT_USER, 'hash' => Hash::make(self::DEFAULT_PASSWORD)];
    }

    /**
     * @return array{user: string, hash: string}|null
     */
    private static function normalize(mixed $user, mixed $hash): ?array
    {
        if (! is_string($user) || $user === '' || ! is_string($hash) || $hash === '') {
            return null;
        }

        return ['user' => $user, 'hash' => $hash];
    }
}
