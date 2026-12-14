<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Program;
use App\Models\ProgramDetail;
use Database\Seeders\ProgramSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProgramDetailControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_program_creation_provisions_a_linked_detail_page(): void
    {
        $program = Program::create([
            'code' => 'BSIT',
            'title' => 'Bachelor of Science in Information Technology',
            'description' => 'Information technology program.',
            'image_path' => 'images/program-bsit.jpg',
        ]);

        $this->assertDatabaseHas('program_details', [
            'program_id' => $program->id,
            'slug' => 'bsit',
            'code' => 'BSIT',
            'title' => 'Bachelor of Science in Information Technology',
        ]);

        $this->assertSame($program->id, $program->programDetail->program_id);
    }

    public function test_program_seeder_creates_ptcp_with_complete_details_when_it_is_missing(): void
    {
        (new ProgramSeeder)->run();

        $ptcpProgram = Program::query()->where('code', 'PTCP')->sole();

        $this->assertSame(
            'Professional Teaching Certificate Program (PTCP) coursework offered by Northern Samar Colleges (NSC).',
            $ptcpProgram->description
        );
        $this->assertDatabaseHas('program_details', [
            'program_id' => $ptcpProgram->id,
            'slug' => 'ptcp',
            'code' => 'PTCP',
        ]);
    }

    public function test_public_page_provisions_a_detail_for_a_program_created_before_the_model_hook(): void
    {
        $program = Program::withoutEvents(fn (): Program => Program::create([
            'code' => 'BSOA',
            'title' => 'Bachelor of Science in Office Administration',
            'description' => 'Office administration program.',
            'image_path' => 'images/program-bsoa.jpg',
        ]));

        $this->get(route('programs.show', 'bsoa'))
            ->assertOk()
            ->assertSee('Bachelor of Science in Office Administration')
            ->assertSee('Office administration program.')
            ->assertSee('href="'.url('/?tab=academics-programs').'"', false)
            ->assertSee('Back to Programs');

        $this->assertDatabaseHas('program_details', [
            'program_id' => $program->id,
            'slug' => 'bsoa',
        ]);
    }

    public function test_admin_editor_provisions_pages_for_programs_created_before_the_model_hook(): void
    {
        $this->actingAsAdmin();

        $program = Program::withoutEvents(fn (): Program => Program::create([
            'code' => 'BSED',
            'title' => 'Bachelor of Secondary Education',
            'description' => 'Secondary education program.',
            'image_path' => 'images/program-bsed.jpg',
        ]));

        $this->get(route('admin.test', ['section' => 'program-details']))
            ->assertOk()
            ->assertSee('Manage Program Page')
            ->assertSee('+ Add Major')
            ->assertSee('+ Add Question / Accordion')
            ->assertDontSee('Majors with FAQs JSON')
            ->assertSee('Edit Page Details')
            ->assertSee('/programs/bsed');

        $this->assertDatabaseHas('program_details', [
            'program_id' => $program->id,
            'slug' => 'bsed',
        ]);
    }

    public function test_public_page_uses_nsc_fallback_images_for_invalid_or_missing_paths(): void
    {
        $program = Program::create([
            'code' => 'PTCP',
            'title' => 'Professional Teaching Certificate Program',
            'description' => 'PTCP program.',
            'image_path' => 'images/program-ptcp.png',
        ]);
        $program->programDetail->update([
            'banner_image' => 'https://example.test/search/banner',
            'head_photo' => 'missing-head-photo.jpg',
            'updates' => [['title' => 'PTCP Update', 'image' => 'missing-update-image.jpg']],
        ]);

        $this->get(route('programs.show', 'ptcp'))
            ->assertOk()
            ->assertSee(asset('images/nsc-people.jpg'), false)
            ->assertSee(asset('images/placeholder.png'), false)
            ->assertDontSee('https://example.test/search/banner', false);
    }

    public function test_admin_can_save_program_page_images_and_content(): void
    {
        $this->actingAsAdmin();

        Storage::fake('public');

        $program = Program::create([
            'code' => 'BSIT',
            'title' => 'Information Technology',
            'description' => 'Technology program.',
            'image_path' => 'images/program-bsit.jpg',
        ]);

        $response = $this->post(route('program-details.save'), [
            'program_id' => $program->id,
            'slug' => 'bsit',
            'code' => 'BSIT',
            'title' => 'Information Technology',
            'overview' => 'Updated program overview.',
            'majors_json' => '[{"title":"Web Development","description":"","faqs":[]}]',
            'program_faqs_json' => '[{"question":"What is BSIT?","answer":"An NSC degree program."}]',
            'updates_json' => '[{"title":"IT Week","excerpt":"Annual program event."}]',
            'banner_image' => $this->fakePng('banner.png'),
            'head_photo' => $this->fakePng('head.png'),
            'update_images' => [
                0 => $this->fakePng('update.png'),
            ],
        ]);

        $response->assertRedirect()
            ->assertSessionHas('success', 'Program page details saved.');

        $detail = ProgramDetail::query()->where('program_id', $program->id)->sole();

        $this->assertSame('Updated program overview.', $detail->overview);
        $this->assertSame('Web Development', $detail->majors[0]['title']);
        $this->assertSame('What is BSIT?', $detail->program_faqs[0]['question']);
        $this->assertSame('IT Week', $detail->updates[0]['title']);
        $this->assertStringStartsWith('storage/program-details/banners/', $detail->banner_image);
        $this->assertStringStartsWith('storage/program-details/heads/', $detail->head_photo);
        $this->assertStringStartsWith('storage/program-details/updates/', $detail->updates[0]['image']);

        Storage::disk('public')->assertExists(substr($detail->banner_image, strlen('storage/')));
        Storage::disk('public')->assertExists(substr($detail->head_photo, strlen('storage/')));
        Storage::disk('public')->assertExists(substr($detail->updates[0]['image'], strlen('storage/')));
    }

    public function test_admin_saves_structured_major_faqs_and_public_page_renders_bullets(): void
    {
        $this->actingAsAdmin();

        $program = Program::create([
            'code' => 'BSIT',
            'title' => 'Information Technology',
            'description' => 'Technology program.',
            'image_path' => 'images/program-bsit.jpg',
        ]);

        $this->post(route('program-details.save'), [
            'program_id' => $program->id,
            'slug' => 'bsit',
            'code' => 'BSIT',
            'title' => 'Information Technology',
            'overview' => 'Updated program overview.',
            'majors_submitted' => '1',
            'majors' => [
                [
                    'title' => 'Major in Human Resource Management',
                    'description' => 'A detailed major overview.',
                    'faqs' => [
                        [
                            'question' => 'What are the core subjects?',
                            'intro' => 'Core subjects typically include:',
                            'bullets_input' => " Human Resource Management \n\nOrganizational Behavior\r\nLabor and Employment Law ",
                            'answer' => 'Legacy answer content remains available.',
                        ],
                        [
                            'question' => 'Legacy FAQ question',
                            'answer' => 'Legacy answer content remains visible.',
                        ],
                    ],
                ],
            ],
        ])->assertRedirect()
            ->assertSessionHas('success', 'Program page details saved.');

        $detail = $program->programDetail()->firstOrFail();
        $this->assertSame([
            [
                'title' => 'Major in Human Resource Management',
                'description' => 'A detailed major overview.',
                'faqs' => [
                    [
                        'question' => 'What are the core subjects?',
                        'intro' => 'Core subjects typically include:',
                        'bullets' => [
                            'Human Resource Management',
                            'Organizational Behavior',
                            'Labor and Employment Law',
                        ],
                        'answer' => 'Legacy answer content remains available.',
                    ],
                    [
                        'question' => 'Legacy FAQ question',
                        'intro' => '',
                        'bullets' => [],
                        'answer' => 'Legacy answer content remains visible.',
                    ],
                ],
            ],
        ], $detail->majors);

        $this->get(route('programs.show', 'bsit'))
            ->assertOk()
            ->assertSee('Major in Human Resource Management')
            ->assertSee('A detailed major overview.')
            ->assertSee('Core subjects typically include:')
            ->assertSee('Human Resource Management')
            ->assertSee('Organizational Behavior')
            ->assertSee('Labor and Employment Law')
            ->assertSee('Legacy answer content remains visible.')
            ->assertSee('<ul class="list-disc space-y-1.5 pl-5">', false);

        $this->get(route('admin.test'))
            ->assertOk()
            ->assertSee('Major in Human Resource Management')
            ->assertSee('Core subjects typically include:')
            ->assertSee('Human Resource Management')
            ->assertSee('Legacy answer content remains visible.');
    }

    public function test_admin_can_clear_all_majors_with_the_structured_editor(): void
    {
        $this->actingAsAdmin();

        $program = Program::create([
            'code' => 'BSOA',
            'title' => 'Office Administration',
            'description' => 'Office administration program.',
            'image_path' => 'images/program-bsoa.jpg',
        ]);
        $program->programDetail->update([
            'majors' => [['title' => 'Existing major', 'description' => '', 'faqs' => []]],
        ]);

        $this->post(route('program-details.save'), [
            'program_id' => $program->id,
            'slug' => 'bsoa',
            'code' => 'BSOA',
            'title' => 'Office Administration',
            'overview' => 'Updated overview.',
            'majors_submitted' => '1',
        ])->assertRedirect()
            ->assertSessionHas('success', 'Program page details saved.');

        $this->assertSame([], $program->programDetail()->firstOrFail()->majors);
    }

    public function test_admin_cannot_save_a_major_faq_without_a_question(): void
    {
        $this->actingAsAdmin();

        $program = Program::create([
            'code' => 'BSED',
            'title' => 'Secondary Education',
            'description' => 'Education program.',
            'image_path' => 'images/program-bsed.jpg',
        ]);
        $program->programDetail->update([
            'majors' => [['title' => 'Existing major', 'description' => '', 'faqs' => []]],
        ]);

        $this->from(route('admin.test'))
            ->post(route('program-details.save'), [
                'program_id' => $program->id,
                'slug' => 'bsed',
                'code' => 'BSED',
                'title' => 'Secondary Education',
                'overview' => 'Updated overview.',
                'majors_submitted' => '1',
                'majors' => [
                    [
                        'title' => 'New major',
                        'description' => 'Description.',
                        'faqs' => [
                            [
                                'intro' => 'Introduction.',
                                'bullets_input' => 'One subject',
                            ],
                        ],
                    ],
                ],
            ])
            ->assertRedirect(route('admin.test'))
            ->assertSessionHasErrors('majors.0.faqs.0.question');

        $this->assertSame(
            'Existing major',
            $program->programDetail()->firstOrFail()->majors[0]['title']
        );
    }

    public function test_admin_can_replace_majors_with_the_quick_lines_field(): void
    {
        $this->actingAsAdmin();

        $program = Program::create([
            'code' => 'BSIT',
            'title' => 'Information Technology',
            'description' => 'Technology program.',
            'image_path' => 'images/program-bsit.jpg',
        ]);
        $program->programDetail->update([
            'majors' => [['title' => 'Old specialization', 'description' => '', 'faqs' => []]],
        ]);

        $this->post(route('program-details.save'), [
            'program_id' => $program->id,
            'slug' => 'bsit',
            'code' => 'BSIT',
            'title' => 'Information Technology',
            'overview' => 'Updated overview.',
            'majors_json' => '',
            'majors_lines' => "New specialization\nSecond specialization",
        ])->assertRedirect()
            ->assertSessionHas('success', 'Program page details saved.');

        $this->assertSame(
            ['New specialization', 'Second specialization'],
            array_column($program->programDetail()->firstOrFail()->majors, 'title')
        );
    }

    public function test_admin_can_clear_all_majors_by_submitting_blank_major_fields(): void
    {
        $this->actingAsAdmin();

        $program = Program::create([
            'code' => 'BSED',
            'title' => 'Secondary Education',
            'description' => 'Education program.',
            'image_path' => 'images/program-bsed.jpg',
        ]);
        $program->programDetail->update([
            'majors' => [['title' => 'Old specialization', 'description' => '', 'faqs' => []]],
        ]);

        $this->post(route('program-details.save'), [
            'program_id' => $program->id,
            'slug' => 'bsed',
            'code' => 'BSED',
            'title' => 'Secondary Education',
            'overview' => 'Updated overview.',
            'majors_json' => '',
            'majors_lines' => '',
        ])->assertRedirect()
            ->assertSessionHas('success', 'Program page details saved.');

        $this->assertSame([], $program->programDetail()->firstOrFail()->majors);
    }

    public function test_saving_without_new_images_preserves_current_page_images(): void
    {
        $this->actingAsAdmin();

        Storage::fake('public');
        Storage::disk('public')->put('program-details/banners/current.jpg', 'image');
        Storage::disk('public')->put('program-details/heads/current.jpg', 'image');
        Storage::disk('public')->put('program-details/updates/current.jpg', 'image');

        $program = Program::create([
            'code' => 'BSHM',
            'title' => 'Hospitality Management',
            'description' => 'Hospitality program.',
            'image_path' => 'images/program-bshm.jpg',
        ]);
        $detail = $program->programDetail;
        $detail->update([
            'banner_image' => 'storage/program-details/banners/current.jpg',
            'head_photo' => 'storage/program-details/heads/current.jpg',
            'updates' => [['title' => 'Campus event', 'image' => 'storage/program-details/updates/current.jpg']],
        ]);

        $this->post(route('program-details.save'), [
            'program_id' => $program->id,
            'slug' => 'bshm',
            'code' => 'BSHM',
            'title' => 'Hospitality Management',
            'overview' => 'Updated overview.',
        ])->assertRedirect()
            ->assertSessionHas('success', 'Program page details saved.');

        $detail->refresh();

        $this->assertSame('storage/program-details/banners/current.jpg', $detail->banner_image);
        $this->assertSame('storage/program-details/heads/current.jpg', $detail->head_photo);
        $this->assertSame('storage/program-details/updates/current.jpg', $detail->updates[0]['image']);
        Storage::disk('public')->assertExists('program-details/banners/current.jpg');
        Storage::disk('public')->assertExists('program-details/heads/current.jpg');
        Storage::disk('public')->assertExists('program-details/updates/current.jpg');
    }

    public function test_removing_an_update_keeps_the_remaining_update_image(): void
    {
        $this->actingAsAdmin();

        Storage::fake('public');
        Storage::disk('public')->put('program-details/updates/first.jpg', 'first image');
        Storage::disk('public')->put('program-details/updates/second.jpg', 'second image');

        $program = Program::create([
            'code' => 'BSIT',
            'title' => 'Information Technology',
            'description' => 'Information technology program.',
            'image_path' => 'images/program-bsit.jpg',
        ]);
        $detail = $program->programDetail;
        $detail->update([
            'updates' => [
                ['title' => 'Remove this update', 'image' => 'storage/program-details/updates/first.jpg'],
                ['title' => 'Keep this update', 'image' => 'storage/program-details/updates/second.jpg'],
            ],
        ]);

        $this->post(route('program-details.save'), [
            'program_id' => $program->id,
            'slug' => 'bsit',
            'code' => 'BSIT',
            'title' => 'Information Technology',
            'overview' => 'Updated overview.',
            'updates_json' => '[{"title":"Keep this update","_source_index":1},{"title":"New update","_source_index":null}]',
        ])->assertRedirect()
            ->assertSessionHas('success', 'Program page details saved.');

        $this->assertSame(
            [
                ['title' => 'Keep this update', 'image' => 'storage/program-details/updates/second.jpg'],
                ['title' => 'New update'],
            ],
            $detail->refresh()->updates
        );
    }

    public function test_invalid_program_updates_json_is_rejected_without_changing_saved_content(): void
    {
        $this->actingAsAdmin();

        $program = Program::create([
            'code' => 'BEED',
            'title' => 'Elementary Education',
            'description' => 'Education program.',
            'image_path' => 'images/program-beed.jpg',
        ]);

        $this->from(route('admin.test'))
            ->post(route('program-details.save'), [
                'program_id' => $program->id,
                'slug' => 'beed',
                'code' => 'BEED',
                'title' => 'Elementary Education',
                'overview' => 'Updated overview.',
                'updates_json' => 'not-json',
            ])
            ->assertRedirect(route('admin.test'))
            ->assertSessionHasErrors('updates_json');

        $this->assertDatabaseHas('program_details', [
            'program_id' => $program->id,
            'overview' => 'Education program.',
        ]);
    }

    private function fakePng(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            $name,
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVQIHWP4z8DwHwAFgAI/AV7gRzMAAAAASUVORK5CYII=', true) ?: ''
        );
    }
}
