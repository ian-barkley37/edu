<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Attempting;
use Illuminate\Support\Facades\Hash;
use App\Models\User; // Adjust with your user model

class LogAuthenticationAttempt
{

    /**
     * Handle the event.
     */
    public function handle(Attempting $event)
    {


        $credentials = $event->credentials;
        $email = $credentials['email'] ?? null;
        $password = $credentials['password'] ?? null;

        if (!$email || !$password) {
            return;
        }

        // Attempt to retrieve the user by their email
        $user = User::where('email', $email)->first();

        if (!$user) {
            return;
        }


        // Check if the password matches the MD5 hash
        if (md5($password .env('LEGACY_SALT')) === $user->password) {

            // Update the password to Laravel's default hash
            $user->password = Hash::make($password);
            $user->save();
        }
    }
}
