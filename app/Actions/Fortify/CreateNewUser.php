<?php
7cf37a52996b7bb797ae5b45edb97962c6c9f860
namespace App\Actions\Fortify;queenjumaoas-ares

useApp\Concerns\PasswordValidationRules;
useApp\Concerns\ProfileValidationRules;
useApp\Models\User;
useIlluminate\Support\Facades\Validator;
useLaravel\Fortify\Contracts\CreatesNewUsers;

classCreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            ...$this->profileRules(),
            'password' => $this->passwordRules(),
        ])->validate();

        return User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => $input['password'],
        ]);
    }
}
