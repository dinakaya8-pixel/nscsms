<?php

namespace Database\Seeders;

use App\Models\CourseGuideOption;
use App\Models\Program;
use Illuminate\Database\Seeder;

class CourseGuideOptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $options = [
            [
                'title' => 'Technology & Innovation',
                'description' => 'I enjoy working with computers, coding, and emerging technologies',
                'sort_order' => 1,
                'program_codes' => ['BSIT', 'BSOA'],
            ],
            [
                'title' => 'Business & Entrepreneurship',
                'description' => 'I am interested in starting businesses and managing organizations',
                'sort_order' => 2,
                'program_codes' => ['BSOA', 'BSHM'],
            ],
            [
                'title' => 'Numbers & Analytics',
                'description' => 'I like working with data, calculations, and financial analysis',
                'sort_order' => 3,
                'program_codes' => ['BSIT', 'BSOA'],
            ],
            [
                'title' => 'Helping & Teaching',
                'description' => 'I want to make a difference by educating and guiding others',
                'sort_order' => 4,
                'program_codes' => ['BSED', 'BEED'],
            ],
            [
                'title' => 'Public Service & Safety',
                'description' => 'I am passionate about law enforcement and community protection',
                'sort_order' => 5,
                'program_codes' => ['BEED'],
            ],
            [
                'title' => 'Hospitality & Tourism',
                'description' => 'I enjoy customer service, travel, and hotel management',
                'sort_order' => 6,
                'program_codes' => ['BSHM'],
            ],
            [
                'title' => 'Creative & Design',
                'description' => 'I like expressing ideas through art, design, and creativity',
                'sort_order' => 7,
                'program_codes' => ['BSIT', 'BSED', 'BEED'],
            ],
            [
                'title' => 'Leadership & Management',
                'description' => 'I am good at leading teams and organizing projects',
                'sort_order' => 8,
                'program_codes' => ['BSOA', 'BSHM', 'BSED'],
            ],
        ];

        foreach ($options as $optionData) {
            $option = CourseGuideOption::firstOrCreate(
                ['title' => $optionData['title']],
                [
                    'description' => $optionData['description'],
                    'sort_order' => $optionData['sort_order'],
                ],
            );

            if (! $option->wasRecentlyCreated) {
                continue;
            }

            $programIds = Program::query()
                ->whereIn('code', $optionData['program_codes'])
                ->get()
                ->reject(static fn (Program $program): bool => $program->isUnitEarnerProgram())
                ->modelKeys();

            $option->programs()->sync($programIds);
        }
    }
}
