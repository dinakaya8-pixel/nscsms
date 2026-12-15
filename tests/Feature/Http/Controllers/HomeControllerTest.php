<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\AcademicCalendarEvent;
use App\Models\Accreditation;
use App\Models\BasicEducationLevel;
use App\Models\CourseGuideOption;
use App\Models\EmergencyContact;
use App\Models\EmergencyProcedure;
use App\Models\NewsItem;
use App\Models\Program;
use App\Models\SeniorHighTrack;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Tests\TestCase;

class HomeControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_does_not_render_campus_statistics_highlights(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('1,500+')
            ->assertDontSee('Years of Excellence');
    }

    public function test_landing_page_does_not_render_search_and_site_map_navigation(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('Search and Site Map')
            ->assertDontSee("activeTab = 'more-sitemap'", false);
    }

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

    public function test_landing_page_selects_the_visible_osas_section_from_student_life_navigation(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee("activeTab = 'studentLife-osas'", false)
            ->assertSee("x-show=\"activeTab === 'studentLife-osas'\"", false)
            ->assertSee('Office of Student Affairs and Services');
    }

    public function test_landing_page_separates_basic_education_college_and_unit_earner_programs(): void
    {
        BasicEducationLevel::create([
            'stage' => 'early_childhood',
            'name' => 'Nursery',
            'sort_order' => 0,
        ]);
        BasicEducationLevel::create([
            'stage' => 'senior_high',
            'name' => 'Senior High School Year 1',
            'sort_order' => 0,
        ]);
        SeniorHighTrack::create([
            'category' => 'academic',
            'name' => 'Science, Technology, Engineering, Mathematics (STEM)',
            'sort_order' => 0,
        ]);
        SeniorHighTrack::create([
            'category' => 'technical_vocational',
            'name' => 'Agriculture',
            'sort_order' => 0,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Basic Education')
            ->assertSee('Nursery')
            ->assertSee('Senior High School Year 1')
            ->assertSee('Academic Track')
            ->assertSee('Technical Vocational Track')
            ->assertSee('Science, Technology, Engineering, Mathematics (STEM)')
            ->assertSee('Agriculture')
            ->assertSee('College Degree Programs')
            ->assertSee('Professional Teaching Certificate Program (PTCP)')
            ->assertSee("activeTab = 'academics-basic-education'", false)
            ->assertViewHas('basicEducationLevels', fn (EloquentCollection $levels): bool => $levels->count() === 2)
            ->assertViewHas('seniorHighTracks', fn (EloquentCollection $tracks): bool => $tracks->count() === 2);
    }

    public function test_landing_page_separates_ptcp_from_baccalaureate_programs(): void
    {
        $ptcpByCode = Program::create([
            'code' => 'ptcp',
            'title' => 'Professional Teaching Certificate Program (PTCP)',
            'description' => 'A PTCP certification program.',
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
            ->assertSee('College Degree Programs')
            ->assertSee('Professional Teaching Certificate Program (PTCP)')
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
            ->assertSee('No college degree programs are currently available.')
            ->assertSee('The Professional Teaching Certificate Program (PTCP) is not currently listed.')
            ->assertViewHas('unitEarnerPrograms', fn (EloquentCollection $programs): bool => $programs->isEmpty());
    }

    public function test_program_cards_link_to_their_dedicated_pages(): void
    {
        Program::create([
            'code' => 'BSIT',
            'title' => 'Bachelor of Science in Information Technology',
            'description' => 'Information technology program.',
            'image_path' => 'images/program-bsit.jpg',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee(route('programs.show', 'bsit'), false)
            ->assertSee('View Program Page');
    }

    public function test_course_guide_recommendations_use_database_programs_and_exclude_ptcp(): void
    {
        $baccalaureateProgram = Program::create([
            'code' => 'BSCUSTOM',
            'title' => 'Custom Technology Degree',
            'description' => 'A degree focused on information technology.',
            'image_path' => 'images/custom.jpg',
        ]);
        $ptcpProgram = Program::create([
            'code' => 'PTCP',
            'title' => 'Professional Teaching Certificate Program (PTCP)',
            'description' => 'Professional teaching coursework.',
            'image_path' => 'images/ptcp.jpg',
        ]);
        $option = CourseGuideOption::create([
            'title' => 'Custom interest area',
            'description' => 'A custom selection option.',
            'sort_order' => 1,
        ]);
        $option->programs()->sync([$baccalaureateProgram->id, $ptcpProgram->id]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('interestAreas:', false)
            ->assertSee('BSCUSTOM')
            ->assertSee('Custom Technology Degree')
            ->assertSee(route('programs.show', 'bscustom'), false)
            ->assertViewHas('courseGuideOptions', function (Collection $courseGuideOptions): bool {
                $this->assertSame(['Custom interest area'], $courseGuideOptions->pluck('title')->all());
                $this->assertSame(
                    ['BSCUSTOM'],
                    collect($courseGuideOptions->first()['programs'])->pluck('code')->all(),
                );

                return true;
            });
    }

    public function test_course_guide_is_rendered_once_inside_the_admissions_tab(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $this->assertSame(1, substr_count($response->getContent(), 'id="course-guide"'));
    }

    public function test_enrollment_process_documents_and_faqs_are_rendered_once(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $page = $response->getContent();

        $this->assertSame(1, substr_count($page, 'Enrollment Process'));
        $this->assertSame(1, substr_count($page, 'Enrollment Documents'));
        $this->assertSame(1, substr_count($page, 'Frequently Asked Questions'));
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

    public function test_landing_page_displays_the_protocol_layout_on_the_health_tab(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee("activeTab === 'more-health'", false)
            ->assertSee('Safety and Health Office Protocol')
            ->assertSee('Health Protocols')
            ->assertDontSee('Medical and Dental')
            ->assertDontSee('School Physician')
            ->assertDontSee('School Dentist');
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

    public function test_landing_page_displays_emergency_information_without_management_controls(): void
    {
        EmergencyContact::create([
            'group_type' => 'team',
            'name' => 'Test Emergency Coordinator',
            'role_or_note' => 'Campus responder',
            'phone' => '555-0182',
            'sort_order' => 1,
        ]);
        EmergencyProcedure::create([
            'title' => 'Test Fire Procedure',
            'subtitle' => 'Test exit guidance',
            'icon' => 'fire',
            'steps' => [['text' => 'Use the east exit']],
            'sort_order' => 1,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Test Emergency Coordinator')
            ->assertSee('555-0182')
            ->assertSee('Test Fire Procedure')
            ->assertSee('Use the east exit')
            ->assertSee('x-data="emergencyContactsDirectory(JSON.parse(', false)
            ->assertSee('x-data="emergencyProceduresWidget(JSON.parse(', false)
            ->assertDontSee(route('emergency-contacts.store'), false);
    }

    public function test_landing_page_excludes_expired_news_from_the_home_page(): void
    {
        $this->travelTo('2026-12-11 12:00:00');

        NewsItem::create([
            'title' => 'Active Featured News',
            'excerpt' => 'An active featured update.',
            'category' => 'Announcement',
            'image_path' => 'images/active-featured.jpg',
            'is_featured' => true,
            'published_date' => '2026-12-10',
            'expires_at' => '2026-12-12',
        ]);
        NewsItem::create([
            'title' => 'Expired Featured News',
            'excerpt' => 'An expired featured update.',
            'category' => 'Announcement',
            'image_path' => 'images/expired-featured.jpg',
            'is_featured' => true,
            'published_date' => '2026-12-11',
            'expires_at' => '2026-12-10',
        ]);
        NewsItem::create([
            'title' => 'Active Regular News',
            'excerpt' => 'An active regular update.',
            'category' => 'News',
            'image_path' => 'images/active-regular.jpg',
            'is_featured' => false,
            'published_date' => '2026-12-10',
            'expires_at' => '2026-12-12',
        ]);
        NewsItem::create([
            'title' => 'Expired Regular News',
            'excerpt' => 'An expired regular update.',
            'category' => 'News',
            'image_path' => 'images/expired-regular.jpg',
            'is_featured' => false,
            'published_date' => '2026-12-11',
            'expires_at' => '2026-12-10',
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Active Featured News')
            ->assertSee('Active Regular News')
            ->assertDontSee('Expired Featured News')
            ->assertDontSee('Expired Regular News')
            ->assertViewHas('featuredNews', fn (NewsItem $news): bool => $news->title === 'Active Featured News')
            ->assertViewHas('newsList', fn (EloquentCollection $news): bool => $news->pluck('title')->all() === ['Active Regular News']);
    }

    public function test_standalone_news_page_uses_the_featured_news_as_its_banner(): void
    {
        NewsItem::create([
            'title' => 'Featured Banner News',
            'excerpt' => 'Featured banner excerpt.',
            'category' => 'Announcement',
            'image_path' => 'images/featured-banner.jpg',
            'is_featured' => true,
            'published_date' => '2026-12-10',
            'body' => 'Detailed featured article body.',
        ]);
        NewsItem::create([
            'title' => 'Regular News Card',
            'excerpt' => 'A regular news excerpt.',
            'category' => 'News',
            'image_path' => 'images/regular-card.jpg',
            'is_featured' => false,
            'published_date' => '2026-12-09',
            'body' => 'Detailed featured article body.',
        ]);

        $response = $this->get('/?tab=more-news');

        $response->assertOk()
            ->assertSee('Featured Banner News')
            ->assertSee('Featured banner excerpt.')
            ->assertSee('Detailed featured article body.')
            ->assertSee('Regular News Card')
            ->assertSee('x-show="!selectedNews" x-cloak', false)
            ->assertViewHas('featuredNews', fn (NewsItem $news): bool => $news->title === 'Featured Banner News')
            ->assertViewHas('newsList', fn (EloquentCollection $news): bool => $news->pluck('title')->all() === ['Regular News Card']);

        $this->assertSame(1, substr_count($response->getContent(), 'x-text="featuredStory.title"'));

        preg_match(
            '/<script type="application\/json" id="news-reader-data">(.*?)<\/script>/s',
            $response->getContent(),
            $matches,
        );

        $newsPayload = json_decode($matches[1] ?? '[]', true, flags: JSON_THROW_ON_ERROR);

        $this->assertSame(
            ['Featured Banner News', 'Regular News Card'],
            array_column($newsPayload, 'title'),
        );
        $this->assertTrue($newsPayload[0]['is_featured']);
    }

    public function test_desktop_more_menu_links_to_news_and_events(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(
                '<a href="#news" @click.prevent="activeTab = \'more-news\'; window.scrollTo({top: 0, behavior: \'smooth\'})" :class="activeTab === \'more-news\' ? \'bg-emerald-50/90\' : \'\'" class="block p-2.5 -mx-2.5 rounded-xl hover:bg-emerald-50/70 transition group/item">',
                false,
            )
            ->assertSee('Campus updates and stories');
    }
}
