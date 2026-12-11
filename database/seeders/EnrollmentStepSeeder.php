<?php

namespace Database\Seeders;

use App\Models\EnrollmentStep;
use Illuminate\Database\Seeder;

class EnrollmentStepSeeder extends Seeder
{
    public function run(): void
    {
        $steps = [
            [
                'step_number' => 1,
                'title' => 'Student Information Profile',
                'description' => 'Visit the Admission & Scholarship Office for profiling. Submit required documents. Old students must update profiles. Undergo medical history interview at the Clinic. Sign routing form.',
            ],
            [
                'step_number' => 2,
                'title' => 'Payment of Registration Fee',
                'description' => 'Proceed to Cashier. Option 1: ECPay Partner Outlets (7/11, Gaisano, etc.) - send receipt photo to Accounts and Finance FB. Option 2: Over-the-counter at Cashier. Sign routing form.',
            ],
            [
                'step_number' => 3,
                'title' => 'Enlisting of Intended Subjects',
                'description' => 'Visit department office. Enlist subjects according to program. Secure evaluation and approval from Dean/Program Head. Sign routing form.',
            ],
            [
                'step_number' => 4,
                'title' => 'Validation of Payment and Enrollment',
                'description' => 'Proceed to Assessment Office. Office will assess total enrolled units and validate enrollment registration. Sign routing form.',
            ],
            [
                'step_number' => 5,
                'title' => 'Release of School ID',
                'description' => 'Visit OSAS. Fill out School ID form and submit 2x2 picture with clear background. Receive School ID. Sign routing form.',
            ],
        ];

        foreach ($steps as $step) {
            EnrollmentStep::updateOrCreate(
                ['step_number' => $step['step_number']],
                [
                    'title' => $step['title'],
                    'description' => $step['description'],
                ]
            );
        }
    }
}