<?php

namespace Tests\Feature\Http\Controllers;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScholarshipControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_submission_is_saved_and_displayed_on_the_landing_page(): void
    {
        $this->actingAsAdmin();

        $response = $this->from(route('admin.test'))->post(route('scholarships.store'), [
            'section' => 'ched',
            'title' => 'Future Grant',
            'benefit_highlight' => 'Tuition assistance',
            'description' => 'Support for eligible students.',
            'requirements_input' => "Enrolled student\nGood standing",
            'steps_input' => "Complete enrollment\nSubmit the application",
            'sort_order' => 1,
        ]);

        $response->assertRedirect(route('admin.test'))
            ->assertSessionHas('success', 'Scholarship program added.');

        $this->assertDatabaseHas('scholarships', [
            'section' => 'ched',
            'title' => 'Future Grant',
            'description' => 'Support for eligible students.',
        ]);

        $this->get(route('admin.test', ['section' => 'scholarships']))
            ->assertOk()
            ->assertSee('Future Grant');

        $this->get('/')
            ->assertOk()
            ->assertSee('Future Grant')
            ->assertSee('Scholarships and Grants')
            ->assertSee('Scholarship Committee and Coordinator')
            ->assertSee('Melvin Mangada Scholarship')
            ->assertSee('x-data="scholarshipDirectory(JSON.parse(', false)
            ->assertSee("x-show=\"activeTab === 'admissions-enrollment'\"", false)
            ->assertSee('How to Enroll at NSC')
            ->assertViewHas('scholarships', fn ($scholarships): bool => $scholarships->contains('title', 'Future Grant'));
    }
}
