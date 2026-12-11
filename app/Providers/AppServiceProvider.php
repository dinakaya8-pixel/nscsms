<?php

namespace App\Providers;

use App\Models\AcademicCalendarEvent;
use App\Models\Accreditation;
use App\Models\BoardMember;
use App\Models\EmergencyContact;
use App\Models\EmergencyProcedure;
use App\Models\EnrollmentFaq;
use App\Models\EnrollmentRequirement;
use App\Models\EnrollmentStep;
use App\Models\Facility;
use App\Models\NewsItem;
use App\Models\OfficeDirectory;
use App\Models\OsasOrganization;
use App\Models\OsasProfile;
use App\Models\OsasServiceCard;
use App\Models\ProgramDetail;
use App\Models\Scholarship;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            // 1. Administration & Board
            if (Schema::hasTable('board_members') && Schema::hasColumn('board_members', 'parent_id')) {
                $boardRoots = BoardMember::whereNull('parent_id')
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->with('children')
                    ->get();

                $allBoardMembers = BoardMember::orderBy('sort_order')
                    ->orderBy('name')
                    ->with('parent')
                    ->withCount('children')
                    ->get();
            } else {
                $boardRoots = collect();
                $allBoardMembers = collect();
            }

            $boardCategories = $allBoardMembers
                ->filter(fn (BoardMember $member): bool => $member->parent_id !== null
                    && trim((string) $member->group_label) !== '')
                ->groupBy(fn (BoardMember $member): string => $member->parent_id.'|'
                    .trim((string) $member->group_label))
                ->map(function (Collection $members): array {
                    $firstMember = $members->first();

                    return [
                        'id' => $firstMember->parent_id.'|'.trim((string) $firstMember->group_label),
                        'label' => trim((string) $firstMember->group_label),
                        'parent_name' => $firstMember->parent?->name ?? 'Unknown parent',
                        'member_count' => $members->count(),
                    ];
                })
                ->values();

            // 2. Accreditations & Recognition
            $accreditations = Schema::hasTable('accreditations')
                ? Accreditation::orderBy('sort_order')->orderBy('id')->get()
                : collect();

            // 3. Office Directory
            $offices = Schema::hasTable('office_directories')
                ? OfficeDirectory::orderBy('sort_order')->orderBy('name')->get()
                : collect();

            $facilities = Schema::hasTable('facilities')
                ? Facility::orderBy('sort_order')->orderBy('id')->get()
                : collect();

            $calendarEvents = Schema::hasTable('academic_calendar_events')
                ? AcademicCalendarEvent::orderBy('sort_order')
                    ->orderBy('start_date')
                    ->orderBy('id')
                    ->get()
                : collect();

            $scholarships = Schema::hasTable('scholarships')
                ? Scholarship::orderBy('sort_order')->orderBy('id')->get()
                : collect();

            $emergencyContacts = Schema::hasTable('emergency_contacts')
                ? EmergencyContact::orderBy('sort_order')->orderBy('id')->get()
                : collect();

            $emergencyProcedures = Schema::hasTable('emergency_procedures')
                ? EmergencyProcedure::orderBy('sort_order')->orderBy('id')->get()
                : collect();

            $osasProfile = Schema::hasTable('osas_profiles')
                ? OsasProfile::first()
                : null;

            $osasOrganizations = Schema::hasTable('osas_organizations')
                ? OsasOrganization::orderBy('sort_order')->orderBy('id')->get()
                : collect();

            $osasServiceCards = Schema::hasTable('osas_service_cards')
                ? OsasServiceCard::orderBy('sort_order')->orderBy('id')->get()
                : collect();

            $programDetails = Schema::hasTable('program_details')
                ? ProgramDetail::orderBy('code')->get()
                : collect();

            $enrollmentSteps = Schema::hasTable('enrollment_steps')
                ? EnrollmentStep::orderBy('sort_order')->orderBy('step_number')->orderBy('id')->get()
                : collect();

            $enrollmentRequirements = Schema::hasTable('enrollment_requirements')
                ? EnrollmentRequirement::orderBy('sort_order')->orderBy('id')->get()
                : collect();

            $enrollmentFaqs = Schema::hasTable('enrollment_faqs')
                ? EnrollmentFaq::orderBy('sort_order')->orderBy('id')->get()
                : collect();

            // 4. News & Events (excludes expired items while keeping records in DB)
            $activeNews = Schema::hasTable('news_items')
                ? NewsItem::active()
                    ->orderByDesc('is_featured')
                    ->orderByDesc('published_date')
                    ->orderByDesc('id')
                    ->get()
                : collect();
            $featuredNews = $activeNews->firstWhere('is_featured', true);
            $newsList = $activeNews
                ->reject(static fn (NewsItem $item): bool => $item->is_featured)
                ->values();

            $view->with('boardRoots', $boardRoots)
                ->with('allBoardMembers', $allBoardMembers)
                ->with('boardCategories', $boardCategories)
                ->with('accreditations', $accreditations)
                ->with('offices', $offices)
                ->with('facilities', $facilities)
                ->with('calendarEvents', $calendarEvents)
                ->with('scholarships', $scholarships)
                ->with('emergencyContacts', $emergencyContacts)
                ->with('emergencyProcedures', $emergencyProcedures)
                ->with('osasProfile', $osasProfile)
                ->with('osasOrganizations', $osasOrganizations)
                ->with('osasServiceCards', $osasServiceCards)
                ->with('programDetails', $programDetails)
                ->with('enrollmentSteps', $enrollmentSteps)
                ->with('enrollmentRequirements', $enrollmentRequirements)
                ->with('enrollmentFaqs', $enrollmentFaqs)
                ->with('featuredNews', $featuredNews)
                ->with('newsList', $newsList);
        });
    }
}
