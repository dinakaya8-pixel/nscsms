<?php

namespace App\Services;

use App\Models\AcademicCalendarEvent;
use App\Models\Accreditation;
use App\Models\BasicEducationLevel;
use App\Models\BoardMember;
use App\Models\CourseGuideOption;
use App\Models\EmergencyContact;
use App\Models\EmergencyProcedure;
use App\Models\EnrollmentFaq;
use App\Models\EnrollmentRequirement;
use App\Models\EnrollmentStep;
use App\Models\Facility;
use App\Models\HealthProtocol;
use App\Models\NewsItem;
use App\Models\OfficeDirectory;
use App\Models\OsasOrganization;
use App\Models\OsasProfile;
use App\Models\OsasServiceCard;
use App\Models\Program;
use App\Models\ProgramDetail;
use App\Models\Scholarship;
use App\Models\SeniorHighTrack;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class LandingPageData
{
    public function home(): array
    {
        $programs = Program::query()->with('programDetail')->get();
        $basicEducationLevels = BasicEducationLevel::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
        $seniorHighTracks = SeniorHighTrack::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
        $baccalaureatePrograms = $programs->reject(
            static fn (Program $program): bool => $program->isUnitEarnerProgram(),
        );
        $unitEarnerPrograms = $programs->filter(
            static fn (Program $program): bool => $program->isUnitEarnerProgram(),
        );
        $courseGuideOptions = $this->courseGuideOptions();

        return [
            'programs' => $programs,
            'baccalaureatePrograms' => $baccalaureatePrograms,
            'unitEarnerPrograms' => $unitEarnerPrograms,
            'courseGuideOptions' => $courseGuideOptions,
            'basicEducationLevels' => $basicEducationLevels,
            'seniorHighTracks' => $seniorHighTracks,
        ];
    }

    public function adminDashboard(): array
    {
        $programs = Program::query()
            ->with('programDetail')
            ->latest()
            ->get();

        foreach ($programs as $program) {
            $program->ensureProgramDetail();
        }

        return [
            'programs' => $programs,
            'courseGuidePrograms' => $programs->reject(
                static fn (Program $program): bool => $program->isUnitEarnerProgram(),
            ),
            'courseGuideOptions' => CourseGuideOption::query()
                ->with('programs')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
            'basicEducationLevels' => BasicEducationLevel::query()
                ->orderBy('stage')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
            'seniorHighTracks' => SeniorHighTrack::query()
                ->orderBy('category')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
            'newsItems' => NewsItem::query()->latest()->get(),
            'accreditations' => $this->accreditations(),
        ];
    }

    public function sharedComponents(): array
    {
        [$boardRoots, $allBoardMembers] = $this->boardMembers();
        [$featuredNews, $newsList] = $this->news();

        return [
            'boardRoots' => $boardRoots,
            'allBoardMembers' => $allBoardMembers,
            'boardCategories' => $this->boardCategories($allBoardMembers),
            'accreditations' => $this->accreditations(),
            'offices' => $this->tableData('office_directories', OfficeDirectory::class),
            'facilities' => $this->tableData('facilities', Facility::class),
            'calendarEvents' => $this->tableData('academic_calendar_events', AcademicCalendarEvent::class),
            'scholarships' => $this->tableData('scholarships', Scholarship::class),
            'emergencyContacts' => $this->tableData('emergency_contacts', EmergencyContact::class),
            'emergencyProcedures' => $this->tableData('emergency_procedures', EmergencyProcedure::class),
            'healthProtocols' => $this->healthProtocols(),
            'osasProfile' => Schema::hasTable('osas_profiles') ? OsasProfile::query()->first() : null,
            'osasOrganizations' => $this->tableData('osas_organizations', OsasOrganization::class),
            'osasServiceCards' => $this->tableData('osas_service_cards', OsasServiceCard::class),
            'programDetails' => $this->tableData('program_details', ProgramDetail::class),
            'enrollmentSteps' => $this->tableData('enrollment_steps', EnrollmentStep::class),
            'enrollmentRequirements' => $this->tableData('enrollment_requirements', EnrollmentRequirement::class),
            'enrollmentFaqs' => $this->tableData('enrollment_faqs', EnrollmentFaq::class),
            'featuredNews' => $featuredNews,
            'newsList' => $newsList,
        ];
    }

    private function courseGuideOptions(): Collection
    {
        return CourseGuideOption::query()
            ->with('programs.programDetail')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(static function (CourseGuideOption $option): array {
                $programs = $option->programs
                    ->reject(static fn (Program $program): bool => $program->isUnitEarnerProgram())
                    ->map(static fn (Program $program): array => [
                        'code' => $program->code,
                        'slug' => $program->programDetail?->slug
                            ?: Str::slug($program->code ?: $program->title),
                        'title' => $program->title,
                        'description' => $program->description,
                    ])
                    ->values();

                return [
                    'id' => $option->id,
                    'title' => $option->title,
                    'description' => $option->description,
                    'programs' => $programs,
                ];
            })
            ->values();
    }

    private function news(): array
    {
        $activeNews = Schema::hasTable('news_items')
            ? NewsItem::query()
                ->active()
                ->orderByDesc('is_featured')
                ->orderByDesc('published_date')
                ->orderByDesc('id')
                ->get()
            : collect();

        $featuredNews = $activeNews->firstWhere('is_featured', true);
        $newsList = $activeNews
            ->reject(static fn (NewsItem $item): bool => $item->is_featured)
            ->values();

        return [$featuredNews, $newsList];
    }

    private function accreditations(): Collection
    {
        return Schema::hasTable('accreditations')
            ? Accreditation::query()->orderBy('sort_order')->orderBy('id')->get()
            : collect();
    }

    private function healthProtocols(): Collection
    {
        if (! Schema::hasTable('health_protocols') || ! Schema::hasTable('health_protocol_items')) {
            return collect();
        }

        return HealthProtocol::query()
            ->with('items')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    private function boardMembers(): array
    {
        if (! Schema::hasTable('board_members') || ! Schema::hasColumn('board_members', 'parent_id')) {
            return [collect(), collect()];
        }

        $boardRoots = BoardMember::query()
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->with('children')
            ->get();

        $allBoardMembers = BoardMember::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->with('parent')
            ->withCount('children')
            ->get();

        return [$boardRoots, $allBoardMembers];
    }

    private function boardCategories(Collection $members): Collection
    {
        return $members
            ->filter(static fn (BoardMember $member): bool => $member->parent_id !== null
                && trim((string) $member->group_label) !== '')
            ->groupBy(static fn (BoardMember $member): string => $member->parent_id.'|'
                .trim((string) $member->group_label))
            ->map(static function (Collection $group): array {
                $firstMember = $group->first();

                return [
                    'id' => $firstMember->parent_id.'|'.trim((string) $firstMember->group_label),
                    'label' => trim((string) $firstMember->group_label),
                    'parent_name' => $firstMember->parent?->name ?? 'Unknown parent',
                    'member_count' => $group->count(),
                ];
            })
            ->values();
    }

    private function tableData(string $table, string $model): Collection
    {
        if (! Schema::hasTable($table)) {
            return collect();
        }

        $query = $model::query();

        match ($table) {
            'office_directories' => $query->orderBy('sort_order')->orderBy('name'),
            'academic_calendar_events' => $query
                ->orderBy('sort_order')
                ->orderBy('start_date')
                ->orderBy('id'),
            'program_details' => $query->orderBy('code'),
            'enrollment_steps' => $query
                ->orderBy('sort_order')
                ->orderBy('step_number')
                ->orderBy('id'),
            default => $query->orderBy('sort_order')->orderBy('id'),
        };

        return $query->get();
    }
}
