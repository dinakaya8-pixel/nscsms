<?php

namespace App\Http\Controllers;

use App\Models\OsasServiceCard;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OsasServiceCardController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'summary' => ['required', 'string', 'max:500'],
            'icon' => ['required', 'string', 'in:users,trophy,heart,briefcase'],
            'show_in_overview' => ['nullable', 'boolean'],
            'show_in_details' => ['nullable', 'boolean'],
            'detail_description' => ['nullable', 'string'],
            'location_note' => ['nullable', 'string', 'max:255'],
            'schedule_note' => ['nullable', 'string', 'max:255'],
            'contact_email' => ['nullable', 'string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:100'],
            'items_heading' => ['nullable', 'string', 'max:150'],
            'items_input' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        OsasServiceCard::create([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'summary' => $validated['summary'],
            'icon' => $validated['icon'],
            'show_in_overview' => $request->boolean('show_in_overview'),
            'show_in_details' => $request->boolean('show_in_details'),
            'detail_description' => $validated['detail_description'] ?? null,
            'location_note' => $validated['location_note'] ?? null,
            'schedule_note' => $validated['schedule_note'] ?? null,
            'contact_email' => $validated['contact_email'] ?? null,
            'contact_phone' => $validated['contact_phone'] ?? null,
            'items_heading' => $validated['items_heading'] ?? null,
            'items_list' => $this->parseLines($validated['items_input'] ?? ''),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return back()->with('success', 'OSAS program card added.');
    }

    public function update(Request $request, OsasServiceCard $osasServiceCard): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'summary' => ['required', 'string', 'max:500'],
            'icon' => ['required', 'string', 'in:users,trophy,heart,briefcase'],
            'show_in_overview' => ['nullable', 'boolean'],
            'show_in_details' => ['nullable', 'boolean'],
            'detail_description' => ['nullable', 'string'],
            'location_note' => ['nullable', 'string', 'max:255'],
            'schedule_note' => ['nullable', 'string', 'max:255'],
            'contact_email' => ['nullable', 'string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:100'],
            'items_heading' => ['nullable', 'string', 'max:150'],
            'items_input' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $osasServiceCard->update([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'summary' => $validated['summary'],
            'icon' => $validated['icon'],
            'show_in_overview' => $request->boolean('show_in_overview'),
            'show_in_details' => $request->boolean('show_in_details'),
            'detail_description' => $validated['detail_description'] ?? null,
            'location_note' => $validated['location_note'] ?? null,
            'schedule_note' => $validated['schedule_note'] ?? null,
            'contact_email' => $validated['contact_email'] ?? null,
            'contact_phone' => $validated['contact_phone'] ?? null,
            'items_heading' => $validated['items_heading'] ?? null,
            'items_list' => $this->parseLines($validated['items_input'] ?? ''),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return back()->with('success', 'OSAS program card updated.');
    }

    public function destroy(OsasServiceCard $osasServiceCard): RedirectResponse
    {
        $osasServiceCard->delete();

        return back()->with('success', 'OSAS program card removed.');
    }

    private function parseLines(string $raw): array
    {
        $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];

        return array_values(array_filter(array_map('trim', $lines)));
    }
}
