<?php

namespace App\Http\Controllers;

use App\Models\EnrollmentFaq;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EnrollmentFaqController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['nullable', 'string'],
            'sub_heading' => ['nullable', 'string', 'max:255'],
            'sub_description' => ['nullable', 'string'],
            'bullets_input' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        EnrollmentFaq::create([
            'question' => $validated['question'],
            'answer' => $validated['answer'] ?? null,
            'sub_heading' => $validated['sub_heading'] ?? null,
            'sub_description' => $validated['sub_description'] ?? null,
            'bullets' => $this->parseLines($validated['bullets_input'] ?? ''),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return back()->with('success', 'Enrollment FAQ added.');
    }

    public function update(Request $request, EnrollmentFaq $enrollmentFaq): RedirectResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['nullable', 'string'],
            'sub_heading' => ['nullable', 'string', 'max:255'],
            'sub_description' => ['nullable', 'string'],
            'bullets_input' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $enrollmentFaq->update([
            'question' => $validated['question'],
            'answer' => $validated['answer'] ?? null,
            'sub_heading' => $validated['sub_heading'] ?? null,
            'sub_description' => $validated['sub_description'] ?? null,
            'bullets' => $this->parseLines($validated['bullets_input'] ?? ''),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return back()->with('success', 'Enrollment FAQ updated.');
    }

    public function destroy(EnrollmentFaq $enrollmentFaq): RedirectResponse
    {
        $enrollmentFaq->delete();

        return back()->with('success', 'Enrollment FAQ removed.');
    }

    private function parseLines(string $raw): array
    {
        $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];

        return array_values(array_filter(array_map('trim', $lines)));
    }
}
