<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class FacilityController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'features_input' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time().'_'.preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move(public_path('images/facilities'), $filename);
            $imagePath = 'images/facilities/'.$filename;
        }

        Facility::create([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'description' => $validated['description'],
            'image_path' => $imagePath,
            'features' => $this->parseFeatures($validated['features_input'] ?? ''),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return back()->with('success', 'Facility added.');
    }

    public function update(Request $request, Facility $facility): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'features_input' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $imagePath = $facility->image_path;
        if ($request->hasFile('image')) {
            if ($imagePath && File::exists(public_path($imagePath))) {
                File::delete(public_path($imagePath));
            }
            $file = $request->file('image');
            $filename = time().'_'.preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move(public_path('images/facilities'), $filename);
            $imagePath = 'images/facilities/'.$filename;
        }

        $facility->update([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'description' => $validated['description'],
            'image_path' => $imagePath,
            'features' => $this->parseFeatures($validated['features_input'] ?? ''),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return back()->with('success', 'Facility updated.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        if ($facility->image_path && File::exists(public_path($facility->image_path))) {
            File::delete(public_path($facility->image_path));
        }

        $facility->delete();

        return back()->with('success', 'Facility removed.');
    }

    private function parseFeatures(string $input): array
    {
        return array_values(array_filter(array_map('trim', explode(',', $input))));
    }
}
