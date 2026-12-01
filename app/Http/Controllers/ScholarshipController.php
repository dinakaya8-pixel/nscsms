<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ScholarshipController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'section' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:255'],
            'benefit_highlight' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'requirements_input' => ['nullable', 'string'],
            'steps_input' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        Scholarship::create([
            'section' => $validated['section'],
            'title' => $validated['title'],
            'benefit_highlight' => $validated['benefit_highlight'] ?? null,
            'description' => $validated['description'],
            'requirements' => $this->parseLines($validated['requirements_input'] ?? ''),
            'application_steps' => $this->parseLines($validated['steps_input'] ?? ''),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return back()->with('success', 'Scholarship program added.');
    }

    public function update(Request $request, Scholarship $scholarship): RedirectResponse
    {
        $validated = $request->validate([
            'section' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:255'],
            'benefit_highlight' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'requirements_input' => ['nullable', 'string'],
            'steps_input' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $scholarship->update([
            'section' => $validated['section'],
            'title' => $validated['title'],
            'benefit_highlight' => $validated['benefit_highlight'] ?? null,
            'description' => $validated['description'],
            'requirements' => $this->parseLines($validated['requirements_input'] ?? ''),
            'application_steps' => $this->parseLines($validated['steps_input'] ?? ''),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return back()->with('success', 'Scholarship program updated.');
    }

    public function destroy(Scholarship $scholarship): RedirectResponse
    {
        $scholarship->delete();

        return back()->with('success', 'Scholarship program removed.');
    }

    private function parseLines(string $raw): array
    {
        $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];

        return array_values(array_filter(array_map('trim', $lines)));
    }
}
