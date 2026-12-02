<?php

namespace App\Http\Controllers;

use App\Models\EmergencyProcedure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmergencyProcedureController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'icon' => ['required', 'string', 'in:fire,medical,weather,earthquake,alert,shield'],
            'steps_input' => ['required', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        EmergencyProcedure::create([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'icon' => $validated['icon'],
            'steps' => $this->parseSteps($validated['steps_input']),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return back()->with('success', 'Emergency procedure added.');
    }

    public function update(Request $request, EmergencyProcedure $emergencyProcedure): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'icon' => ['required', 'string', 'in:fire,medical,weather,earthquake,alert,shield'],
            'steps_input' => ['required', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $emergencyProcedure->update([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'icon' => $validated['icon'],
            'steps' => $this->parseSteps($validated['steps_input']),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return back()->with('success', 'Emergency procedure updated.');
    }

    public function destroy(EmergencyProcedure $emergencyProcedure): RedirectResponse
    {
        $emergencyProcedure->delete();

        return back()->with('success', 'Emergency procedure removed.');
    }

    /**
     * Parses multi-line steps into structured items.
     * Lines starting with "-" or "*" attach as sub-bullets under the previous numbered step.
     */
    private function parseSteps(string $raw): array
    {
        $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];
        $parsed = [];

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '') {
                continue;
            }

            if ((str_starts_with($trimmed, '- ') || str_starts_with($trimmed, '* ')) && ! empty($parsed)) {
                $parsed[array_key_last($parsed)]['sub_items'][] = trim(substr($trimmed, 2));
            } else {
                $parsed[] = [
                    'text' => $trimmed,
                    'sub_items' => [],
                ];
            }
        }

        return $parsed;
    }
}
