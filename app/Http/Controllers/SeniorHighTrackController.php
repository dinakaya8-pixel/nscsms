<?php

namespace App\Http\Controllers;

use App\Models\SeniorHighTrack;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SeniorHighTrackController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'string', Rule::in(array_keys(SeniorHighTrack::CATEGORIES))],
            'name' => ['required', 'string', 'max:150'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        SeniorHighTrack::create($validated);

        return back()->with('success', 'Senior High track added!');
    }

    public function update(Request $request, SeniorHighTrack $seniorHighTrack): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'string', Rule::in(array_keys(SeniorHighTrack::CATEGORIES))],
            'name' => ['required', 'string', 'max:150'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        $seniorHighTrack->update($validated);

        return back()->with('success', 'Senior High track updated!');
    }

    public function destroy(SeniorHighTrack $seniorHighTrack): RedirectResponse
    {
        $seniorHighTrack->delete();

        return back()->with('success', 'Senior High track deleted!');
    }
}
