<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->nullable()->constrained()->nullOnDelete(); // set when a parent asks for this tutor
            $table->string('name');
            $table->string('email');
            $table->string('phone', 20)->nullable();
            $table->text('message');
            $table->timestamps();
        });

        Schema::table('enquiries', function (Blueprint $table) {
            $table->string('email')->nullable();
            $table->string('subjects', 1000)->default('All Subjects')->change(); // several subject names can pass 255 characters
        });

        // Tutor modes are now Onsite / Online / Hybrid. Every older non-online choice was in person.
        DB::table('teachers')->whereIn('teaching_mode', ['Offline', 'Teacher Place', 'Institute'])->update(['teaching_mode' => 'Onsite']);
    }

    public function down(): void
    {
        DB::table('teachers')->whereIn('teaching_mode', ['Onsite', 'Hybrid'])->update(['teaching_mode' => 'Offline']);
        Schema::table('enquiries', function (Blueprint $table) {
            $table->dropColumn('email');
            $table->string('subjects')->default('All Subjects')->change();
        });
        Schema::dropIfExists('contact_messages');
    }
};
