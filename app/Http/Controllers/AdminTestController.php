<?php

namespace App\Http\Controllers;

use App\Models\Accreditation;
use App\Models\BasicEducationLevel;
use App\Models\CourseGuideOption;
use App\Models\NewsItem;
use App\Models\Program;
use App\Models\SeniorHighTrack;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminTestController extends Controller
{
    public function index(): View
    {
        $programs = Program::query()
            ->with('programDetail')
            ->latest()
            ->get();

        foreach ($programs as $program) {
            $program->ensureProgramDetail();
        }
        $courseGuidePrograms = $programs->reject(
            static fn (Program $program): bool => $program->isUnitEarnerProgram(),
        );

        return view('admin-test', [
            'programs' => $programs,
            'courseGuidePrograms' => $courseGuidePrograms,
            'courseGuideOptions' => CourseGuideOption::query()
                ->with('programs')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
            'basicEducationLevels' => BasicEducationLevel::query()->orderBy('stage')->orderBy('sort_order')->orderBy('id')->get(),
            'seniorHighTracks' => SeniorHighTrack::query()->orderBy('category')->orderBy('sort_order')->orderBy('id')->get(),
            'newsItems' => NewsItem::latest()->get(),
            'accreditations' => Accreditation::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function storeProgram(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|image|max:2048',
        ]);

        $path = $validated['image']->store('programs', 'public');

        Program::create([
            'code' => $validated['code'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'image_path' => 'storage/'.$path,
        ]);

        return back()->with('success', 'Program added!');
    }

    public function destroyProgram(Program $program): RedirectResponse
    {
        if (str_starts_with($program->image_path, 'storage/')) {
            Storage::disk('public')->delete(substr($program->image_path, strlen('storage/')));
        }

        $program->delete();

        return back()->with('success', 'Program deleted!');
    }

    public function updateProgram(Request $request, Program $program): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = $program->image_path;
        if ($request->hasFile('image')) {
            if (str_starts_with($imagePath, 'storage/')) {
                Storage::disk('public')->delete(substr($imagePath, strlen('storage/')));
            }

            $path = $validated['image']->store('programs', 'public');
            $imagePath = 'storage/'.$path;
        }

        $program->update([
            'code' => $validated['code'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'image_path' => $imagePath,
        ]);

        return back()->with('success', 'Program updated!');
    }

    public function storeNews(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'required|string',
            'category' => 'required|string',
            'published_date' => 'required|date',
            'expires_at' => 'nullable|date',
            'body' => 'nullable|string',
            'image' => 'required|image|max:2048',
        ]);

        $isFeatured = $request->boolean('is_featured');

        if ($isFeatured) {
            NewsItem::where('is_featured', true)->update(['is_featured' => false]);
        }

        $path = $validated['image']->store('news', 'public');

        NewsItem::create([
            'title' => $validated['title'],
            'excerpt' => $validated['excerpt'],
            'body' => $validated['body'] ?? null,
            'category' => $validated['category'],
            'published_date' => $validated['published_date'],
            'expires_at' => $validated['expires_at'] ?? null,
            'is_featured' => $isFeatured,
            'image_path' => 'storage/'.$path,
        ]);

        return back()->with('success', 'News item published!');
    }

    public function destroyNews(NewsItem $newsItem): RedirectResponse
    {
        if (str_starts_with($newsItem->image_path, 'storage/')) {
            Storage::disk('public')->delete(substr($newsItem->image_path, strlen('storage/')));
        }

        $newsItem->delete();

        return back()->with('success', 'News item deleted!');
    }

    public function updateNews(Request $request, NewsItem $newsItem): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'required|string',
            'category' => 'required|string',
            'published_date' => 'required|date',
            'expires_at' => 'nullable|date',
            'body' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $isFeatured = $request->boolean('is_featured');
        if ($isFeatured) {
            NewsItem::where('id', '!=', $newsItem->id)->where('is_featured', true)->update(['is_featured' => false]);
        }

        $imagePath = $newsItem->image_path;
        if ($request->hasFile('image')) {
            if (str_starts_with($imagePath, 'storage/')) {
                Storage::disk('public')->delete(substr($imagePath, strlen('storage/')));
            }

            $path = $validated['image']->store('news', 'public');
            $imagePath = 'storage/'.$path;
        }

        $newsItem->update([
            'title' => $validated['title'],
            'excerpt' => $validated['excerpt'],
            'body' => $validated['body'] ?? null,
            'category' => $validated['category'],
            'published_date' => $validated['published_date'],
            'expires_at' => $validated['expires_at'] ?? null,
            'is_featured' => $isFeatured,
            'image_path' => $imagePath,
        ]);

        return back()->with('success', 'News item updated!');
    }
}
