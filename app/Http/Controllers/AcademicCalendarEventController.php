<?php

namespace App\Http\Controllers;

use App\Models\AcademicCalendarEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AcademicCalendarEventController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'academic_term' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        AcademicCalendarEvent::create($validated);

        return back()->with('success', 'Academic calendar entry added.');
    }

    public function update(Request $request, AcademicCalendarEvent $academicCalendarEvent): RedirectResponse
    {
        $validated = $request->validate([
            'academic_term' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $academicCalendarEvent->update($validated);

        return back()->with('success', 'Academic calendar entry updated.');
    }

    public function destroy(AcademicCalendarEvent $academicCalendarEvent): RedirectResponse
    {
        $academicCalendarEvent->delete();

        return back()->with('success', 'Academic calendar entry removed.');
    }
}
