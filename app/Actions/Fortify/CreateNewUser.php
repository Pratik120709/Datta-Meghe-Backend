<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    public function create(array $input): User
    {
        Validator::make($input, [

            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class),
            ],

            'password' => [
                'required',
                'confirmed',

                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
                    ->uncompromised(),

                // 🔥 PASSWORD UNIQUE CHECK (MASKED)
                function ($attribute, $value, $fail) {
                    $masked = pwd_mask_php($value);

                    if (User::where('password', $masked)->exists()) {
                        $fail('This password is already used. Please choose a different password.');
                    }
                },
            ],

        ])->validate();

        return User::create([
            'name'     => $input['name'],
            'email'    => $input['email'],
            'password' => pwd_mask_php($input['password']), // ✅ MASKING
            'role'     => $input['user_role'] ?? 'admin',
        ]);
    }
}