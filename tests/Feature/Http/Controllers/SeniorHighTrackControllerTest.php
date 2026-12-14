<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\SeniorHighTrack;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeniorHighTrackControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_a_senior_high_track(): void
    {
        $this->actingAsAdmin();

        $this->post(route('admin.senior-high-tracks.store'), [
            'category' => 'academic',
            'name' => 'STEM',
            'sort_order' => 0,
        ])->assertSessionHas('success');

        $track = SeniorHighTrack::query()->firstOrFail();
        $this->assertDatabaseHas('senior_high_tracks', [
            'id' => $track->id,
            'category' => 'academic',
            'name' => 'STEM',
            'sort_order' => 0,
        ]);

        $this->put(route('admin.senior-high-tracks.update', $track), [
            'category' => 'technical_vocational',
            'name' => 'Information Communication Technology (ICT)',
            'sort_order' => 1,
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('senior_high_tracks', [
            'id' => $track->id,
            'category' => 'technical_vocational',
            'name' => 'Information Communication Technology (ICT)',
            'sort_order' => 1,
        ]);

        $this->delete(route('admin.senior-high-tracks.destroy', $track))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('senior_high_tracks', ['id' => $track->id]);
    }

    public function test_admin_cannot_create_a_track_for_an_unknown_category(): void
    {
        $this->actingAsAdmin();

        $this->post(route('admin.senior-high-tracks.store'), [
            'category' => 'arts',
            'name' => 'Invalid Track',
            'sort_order' => 0,
        ])->assertSessionHasErrors('category');

        $this->assertDatabaseMissing('senior_high_tracks', ['name' => 'Invalid Track']);
    }
}
