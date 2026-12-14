<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\BasicEducationLevel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BasicEducationLevelControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_a_basic_education_level(): void
    {
        $this->actingAsAdmin();

        $this->post(route('admin.basic-education-levels.store'), [
            'stage' => 'early_childhood',
            'name' => 'Nursery',
            'sort_order' => 0,
        ])->assertSessionHas('success');

        $level = BasicEducationLevel::query()->firstOrFail();
        $this->assertDatabaseHas('basic_education_levels', [
            'id' => $level->id,
            'stage' => 'early_childhood',
            'name' => 'Nursery',
            'sort_order' => 0,
        ]);

        $this->put(route('admin.basic-education-levels.update', $level), [
            'stage' => 'elementary',
            'name' => 'Kindergarten',
            'sort_order' => 1,
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('basic_education_levels', [
            'id' => $level->id,
            'stage' => 'elementary',
            'name' => 'Kindergarten',
            'sort_order' => 1,
        ]);

        $this->delete(route('admin.basic-education-levels.destroy', $level))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('basic_education_levels', ['id' => $level->id]);
    }

    public function test_admin_cannot_create_a_level_for_an_unknown_stage(): void
    {
        $this->actingAsAdmin();

        $this->post(route('admin.basic-education-levels.store'), [
            'stage' => 'college',
            'name' => 'Freshman',
            'sort_order' => 0,
        ])->assertSessionHasErrors('stage');

        $this->assertDatabaseMissing('basic_education_levels', ['name' => 'Freshman']);
    }
}
