<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('prompts', function (Blueprint $table) {
            // Adding a VARCHAR field for assistant_id with a length of 255 characters
            $table->string('assistant_id', 255)->nullable()->after('id');

            // Adding a JSON field for extra options
            $table->json('extra_options')->nullable()->after('assistant_id');
        });
    }

    public function down()
    {
        Schema::table('prompts', function (Blueprint $table) {
            $table->dropColumn(['assistant_id', 'extra_options']);
        });
    }
};
