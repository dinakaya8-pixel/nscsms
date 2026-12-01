<!-- ========================================================= -->
        <!-- SCHOLARSHIPS & FINANCIAL AID (SINGLE PAGE)                -->
        <!-- ========================================================= -->
        <div x-show="activeTab === 'admissions-scholarships'" x-cloak x-transition.opacity.duration.300ms>
            <x-page-banner
                badge="Admissions"
                title="Scholarships & Financial Aid"
                subtitle="Explore institutional, CHED, and government financial assistance available at Northern Samar Colleges."
                image="images/nsc-people.jpg"
            />

            <div
                x-data="scholarshipDirectory(@js($scholarships))"
                class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pb-20 space-y-14"
            >
                <!-- ================================================= -->
                <!-- PART 1: INTRO & SCHOLARSHIP OFFICE CONTACT        -->
                <!-- ================================================= -->
                <section class="space-y-5">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-[2px] bg-[#0b381b]"></span>
                        <span class="text-[11px] font-bold uppercase tracking-widest text-[#0b381b]">
                            Financial Aid
                        </span>
                    </div>

                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Accepted Financial Aid at NSC
                    </h2>

                    <div class="space-y-4 text-sm sm:text-base text-slate-600 leading-relaxed max-w-4xl">
                        <p>
                            Education at Northern Samar Colleges is an investment in our students&rsquo; futures. As our institution continues to strive for the socio-economic development of Northern Samar, we believe every deserving learner should have access to quality higher education. Our Admission and Scholarship Office is dedicated to guiding students through available grants, subsidies, and financial assistance programs.
                        </p>
                        <p>
                            Below is a list of available and accepted financial aid programs at NSC. Should you hold an external grant or scholarship not listed here, please reach out to our office for coordination and assessment.
                        </p>
                    </div>

                    <div class="pt-2 space-y-1.5 text-sm text-slate-700">
                        <h3 class="text-xs sm:text-sm font-extrabold uppercase tracking-wider text-slate-900 mb-2">
                            Admission and Scholarship Office
                        </h3>
                        <p>
                            <span class="font-bold text-slate-900">Facebook:</span>
                            <span>Northern Samar Colleges &ndash; Scholarship &amp; Admissions</span>
                        </p>
                        <p>
                            <span class="font-bold text-slate-900">Email:</span>
                            <a href="mailto:scholarships@nsc.edu.ph" class="text-[#0b381b] hover:underline">
                                scholarships@nsc.edu.ph
                            </a>
                        </p>
                        <p>
                            <span class="font-bold text-slate-900">Mobile:</span>
                            <a href="tel:+639170000000" class="text-[#0b381b] hover:underline">
                                +63 917 000 0000
                            </a>
                        </p>
                    </div>
                </section>

                <!-- ================================================= -->
                <!-- PART 2: SCHOLARSHIPS AND GRANTS GUIDANCE          -->
                <!-- ================================================= -->
                <section class="space-y-6">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-[2px] bg-[#0b381b]"></span>
                        <span class="text-[11px] font-bold uppercase tracking-widest text-[#0b381b]">
                            NSC Scholarship Policy
                        </span>
                    </div>

                    <div class="space-y-4">
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                            Scholarships and Grants
                        </h2>
                        <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                            Scholarships are study grants that may cover 100% of tuition and other school fees for deserving students.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <article class="rounded-xl border border-slate-200 bg-white p-5 space-y-3">
                            <h3 class="text-base font-bold text-slate-900">
                                Scholarship Committee and Coordinator
                            </h3>
                            <p class="text-sm text-slate-600 leading-relaxed">
                                The Scholarship Committee consists of all program chairpersons, with the Dean, Registrar, and Accountant/Cashier as additional members. The committee reviews scholarship applications and recommends them to the School President for approval.
                            </p>
                            <p class="text-sm text-slate-600 leading-relaxed">
                                A Scholarship Coordinator attends to scholarship matters and acts as the liaison between DepEd, CHED, and NSC.
                            </p>
                        </article>

                        <article class="rounded-xl border border-slate-200 bg-white p-5 space-y-3">
                            <h3 class="text-base font-bold text-slate-900">
                                Guidelines for CHED Scholarships
                            </h3>
                            <p class="text-sm text-slate-600 leading-relaxed">
                                Each year, CHED determines the number of partial and full scholarships available to incoming freshmen. Selection is competitive: candidates must meet the minimum requirements, are interviewed, and are ranked by academic performance and interview results. Scholarships are awarded according to rank and the number available for that year.
                            </p>
                        </article>
                    </div>

                    <div class="space-y-4">
                        <h3 class="text-lg font-bold text-slate-900">
                            Scholarships and Other Privileges
                        </h3>
                        <ol class="list-decimal space-y-4 pl-5">
                            <li class="rounded-xl border border-slate-200 bg-white p-5 space-y-3 text-sm text-slate-600 leading-relaxed">
                                <h4 class="font-bold text-slate-900">
                                    Entrance scholarships for incoming high school and college freshmen
                                </h4>
                                <ul class="list-disc space-y-2 pl-5">
                                    <li>
                                        <strong class="text-slate-900">Elementary/high school class valedictorian:</strong>
                                        Free tuition for the first year of high school or one semester of first-year college. The grant may be extended to subsequent years or semesters if the student maintains a 1.5 GWA in college or first honor in their high school year level.
                                    </li>
                                    <li>
                                        <strong class="text-slate-900">Elementary/high school salutatorian:</strong>
                                        50% free tuition for the first year of high school or college. The grant may be extended if the student maintains a 1.75 GWA in college or second honor in high school.
                                    </li>
                                    <li>
                                        <strong class="text-slate-900">Graduates ranked in the top 10:</strong>
                                        25% tuition/matriculation fee discount for the first semester of high school or college.
                                    </li>
                                </ul>
                            </li>

                            <li class="rounded-xl border border-slate-200 bg-white p-5 space-y-2 text-sm text-slate-600 leading-relaxed">
                                <h4 class="font-bold text-slate-900">Sibling privilege</h4>
                                <p>
                                    One of four siblings enrolled at NSC may receive 100% free tuition, while one of three siblings may receive 50% free tuition.
                                </p>
                            </li>

                            <li class="rounded-xl border border-slate-200 bg-white p-5 space-y-2 text-sm text-slate-600 leading-relaxed">
                                <h4 class="font-bold text-slate-900">
                                    High School Educational Service Contracting (ESC)
                                </h4>
                                <p>
                                    A government subsidy per year for deserving incoming high school freshmen, continuing until the grantee reaches Grade 10 in junior high school.
                                </p>
                            </li>

                            <li class="rounded-xl border border-slate-200 bg-white p-5 space-y-2 text-sm text-slate-600 leading-relaxed">
                                <h4 class="font-bold text-slate-900">
                                    Children of permanent NSC employees
                                </h4>
                                <p>
                                    Children of NSC employees or teachers with permanent employment status at NSC receive 100% free tuition.
                                </p>
                            </li>

                            <li class="rounded-xl border border-slate-200 bg-white p-5 space-y-3 text-sm text-slate-600 leading-relaxed">
                                <h4 class="font-bold text-slate-900">
                                    Board of Trustees NSC full and partial college scholarships
                                </h4>
                                <p>
                                    Full or partial tuition assistance for poor but deserving college students who meet the following requirements, as determined by the Scholarship Coordinator:
                                </p>
                                <ul class="list-disc space-y-2 pl-5">
                                    <li>A cumulative GWA of 1.5, evaluated at the end of the school year.</li>
                                    <li>A passing grade in all academic and non-academic subjects and a continuous regular load of 21 academic units each semester.</li>
                                    <li>A clean disciplinary record.</li>
                                    <li>No merit scholarship from another source.</li>
                                </ul>
                                <p>
                                    Eligible students apply to their Program Chairman or Dean, who refers the application with a recommendation to the Scholarship Coordinator for action.
                                </p>
                            </li>

                            <li class="rounded-xl border border-slate-200 bg-white p-5 space-y-2 text-sm text-slate-600 leading-relaxed">
                                <h4 class="font-bold text-slate-900">Melvin Mangada Scholarship</h4>
                                <p>
                                    Full or partial scholarship for poor but deserving high school or post-secondary students with a clean disciplinary record.
                                </p>
                            </li>
                        </ol>
                    </div>
                </section>

                <!-- ================================================= -->
                <!-- PART 3: CHED SCHOLARSHIP PROGRAMS (ACCORDION)     -->
                <!-- ================================================= -->
                <section class="space-y-5">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-[2px] bg-[#0b381b]"></span>
                        <span class="text-[11px] font-bold uppercase tracking-widest text-[#0b381b]">
                            CHED Programs
                        </span>
                    </div>

                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        CHED Scholarship Programs
                    </h2>

                    <template x-if="chedPrograms.length === 0">
                        <div class="rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">
                            No CHED scholarship programs listed yet.
                        </div>
                    </template>

                    <div class="space-y-3" x-show="chedPrograms.length > 0">
                        <template x-for="item in chedPrograms" :key="item.id">
                            <div class="rounded-xl border border-slate-200 bg-white overflow-hidden shadow-2xs">
                                <!-- Accordion Header -->
                                <button
                                    type="button"
                                    @click="toggle(item.id)"
                                    class="w-full flex items-center gap-3.5 px-5 py-4 bg-slate-50/90 hover:bg-slate-100/80 text-left transition cursor-pointer"
                                >
                                    <span
                                        class="text-base font-bold text-slate-800 w-4 text-center select-none"
                                        x-text="isOpen(item.id) ? '−' : '+'"
                                    ></span>
                                    <span class="text-sm sm:text-base font-bold text-slate-900" x-text="item.title"></span>
                                </button>

                                <!-- Accordion Body -->
                                <div
                                    x-show="isOpen(item.id)"
                                    x-transition.opacity.duration.200ms
                                    class="p-5 sm:p-6 border-t border-slate-200 space-y-5 bg-white"
                                >
                                    <!-- Green Benefit / Amount Line -->
                                    <div
                                        x-show="item.benefit_highlight"
                                        class="flex items-start gap-2 text-xs sm:text-sm font-bold text-[#0b381b]"
                                    >
                                        <span class="font-extrabold">$</span>
                                        <span x-text="item.benefit_highlight"></span>
                                    </div>

                                    <!-- Description -->
                                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed" x-text="item.description"></p>

                                    <!-- 2-Column Requirements & Application Steps -->
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-1">
                                        <!-- Left: Requirements -->
                                        <div>
                                            <div class="flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-slate-900 mb-3">
                                                <svg class="w-4 h-4 text-slate-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <span>Requirements</span>
                                            </div>
                                            <ul class="space-y-2 text-xs sm:text-sm text-slate-600">
                                                <template x-for="(req, rIdx) in (item.requirements || [])" :key="rIdx">
                                                    <li class="flex items-start gap-2.5 leading-relaxed">
                                                        <span class="text-[#0b381b] font-bold mt-0.5">&bull;</span>
                                                        <span x-text="req"></span>
                                                    </li>
                                                </template>
                                            </ul>
                                        </div>

                                        <!-- Right: Application Steps -->
                                        <div>
                                            <div class="flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-slate-900 mb-3">
                                                <svg class="w-4 h-4 text-slate-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                                </svg>
                                                <span>Application Steps</span>
                                            </div>
                                            <ol class="space-y-2.5 text-xs sm:text-sm text-slate-600">
                                                <template x-for="(step, sIdx) in (item.application_steps || [])" :key="sIdx">
                                                    <li class="flex items-start gap-2.5 leading-relaxed">
                                                        <span class="font-bold text-slate-500 shrink-0" x-text="(sIdx + 1) + '.'"></span>
                                                        <span x-text="step"></span>
                                                    </li>
                                                </template>
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </section>

                <!-- ================================================= -->
                <!-- PART 4: OTHER / GOVERNMENT SCHOLARSHIPS (NUMBERED)-->
                <!-- ================================================= -->
                <section class="space-y-5">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-[2px] bg-[#0b381b]"></span>
                        <span class="text-[11px] font-bold uppercase tracking-widest text-[#0b381b]">
                            Government Scholarships
                        </span>
                    </div>

                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Other Scholarship Programs
                    </h2>

                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed max-w-4xl">
                        Applications for the following government-funded and external partner scholarships are agency-direct. Students submit their applications directly to the sponsoring agency and coordinate requirements and allowances through their respective offices. Announcements and updates from partner agencies are posted by the NSC Admission and Scholarship Office as soon as they become available.
                    </p>

                    <template x-if="otherPrograms.length === 0">
                        <div class="rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">
                            No external or government scholarship programs listed yet.
                        </div>
                    </template>

                    <div class="space-y-3" x-show="otherPrograms.length > 0">
                        <template x-for="(item, index) in otherPrograms" :key="item.id">
                            <div class="rounded-xl border border-slate-200 bg-white overflow-hidden shadow-2xs">
                                <!-- Numbered Accordion Header -->
                                <button
                                    type="button"
                                    @click="toggle(item.id)"
                                    class="w-full flex items-center justify-between gap-4 px-5 py-4 bg-slate-50/90 hover:bg-slate-100/80 text-left transition cursor-pointer"
                                >
                                    <div class="flex items-center gap-3.5 min-w-0">
                                        <span
                                            class="text-xs sm:text-sm font-semibold text-slate-400 shrink-0"
                                            x-text="(index + 1) + '.'"
                                        ></span>
                                        <span class="text-sm sm:text-base font-bold text-slate-900" x-text="item.title"></span>
                                    </div>
                                    <span
                                        class="text-base font-bold text-slate-800 w-4 text-center shrink-0 select-none"
                                        x-text="isOpen(item.id) ? '−' : '+'"
                                    ></span>
                                </button>

                                <!-- Accordion Body -->
                                <div
                                    x-show="isOpen(item.id)"
                                    x-transition.opacity.duration.200ms
                                    class="p-5 sm:p-6 border-t border-slate-200 space-y-5 bg-white"
                                >
                                    <div
                                        x-show="item.benefit_highlight"
                                        class="flex items-start gap-2 text-xs sm:text-sm font-bold text-[#0b381b]"
                                    >
                                        <span class="font-extrabold">$</span>
                                        <span x-text="item.benefit_highlight"></span>
                                    </div>

                                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed" x-text="item.description"></p>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-1">
                                        <div>
                                            <div class="flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-slate-900 mb-3">
                                                <svg class="w-4 h-4 text-slate-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <span>Requirements</span>
                                            </div>
                                            <ul class="space-y-2 text-xs sm:text-sm text-slate-600">
                                                <template x-for="(req, rIdx) in (item.requirements || [])" :key="rIdx">
                                                    <li class="flex items-start gap-2.5 leading-relaxed">
                                                        <span class="text-[#0b381b] font-bold mt-0.5">&bull;</span>
                                                        <span x-text="req"></span>
                                                    </li>
                                                </template>
                                            </ul>
                                        </div>

                                        <div>
                                            <div class="flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-slate-900 mb-3">
                                                <svg class="w-4 h-4 text-slate-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                                </svg>
                                                <span>Application Steps</span>
                                            </div>
                                            <ol class="space-y-2.5 text-xs sm:text-sm text-slate-600">
                                                <template x-for="(step, sIdx) in (item.application_steps || [])" :key="sIdx">
                                                    <li class="flex items-start gap-2.5 leading-relaxed">
                                                        <span class="font-bold text-slate-500 shrink-0" x-text="(sIdx + 1) + '.'"></span>
                                                        <span x-text="step"></span>
                                                    </li>
                                                </template>
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </section>
            </div>
        </div>

        <script>
            function scholarshipDirectory(items) {
                const list = Array.isArray(items) ? items : [];

                return {
                    items: list,
                    openIds: [],
                    get chedPrograms() {
                        return this.items.filter(i => String(i.section || '').toLowerCase() === 'ched');
                    },
                    get otherPrograms() {
                        return this.items.filter(i => String(i.section || '').toLowerCase() !== 'ched');
                    },
                    isOpen(id) {
                        return this.openIds.includes(id);
                    },
                    toggle(id) {
                        if (this.isOpen(id)) {
                            this.openIds = this.openIds.filter(openId => openId !== id);
                        } else {
                            this.openIds.push(id);
                        }
                    }
                };
            }
        </script>