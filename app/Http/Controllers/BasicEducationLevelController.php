<?php

namespace App\Http\Controllers;

use App\Models\BasicEducationLevel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BasicEducationLevelController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'stage' => ['required', 'string', Rule::in(array_keys(BasicEducationLevel::STAGES))],
            'name' => ['required', 'string', 'max:100'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        BasicEducationLevel::create($validated);

        return back()->with('success', 'Basic education level added!');
    }

    public function update(Request $request, BasicEducationLevel $basicEducationLevel): RedirectResponse
    {
        $validated = $request->validate([
            'stage' => ['required', 'string', Rule::in(array_keys(BasicEducationLevel::STAGES))],
            'name' => ['required', 'string', 'max:100'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        $basicEducationLevel->update($validated);

        return back()->with('success', 'Basic education level updated!');
    }

    public function destroy(BasicEducationLevel $basicEducationLevel): RedirectResponse
    {
        $basicEducationLevel->delete();

        return back()->with('success', 'Basic education level deleted!');
    }
}
