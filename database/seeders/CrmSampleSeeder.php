<?php

namespace Database\Seeders;

use App\Models\FollowUp;
use App\Models\Plan;
use App\Models\Role;
use App\Models\Teacher;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;

/** FAKE staff, follow-ups and payments so the admin panel is not empty. Staff login: staff@example.com / "password". */
class CrmSampleSeeder extends Seeder
{
    public function run(): void
    {
        $teachers = Teacher::where('email', 'like', '%.sample@example.com')->orderBy('id')->get();
        if (FollowUp::exists() || $teachers->count() < 5) {
            return;
        }

        $permissions = ['teachers.show', 'teachers.list', 'teachers.view', 'enquiries.show', 'enquiries.list', 'enquiries.view', 'transactions.create', 'transactions.list'];
        foreach (['my_clients', 'previous_clients', 'active_clients'] as $menu) {
            array_push($permissions, "$menu.show", "$menu.list", "$menu.create", "$menu.edit");
        }
        $role = Role::firstOrCreate(['name' => 'Sales'], ['description' => 'Calls teachers and sells plans', 'permissions' => $permissions]);

        $staff = User::firstOrCreate(['email' => 'staff@example.com'], [
            'name' => 'Neha Sample', 'username' => 'neha', 'role' => 'staff', 'password' => 'password', 'phone' => '9000000010',
            'department' => 'Sales', 'position' => 'Executive', 'hire_date' => '2026-04-01', 'salary' => 20000,
        ]);
        $staff->roles()->syncWithoutDetaching($role);
        $admin = User::where('role', 'admin')->first();

        foreach ([['In Process', 0], ['Interested', 2], ['Received Amount', 1], ['Case', 11], ['Not Interested', 15]] as $i => [$status, $days]) {
            $f = new FollowUp(['teacher_id' => $teachers[$i]->id, 'user_id' => $i === 1 ? $staff->id : $admin->id, 'status' => $status, 'remarks' => 'Sample follow-up']);
            $f->timestamps = false;
            $f->created_at = $f->updated_at = now()->subDays($days);
            $f->save();
        }

        $plan = Plan::where('name', 'Bronze plan')->first();
        foreach ([[0, 'Pending', 'Pending'], [2, 'Completed', 'Approved']] as [$i, $status, $check]) {
            Transaction::create(['teacher_id' => $teachers[$i]->id, 'plan_id' => $plan->id, 'plan_label' => $plan->name, 'email' => $teachers[$i]->email,
                'amount' => $plan->price, 'payment_id' => Transaction::newPaymentId('SAMPLE-'), 'status' => $status, 'verification_status' => $check, 'assigned_to' => $admin->id]);
        }
    }
}
