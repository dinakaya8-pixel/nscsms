<!-- ========================================================= -->
<!-- ADMISSIONS: COURSE SELECTION GUIDE (FRONTEND UI)            -->
<!-- ========================================================= -->
<div
    id="course-guide"
    x-data="courseSelectionGuide()"
    class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-12"
>

    <!-- Main Selection & Recommendation Workspace -->
    <section class="space-y-8">
        <!-- Section Header -->
        <div class="space-y-2">
            <div class="flex items-center gap-3">
                <span class="w-7 h-[2px] bg-[#0b381b]"></span>
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#0b381b]">
                    Program Selection
                </span>
            </div>

            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Find the Right Program
            </h2>

            <p class="text-sm sm:text-base text-slate-600 max-w-3xl leading-relaxed">
                Select the areas that interest you most. We'll recommend college degree programs that match your interests and career goals.
            </p>

            <p class="text-xs text-slate-400">
                Select at least one interest to get started
            </p>
        </div>

        <!-- 2-Column Interest Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
            <template x-for="area in interestAreas" :key="area.id">
                <button
                    type="button"
                    @click="toggleArea(area.id)"
                    :aria-pressed="isSelected(area.id)"
                    :class="isSelected(area.id)
                        ? 'border-[#0b381b] bg-emerald-50/50 ring-2 ring-amber-400/80 shadow-sm'
                        : 'border-slate-200/90 bg-white hover:border-[#0b381b]/40 hover:shadow-xs'"
                    class="w-full text-left rounded-xl border p-5 sm:p-6 flex items-start justify-between gap-4 transition-all duration-200 cursor-pointer group"
                >
                    <div class="min-w-0">
                        <h3
                            :class="isSelected(area.id) ? 'text-[#0b381b]' : 'text-slate-900 group-hover:text-[#0b381b]'"
                            class="text-sm sm:text-base font-bold leading-snug transition-colors"
                            x-text="area.title"
                        ></h3>
                        <p
                            class="text-xs sm:text-sm text-slate-500 leading-relaxed mt-1"
                            x-text="area.description"
                        ></p>
                    </div>

                    <!-- Custom Checkbox Indicator -->
                    <span
                        :class="isSelected(area.id)
                            ? 'bg-[#0b381b] border-[#0b381b] text-amber-300'
                            : 'bg-white border-slate-300 text-transparent group-hover:border-[#0b381b]/50'"
                        class="w-5 h-5 rounded-md border flex items-center justify-center shrink-0 mt-0.5 transition-colors"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </span>
                </button>
            </template>
            <p
                x-show="interestAreas.length === 0"
                class="col-span-full rounded-xl border border-dashed border-slate-300 bg-white p-6 text-sm text-slate-600"
            >
                No program selection options are configured yet.
            </p>
        </div>

        <!-- Action Bar -->
        <div class="pt-2 flex flex-col items-center justify-center gap-3">
            <button
                type="button"
                @click="generateRecommendations()"
                :disabled="selectedIds.length === 0"
                :class="selectedIds.length === 0
                    ? 'bg-[#0b381b]/50 text-white/80 cursor-not-allowed'
                    : 'bg-[#0b381b] text-white hover:bg-emerald-900 shadow-md hover:-translate-y-0.5 cursor-pointer'"
                class="inline-flex items-center gap-2 px-6 py-3 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200"
            >
                <span>Show My Recommendations</span>
                <span aria-hidden="true">&rarr;</span>
            </button>

            <button
                type="button"
                x-show="selectedIds.length > 0"
                @click="resetSelection()"
                class="text-xs font-semibold text-slate-500 hover:text-[#0b381b] transition cursor-pointer"
            >
                Clear selected (<span x-text="selectedIds.length"></span>)
            </button>
        </div>

        <!-- Recommendations Result Panel -->
        <div
            x-show="showResults"
            x-transition.opacity.duration.300ms
            class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm space-y-6"
        >
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
                <div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-900 mb-1.5">
                        Recommended for You
                    </span>
                    <h3 class="text-xl font-extrabold text-slate-900">
                        Suggested College Degree Programs
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                        Based on the programs linked to your selected options.
                    </p>
                </div>

                <button
                    type="button"
                    @click="resetSelection()"
                    class="self-start sm:self-auto px-3.5 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition cursor-pointer"
                >
                    Reset Guide
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($baccalaureatePrograms as $program)
                    @php
                        $programSlug = $program->programDetail?->slug ?: \Illuminate\Support\Str::slug($program->code ?: $program->title);
                    @endphp
                    <x-program-card
                        :program="$program"
                        x-show="isRecommended({{ \Illuminate\Support\Js::from($programSlug) }})"
                    >
                        <span class="rounded-md bg-amber-100/90 px-2 py-1 text-[10px] font-bold text-amber-950" x-text="matchLabelFor({{ \Illuminate\Support\Js::from($programSlug) }})"></span>
                    </x-program-card>
                @endforeach
                <p
                    x-show="recommendations.length === 0"
                    class="col-span-full rounded-xl border border-dashed border-slate-300 bg-white p-6 text-sm text-slate-600"
                >
                    No programs are connected to the selected options.
                </p>
            </div>
        </div>
    </section>
</div>

<script>
    function courseSelectionGuide() {
        return {
            selectedIds: [],
            showResults: false,
            recommendations: [],
            interestAreas: {{ \Illuminate\Support\Js::from($courseGuideOptions) }},
            toggleArea(id) {
                if (this.selectedIds.includes(id)) {
                    this.selectedIds = this.selectedIds.filter(item => item !== id);
                } else {
                    this.selectedIds.push(id);
                }
                if (this.showResults) {
                    this.generateRecommendations();
                }
            },
            isSelected(id) {
                return this.selectedIds.includes(id);
            },
            generateRecommendations() {
                if (this.selectedIds.length === 0) {
                    this.showResults = false;
                    this.recommendations = [];
                    return;
                }

                const selectedAreas = this.interestAreas.filter(area => this.selectedIds.includes(area.id));
                const programMatches = new Map();

                selectedAreas.forEach(area => {
                    area.programs.forEach(program => {
                        const existingMatch = programMatches.get(program.slug);

                        if (existingMatch) {
                            existingMatch.matches += 1;
                            return;
                        }

                        programMatches.set(program.slug, {
                            ...program,
                            matches: 1
                        });
                    });
                });

                this.recommendations = Array.from(programMatches.values())
                    .sort((first, second) => second.matches - first.matches)
                    .map(program => ({
                        ...program,
                        matchLabel: `${program.matches} Selection Match${program.matches === 1 ? '' : 'es'}`
                    }));
                this.showResults = true;
            },
            isRecommended(slug) {
                return this.recommendations.some(program => program.slug === slug);
            },
            matchLabelFor(slug) {
                const recommendation = this.recommendations.find(program => program.slug === slug);

                return recommendation ? recommendation.matchLabel : '';
            },
            resetSelection() {
                this.selectedIds = [];
                this.recommendations = [];
                this.showResults = false;
            }
        };
    }
</script>