<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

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
        Validator::make($input, [
            'nik' => ['required', 'string', 'max:16', Rule::unique(User::class)],
            'nama' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:35', Rule::unique(User::class)],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class),
            ],
            'password' => $this->passwordRules(),
            'telp' => ['required', 'string', 'max:20'],
        ])->validate();

        return User::create([
            'nik' => $input['nik'],
            'nama' => $input['nama'],
            'username' => $input['username'],
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
            'telp' => $input['telp'],
            'level' => 'masyarakat',
        ]);
    }
}
