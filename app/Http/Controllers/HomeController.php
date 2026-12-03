<?php

namespace App\Http\Controllers;

use App\Models\Accreditation;
use App\Models\BasicEducationLevel;
use App\Models\NewsItem;
use App\Models\Program;
use App\Models\SeniorHighTrack;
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
        $isUnitEarnerProgram = static function (Program $program): bool {
            return mb_strtolower(trim($program->code)) === 'ptcp'
                || str_contains(mb_strtolower($program->title), 'ptcp');
        };

        return view('landing', [ // or 'welcome', depending on what your view file is named
            'programs' => $programs,
            'baccalaureatePrograms' => $programs->reject($isUnitEarnerProgram),
            'unitEarnerPrograms' => $programs->filter($isUnitEarnerProgram),
            'basicEducationLevels' => $basicEducationLevels,
            'seniorHighTracks' => $seniorHighTracks,
            'featuredNews' => NewsItem::where('is_featured', true)->latest()->first(),
            'newsList' => NewsItem::where('is_featured', false)->latest()->take(3)->get(),
            'accreditations' => Accreditation::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }
}
