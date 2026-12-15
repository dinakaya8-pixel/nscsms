<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\HealthProtocol;
use Database\Seeders\HealthProtocolSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HealthProtocolControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_page_shows_an_empty_state_without_protocols(): void
    {
        $this->get(route('home', ['tab' => 'more-health']))
            ->assertOk()
            ->assertSee('Safety and Health Office Protocol')
            ->assertSee('No safety and health protocols have been published yet.')
            ->assertDontSee('School Physician')
            ->assertDontSee('School Dentist')
            ->assertDontSee('Medical and Dental');
    }

    public function test_seeder_creates_editable_starter_protocols_without_replacing_existing_content(): void
    {
        (new HealthProtocolSeeder)->run();
        HealthProtocol::query()
            ->where('title', 'Health Office Visit')
            ->update(['title' => 'Edited Health Office']);
        (new HealthProtocolSeeder)->run();

        $this->assertDatabaseCount('health_protocols', 2);
        $this->assertDatabaseCount('health_protocol_items', 4);

        $this->get(route('home', ['tab' => 'more-health']))
            ->assertOk()
            ->assertSee('Edited Health Office')
            ->assertSee('Minor Health Support')
            ->assertSee('Check with the office about clinic availability');
    }

    public function test_public_page_renders_protocol_cards_and_steps_in_saved_order(): void
    {
        $earthquakeProtocol = HealthProtocol::query()->create([
            'title' => 'Earthquake Response',
            'icon' => 'earthquake',
            'sort_order' => 1,
        ]);
        $earthquakeProtocol->items()->create([
            'detail' => 'Follow the marked evacuation route.',
            'sort_order' => 0,
        ]);

        $fireProtocol = HealthProtocol::query()->create([
            'title' => 'Fire Response',
            'icon' => 'fire',
            'sort_order' => 0,
        ]);
        $fireProtocol->items()->createMany([
            ['detail' => 'Use the nearest safe exit.', 'sort_order' => 1],
            ['detail' => 'Alert the campus response team.', 'sort_order' => 0],
        ]);

        $response = $this->get(route('home', ['tab' => 'more-health']))
            ->assertOk()
            ->assertSee('Safety and Health Office Protocol')
            ->assertSee('Fire Response')
            ->assertSee('Alert the campus response team.')
            ->assertSee('Use the nearest safe exit.')
            ->assertSee('Earthquake Response')
            ->assertSee('Follow the marked evacuation route.')
            ->assertDontSee('School Physician')
            ->assertDontSee('School Dentist');

        $response->assertSeeInOrder([
            'Fire Response',
            'Alert the campus response team.',
            'Use the nearest safe exit.',
            'Earthquake Response',
            'Follow the marked evacuation route.',
        ]);
    }

    public function test_admin_can_create_reorder_edit_and_delete_protocols_and_steps(): void
    {
        $this->actingAsAdmin();
        $originalSafetyProtocol = HealthProtocol::query()->create([
            'title' => 'Original Safety Protocol',
            'icon' => 'shield',
            'sort_order' => 0,
        ]);
        $originalSafetyProtocol->items()->create([
            'detail' => 'Original safety step.',
            'sort_order' => 0,
        ]);
        $originalHealthProtocol = HealthProtocol::query()->create([
            'title' => 'Original Health Protocol',
            'icon' => 'medical',
            'sort_order' => 1,
        ]);
        $originalHealthProtocol->items()->create([
            'detail' => 'Original health step.',
            'sort_order' => 0,
        ]);

        $this->get(route('admin.test', ['section' => 'health-protocols']))
            ->assertOk()
            ->assertSee('Protocol cards')
            ->assertSee('Live preview')
            ->assertSee('Add protocol')
            ->assertSee('Original Safety Protocol')
            ->assertSee('Original Health Protocol')
            ->assertDontSee('<textarea', false);

        $this->post(route('health-protocols.save'), [
            'protocols' => [
                [
                    'title' => 'New Health Protocol',
                    'icon' => 'medical',
                    'items' => ['Contact the office.', 'Follow staff instructions.'],
                ],
                [
                    'title' => 'Updated Safety Protocol',
                    'icon' => 'shield',
                    'items' => ['Move to a designated safe area.'],
                ],
            ],
            '_section' => 'health-protocols',
        ])
            ->assertRedirect(route('admin.dashboard', ['section' => 'health-protocols']))
            ->assertSessionHas('success', 'Health protocols saved.');

        $this->assertDatabaseCount('health_protocols', 2);
        $this->assertDatabaseCount('health_protocol_items', 3);
        $this->assertDatabaseHas('health_protocols', [
            'title' => 'New Health Protocol',
            'sort_order' => 0,
        ]);
        $this->assertDatabaseHas('health_protocols', [
            'title' => 'Updated Safety Protocol',
            'sort_order' => 1,
        ]);
        $this->assertDatabaseMissing('health_protocols', [
            'title' => 'Original Safety Protocol',
        ]);
        $this->assertDatabaseMissing('health_protocols', [
            'title' => 'Original Health Protocol',
        ]);
        $this->assertDatabaseHas('health_protocol_items', [
            'detail' => 'Follow staff instructions.',
            'sort_order' => 1,
        ]);

        $this->get(route('home', ['tab' => 'more-health']))
            ->assertOk()
            ->assertSeeInOrder([
                'New Health Protocol',
                'Contact the office.',
                'Follow staff instructions.',
                'Updated Safety Protocol',
                'Move to a designated safe area.',
            ]);

        $this->post(route('health-protocols.save'), [
            'protocols' => [
                [
                    'title' => 'Updated Safety Protocol',
                    'icon' => 'shield',
                    'items' => ['Move to a designated safe area.'],
                ],
            ],
            '_section' => 'health-protocols',
        ])->assertRedirect(route('admin.dashboard', ['section' => 'health-protocols']));

        $this->assertDatabaseCount('health_protocols', 1);
        $this->assertDatabaseCount('health_protocol_items', 1);
        $this->assertDatabaseMissing('health_protocols', ['title' => 'New Health Protocol']);

        $this->post(route('health-protocols.save'), [
            '_section' => 'health-protocols',
        ])->assertRedirect(route('admin.dashboard', ['section' => 'health-protocols']));

        $this->assertDatabaseCount('health_protocols', 0);
        $this->assertDatabaseCount('health_protocol_items', 0);
    }

    public function test_health_protocol_updates_require_admin_authentication(): void
    {
        $this->post(route('health-protocols.save'), [])
            ->assertRedirect(route('admin.login'));
    }

    public function test_health_protocol_update_rejects_invalid_icons_without_changing_saved_data(): void
    {
        $this->actingAsAdmin();
        $protocol = HealthProtocol::query()->create([
            'title' => 'Existing Protocol',
            'icon' => 'shield',
            'sort_order' => 0,
        ]);

        $this->from(route('admin.dashboard', ['section' => 'health-protocols']))
            ->post(route('health-protocols.save'), [
                'protocols' => [
                    [
                        'title' => 'Invalid Protocol',
                        'icon' => 'not-an-icon',
                        'items' => ['A step.'],
                    ],
                ],
                '_section' => 'health-protocols',
            ])
            ->assertRedirect(route('admin.dashboard', ['section' => 'health-protocols']))
            ->assertSessionHasErrors(['protocols.0.icon']);

        $this->assertDatabaseCount('health_protocols', 1);
        $this->assertDatabaseHas('health_protocols', [
            'id' => $protocol->id,
            'title' => 'Existing Protocol',
            'icon' => 'shield',
        ]);
    }
}
