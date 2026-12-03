<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\EnrollmentFaq;
use App\Models\EnrollmentRequirement;
use App\Models\EnrollmentStep;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnrollmentLandingTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_renders_admin_managed_enrollment_sections(): void
    {
        EnrollmentStep::create([
            'step_number' => 1,
            'title' => 'Landing test enrollment step',
            'description' => 'Enrollment step description.',
            'sort_order' => 1,
        ]);
        EnrollmentRequirement::create([
            'student_type' => 'freshmen',
            'title' => 'Landing test document requirement',
            'description' => 'Requirement description.',
            'sort_order' => 1,
        ]);
        EnrollmentFaq::create([
            'question' => 'Landing test enrollment FAQ?',
            'answer' => 'FAQ answer.',
            'sort_order' => 1,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('x-data="enrollmentProcedureSection({', false)
            ->assertSee('Landing test enrollment step')
            ->assertSee('Landing test document requirement')
            ->assertSee('Landing test enrollment FAQ?');
    }
}
