<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\AcademicCalendarEvent;
use App\Models\Accreditation;
use App\Models\Program;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_renders_accreditations_in_the_about_section(): void
    {
        Accreditation::create([
            'badge_number' => '01',
            'title' => 'Quality Assurance',
            'description' => 'Institutional accreditation details.',
            'theme' => 'forest',
            'icon' => 'award',
            'sort_order' => 1,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee("activeTab === 'about-accreditations'", false)
            ->assertSee('Quality Assurance');
    }

    public function test_landing_page_separates_ptcp_from_baccalaureate_programs(): void
    {
        $ptcpByCode = Program::create([
            'code' => 'ptcp',
            'title' => 'Professional Teacher Certificate',
            'description' => 'A unit earner program.',
            'image_path' => 'images/ptcp.jpg',
        ]);

        $ptcpByTitle = Program::create([
            'code' => 'CERT',
            'title' => 'Professional Teaching Certificate (pTcP)',
            'description' => 'A second PTCP listing.',
            'image_path' => 'images/cert.jpg',
        ]);

        $baccalaureateProgram = Program::create([
            'code' => 'BSIT',
            'title' => 'Bachelor of Science in Information Technology',
            'description' => 'An undergraduate degree.',
            'image_path' => 'images/bsit.jpg',
        ]);

        $expectedUnitEarnerIds = [$ptcpByCode->id, $ptcpByTitle->id];
        sort($expectedUnitEarnerIds);
        $expectedBaccalaureateIds = [$baccalaureateProgram->id];

        $this->get('/')
            ->assertOk()
            ->assertSee('Baccalaureate Programs')
            ->assertSee('Unit Earner Program')
            ->assertDontSee('/admin-test/programs', false)
            ->assertViewHas('unitEarnerPrograms', function (EloquentCollection $programs) use ($expectedUnitEarnerIds): bool {
                $programIds = $programs->modelKeys();
                sort($programIds);

                return $programIds === $expectedUnitEarnerIds;
            })
            ->assertViewHas('baccalaureatePrograms', function (EloquentCollection $programs) use ($expectedBaccalaureateIds): bool {
                $this->assertSame($expectedBaccalaureateIds, array_values($programs->modelKeys()));

                return true;
            });
    }

    public function test_landing_page_shows_empty_program_states_when_no_programs_exist(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('No baccalaureate programs are currently available.')
            ->assertSee('The PTCP program is not currently listed.')
            ->assertViewHas('unitEarnerPrograms', fn (EloquentCollection $programs): bool => $programs->isEmpty());
    }

    public function test_landing_page_passes_academic_calendar_events_to_the_calendar_view(): void
    {
        $event = AcademicCalendarEvent::create([
            'academic_term' => '2nd Sem S.Y. 26-27',
            'title' => 'Start of Classes',
            'category' => 'Academic',
            'start_date' => '2026-12-01',
            'sort_order' => 0,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('academicCalendarWidget()', false)
            ->assertSee('Start of Classes')
            ->assertSee('2026-12-01')
            ->assertSee('aria-label="Previous month"', false)
            ->assertViewHas('calendarEvents', fn (EloquentCollection $events): bool => $events->contains('id', $event->id));
    }

    public function test_landing_page_displays_medical_and_dental_services_on_the_health_tab(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee("activeTab === 'more-health'", false)
            ->assertSee('Health Protocols')
            ->assertSee('Medical and Dental')
            ->assertSee('School Physician')
            ->assertSee('School Dentist')
            ->assertSee('routine health examinations, consultations, and minor treatment')
            ->assertSee('routine dental examinations, consultations, and minor treatment');
    }

    public function test_landing_page_displays_guidance_and_counseling_services_in_more(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee("activeTab === 'more-guidance'", false)
            ->assertSee('Guidance and Counseling Services')
            ->assertSee('Guidance Coordinator')
            ->assertSee('Kuya')
            ->assertSee('Group Guidance and Enrichment Program')
            ->assertSee('Student Inventory')
            ->assertSee('Research and Information');
    }
}
