<?php

namespace App\Http\Controllers;

use App\Models\EnrollmentRequirement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EnrollmentRequirementController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_type' => ['required', 'string', Rule::in(array_keys(EnrollmentRequirement::TYPES))],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        EnrollmentRequirement::create($validated);

        return back()->with('success', 'Enrollment requirement added.');
    }

    public function update(Request $request, EnrollmentRequirement $enrollmentRequirement): RedirectResponse
    {
        $validated = $request->validate([
            'student_type' => ['required', 'string', Rule::in(array_keys(EnrollmentRequirement::TYPES))],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $enrollmentRequirement->update($validated);

        return back()->with('success', 'Enrollment requirement updated.');
    }

    public function destroy(EnrollmentRequirement $enrollmentRequirement): RedirectResponse
    {
        $enrollmentRequirement->delete();

        return back()->with('success', 'Enrollment requirement removed.');
    }
}
