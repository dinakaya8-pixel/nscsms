<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\BoardMember;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BoardMemberControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_persists_parent_and_group_label_for_board_member(): void
    {
        $this->actingAsAdmin();

        $parent = BoardMember::create([
            'name' => 'Board Chair',
            'role' => 'Chair',
        ]);

        $response = $this->from(route('admin.test'))->post(route('board-members.store'), [
            'parent_id' => $parent->id,
            'name' => 'Board Trustee',
            'role' => 'Trustee',
            'group_label' => 'Board of Trustees',
        ]);

        $response->assertRedirect(route('admin.test'))
            ->assertSessionHas('board_status', 'Board member added successfully.');

        $this->assertDatabaseHas('board_members', [
            'parent_id' => $parent->id,
            'name' => 'Board Trustee',
            'group_label' => 'Board of Trustees',
        ]);
    }

    public function test_update_persists_parent_and_group_label_for_board_member(): void
    {
        $this->actingAsAdmin();

        $oldParent = BoardMember::create([
            'name' => 'Old Chair',
            'role' => 'Chair',
        ]);
        $newParent = BoardMember::create([
            'name' => 'New Chair',
            'role' => 'Chair',
        ]);
        $boardMember = BoardMember::create([
            'parent_id' => $oldParent->id,
            'name' => 'Board Trustee',
            'role' => 'Trustee',
            'group_label' => 'Old Group',
        ]);

        $response = $this->from(route('admin.test'))->put(route('board-members.update', $boardMember), [
            'parent_id' => $newParent->id,
            'name' => 'Board Trustee',
            'role' => 'Trustee',
            'group_label' => 'Board of Trustees',
        ]);

        $response->assertRedirect(route('admin.test'))
            ->assertSessionHas('board_status', 'Board member updated.');

        $this->assertDatabaseHas('board_members', [
            'id' => $boardMember->id,
            'parent_id' => $newParent->id,
            'group_label' => 'Board of Trustees',
        ]);
    }

    public function test_update_rejects_a_member_as_its_own_parent(): void
    {
        $this->actingAsAdmin();

        $boardMember = BoardMember::create([
            'name' => 'Board Trustee',
            'role' => 'Trustee',
        ]);

        $response = $this->from(route('admin.test'))->put(route('board-members.update', $boardMember), [
            'parent_id' => $boardMember->id,
            'name' => $boardMember->name,
            'role' => $boardMember->role,
        ]);

        $response->assertRedirect(route('admin.test'))
            ->assertSessionHasErrors('parent_id');

        $this->assertDatabaseHas('board_members', [
            'id' => $boardMember->id,
            'parent_id' => null,
        ]);
    }
}
