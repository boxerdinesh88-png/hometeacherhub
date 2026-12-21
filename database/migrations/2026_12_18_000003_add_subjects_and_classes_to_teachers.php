<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->string('subjects')->nullable();  // comma-separated, e.g. "Mathematics, Physics"
            $table->string('classes')->nullable();   // comma-separated, e.g. "Class VI–VIII, Class IX–X"
        });
    }

    public function down(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->dropColumn(['subjects', 'classes']);
        });
    }
};
