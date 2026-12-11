<?php

namespace Database\Seeders;

use App\Models\EnrollmentRequirement;
use Illuminate\Database\Seeder;

class EnrollmentRequirementSeeder extends Seeder
{
    public function run(): void
    {
        $requirements = [
            // =====================================================
            // FRESHMEN (6 items)
            // =====================================================
            [
                'student_type' => 'freshmen',
                'title' => 'Form 138 (Report Card)',
                'description' => 'Original copy from senior high school',
                'sort_order' => 1,
            ],
            [
                'student_type' => 'freshmen',
                'title' => 'Certificate of Good Moral Character',
                'description' => 'From previous school',
                'sort_order' => 2,
            ],
            [
                'student_type' => 'freshmen',
                'title' => 'PSA Birth Certificate',
                'description' => 'Photocopy of the Philippine Statistics Authority (PSA) Birth Certificate',
                'sort_order' => 3,
            ],
            [
                'student_type' => 'freshmen',
                'title' => '2x2 ID Pictures',
                'description' => 'Four (4) pieces of 2x2 colored picture (white background)',
                'sort_order' => 4,
            ],
            [
                'student_type' => 'freshmen',
                'title' => 'Brown Envelopes',
                'description' => 'Four (4) long brown envelopes',
                'sort_order' => 5,
            ],
            [
                'student_type' => 'freshmen',
                'title' => 'Note',
                'description' => 'Form 137-A will be officially requested by the Office of the Registrar.',
                'sort_order' => 6,
            ],

            // =====================================================
            // TRANSFEREE (7 items)
            // =====================================================
            [
                'student_type' => 'transferee',
                'title' => 'Certificate of Transfer Credential',
                'description' => 'Transfer credentials certificate',
                'sort_order' => 1,
            ],
            [
                'student_type' => 'transferee',
                'title' => 'Transcript of Records',
                'description' => 'Informative Copy of Transcript of Records for Evaluation',
                'sort_order' => 2,
            ],
            [
                'student_type' => 'transferee',
                'title' => 'Certificate of Good Moral Character',
                'description' => 'From previous institution',
                'sort_order' => 3,
            ],
            [
                'student_type' => 'transferee',
                'title' => 'PSA Birth Certificate',
                'description' => 'Photocopy of PSA Birth Certificate',
                'sort_order' => 4,
            ],
            [
                'student_type' => 'transferee',
                'title' => '2x2 ID Pictures',
                'description' => 'Four (4) pieces of 2x2 colored picture',
                'sort_order' => 5,
            ],
            [
                'student_type' => 'transferee',
                'title' => 'Mailing Envelopes',
                'description' => 'Four (4) mailing envelopes (long size)',
                'sort_order' => 6,
            ],
            [
                'student_type' => 'transferee',
                'title' => 'Brown Envelopes',
                'description' => 'Four (4) brown envelopes (long size)',
                'sort_order' => 7,
            ],

            // =====================================================
            // CROSS-ENROLLEE (1 item)
            // =====================================================
            [
                'student_type' => 'cross_enrollee',
                'title' => 'Certificate to Cross-Enroll',
                'description' => 'Issued by home institution, signed by the Registrar, indicating total units and subjects to be taken.',
                'sort_order' => 1,
            ],

            // =====================================================
            // INTERNATIONAL (12 items)
            // =====================================================
            [
                'student_type' => 'international',
                'title' => 'Personal Appearance',
                'description' => 'Required for all foreign applicants',
                'sort_order' => 1,
            ],
            [
                'student_type' => 'international',
                'title' => 'Letter of Intent',
                'description' => 'Formal letter expressing intent to study',
                'sort_order' => 2,
            ],
            [
                'student_type' => 'international',
                'title' => 'Official Transcript of Records',
                'description' => 'Authenticated by the Philippine Embassy in the country of origin',
                'sort_order' => 3,
            ],
            [
                'student_type' => 'international',
                'title' => 'Affidavit of Support',
                'description' => 'By parent/guardian (authenticated at the Philippine Embassy)',
                'sort_order' => 4,
            ],
            [
                'student_type' => 'international',
                'title' => 'Passport',
                'description' => 'A photocopy of a passport valid for at least six (6) months',
                'sort_order' => 5,
            ],
            [
                'student_type' => 'international',
                'title' => '2x2 ID Pictures',
                'description' => 'Two (2) pieces of 2x2 colored photos',
                'sort_order' => 6,
            ],
            [
                'student_type' => 'international',
                'title' => 'Application Form',
                'description' => 'Duly accomplished Personal History Statement or Application Form',
                'sort_order' => 7,
            ],
            [
                'student_type' => 'international',
                'title' => 'Certificate of Good Moral Character',
                'description' => 'Authenticated copy',
                'sort_order' => 8,
            ],
            [
                'student_type' => 'international',
                'title' => 'Medical Health Certificate',
                'description' => 'With chest X-ray, HIV, and Hepatitis-B results',
                'sort_order' => 9,
            ],
            [
                'student_type' => 'international',
                'title' => 'Quarantine Medical Examination',
                'description' => 'Results from examination',
                'sort_order' => 10,
            ],
            [
                'student_type' => 'international',
                'title' => 'English Proficiency Test',
                'description' => 'Non-native English speakers must pass or attend a tutorial',
                'sort_order' => 11,
            ],
            [
                'student_type' => 'international',
                'title' => 'NICA Clearance',
                'description' => 'National Intelligence Coordinating Agency clearance',
                'sort_order' => 12,
            ],
        ];

        foreach ($requirements as $item) {
            EnrollmentRequirement::updateOrCreate(
                [
                    'student_type' => $item['student_type'],
                    'title' => $item['title'],
                    'sort_order' => $item['sort_order'],
                ],
                [
                    'description' => $item['description'],
                ]
            );
        }
    }
}