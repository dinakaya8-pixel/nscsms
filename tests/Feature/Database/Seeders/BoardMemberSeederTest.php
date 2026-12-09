<?php

namespace Tests\Feature\Database\Seeders;

use App\Models\BoardMember;
use Database\Seeders\BoardMemberSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BoardMemberSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_board_and_administration_members_seed_with_empty_office_units_and_without_duplicates(): void
    {
        $this->seed(BoardMemberSeeder::class);
        $this->seed(BoardMemberSeeder::class);

        $president = BoardMember::query()
            ->whereNull('parent_id')
            ->where('name', 'LEAH MOORE-MANGADA, PhD')
            ->firstOrFail();
        $schoolPresident = BoardMember::query()
            ->where('name', 'Julie G. Castillo,PhD')
            ->firstOrFail();
        $dean = BoardMember::query()
            ->where('name', 'Ma. Helena V. Alumbres, JD, PhD')
            ->firstOrFail();
        $beedCoordinator = BoardMember::query()
            ->where('name', 'Erlinda Eufracio, PhD')
            ->firstOrFail();
        $educationFaculty = BoardMember::query()
            ->where('name', 'Erlinda Beros')
            ->firstOrFail();
        $nonTeachingMember = BoardMember::query()
            ->where('name', 'Glenda A. Mila')
            ->firstOrFail();
        $this->assertSame(59, BoardMember::query()->count());
        $this->assertDatabaseHas('board_members', [
            'name' => 'Melvin Moore-Mangada',
            'role' => 'Vice President',
            'group_label' => 'Board of Trustees',
            'department' => null,
        ]);
        $this->assertDatabaseHas('board_members', [
            'id' => $schoolPresident->id,
            'parent_id' => $president->id,
        ]);
        $this->assertDatabaseHas('board_members', [
            'id' => $dean->id,
            'parent_id' => $schoolPresident->id,
        ]);
        $this->assertDatabaseHas('board_members', [
            'id' => $beedCoordinator->id,
            'parent_id' => $dean->id,
        ]);
        $this->assertDatabaseHas('board_members', [
            'id' => $educationFaculty->id,
            'parent_id' => $beedCoordinator->id,
        ]);
        $this->assertDatabaseHas('board_members', [
            'name' => 'Claire C. Abuke, RN',
            'role' => 'School Nurse',
            'group_label' => 'Non-Teaching Personnel',
            'department' => null,
        ]);
        $this->assertSame(
            $dean->id,
            $nonTeachingMember->parent_id,
        );
        $this->assertSame(
            11,
            BoardMember::query()
                ->where('group_label', 'Non-Teaching Personnel')
                ->where('parent_id', $dean->id)
                ->count(),
        );
        $this->assertSame(
            4,
            BoardMember::query()
                ->where('group_label', 'Utility/Watchman')
                ->where('role', 'Utility/Watchman')
                ->where('parent_id', $dean->id)
                ->count(),
        );

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Julie G. Castillo,PhD')
            ->assertSee('Erlinda Beros')
            ->assertSee('Glenda A. Mila')
            ->assertSee('Focus on a branch or category')
            ->assertSee('Non-Teaching Personnel — Ma. Helena V. Alumbres, JD, PhD (11)')
            ->assertSee('Utility/Watchman — Ma. Helena V. Alumbres, JD, PhD (4)')
            ->assertSee('Edgar G. Moreno')
            ->assertSee('Fit view')
            ->assertSee('Zoom out');

        $this->assertSame(1, substr_count($response->getContent(), 'Erlinda Beros'));
        $this->assertSame(1, substr_count($response->getContent(), 'Glenda A. Mila'));
    }
}
