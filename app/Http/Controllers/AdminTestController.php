<?php

namespace App\Http\Controllers;

use App\Models\NewsItem;
use App\Models\Program;
use App\Services\LandingPageData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminTestController extends Controller
{
    private const DASHBOARD_SECTIONS = [
        'Communications' => [
            'news' => [
                'label' => 'News & Events',
                'view' => 'admin.sections.news',
            ],
        ],
        'Academics' => [
            'programs' => [
                'label' => 'Programs',
                'view' => 'admin.sections.programs',
            ],
            'course-guide' => [
                'label' => 'Course Guide',
                'view' => 'admin.sections.course-guide',
            ],
            'program-details' => [
                'label' => 'Program Pages',
                'view' => 'admin.sections.program-details',
            ],
            'basic-education' => [
                'label' => 'Basic Education',
                'view' => 'admin.sections.basic-education',
            ],
        ],
        'About' => [
            'board' => [
                'label' => 'Board & Administration',
                'view' => 'admin.sections.board',
            ],
            'accreditations' => [
                'label' => 'Accreditations',
                'view' => 'admin.sections.accreditations',
            ],
            'offices' => [
                'label' => 'Office Directory',
                'view' => 'admin.sections.offices',
            ],
            'facilities' => [
                'label' => 'Facilities',
                'view' => 'admin.sections.facilities',
            ],
        ],
        'Admissions' => [
            'enrollment-steps' => [
                'label' => 'Enrollment Steps',
                'view' => 'admin.sections.enrollment-steps',
            ],
            'enrollment-requirements' => [
                'label' => 'Requirements',
                'view' => 'admin.sections.enrollment-requirements',
            ],
            'enrollment-faqs' => [
                'label' => 'FAQs',
                'view' => 'admin.sections.enrollment-faqs',
            ],
            'scholarships' => [
                'label' => 'Scholarships',
                'view' => 'admin.sections.scholarships',
            ],
        ],
        'OSAS / Calendar / Emergency' => [
            'calendar' => [
                'label' => 'Calendar',
                'view' => 'admin.sections.calendar',
            ],
            'emergency-contacts' => [
                'label' => 'Emergency Contacts',
                'view' => 'admin.sections.emergency-contacts',
            ],
            'emergency-procedures' => [
                'label' => 'Emergency Procedures',
                'view' => 'admin.sections.emergency-procedures',
            ],
            'osas-profile' => [
                'label' => 'OSAS Profile',
                'view' => 'admin.sections.osas-profile',
            ],
            'osas-organizations' => [
                'label' => 'Organizations',
                'view' => 'admin.sections.osas-organizations',
            ],
            'osas-service-cards' => [
                'label' => 'OSAS Service Cards',
                'view' => 'admin.sections.osas-service-cards',
            ],
            'health-protocols' => [
                'label' => 'Health Protocols',
                'view' => 'admin.sections.health-protocols',
            ],
        ],
    ];

    public function __construct(private LandingPageData $landingPageData) {}

    public function index(Request $request): View
    {
        $requestedSection = old(
            '_section',
            $request->query('section', session('_section', 'programs')),
        );

        $activeSection = 'programs';
        $activeSectionPartial = self::DASHBOARD_SECTIONS['Academics']['programs']['view'];

        foreach (self::DASHBOARD_SECTIONS as $domainSections) {
            foreach ($domainSections as $sectionKey => $section) {
                if ($requestedSection === $sectionKey) {
                    $activeSection = $sectionKey;
                    $activeSectionPartial = $section['view'];
                    break 2;
                }
            }
        }

        return view('admin.dashboard', [
            ...$this->landingPageData->adminDashboard(),
            'dashboardSections' => self::DASHBOARD_SECTIONS,
            'activeSection' => $activeSection,
            'activeSectionPartial' => $activeSectionPartial,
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
