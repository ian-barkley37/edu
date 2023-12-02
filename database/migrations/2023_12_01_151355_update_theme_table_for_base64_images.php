<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateThemeTableForBase64Images extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('theme', function (Blueprint $table) {
            // Altering image columns to store base64 encoded strings
            $table->mediumText('image_logo')->nullable()->change();
            $table->mediumText('image_hero_background')->nullable()->change();
            $table->mediumText('image_hero')->nullable()->change();
            $table->mediumText('image_sign_in')->nullable()->change();
            $table->mediumText('image_sign_up')->nullable()->change();
            $table->mediumText('image_fpassword')->nullable()->change();
            $table->mediumText('image_fav')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('theme', function (Blueprint $table) {
            // Revert columns back to VARCHAR(255)
            $table->string('image_logo', 255)->nullable()->change();
            $table->string('image_hero_background', 255)->nullable()->change();
            $table->string('image_hero', 255)->nullable()->change();
            $table->string('image_sign_in', 255)->nullable()->change();
            $table->string('image_sign_up', 255)->nullable()->change();
            $table->string('image_fpassword', 255)->nullable()->change();
            $table->string('image_fav', 255)->nullable()->change();
        });
    }
}
