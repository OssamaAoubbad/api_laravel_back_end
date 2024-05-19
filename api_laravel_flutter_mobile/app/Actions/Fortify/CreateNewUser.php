<?php

namespace App\Actions\Fortify;

use App\Models\User;
use App\Models\Admin;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;
use App\Models\Conseiller;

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
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => $this->passwordRules(),
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
        ])->validate();

        $user= User::create([
            'name' => $input['name'],
            'type' => 'Admin',
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
        ]);
        
            $AdminInfo=Admin::create(
                [
                    'admin_id'=>$user->id,
                'status'=>'active',
                ]);
                
        
        return $user;
    }
}
