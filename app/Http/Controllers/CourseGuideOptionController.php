<?php

namespace App\Http\Controllers;

use App\Models\CourseGuideOption;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CourseGuideOptionController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->validationRules());

        DB::transaction(function () use ($validated): void {
            $option = CourseGuideOption::create([
                'title' => $validated['title'],
                'description' => $validated['description'],
                'sort_order' => $validated['sort_order'],
            ]);

            $option->programs()->sync($validated['program_ids']);
        });

        return back()->with('success', 'Course guide selection added!');
    }

    public function update(Request $request, CourseGuideOption $courseGuideOption): RedirectResponse
    {
        $validated = $request->validate($this->validationRules($courseGuideOption));

        DB::transaction(function () use ($courseGuideOption, $validated): void {
            $courseGuideOption->update([
                'title' => $validated['title'],
                'description' => $validated['description'],
                'sort_order' => $validated['sort_order'],
            ]);

            $courseGuideOption->programs()->sync($validated['program_ids']);
        });

        return back()->with('success', 'Course guide selection updated!');
    }

    public function destroy(CourseGuideOption $courseGuideOption): RedirectResponse
    {
        $courseGuideOption->delete();

        return back()->with('success', 'Course guide selection deleted!');
    }

    private function validationRules(?CourseGuideOption $courseGuideOption = null): array
    {
        $uniqueTitleRule = Rule::unique('course_guide_options', 'title');

        if ($courseGuideOption !== null) {
            $uniqueTitleRule->ignore($courseGuideOption);
        }

        return [
            'title' => ['required', 'string', 'max:255', $uniqueTitleRule],
            'description' => ['required', 'string', 'max:1000'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'program_ids' => ['required', 'array', 'min:1'],
            'program_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('programs', 'id')->where(static function (QueryBuilder $query): void {
                    $query->whereRaw('LOWER(code) <> ?', ['ptcp'])
                        ->whereRaw('LOWER(title) NOT LIKE ?', ['%ptcp%']);
                }),
            ],
        ];
    }
}
