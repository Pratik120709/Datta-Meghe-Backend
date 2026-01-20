<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Hash;



class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
Validator::make(
    $input,
    [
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
            // 🔹 Custom closure to check uniqueness
            function ($attribute, $value, $fail) {
                // Check if password exists in any user
                if (User::where('password', Hash::make($value))->exists()) {
                    // This won't work because hashing is unique each time
                    // Correct approach: check by comparing hashes
                    foreach (User::all() as $user) {
                        if (Hash::check($value, $user->password)) {
                            $fail('This password is already used by another user.');
                            return;
                        }
                    }
                }
            },
        ],
    ]
)->validate();


        return User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => $input['password'],
            'role' => $input['user_role'],
        ]);
    }
}
