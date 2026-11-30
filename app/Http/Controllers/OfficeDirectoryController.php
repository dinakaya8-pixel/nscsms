<?php

namespace App\Http\Controllers;

use App\Models\OfficeDirectory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OfficeDirectoryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        OfficeDirectory::create($validated);

        return back()->with('success', 'Office added to directory.');
    }

    public function update(Request $request, OfficeDirectory $officeDirectory): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $officeDirectory->update($validated);

        return back()->with('success', 'Office directory entry updated.');
    }

    public function destroy(OfficeDirectory $officeDirectory): RedirectResponse
    {
        $officeDirectory->delete();

        return back()->with('success', 'Office removed from directory.');
    }
}
