<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->date('date_of_birth')->nullable();
            $table->json('class_subjects')->nullable();   // {"VII": ["English", "Hindi"]}
            $table->text('subjects')->nullable()->change(); // the full list can pass 255 characters
        });
    }

    public function down(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->dropColumn(['date_of_birth', 'class_subjects']);
            $table->string('subjects')->nullable()->change();
        });
    }
};
