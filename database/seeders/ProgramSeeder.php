<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $programs = [
            [
                'code' => 'BSIT',
                'title' => 'Bachelor of Science in Information Technology',
                'description' => 'Focuses on software development, database management, network systems, and modern IT solutions.',
                'image_path' => 'images/program-bsit.jpg',
            ],
            [
                'code' => 'BSOA',
                'title' => 'Bachelor of Science in Office Administration',
                'description' => 'Equips students with administrative, clerical, and advanced office management skills for corporate environments.',
                'image_path' => 'images/program-bsoa.jpg',
            ],
            [
                'code' => 'BSHM',
                'title' => 'Bachelor of Science in Hospitality Management',
                'description' => 'Trains students in hotel, restaurant, and tourism operations focusing on global hospitality standards.',
                'image_path' => 'images/program-bshm.jpg',
            ],
            [
                'code' => 'BSED',
                'title' => 'Bachelor of Secondary Education',
                'description' => 'Prepares future high school educators with specialized knowledge in various teaching major fields.',
                'image_path' => 'images/program-bsed.jpg',
            ],
            [
                'code' => 'BEED',
                'title' => 'Bachelor of Elementary Education',
                'description' => 'A teacher education program preparing graduates to shape young minds at the elementary level.',
                'image_path' => 'images/program-beed.jpg',
            ],
            [
                'code' => 'PTCP',
                'title' => 'Professional Teaching Certificate Program (PTCP)',
                'description' => 'Professional Teaching Certificate Program (PTCP) coursework offered by Northern Samar Colleges (NSC).',
                'image_path' => 'images/program-ptcp.png',
            ],
        ];

        foreach ($programs as $program) {
            if ($program['code'] === 'PTCP') {
                $ptcpProgram = Program::firstOrCreate(['code' => $program['code']], $program);

                if (! $ptcpProgram->wasRecentlyCreated) {
                    $ptcpProgram->update(['image_path' => $program['image_path']]);
                }

                continue;
            }

            Program::firstOrCreate(
                ['code' => $program['code']],
                $program,
            );
        }
    }
}
