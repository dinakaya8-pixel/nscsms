<?php

namespace App\Http\Controllers;

use App\Models\EnrollmentStep;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EnrollmentStepController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'step_number' => ['required', 'integer', 'min:1'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? $validated['step_number'];

        EnrollmentStep::create($validated);

        return back()->with('success', 'Enrollment step added.');
    }

    public function update(Request $request, EnrollmentStep $enrollmentStep): RedirectResponse
    {
        $validated = $request->validate([
            'step_number' => ['required', 'integer', 'min:1'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? $validated['step_number'];

        $enrollmentStep->update($validated);

        return back()->with('success', 'Enrollment step updated.');
    }

    public function destroy(EnrollmentStep $enrollmentStep): RedirectResponse
    {
        $enrollmentStep->delete();

        return back()->with('success', 'Enrollment step removed.');
    }
}
