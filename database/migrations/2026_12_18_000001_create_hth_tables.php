<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // role: teacher | admin  (login user; teachers link to a teacher profile)
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('teacher')->after('email');
        });

        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->string('first_name');
            $table->string('last_name')->nullable();
            $table->string('email')->unique();
            $table->string('phone', 20);
            $table->string('alternate_contact', 20)->nullable();
            $table->string('gender', 1)->default('M');
            $table->unsignedInteger('experience')->default(0);
            $table->string('qualifications')->nullable();
            $table->decimal('expected_fees', 10, 2)->default(0);
            $table->boolean('vehicle_owned')->default(false);
            $table->string('teaching_mode')->default('Online');
            $table->string('location')->nullable();
            $table->string('permanent_address')->nullable();
            $table->string('billing_address')->nullable();
            $table->timestamps();
        });

        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedInteger('students');           // lead quota
            $table->unsignedInteger('validity_days')->default(180);
            $table->decimal('price', 10, 2);
            $table->json('features')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained()->cascadeOnDelete();
            $table->foreignId('plan_id')->nullable()->constrained()->nullOnDelete();
            $table->string('custom_name')->nullable();     // admin "Custom Offer"
            $table->unsignedInteger('leads_total')->default(0);
            $table->unsignedInteger('leads_used')->default(0);
            $table->decimal('price', 10, 2)->default(0);
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->string('status')->default('pending');  // pending | active | expired
            $table->timestamps();
        });

        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('student_name');
            $table->string('phone', 20);
            $table->string('gender_required')->default('Any');   // Male | Female | Any
            $table->string('location')->nullable();
            $table->string('teaching_mode')->default('Online');
            $table->string('grade');
            $table->string('subjects')->default('All Subjects');
            $table->unsignedInteger('sessions_per_month')->default(0);
            $table->string('budget')->nullable();
            $table->date('start_date')->nullable();
            $table->text('requirements')->nullable();
            $table->unsignedInteger('views_count')->default(0);
            $table->string('status')->default('Open');           // Open | Closed
            $table->string('close_reason')->nullable();
            $table->timestamps();
        });

        Schema::create('enquiry_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enquiry_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['enquiry_id', 'teacher_id']);
        });

        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained()->cascadeOnDelete();
            $table->foreignId('plan_id')->nullable()->constrained()->nullOnDelete();
            $table->string('email');
            $table->decimal('amount', 10, 2);
            $table->string('plan_label')->default('Direct Payment');
            $table->string('payment_id')->unique();
            $table->string('status')->default('Pending');        // Pending | Completed
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('follow_ups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // staff
            $table->foreignId('plan_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('amount', 10, 2)->nullable();
            $table->string('status')->default('Interested');   // Interested | Not Interested | Case | Received Amount
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('follow_ups');
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('enquiry_views');
        Schema::dropIfExists('enquiries');
        Schema::dropIfExists('subscriptions');
        Schema::dropIfExists('plans');
        Schema::dropIfExists('teachers');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('role'));
    }
};
