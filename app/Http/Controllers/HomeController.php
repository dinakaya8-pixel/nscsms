<?php

namespace App\Http\Controllers;

use App\Models\Accreditation;
use App\Models\BasicEducationLevel;
use App\Models\CourseGuideOption;
use App\Models\NewsItem;
use App\Models\Program;
use App\Models\SeniorHighTrack;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $programs = Program::query()->with('programDetail')->get();
        $basicEducationLevels = BasicEducationLevel::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
        $seniorHighTracks = SeniorHighTrack::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
        $baccalaureatePrograms = $programs->reject(
            static fn (Program $program): bool => $program->isUnitEarnerProgram(),
        );
        $courseGuideOptions = CourseGuideOption::query()
            ->with('programs.programDetail')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(static function (CourseGuideOption $option): array {
                $optionPrograms = $option->programs
                    ->reject(static fn (Program $program): bool => $program->isUnitEarnerProgram())
                    ->map(static fn (Program $program): array => [
                        'code' => $program->code,
                        'slug' => $program->programDetail?->slug ?: Str::slug($program->code ?: $program->title),
                        'title' => $program->title,
                        'description' => $program->description,
                    ])
                    ->values();

                return [
                    'id' => $option->id,
                    'title' => $option->title,
                    'description' => $option->description,
                    'programs' => $optionPrograms,
                ];
            })
            ->values();

        return view('landing', [ // or 'welcome', depending on what your view file is named
            'programs' => $programs,
            'baccalaureatePrograms' => $baccalaureatePrograms,
            'unitEarnerPrograms' => $programs->filter(
                static fn (Program $program): bool => $program->isUnitEarnerProgram(),
            ),
            'courseGuideOptions' => $courseGuideOptions,
            'basicEducationLevels' => $basicEducationLevels,
            'seniorHighTracks' => $seniorHighTracks,
            'featuredNews' => NewsItem::active()->where('is_featured', true)->latest()->first(),
            'newsList' => NewsItem::active()->where('is_featured', false)->latest()->take(3)->get(),
            'accreditations' => Accreditation::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }
}
