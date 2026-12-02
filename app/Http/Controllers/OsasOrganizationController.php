<?php

namespace App\Http\Controllers;

use App\Models\OsasOrganization;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OsasOrganizationController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'specialization' => ['required', 'string', 'max:255'],
            'faculty_adviser' => ['nullable', 'string', 'max:255'],
            'president_head' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        OsasOrganization::create($validated);

        return back()->with('success', 'Student organization added.');
    }

    public function update(Request $request, OsasOrganization $osasOrganization): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'specialization' => ['required', 'string', 'max:255'],
            'faculty_adviser' => ['nullable', 'string', 'max:255'],
            'president_head' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $osasOrganization->update($validated);

        return back()->with('success', 'Student organization updated.');
    }

    public function destroy(OsasOrganization $osasOrganization): RedirectResponse
    {
        $osasOrganization->delete();

        return back()->with('success', 'Student organization removed.');
    }
}
