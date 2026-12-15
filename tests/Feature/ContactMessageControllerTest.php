<?php

namespace Tests\Feature;

use App\Models\BasicEducationLevel;
use App\Models\ContactMessage;
use App\Models\Program;
use App\Models\SeniorHighTrack;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Tests\TestCase;

class ContactMessageControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_contact_message_is_persisted_with_metadata(): void
    {
        $this->travelTo('2026-12-14 10:00:00');
        Program::create([
            'code' => 'BSIT',
            'title' => 'Bachelor of Science in Information Technology',
            'description' => 'Technology program',
            'image_path' => 'images/program-bsit.jpg',
        ]);

        $payload = $this->validPayload(['course' => 'BSIT']);

        $this->withServerVariables([
            'REMOTE_ADDR' => '203.0.113.10',
            'HTTP_USER_AGENT' => 'Test Browser',
        ])
            ->post(route('contact-messages.store'), $payload)
            ->assertRedirect(route('home', ['tab' => 'about-contact']))
            ->assertSessionHas(
                'contact_success',
                'Thank you! Your inquiry has been received. We will send our response to the email address you provided.',
            );

        $this->get(route('home', ['tab' => 'about-contact']))
            ->assertOk()
            ->assertSee('We will send our response to the email address you provided.');

        $this->assertDatabaseCount('contact_messages', 1);
        $this->assertDatabaseHas('contact_messages', [
            'sender_name' => 'Jordan Cruz',
            'email' => 'jordan@example.com',
            'student_type' => 'college',
            'id_number' => '2026-00123',
            'year_level' => '1st Year',
            'course' => 'BSIT',
            'subject' => 'admissions',
            'message' => 'I need help with my admission requirements.',
            'duplicate_hash' => ContactMessage::duplicateHash(
                'jordan@example.com',
                'admissions',
                'I need help with my admission requirements.',
            ),
            'duplicate_window' => intdiv(now()->timestamp, 600),
            'ip_address' => '203.0.113.10',
            'user_agent' => 'Test Browser',
        ]);
    }

    public function test_landing_contact_form_replaces_college_with_student_type_and_senior_high_tracks(): void
    {
        $this->createSeniorHighEducationRecords();

        $this->get('/')
            ->assertOk()
            ->assertSee('Basic Education Student')
            ->assertSee('Academic Track')
            ->assertSee('Senior High School Year 1')
            ->assertSee('Science, Technology, Engineering, Mathematics (STEM)')
            ->assertDontSee('name="college"', false);
    }

    public function test_empty_contact_submission_returns_validation_errors(): void
    {
        $this->from(route('home', ['tab' => 'about-contact']))
            ->post(route('contact-messages.store'), [])
            ->assertRedirect(route('home', ['tab' => 'about-contact']))
            ->assertSessionHasErrors(['name', 'email', 'student_type', 'subject', 'message', 'form_started_at']);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_honeypot_submission_is_rejected(): void
    {
        $this->travelTo('2026-12-14 10:00:00');

        $this->from(route('home', ['tab' => 'about-contact']))
            ->post(route('contact-messages.store'), $this->validPayload(['website' => 'spam.example']))
            ->assertRedirect(route('home', ['tab' => 'about-contact']))
            ->assertSessionHasErrors('website');

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_instant_contact_submission_is_rejected(): void
    {
        $this->travelTo('2026-12-14 10:00:00');

        $this->from(route('home', ['tab' => 'about-contact']))
            ->post(route('contact-messages.store'), $this->validPayload([
                'form_started_at' => $this->formStartedAt(0),
            ]))
            ->assertRedirect(route('home', ['tab' => 'about-contact']))
            ->assertSessionHasErrors('form_started_at');

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_near_identical_message_is_rejected_within_ten_minutes(): void
    {
        $this->travelTo('2026-12-14 10:00:00');
        $payload = $this->validPayload();

        $this->post(route('contact-messages.store'), $payload)
            ->assertRedirect(route('home', ['tab' => 'about-contact']))
            ->assertSessionHas('contact_success');

        $this->from(route('home', ['tab' => 'about-contact']))
            ->post(route('contact-messages.store'), $payload)
            ->assertRedirect(route('home', ['tab' => 'about-contact']))
            ->assertSessionHasErrors('message');

        $this->assertDatabaseCount('contact_messages', 1);
    }

    public function test_senior_high_basic_education_message_persists_the_selected_academic_track(): void
    {
        $this->travelTo('2026-12-14 10:00:00');
        $this->createSeniorHighEducationRecords();

        $this->post(route('contact-messages.store'), $this->validPayload([
            'student_type' => 'basic_education',
            'basic_education_stage' => 'senior_high',
            'year_level' => 'Senior High School Year 1',
            'course' => 'Science, Technology, Engineering, Mathematics (STEM)',
        ]))
            ->assertRedirect(route('home', ['tab' => 'about-contact']))
            ->assertSessionHas('contact_success');

        $this->assertDatabaseHas('contact_messages', [
            'student_type' => 'basic_education',
            'year_level' => 'Senior High School Year 1',
            'course' => 'Science, Technology, Engineering, Mathematics (STEM)',
        ]);
    }

    public function test_basic_education_message_rejects_an_unknown_academic_track(): void
    {
        $this->travelTo('2026-12-14 10:00:00');
        $this->createSeniorHighEducationRecords();

        $this->from(route('home', ['tab' => 'about-contact']))
            ->post(route('contact-messages.store'), $this->validPayload([
                'student_type' => 'basic_education',
                'basic_education_stage' => 'senior_high',
                'year_level' => 'Senior High School Year 1',
                'course' => 'Unknown Track',
            ]))
            ->assertRedirect(route('home', ['tab' => 'about-contact']))
            ->assertSessionHasErrors('course');

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_contact_route_rate_limits_repeated_requests_by_ip(): void
    {
        $this->travelTo('2026-12-14 10:00:00');

        for ($attempt = 1; $attempt <= 6; $attempt++) {
            $response = $this->withServerVariables([
                'REMOTE_ADDR' => '203.0.113.11',
            ])
                ->post(route('contact-messages.store'), $this->validPayload([
                    'message' => 'Unique contact message '.$attempt,
                ]));

            if ($attempt === 6) {
                $response->assertTooManyRequests();
            } else {
                $response->assertRedirect(route('home', ['tab' => 'about-contact']));
            }
        }

        $this->assertDatabaseCount('contact_messages', 5);
    }

    public function test_admin_contact_messages_page_requires_authentication(): void
    {
        $this->get(route('admin.contact-messages.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_search_filter_and_sort_contact_messages(): void
    {
        $this->actingAsAdmin();

        ContactMessage::factory()->create([
            'sender_name' => 'Older Needle',
            'message' => 'Needle older',
            'created_at' => now()->subHour(),
            'updated_at' => now()->subHour(),
        ]);
        ContactMessage::factory()->create([
            'sender_name' => 'Newer Needle',
            'message' => 'Needle newer',
            'created_at' => now()->subMinutes(10),
            'updated_at' => now()->subMinutes(10),
        ]);
        ContactMessage::factory()->create([
            'sender_name' => 'Unmatched Sender',
            'message' => 'No search term',
        ]);

        $this->get(route('admin.contact-messages.index', [
            'search' => 'Needle',
            'status' => 'unread',
            'sort' => 'newest',
        ]))
            ->assertOk()
            ->assertSee('Newer Needle')
            ->assertSee('Older Needle')
            ->assertDontSee('Unmatched Sender')
            ->assertSeeInOrder(['Newer Needle', 'Older Needle']);
    }

    public function test_admin_contact_page_links_back_to_the_dashboard(): void
    {
        $this->actingAsAdmin();

        $this->get(route('admin.contact-messages.index'))
            ->assertOk()
            ->assertSee(route('admin.dashboard'), false);
    }

    public function test_admin_can_view_full_message_and_it_is_marked_read(): void
    {
        $this->actingAsAdmin();
        $message = ContactMessage::factory()->create([
            'sender_name' => '<script>alert("x")</script>',
            'message' => 'Full message details.',
        ]);

        $this->get(route('admin.contact-messages.show', $message))
            ->assertOk()
            ->assertSee('Full message details.')
            ->assertSee('&lt;script&gt;alert(&quot;x&quot;)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert("x")</script>', false);

        $message->refresh();
        $this->assertNotNull($message->read_at);
    }

    public function test_admin_can_change_status_and_delete_a_contact_message(): void
    {
        $this->actingAsAdmin();
        $message = ContactMessage::factory()->create();

        $this->patch(route('admin.contact-messages.update', $message), ['status' => 'archive'])
            ->assertRedirect()
            ->assertSessionHas('success', 'Contact message archived.');

        $message->refresh();
        $this->assertNotNull($message->archived_at);

        $this->patch(route('admin.contact-messages.update', $message), ['status' => 'unarchive'])
            ->assertRedirect()
            ->assertSessionHas('success', 'Contact message restored.');

        $message->refresh();
        $this->assertNull($message->archived_at);

        $this->patch(route('admin.contact-messages.update', $message), ['status' => 'read'])
            ->assertRedirect()
            ->assertSessionHas('success', 'Contact message marked as read.');

        $message->refresh();
        $this->assertNotNull($message->read_at);

        $this->patch(route('admin.contact-messages.update', $message), ['status' => 'unread'])
            ->assertRedirect(route('admin.contact-messages.index'))
            ->assertSessionHas('success', 'Contact message marked as unread.');

        $message->refresh();
        $this->assertNull($message->read_at);

        $this->delete(route('admin.contact-messages.destroy', $message))
            ->assertRedirect(route('admin.contact-messages.index'))
            ->assertSessionHas('success', 'Contact message deleted.');

        $this->assertModelMissing($message);
    }

    private function validPayload(array $overrides = []): array
    {
        return array_replace([
            'name' => 'Jordan Cruz',
            'email' => 'JORDAN@example.com',
            'student_type' => 'college',
            'id_number' => '2026-00123',
            'year_level' => '1st Year',
            'course' => 'na',
            'subject' => 'admissions',
            'message' => 'I need help with my admission requirements.',
            'website' => '',
            'form_started_at' => $this->formStartedAt(3),
        ], $overrides);
    }

    private function formStartedAt(int $secondsAgo): string
    {
        return Crypt::encryptString((string) now()->subSeconds($secondsAgo)->getTimestamp());
    }

    private function createSeniorHighEducationRecords(): void
    {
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
    }
}
