<?php

namespace App\Http\Controllers;

use App\Models\OsasProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OsasProfileController extends Controller
{
    public function save(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:100'],
            'heading' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'services_label' => ['nullable', 'string', 'max:150'],
            'services_input' => ['nullable', 'string'],
            'processes_label' => ['nullable', 'string', 'max:150'],
            'basic_processes' => ['nullable', 'string', 'max:1000'],
            'office_title' => ['nullable', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:255'],
            'office_hours' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'string', 'max:255'],
            'facebook_label' => ['nullable', 'string', 'max:255'],
            'facebook_url' => ['nullable', 'string', 'max:500'],
        ]);

        $payload = [
            'eyebrow' => $validated['eyebrow'] ?: 'About',
            'heading' => $validated['heading'],
            'description' => $validated['description'],
            'services_label' => $validated['services_label'] ?: 'Services Offered',
            'services' => $this->parseServices($validated['services_input'] ?? ''),
            'processes_label' => $validated['processes_label'] ?: 'Basic Processes',
            'basic_processes' => $validated['basic_processes'] ?? null,
            'office_title' => $validated['office_title'] ?: 'OSAS Office',
            'location' => $validated['location'] ?? null,
            'office_hours' => $validated['office_hours'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'facebook_label' => $validated['facebook_label'] ?? null,
            'facebook_url' => $validated['facebook_url'] ?? null,
        ];

        $profile = OsasProfile::first();

        if ($profile) {
            $profile->update($payload);
        } else {
            OsasProfile::create($payload);
        }

        return back()->with('success', 'OSAS profile updated.');
    }

    private function parseServices(string $raw): array
    {
        $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];
        $result = [];

        foreach ($lines as $line) {
            foreach (explode(',', $line) as $part) {
                $clean = trim($part);
                if ($clean !== '') {
                    $result[] = $clean;
                }
            }
        }

        return array_values(array_unique($result));
    }
}
