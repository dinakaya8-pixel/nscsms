<?php

namespace Database\Seeders;

use App\Models\BasicEducationLevel;
use App\Models\SeniorHighTrack;
use Illuminate\Database\Seeder;

class BasicEducationSeeder extends Seeder
{
    public function run(): void
    {
        $levelsByStage = [
            'early_childhood' => ['Nursery', 'Kinder'],
            'elementary' => ['Grade 1', 'Grade 2', 'Grade 3', 'Grade 4', 'Grade 5', 'Grade 6'],
            'junior_high' => [
                'Junior High School Year 1',
                'Junior High School Year 2',
                'Junior High School Year 3',
                'Junior High School Year 4',
            ],
            'senior_high' => [
                'Senior High School Year 1',
                'Senior High School Year 2',
            ],
        ];

        foreach ($levelsByStage as $stage => $levels) {
            foreach ($levels as $sortOrder => $name) {
                BasicEducationLevel::firstOrCreate(
                    ['stage' => $stage, 'name' => $name],
                    ['sort_order' => $sortOrder],
                );
            }
        }

        $tracksByCategory = [
            'academic' => [
                'Accountancy, Business and Management (ABM)',
                'Humanities and Social Sciences (HUMSS)',
                'General Academic Strand (GAS)',
                'Science, Technology, Engineering, Mathematics (STEM)',
            ],
            'technical_vocational' => [
                'Agriculture',
                'Information Communication Technology (ICT)',
                'Home Economics (HE)',
            ],
        ];

        foreach ($tracksByCategory as $category => $tracks) {
            foreach ($tracks as $sortOrder => $name) {
                SeniorHighTrack::firstOrCreate(
                    ['category' => $category, 'name' => $name],
                    ['sort_order' => $sortOrder],
                );
            }
        }
    }
}
