<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // users.role gains "staff": can open the admin panel, limited by the roles below.
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 60)->nullable()->unique();
            $table->string('phone', 20)->nullable();
            $table->string('department')->nullable();
            $table->string('position')->nullable();
            $table->date('hire_date')->nullable();
            $table->decimal('salary', 12, 2)->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('Active');   // Active | Inactive | Suspended
            $table->timestamp('last_login_at')->nullable()->index();
            $table->softDeletes();
        });

        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->json('permissions')->nullable();           // ["teachers.list", ...] from config/permissions.php
            $table->timestamps();
        });

        Schema::create('role_user', function (Blueprint $table) {
            $table->foreignId('role_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->primary(['role_id', 'user_id']);
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->string('verification_status', 20)->default('Pending')->index(); // Pending | Approved | Rejected
            $table->unsignedInteger('contact_limit')->nullable();  // leads; empty = the plan's own number
            $table->unsignedInteger('validity_days')->nullable();  // empty = the plan's own validity
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
        });
        DB::table('transactions')->where('status', 'Completed')->update(['verification_status' => 'Approved']);
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex(['verification_status']);
            $table->dropColumn(['verification_status', 'contact_limit', 'validity_days', 'start_date', 'end_date']);
        });
        Schema::dropIfExists('role_user');
        Schema::dropIfExists('roles');
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropIndex(['last_login_at']);
            $table->dropColumn(['username', 'phone', 'department', 'position', 'hire_date', 'salary', 'notes', 'status', 'last_login_at', 'deleted_at']);
        });
    }
};
