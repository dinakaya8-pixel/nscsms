<?php

namespace App\Http\Controllers;

use App\Models\EmergencyContact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmergencyContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'group_type' => ['required', 'in:team,office'],
            'name' => ['required', 'string', 'max:255'],
            'role_or_note' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        EmergencyContact::create($validated);

        return back()->with('success', 'Emergency contact added.');
    }

    public function update(Request $request, EmergencyContact $emergencyContact): RedirectResponse
    {
        $validated = $request->validate([
            'group_type' => ['required', 'in:team,office'],
            'name' => ['required', 'string', 'max:255'],
            'role_or_note' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $emergencyContact->update($validated);

        return back()->with('success', 'Emergency contact updated.');
    }

    public function destroy(EmergencyContact $emergencyContact): RedirectResponse
    {
        $emergencyContact->delete();

        return back()->with('success', 'Emergency contact removed.');
    }
}
