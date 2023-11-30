<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MergeCustomersIntoUsers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Add columns from 'customers' that are not in 'users'
            $table->string('recovery_password_token', 255)->nullable();
            $table->integer('credits')->default(0);
            $table->string('school_name', 255)->nullable();
            $table->string('user_type', 255)->nullable();
            $table->dateTime('credit_increased_at')->nullable();

            // If there are any columns in 'users' that have a different definition
            // in 'customers' and you want to update them, do it here
            // For example:
            // $table->string('email', 255)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop the columns added
            $table->dropColumn([
                'recovery_password_token',
                'credits',
                'school_name',
                'credit_increased_at'
            ]);

            // If you changed any existing columns, reverse those changes
            // For example:
            // $table->string('email', 50)->change();
        });
    }
}
