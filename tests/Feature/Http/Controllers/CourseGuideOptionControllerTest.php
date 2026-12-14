<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\CourseGuideOption;
use App\Models\Program;
use Database\Seeders\CourseGuideOptionSeeder;
use Database\Seeders\ProgramSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseGuideOptionControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_course_guide_options_with_programs(): void
    {
        $this->actingAsAdmin();

        $firstProgram = Program::create([
            'code' => 'BSIT',
            'title' => 'Information Technology',
            'description' => 'Technology program',
            'image_path' => 'images/program-bsit.jpg',
        ]);
        $secondProgram = Program::create([
            'code' => 'BSOA',
            'title' => 'Office Administration',
            'description' => 'Administration program',
            'image_path' => 'images/program-bsoa.jpg',
        ]);

        $this->post(route('course-guide-options.store'), [
            'title' => 'Technology interests',
            'description' => 'Students interested in technology.',
            'sort_order' => 1,
            'program_ids' => [$firstProgram->id],
        ])->assertSessionHas('success');

        $option = CourseGuideOption::query()->where('title', 'Technology interests')->firstOrFail();

        $this->assertDatabaseHas('course_guide_option_program', [
            'course_guide_option_id' => $option->id,
            'program_id' => $firstProgram->id,
        ]);

        $this->put(route('course-guide-options.update', $option), [
            'title' => 'Technology and data',
            'description' => 'Students interested in technology and data.',
            'sort_order' => 2,
            'program_ids' => [$secondProgram->id],
        ])->assertSessionHas('success');

        $this->assertDatabaseMissing('course_guide_option_program', [
            'course_guide_option_id' => $option->id,
            'program_id' => $firstProgram->id,
        ]);
        $this->assertDatabaseHas('course_guide_option_program', [
            'course_guide_option_id' => $option->id,
            'program_id' => $secondProgram->id,
        ]);

        $this->delete(route('course-guide-options.destroy', $option))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('course_guide_options', ['id' => $option->id]);
        $this->assertDatabaseMissing('course_guide_option_program', ['course_guide_option_id' => $option->id]);
    }

    public function test_admin_cannot_connect_ptcp_to_a_course_guide_option(): void
    {
        $this->actingAsAdmin();

        $ptcpProgram = Program::create([
            'code' => 'PTCP',
            'title' => 'Professional Teaching Certificate Program (PTCP)',
            'description' => 'Teaching coursework',
            'image_path' => 'images/program-ptcp.png',
        ]);

        $this->from(route('admin.test'))
            ->post(route('course-guide-options.store'), [
                'title' => 'Teaching interest',
                'description' => 'Students interested in teaching.',
                'sort_order' => 1,
                'program_ids' => [$ptcpProgram->id],
            ])
            ->assertRedirect(route('admin.test'))
            ->assertSessionHasErrors('program_ids.0');

        $this->assertDatabaseMissing('course_guide_options', ['title' => 'Teaching interest']);
    }

    public function test_default_course_guide_options_are_seeded_with_program_associations(): void
    {
        $this->seed(ProgramSeeder::class);
        $this->seed(CourseGuideOptionSeeder::class);

        $teachingOption = CourseGuideOption::query()
            ->with('programs')
            ->where('title', 'Helping & Teaching')
            ->firstOrFail();

        $this->assertSame(['BEED', 'BSED'], $teachingOption->programs->pluck('code')->sort()->values()->all());
        $this->assertDatabaseCount('course_guide_options', 8);
    }
}
