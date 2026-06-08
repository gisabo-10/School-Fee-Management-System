<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Student;
use App\Models\FeeCategory;
use App\Models\Fee;
use App\Models\Payment;
use App\Models\Notification;
use App\Models\ActivityLog;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Settings
        Setting::create(['key' => 'school_name', 'value' => 'SMARTFEE PRO International School']);
        Setting::create(['key' => 'school_address', 'value' => 'Huye District, Southern Province, Rwanda']);
        Setting::create(['key' => 'school_phone', 'value' => '+250 788 555 000']);
        Setting::create(['key' => 'school_email', 'value' => 'info@smartfeepro.edu.rw']);
        Setting::create(['key' => 'academic_year', 'value' => '2025-2026']);

        // Create Admin Users
        $admin = User::create([
            'name' => 'Dr. Jean Mugabo',
            'email' => 'admin@smartfeepro.edu',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'last_login_at' => now(),
        ]);

        $accountant = User::create([
            'name' => 'Alice Uwimana',
            'email' => 'accountant@smartfeepro.edu',
            'password' => Hash::make('password'),
            'role' => 'accountant',
            'last_login_at' => now()->subHours(2),
        ]);

        User::create([
            'name' => 'Patrick Habimana',
            'email' => 'viewer@smartfeepro.edu',
            'password' => Hash::make('password'),
            'role' => 'student-viewer',
            'last_login_at' => now()->subDay(),
        ]);

        // Fee Categories
        $categories = [
            ['name' => 'Tuition Fee', 'description' => 'Core academic tuition', 'color' => '#6366f1'],
            ['name' => 'Transport Fee', 'description' => 'School bus transportation', 'color' => '#f59e0b'],
            ['name' => 'Exam Fee', 'description' => 'National and term examinations', 'color' => '#ef4444'],
            ['name' => 'Feeding Fee', 'description' => 'School lunch program', 'color' => '#10b981'],
            ['name' => 'Development Fee', 'description' => 'Infrastructure development', 'color' => '#8b5cf6'],
            ['name' => 'Library Fee', 'description' => 'Library and resource center', 'color' => '#06b6d4'],
            ['name' => 'Sports Fee', 'description' => 'Sports and extracurricular', 'color' => '#f97316'],
            ['name' => 'ICT Fee', 'description' => 'Computer lab and internet', 'color' => '#3b82f6'],
        ];

        foreach ($categories as $cat) {
            FeeCategory::create($cat);
        }

        // Fee Structures per class
        $classes = ['S1A', 'S1B', 'S2A', 'S2B', 'S3A', 'S3B', 'S4A', 'S4B', 'S5A', 'S5B', 'S6A', 'S6B'];
        $feeTypes = ['Tuition Fee', 'Transport Fee', 'Exam Fee', 'Feeding Fee', 'Development Fee', 'Library Fee', 'Sports Fee', 'ICT Fee'];
        $baseAmounts = [200000, 80000, 30000, 120000, 50000, 20000, 25000, 35000];

        foreach ($classes as $class) {
            foreach ($feeTypes as $index => $feeType) {
                $multiplier = match(true) {
                    str_starts_with($class, 'S6') => 1.2,
                    str_starts_with($class, 'S5') => 1.15,
                    str_starts_with($class, 'S4') => 1.1,
                    str_starts_with($class, 'S3') => 1.05,
                    default => 1.0,
                };
                Fee::create([
                    'class' => $class,
                    'fee_type' => $feeType,
                    'amount' => (int)($baseAmounts[$index] * $multiplier),
                    'academic_year' => '2025-2026',
                    'fee_category_id' => $index + 1,
                ]);
            }
        }

        // Students
        $studentNames = [
            ['name' => 'Emmanuel Niyonzima', 'gender' => 'male', 'class' => 'S6A', 'phone' => '+250 788 100 001'],
            ['name' => 'Marie Claire Uwase', 'gender' => 'female', 'class' => 'S6A', 'phone' => '+250 788 100 002'],
            ['name' => 'Jean Pierre Habimana', 'gender' => 'male', 'class' => 'S6B', 'phone' => '+250 788 100 003'],
            ['name' => 'Alice Mugwaneza', 'gender' => 'female', 'class' => 'S5A', 'phone' => '+250 788 100 004'],
            ['name' => 'David Nshimiyimana', 'gender' => 'male', 'class' => 'S5A', 'phone' => '+250 788 100 005'],
            ['name' => 'Gloria Uwimana', 'gender' => 'female', 'class' => 'S5B', 'phone' => '+250 788 100 006'],
            ['name' => 'Patrick Niyibizi', 'gender' => 'male', 'class' => 'S4A', 'phone' => '+250 788 100 007'],
            ['name' => 'Diane Ishimwe', 'gender' => 'female', 'class' => 'S4A', 'phone' => '+250 788 100 008'],
            ['name' => 'Benjamin Habimana', 'gender' => 'male', 'class' => 'S4B', 'phone' => '+250 788 100 009'],
            ['name' => 'Esther Nyiraneza', 'gender' => 'female', 'class' => 'S3A', 'phone' => '+250 788 100 010'],
            ['name' => 'Olivier Mugisha', 'gender' => 'male', 'class' => 'S3A', 'phone' => '+250 788 100 011'],
            ['name' => 'Sarah Uwitonze', 'gender' => 'female', 'class' => 'S3B', 'phone' => '+250 788 100 012'],
            ['name' => 'Christian Nkurunziza', 'gender' => 'male', 'class' => 'S2A', 'phone' => '+250 788 100 013'],
            ['name' => 'Angelique Nyirabashumba', 'gender' => 'female', 'class' => 'S2A', 'phone' => '+250 788 100 014'],
            ['name' => 'Eric Ndayisaba', 'gender' => 'male', 'class' => 'S2B', 'phone' => '+250 788 100 015'],
            ['name' => 'Beatrice Uwamahoro', 'gender' => 'female', 'class' => 'S1A', 'phone' => '+250 788 100 016'],
            ['name' => 'Samuel Niyonzima', 'gender' => 'male', 'class' => 'S1A', 'phone' => '+250 788 100 017'],
            ['name' => 'Grace Mukamana', 'gender' => 'female', 'class' => 'S1B', 'phone' => '+250 788 100 018'],
            ['name' => 'Joseph Nsengiyumva', 'gender' => 'male', 'class' => 'S6A', 'phone' => '+250 788 100 019'],
            ['name' => 'Jane Uwiringiyimana', 'gender' => 'female', 'class' => 'S6B', 'phone' => '+250 788 100 020'],
        ];

        $addresses = [
            'Huye Town', 'Butare', 'Ngoma', 'Tumba', 'Muyaga', 'Ruhande', 'Karama', 'Rusatira',
            'Mugombwa', 'Gishamvu', 'Maraba', 'Simbi', 'Mbazi', 'Ruhashya', 'Rusange'
        ];

        foreach ($studentNames as $index => $s) {
            $student = Student::create([
                'registration_number' => 'SF-' . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
                'name' => $s['name'],
                'gender' => $s['gender'],
                'class' => $s['class'],
                'parent_phone' => $s['phone'],
                'address' => $addresses[array_rand($addresses)],
                'dob' => now()->subYears(rand(14, 20))->subDays(rand(0, 365)),
                'status' => 'active',
            ]);

            // Record some payments
            $studentFees = Fee::where('class', $s['class'])->get();
            $totalFee = $studentFees->sum('amount');
            $paymentPercentage = match(true) {
                $index < 8 => rand(80, 100),  // Most paid
                $index < 14 => rand(40, 79),  // Partially paid
                default => rand(0, 39),        // Low payment
            };

            $paidAmount = (int)($totalFee * $paymentPercentage / 100);

            if ($paidAmount > 0 && $studentFees->isNotEmpty()) {
                $paymentFee = $studentFees->first();
                Payment::create([
                    'student_id' => $student->id,
                    'fee_id' => $paymentFee->id,
                    'amount_paid' => $paidAmount,
                    'balance_before' => $totalFee,
                    'balance_after' => $totalFee - $paidAmount,
                    'payment_method' => ['Cash', 'Mobile Money', 'Bank'][rand(0, 2)],
                    'receipt_number' => 'RCP-' . str_pad($index + 1, 6, '0', STR_PAD_LEFT),
                    'payment_date' => now()->subDays(rand(1, 90)),
                    'notes' => 'Term 1 payment',
                    'recorded_by' => $admin->id,
                ]);
            }
        }

        // Create Notifications
        $notifications = [
            ['title' => 'Payment Deadline Approaching', 'message' => 'Term 1 fee payment deadline is approaching. 15 students have not yet completed payment.', 'type' => 'warning'],
            ['title' => 'Record High Collection', 'message' => 'This month\'s fee collection has reached 85% - the highest this academic year!', 'type' => 'success'],
            ['title' => 'New Academic Year Setup', 'message' => 'The 2025-2026 academic year fee structure has been configured successfully.', 'type' => 'info'],
            ['title' => 'S6A Class Alert', 'message' => 'S6A has the highest number of students with pending balances. Action required.', 'type' => 'warning'],
            ['title' => 'System Update', 'message' => 'SMARTFEE PRO has been updated to version 2.0 with new features.', 'type' => 'info'],
        ];

        foreach ($notifications as $n) {
            Notification::create([
                'title' => $n['title'],
                'message' => $n['message'],
                'type' => $n['type'],
                'status' => 'unread',
            ]);
        }

        // Activity Logs
        $activities = [
            'Logged into the system',
            'Added new student: Emmanuel Niyonzima',
            'Recorded payment: RCP-000001',
            'Updated fee structure for S6A',
            'Generated monthly financial report',
            'Downloaded backup of student records',
            'Modified student details: Marie Claire Uwase',
            'Created new fee category: Sports Fee',
            'Deleted outdated notification',
            'Generated receipt for payment RCP-000005',
        ];

        foreach ($activities as $action) {
            ActivityLog::create([
                'user_id' => rand(0, 2) === 0 ? $accountant->id : $admin->id,
                'action' => $action,
            ]);
        }
    }
}
