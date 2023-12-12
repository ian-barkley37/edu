<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;      // Adjust with your User model
use App\Models\Customer;  // Adjust with your Customer model
use DB;
use Exception;

class MigrateCustomersToUsers extends Command
{
    protected $signature = 'migrate:customers';
    protected $description = 'Migrates customers to the users table';

    public function handle()
    {
        $this->info('Starting migration of customers to users...');

        try {
           // DB::beginTransaction();

            // Retrieve all customers
            $customers = Customer::all();

            foreach ($customers as $customer) {
                // Map customer properties to user properties
                $userData = [
                    'id' => $customer->id,
                    'name' => $customer->name,
                    'email' => $customer->email,
                    'password' => $customer->password, // Ensure this is hashed appropriately
                    'recovery_password_token' => $customer->recovery_password_token,
                    'status' => $customer->status ?? 0,
                    'credits' => $customer->credits,
                    'school_name' => $customer->school_name,
                    'credit_increased_at' => $customer->credit_increased_at,
                    'created_at' => $customer->created_at,
                    'updated_at' => $customer->updated_at,
                    // Add any other fields you need to migrate
                ];

                // Create a new user or update existing
                User::updateOrCreate(['email' => $customer->email], $userData);
            }

          //  DB::commit();
            $this->info('Migration completed successfully!');
        } catch (Exception $e) {
        //    DB::rollBack();
            $this->error('Migration failed: ' . $e->getMessage());
        }
    }
}
