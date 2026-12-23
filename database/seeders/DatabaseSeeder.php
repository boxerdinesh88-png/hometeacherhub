<?php

namespace Database\Seeders;

use App\Models\Enquiry;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Catalog (plans) + FAKE sample data only. No real site/user data is copied.
 * Logins: admin@example.com / teacher@example.com, password: "password".
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            ['Bronze plan', 20, 5310, ['SMS/Email Alerts', 'No commission', 'High response on leads', 'Dedicated support']],
            ['Gold plan', 30, 7670, ['SMS/Email Alerts', 'No commission', 'High response on leads', 'Dedicated support', 'Parents can contact', 'Suggested tutor tag', 'Unlimited parent views', Plan::ADVANCE_ALERTS]],
            ['Platinum plan', 40, 11210, ['SMS/Email Alerts', 'No commission', 'High response on leads', 'Dedicated support', 'Parents can contact']],
            ['Diamond plan', 50, 19470, ['SMS/Email Alerts', 'No commission', 'High response on leads', 'Dedicated support', 'Parents can contact']],
        ];
        foreach ($plans as [$name, $students, $price, $features]) {
            Plan::updateOrCreate(['name' => $name], [
                'students' => $students, 'validity_days' => 180, 'price' => $price, 'features' => $features,
            ]);
        }

        User::updateOrCreate(['email' => 'admin@example.com'], [
            'name' => 'Admin', 'role' => 'admin', 'password' => Hash::make('password'),
        ]);

        $tUser = User::updateOrCreate(['email' => 'teacher@example.com'], [
            'name' => 'Asha Verma', 'role' => 'teacher', 'password' => Hash::make('password'),
        ]);
        $teacher = Teacher::updateOrCreate(['email' => 'teacher@example.com'], [
            'user_id' => $tUser->id, 'first_name' => 'Asha', 'last_name' => 'Verma',
            'phone' => '9000000001', 'gender' => 'F', 'experience' => 3,
            'qualifications' => 'B.Ed', 'expected_fees' => 500, 'teaching_mode' => 'Online',
            'location' => 'Delhi', 'subjects' => 'English, Hindi', 'classes' => 'Class I–V, Class VI–VIII',
        ]);

        // Sample public teachers for the Search Teachers page (fake data, no login accounts).
        foreach ([
            ['Meera', 'Kapoor', 'Saket', 'M.Sc Mathematics', 6, 700, 'Mathematics, Science', 'Class VI–VIII, Class IX–X'],
            ['Rohit', 'Gupta', 'Noida', 'B.Tech, M.Tech', 8, 600, 'Physics, Chemistry, Mathematics', 'Class IX–X, Class XI–XII'],
            ['Sunita', 'Rao', 'Gurugram', 'M.A English', 12, 800, 'English, Hindi', 'Class I–V, Class VI–VIII'],
            ['Imran', 'Ahmed', 'Dwarka', 'M.Com, CA Inter', 5, 500, 'Accounts, Economics, Commerce', 'Class XI–XII, Undergraduate'],
            ['Pooja', 'Nair', 'Ghaziabad', 'M.Sc Biology', 4, 550, 'Biology, Chemistry', 'Class IX–X, Class XI–XII'],
            ['Vikram', 'Joshi', 'Faridabad', 'B.A History, B.Ed', 9, 450, 'History, Geography, Social Studies', 'Nursery, Class I–V'],
        ] as [$first, $last, $loc, $qual, $exp, $fees, $subj, $cls]) {
            Teacher::updateOrCreate(['email' => strtolower($first).'.sample@example.com'], [
                'first_name' => $first, 'last_name' => $last, 'phone' => '7000000'.rand(100, 999),
                'gender' => 'F', 'experience' => $exp, 'qualifications' => $qual, 'expected_fees' => $fees,
                'teaching_mode' => 'Online', 'location' => $loc, 'subjects' => $subj, 'classes' => $cls,
            ]);
        }

        // Active Bronze subscription so the teacher can unlock leads.
        Subscription::updateOrCreate(
            ['teacher_id' => $teacher->id, 'plan_id' => Plan::where('name', 'Bronze plan')->value('id')],
            ['leads_total' => 20, 'leads_used' => 0, 'price' => 5310,
             'start_date' => now()->toDateString(), 'end_date' => now()->addDays(180)->toDateString(),
             'status' => 'active'],
        );

        foreach ([
            ['Aarav', '8000000001', 'VII', 'All Subjects', 'Online', 26, '4500-5000'],
            ['Kartik', '8000000002', 'X', 'All Subjects', 'Online', 26, '5000-7000'],
            ['Neelima', '8000000003', 'III', 'All Subjects', 'Offline', 20, '3000-4000'],
            ['Chhaya', '8000000004', 'XI', 'Chemistry', 'Online', 24, 'As per demo'],
        ] as [$name, $phone, $grade, $subjects, $mode, $sessions, $budget]) {
            Enquiry::updateOrCreate(['phone' => $phone], [
                'student_name' => $name, 'grade' => $grade, 'subjects' => $subjects,
                'teaching_mode' => $mode, 'sessions_per_month' => $sessions,
                'budget' => $budget, 'location' => 'Delhi NCR',
            ]);
        }

        $this->call(CrmSampleSeeder::class);
    }
}
