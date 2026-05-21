<?php

namespace Modules\Auth\Application\Actions;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthenticateSuperAdminAction
{
    public function execute(string $email, string $password, bool $remember = false): void
    {
        $user = User::query()
            ->where('email', $email)
            ->first();

        if (! $user || ! Hash::check($password, $user->password) || ! $user->hasRole('Super Admin')) {
            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        Auth::login($user, $remember);
    }
}
