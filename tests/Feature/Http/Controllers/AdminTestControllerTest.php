<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Accreditation;
use App\Models\BasicEducationLevel;
use App\Models\EmergencyContact;
use App\Models\EmergencyProcedure;
use App\Models\NewsItem;
use App\Models\Program;
use App\Models\SeniorHighTrack;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTestControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_renders_only_the_default_programs_section(): void
    {
        $this->actingAsAdmin();

        Program::create([
            'code' => 'BSIT',
            'title' => 'Information Technology',
            'description' => 'Technology program',
            'image_path' => 'images/program-bsit.jpg',
        ]);

        NewsItem::create([
            'title' => 'Campus Update',
            'excerpt' => 'An update for students.',
            'category' => 'Announcement',
            'image_path' => 'images/news-featured.jpg',
            'is_featured' => true,
            'published_date' => '2026-11-18',
        ]);

        $this->get(route('admin.test'))
            ->assertOk()
            ->assertSee('Information Technology')
            ->assertDontSee('Campus Update')
            ->assertDontSee(route('admin.news.store'), false);
    }

    public function test_admin_dashboard_renders_the_requested_news_section(): void
    {
        $this->actingAsAdmin();

        NewsItem::create([
            'title' => 'Campus Update',
            'excerpt' => 'An update for students.',
            'category' => 'Announcement',
            'image_path' => 'images/news-featured.jpg',
            'is_featured' => true,
            'published_date' => '2026-11-18',
        ]);

        $this->get(route('admin.test', ['section' => 'news']))
            ->assertOk()
            ->assertViewHas('activeSection', 'news')
            ->assertSee('Campus Update')
            ->assertSee(route('admin.news.store'), false)
            ->assertDontSee(route('admin.programs.store'), false);
    }

    public function test_admin_dashboard_renders_basic_education_levels_and_senior_high_tracks_for_management(): void
    {
        $this->actingAsAdmin();

        BasicEducationLevel::create([
            'stage' => 'early_childhood',
            'name' => 'Nursery',
            'sort_order' => 0,
        ]);
        SeniorHighTrack::create([
            'category' => 'academic',
            'name' => 'STEM',
            'sort_order' => 0,
        ]);

        $this->get(route('admin.test', ['section' => 'basic-education']))
            ->assertOk()
            ->assertSee('Manage Basic Education')
            ->assertSee('Nursery')
            ->assertSee('STEM')
            ->assertSee(route('admin.basic-education-levels.store'), false)
            ->assertSee(route('admin.senior-high-tracks.store'), false);
    }

    public function test_admin_dashboard_offers_only_degree_programs_for_course_guide_selections(): void
    {
        $this->actingAsAdmin();

        $degreeProgram = Program::create([
            'code' => 'BSIT',
            'title' => 'Information Technology',
            'description' => 'Technology program',
            'image_path' => 'images/program-bsit.jpg',
        ]);
        $ptcpProgram = Program::create([
            'code' => 'PTCP',
            'title' => 'Professional Teaching Certificate Program (PTCP)',
            'description' => 'Teaching coursework',
            'image_path' => 'images/program-ptcp.png',
        ]);

        $this->get(route('admin.test', ['section' => 'course-guide']))
            ->assertOk()
            ->assertSee('Manage Course Guide Selections')
            ->assertSee(route('course-guide-options.store'), false)
            ->assertSee('name="program_ids[]"', false)
            ->assertViewHas('courseGuidePrograms', function (EloquentCollection $courseGuidePrograms) use ($degreeProgram): bool {
                $this->assertSame([$degreeProgram->id], $courseGuidePrograms->modelKeys());

                return true;
            });
    }

    public function test_admin_dashboard_renders_board_member_form_with_alpine_and_store_action(): void
    {
        $this->actingAsAdmin();

        $this->get(route('admin.test', ['section' => 'board']))
            ->assertOk()
            ->assertSee('<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>', false)
            ->assertSee('aria-current="page"', false)
            ->assertSee('name="_section" value="board"', false)
            ->assertSee('action="'.route('board-members.store').'"', false);
    }

    public function test_admin_dashboard_renders_accreditations_for_management(): void
    {
        $this->actingAsAdmin();

        Accreditation::create([
            'badge_number' => '01',
            'title' => 'Quality Assurance',
            'description' => 'Institutional accreditation details.',
            'theme' => 'forest',
            'icon' => 'award',
            'sort_order' => 1,
        ]);

        $this->get(route('admin.test', ['section' => 'accreditations']))
            ->assertOk()
            ->assertSee('Quality Assurance')
            ->assertSee('action="'.route('accreditations.store').'"', false);
    }

    public function test_admin_dashboard_renders_emergency_contact_crud_controls(): void
    {
        $this->actingAsAdmin();

        $contact = EmergencyContact::create([
            'group_type' => 'team',
            'name' => 'Test Emergency Coordinator',
            'role_or_note' => 'Campus responder',
            'phone' => '555-0182',
            'sort_order' => 1,
        ]);
        $procedure = EmergencyProcedure::create([
            'title' => 'Test Fire Procedure',
            'subtitle' => 'Test exit guidance',
            'icon' => 'fire',
            'steps' => [['text' => 'Use the east exit']],
            'sort_order' => 1,
        ]);

        $this->get(route('admin.test', ['section' => 'emergency-contacts']))
            ->assertOk()
            ->assertSee('Test Emergency Coordinator')
            ->assertSee(route('emergency-contacts.store'), false)
            ->assertSee(route('emergency-contacts.destroy', $contact), false)
            ->assertDontSee('Test Fire Procedure')
            ->assertDontSee(route('emergency-procedures.store'), false);

        $this->get(route('admin.test', ['section' => 'emergency-procedures']))
            ->assertOk()
            ->assertSee('Test Fire Procedure')
            ->assertSee(route('emergency-procedures.store'), false)
            ->assertSee(route('emergency-procedures.destroy', $procedure), false);
    }

    public function test_valid_program_submission_creates_record_and_stores_image(): void
    {
        $this->actingAsAdmin();

        Storage::fake('public');

        $response = $this->post(route('admin.programs.store'), [
            'code' => 'BSCS',
            'title' => 'Computer Science',
            'description' => 'Computer science program',
            'image' => UploadedFile::fake()->create('program.jpg', 10, 'image/jpeg'),
        ]);

        $response->assertRedirect()
            ->assertSessionHas('success', 'Program added!');

        $program = Program::query()->sole();

        $this->assertSame('BSCS', $program->code);
        $this->assertStringStartsWith('storage/programs/', $program->image_path);
        Storage::disk('public')->assertExists(substr($program->image_path, strlen('storage/')));
    }

    public function test_valid_news_submission_creates_item_and_replaces_featured_item(): void
    {
        $this->actingAsAdmin();

        Storage::fake('public');

        $previousFeaturedNews = NewsItem::create([
            'title' => 'Previous Feature',
            'excerpt' => 'Previous excerpt',
            'category' => 'News',
            'image_path' => 'images/previous.jpg',
            'is_featured' => true,
            'published_date' => '2026-11-17',
        ]);

        $response = $this->post(route('admin.news.store'), [
            'title' => 'New Feature',
            'excerpt' => 'New excerpt',
            'category' => 'Announcement',
            'published_date' => '2026-11-18',
            'expires_at' => '2026-12-31',
            'body' => 'Detailed article body.',
            'image' => UploadedFile::fake()->create('news.jpg', 10, 'image/jpeg'),
            'is_featured' => '1',
            '_section' => 'news',
        ]);

        $response->assertRedirect()
            ->assertSessionHas('success', 'News item published!')
            ->assertSessionHas('_section', 'news');

        $this->assertDatabaseHas('news_items', [
            'title' => 'New Feature',
            'body' => 'Detailed article body.',
            'expires_at' => '2026-12-31 00:00:00',
            'is_featured' => true,
        ]);
        $this->assertDatabaseHas('news_items', [
            'id' => $previousFeaturedNews->id,
            'is_featured' => false,
        ]);

        $newsItem = NewsItem::query()->where('title', 'New Feature')->sole();
        $this->assertStringStartsWith('storage/news/', $newsItem->image_path);
        Storage::disk('public')->assertExists(substr($newsItem->image_path, strlen('storage/')));

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('activeSection', 'news')
            ->assertSee(route('admin.news.store'), false);
    }

    public function test_validation_error_keeps_the_active_dashboard_section(): void
    {
        $this->actingAsAdmin();

        $response = $this->post(route('admin.news.store'), [
            '_section' => 'news',
            'title' => '',
        ]);

        $response->assertRedirect()
            ->assertSessionHasErrors('title')
            ->assertSessionHas('_old_input', fn (array $oldInput): bool => $oldInput['_section'] === 'news');

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('activeSection', 'news')
            ->assertSee(route('admin.news.store'), false);
    }

    public function test_program_can_be_updated_without_replacing_its_image(): void
    {
        $this->actingAsAdmin();

        Storage::fake('public');
        Storage::disk('public')->put('programs/program.jpg', 'image');

        $program = Program::create([
            'code' => 'BSIT',
            'title' => 'Information Technology',
            'description' => 'Old description',
            'image_path' => 'storage/programs/program.jpg',
        ]);

        $response = $this->put(route('admin.programs.update', $program), [
            'code' => 'BSCS',
            'title' => 'Computer Science',
            'description' => 'Updated description',
        ]);

        $response->assertRedirect()
            ->assertSessionHas('success', 'Program updated!');

        $this->assertDatabaseHas('programs', [
            'id' => $program->id,
            'code' => 'BSCS',
            'title' => 'Computer Science',
            'description' => 'Updated description',
            'image_path' => 'storage/programs/program.jpg',
        ]);
        Storage::disk('public')->assertExists('programs/program.jpg');
    }

    public function test_news_item_can_be_updated_and_featured_status_can_replace_existing_feature(): void
    {
        $this->actingAsAdmin();

        Storage::fake('public');
        Storage::disk('public')->put('news/news.jpg', 'image');

        $previousFeaturedNews = NewsItem::create([
            'title' => 'Previous Feature',
            'excerpt' => 'Previous excerpt',
            'category' => 'News',
            'image_path' => 'images/previous.jpg',
            'is_featured' => true,
            'published_date' => '2026-11-17',
        ]);
        $newsItem = NewsItem::create([
            'title' => 'Campus Update',
            'excerpt' => 'Old excerpt',
            'category' => 'Announcement',
            'image_path' => 'storage/news/news.jpg',
            'is_featured' => false,
            'published_date' => '2026-11-18',
        ]);

        $response = $this->put(route('admin.news.update', $newsItem), [
            'title' => 'Updated Campus Update',
            'excerpt' => 'Updated excerpt',
            'category' => 'News',
            'published_date' => '2026-11-19',
            'expires_at' => '2026-12-31',
            'body' => 'Updated detailed article body.',
            'is_featured' => '1',
        ]);

        $response->assertRedirect()
            ->assertSessionHas('success', 'News item updated!');

        $this->assertDatabaseHas('news_items', [
            'id' => $newsItem->id,
            'title' => 'Updated Campus Update',
            'excerpt' => 'Updated excerpt',
            'category' => 'News',
            'published_date' => '2026-11-19 00:00:00',
            'expires_at' => '2026-12-31 00:00:00',
            'body' => 'Updated detailed article body.',
            'is_featured' => true,
        ]);
        $this->assertDatabaseHas('news_items', [
            'id' => $previousFeaturedNews->id,
            'is_featured' => false,
        ]);
        Storage::disk('public')->assertExists('news/news.jpg');
    }

    public function test_program_can_be_deleted_with_its_uploaded_image(): void
    {
        $this->actingAsAdmin();

        Storage::fake('public');
        Storage::disk('public')->put('programs/program.jpg', 'image');

        $program = Program::create([
            'code' => 'BSIT',
            'title' => 'Information Technology',
            'description' => 'Technology program',
            'image_path' => 'storage/programs/program.jpg',
        ]);

        $response = $this->delete(route('admin.programs.destroy', $program));

        $response->assertRedirect()
            ->assertSessionHas('success', 'Program deleted!');
        $this->assertDatabaseMissing('programs', ['id' => $program->id]);
        Storage::disk('public')->assertMissing('programs/program.jpg');
    }

    public function test_news_item_can_be_deleted_with_its_uploaded_image(): void
    {
        $this->actingAsAdmin();

        Storage::fake('public');
        Storage::disk('public')->put('news/news.jpg', 'image');

        $newsItem = NewsItem::create([
            'title' => 'Campus Update',
            'excerpt' => 'An update for students.',
            'category' => 'Announcement',
            'image_path' => 'storage/news/news.jpg',
            'is_featured' => false,
            'published_date' => '2026-11-18',
        ]);

        $response = $this->delete(route('admin.news.destroy', $newsItem));

        $response->assertRedirect()
            ->assertSessionHas('success', 'News item deleted!');
        $this->assertDatabaseMissing('news_items', ['id' => $newsItem->id]);
        Storage::disk('public')->assertMissing('news/news.jpg');
    }
}
