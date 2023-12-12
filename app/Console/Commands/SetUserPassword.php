<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User; // Assuming you have a User model
use Hash; // Import the Hash facade

class SetUserPassword extends Command
{
    protected $signature = 'user:set-password {user : The ID of the user} {password : The new password}';

    protected $description = 'Sets a new password for a user';

    public function handle()
    {
        $userId = $this->argument('user');
        $password = $this->argument('password');

        $user = User::find($userId);
        if (!$user) {
            $this->error('User not found.');
            return;
        }

        $user->password = Hash::make($password);
        $user->save();

        $this->info('Password updated successfully for user ID ' . $userId);
    }
}
