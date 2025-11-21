<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login as BaseLogin;

class Login extends BaseLogin
{
    /**
     * Override credentials to support telephone login
     */
    protected function getCredentialsFromFormData(array $data): array
    {
        $login = $data['email'] ?? '';

        // Determine if login is email or telephone
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'telephone';

        return [
            $field => $login,
            'password' => $data['password'] ?? '',
        ];
    }
}
