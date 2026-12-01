<?php

namespace App\Auth;

use Illuminate\Auth\GenericUser;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

/** Usuario configurado en PHP y token de "Recordarme" guardado en cache de archivos. */
class AdminUserProvider implements UserProvider
{
    private function username(): string
    {
        return (string) config('mja.username');
    }

    private function tokenKey(): string
    {
        return 'mja.remember.'.hash('sha256', $this->username().':'.config('mja.password_hash'));
    }

    private function user(): GenericUser
    {
        return new GenericUser([
            'id' => $this->username(),
            'username' => $this->username(),
            'name' => (string) config('mja.name'),
            'password' => (string) config('mja.password_hash'),
            'remember_token' => Cache::store('file')->get($this->tokenKey()),
        ]);
    }

    public function retrieveById($identifier): ?Authenticatable
    {
        return hash_equals($this->username(), (string) $identifier) ? $this->user() : null;
    }

    public function retrieveByToken($identifier, $token): ?Authenticatable
    {
        $user = $this->retrieveById($identifier);
        $stored = $user?->getRememberToken();
        return is_string($stored) && $stored !== '' && hash_equals($stored, (string) $token)
            ? $user : null;
    }

    public function updateRememberToken(Authenticatable $user, $token): void
    {
        $user->setRememberToken($token);
        Cache::store('file')->forever($this->tokenKey(), $token);
    }

    public function retrieveByCredentials(array $credentials): ?Authenticatable
    {
        $username = $credentials['username'] ?? null;
        return is_string($username) && hash_equals(strtolower($this->username()), strtolower(trim($username)))
            ? $this->user() : null;
    }

    public function validateCredentials(Authenticatable $user, array $credentials): bool
    {
        return isset($credentials['password']) && is_string($credentials['password'])
            && Hash::check($credentials['password'], $user->getAuthPassword());
    }

    public function rehashPasswordIfRequired(Authenticatable $user, array $credentials, bool $force = false): void
    {
        // El hash se administra en la configuracion; no se modifica desde la web.
    }
}
