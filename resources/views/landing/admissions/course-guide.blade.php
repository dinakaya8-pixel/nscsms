<!-- ========================================================= -->
<!-- ADMISSIONS: COURSE SELECTION GUIDE (FRONTEND UI)            -->
<!-- ========================================================= -->
<div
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
                    Course Selection
                </span>
            </div>

            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Find Your Perfect Course
            </h2>

            <p class="text-sm sm:text-base text-slate-600 max-w-3xl leading-relaxed">
                Select the areas that interest you most. We'll recommend courses that match your passions and career goals.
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
            x-show="showResults && recommendations.length > 0"
            x-transition.opacity.duration.300ms
            class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm space-y-6"
        >
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
                <div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-900 mb-1.5">
                        Recommended for You
                    </span>
                    <h3 class="text-xl font-extrabold text-slate-900">
                        Suggested NSC Programs
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                        Ranked by how closely they match your selected interest areas.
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
                <template x-for="prog in recommendations" :key="prog.code">
                    <div class="rounded-xl border border-slate-200/90 bg-slate-50/70 p-5 flex flex-col justify-between gap-4 hover:border-[#0b381b]/40 hover:bg-white transition-all">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-2.5">
                                <span class="px-2.5 py-0.5 rounded-md bg-[#0b381b] text-amber-300 text-[11px] font-bold tracking-wider uppercase" x-text="prog.code"></span>
                                <span class="text-[11px] font-bold text-[#0b381b]" x-text="prog.matchLabel"></span>
                            </div>
                            <h4 class="text-base font-bold text-slate-900 leading-snug" x-text="prog.title"></h4>
                            <p class="text-xs text-slate-600 leading-relaxed mt-1.5" x-text="prog.summary"></p>
                        </div>

                        <div class="pt-2 border-t border-slate-200/70 flex items-center justify-between">
                            <span class="text-[11px] font-medium text-slate-500" x-text="prog.category"></span>
                            <a
                                :href="'/programs/' + prog.slug"
                                class="text-xs font-bold text-[#0b381b] hover:text-emerald-800 inline-flex items-center gap-1"
                            >
                                <span>View Page</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </template>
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
            interestAreas: [
                {
                    id: 'tech',
                    title: 'Technology & Innovation',
                    description: 'I enjoy working with computers, coding, and emerging technologies'
                },
                {
                    id: 'business',
                    title: 'Business & Entrepreneurship',
                    description: 'I am interested in starting businesses and managing organizations'
                },
                {
                    id: 'analytics',
                    title: 'Numbers & Analytics',
                    description: 'I like working with data, calculations, and financial analysis'
                },
                {
                    id: 'teaching',
                    title: 'Helping & Teaching',
                    description: 'I want to make a difference by educating and guiding others'
                },
                {
                    id: 'service',
                    title: 'Public Service & Safety',
                    description: 'I am passionate about law enforcement and community protection'
                },
                {
                    id: 'hospitality',
                    title: 'Hospitality & Tourism',
                    description: 'I enjoy customer service, travel, and hotel management'
                },
                {
                    id: 'creative',
                    title: 'Creative & Design',
                    description: 'I like expressing ideas through art, design, and creativity'
                },
                {
                    id: 'leadership',
                    title: 'Leadership & Management',
                    description: 'I am good at leading teams and organizing projects'
                }
            ],
            programsCatalog: [
                {
                    code: 'BSIT',
                    slug: 'bsit',
                    title: 'Bachelor of Science in Information Technology',
                    category: 'College Degree',
                    summary: 'Focuses on software development, systems administration, networking, and practical IT solutions.',
                    tags: ['tech', 'analytics', 'creative']
                },
                {
                    code: 'BSOA',
                    slug: 'bsoa',
                    title: 'Bachelor of Science in Office Administration',
                    category: 'College Degree',
                    summary: 'Builds expertise in office operations, records management, business communication, and executive support.',
                    tags: ['business', 'analytics', 'leadership', 'tech']
                },
                {
                    code: 'BSHM',
                    slug: 'bshm',
                    title: 'Bachelor of Science in Hospitality Management',
                    category: 'College Degree',
                    summary: 'Prepares students for careers in hotels, resorts, culinary operations, events, and tourism services.',
                    tags: ['hospitality', 'business', 'leadership']
                },
                {
                    code: 'BSED',
                    slug: 'bsed',
                    title: 'Bachelor of Secondary Education',
                    category: 'College Degree',
                    summary: 'Trains future secondary school educators in subject mastery, pedagogy, and classroom leadership.',
                    tags: ['teaching', 'creative', 'leadership']
                },
                {
                    code: 'BEED',
                    slug: 'beed',
                    title: 'Bachelor of Elementary Education',
                    category: 'College Degree',
                    summary: 'Equips aspiring teachers to nurture foundational learning and holistic growth in young learners.',
                    tags: ['teaching', 'creative', 'service']
                },
                {
                    code: 'PTCP',
                    slug: 'ptcp',
                    title: 'Professional Teaching Certificate Program',
                    category: 'Certificate / Units',
                    summary: 'Designed for degree holders seeking professional education units to qualify for teaching licensure.',
                    tags: ['teaching', 'service']
                }
            ],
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

                const scored = this.programsCatalog
                    .map(prog => {
                        const matches = prog.tags.filter(tag => this.selectedIds.includes(tag)).length;
                        return {
                            ...prog,
                            matches,
                            matchLabel: matches > 0
                                ? matches + (matches === 1 ? ' Interest Match' : ' Interest Matches')
                                : 'Related Option'
                        };
                    })
                    .filter(prog => prog.matches > 0)
                    .sort((a, b) => b.matches - a.matches);

                this.recommendations = scored.length > 0 ? scored : this.programsCatalog.slice(0, 3).map(p => ({
                    ...p,
                    matchLabel: 'Explore Program'
                }));
                this.showResults = true;
            },
            resetSelection() {
                this.selectedIds = [];
                this.recommendations = [];
                this.showResults = false;
            }
        };
    }
</script>