<!-- ========================================================= -->
<!-- ENROLLMENT PROCEDURE: PROCESS + DOCUMENTS + FAQ           -->
<!-- ========================================================= -->
<div
    x-data="enrollmentProcedureSection({
        typesMeta: @js(\App\Models\EnrollmentRequirement::TYPES),
        dbSteps: @js($enrollmentSteps ?? []),
        dbRequirements: @js($enrollmentRequirements ?? []),
        dbFaqs: @js($enrollmentFaqs ?? [])
    })"
    class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-20"
>
    <!-- ===================================================== -->
    <!-- 1. ENROLLMENT PROCESS: HOW TO ENROLL AT NSC           -->
    <!-- ===================================================== -->
    <section class="space-y-8">
        <div class="space-y-2.5">
            <div class="flex items-center gap-3">
                <span class="w-7 h-[2px] bg-[#0b381b]"></span>
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#0b381b]">
                    Enrollment Process
                </span>
            </div>

            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                How to Enroll at NSC
            </h2>

            <p class="text-sm sm:text-base text-slate-500 max-w-4xl leading-relaxed">
                Northern Samar Colleges implements a systematic enrollment process to ensure that all students are properly registered and credited for their academic work. The following steps apply to new students, returning students, and transferees.
            </p>
        </div>

        <template x-if="steps.length === 0">
            <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50/70 p-8 text-center text-sm text-slate-500">
                No enrollment steps configured yet.
            </div>
        </template>

        <div class="space-y-2" x-show="steps.length > 0">
            <template x-for="(step, sIdx) in steps" :key="step.id || sIdx">
                <div class="relative flex items-start gap-5 sm:gap-6">
                    <!-- Left Number Circle + Vertical Connector -->
                    <div class="flex flex-col items-center shrink-0">
                        <div
                            class="w-10 h-10 rounded-full bg-[#0b381b] text-white text-sm font-bold flex items-center justify-center shadow-xs ring-4 ring-emerald-900/10"
                            x-text="step.step_number || (sIdx + 1)"
                        ></div>
                        <div
                            x-show="sIdx < steps.length - 1"
                            class="w-[1.5px] h-14 sm:h-12 bg-slate-200 my-1.5"
                        ></div>
                    </div>

                    <!-- Step Content -->
                    <div :class="sIdx < steps.length - 1 ? 'pb-5' : 'pb-1'" class="pt-1.5 min-w-0">
                        <h3
                            class="text-base sm:text-lg font-bold text-slate-900 leading-snug"
                            x-text="step.title"
                        ></h3>
                        <p
                            class="text-xs sm:text-sm text-slate-600 leading-relaxed mt-1"
                            x-text="step.description"
                        ></p>
                    </div>
                </div>
            </template>
        </div>
    </section>

    <!-- ===================================================== -->
    <!-- 2. ENROLLMENT DOCUMENTS: DOCUMENT REQUIREMENTS        -->
    <!-- ===================================================== -->
    <section class="space-y-8">
        <div class="space-y-2.5">
            <div class="flex items-center gap-3">
                <span class="w-7 h-[2px] bg-[#0b381b]"></span>
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#0b381b]">
                    Enrollment Documents
                </span>
            </div>

            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Document Requirements
            </h2>

            <p class="text-sm sm:text-base text-slate-500">
                Select your student type to view the specific requirements.
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden grid grid-cols-1 lg:grid-cols-12">
            <!-- Left Sidebar -->
            <aside class="lg:col-span-3 bg-slate-50/90 border-b lg:border-b-0 lg:border-r border-slate-200 p-5 sm:p-6">
                <div class="text-xs font-extrabold text-slate-900 tracking-tight mb-4 px-1">
                    Student Type
                </div>

                <nav class="flex lg:flex-col gap-1.5 overflow-x-auto pb-1 lg:pb-0 no-scrollbar" aria-label="Student Type">
                    <template x-for="type in studentTypes" :key="type.key">
                        <button
                            type="button"
                            @click="activeType = type.key"
                            :class="activeType === type.key
                                ? 'bg-[#0b381b] text-white font-bold shadow-sm ring-2 ring-amber-400/80'
                                : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200/60 font-medium'"
                            class="w-auto lg:w-full shrink-0 text-left px-4 py-3 rounded-xl text-xs sm:text-sm transition-all duration-200 cursor-pointer flex items-center justify-between gap-2"
                        >
                            <span x-text="type.label"></span>
                            <span
                                :class="activeType === type.key ? 'bg-white/20 text-amber-200' : 'bg-slate-200/80 text-slate-600'"
                                class="text-[10px] font-bold px-2 py-0.5 rounded-full"
                                x-text="type.items.length"
                            ></span>
                        </button>
                    </template>
                </nav>
            </aside>

            <!-- Right Requirements Panel -->
            <div class="lg:col-span-9 p-6 sm:p-8 lg:p-10 bg-white">
                <div class="mb-7">
                    <h3
                        class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight"
                        x-text="currentGroup.heading"
                    ></h3>
                    <p
                        class="text-xs sm:text-sm text-slate-500 mt-1"
                        x-text="currentGroup.subtitle"
                    ></p>
                </div>

                <template x-if="currentGroup.items.length === 0">
                    <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50/70 p-8 text-center text-sm text-slate-500">
                        No document requirements configured for this student type yet.
                    </div>
                </template>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5" x-show="currentGroup.items.length > 0">
                    <template x-for="(req, idx) in currentGroup.items" :key="req.id || idx">
                        <div class="rounded-xl border border-slate-200/90 bg-slate-50/75 p-5 flex items-start gap-4 hover:border-[#0b381b]/30 hover:bg-white hover:shadow-xs transition-all duration-200">
                            <span
                                class="w-7 h-7 rounded-full bg-emerald-900/10 text-[#0b381b] text-xs font-extrabold flex items-center justify-center shrink-0 mt-0.5"
                                x-text="idx + 1"
                            ></span>
                            <div class="min-w-0">
                                <h4
                                    class="text-sm font-bold text-slate-900 leading-snug"
                                    x-text="req.title"
                                ></h4>
                                <p
                                    x-show="req.description"
                                    class="text-xs text-slate-500 leading-relaxed mt-1"
                                    x-text="req.description"
                                ></p>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================================================== -->
    <!-- 3. FREQUENTLY ASKED QUESTIONS                         -->
    <!-- ===================================================== -->
    <section class="space-y-8">
        <div class="space-y-2">
            <div class="flex items-center gap-3">
                <span class="w-7 h-[2px] bg-amber-400"></span>
                <span class="text-[11px] font-bold uppercase tracking-widest text-amber-600">
                    FAQ
                </span>
            </div>

            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Frequently Asked Questions
            </h2>
        </div>

        <template x-if="faqs.length === 0">
            <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50/70 p-8 text-center text-sm text-slate-500">
                No enrollment FAQs configured yet.
            </div>
        </template>

        <div class="space-y-8" x-show="faqs.length > 0">
            <template x-for="(faq, qIdx) in faqs" :key="faq.id || qIdx">
                <div class="space-y-2.5">
                    <h3
                        class="text-base sm:text-lg font-bold text-slate-900 leading-snug"
                        x-text="faq.question"
                    ></h3>

                    <p
                        x-show="faq.answer"
                        class="text-xs sm:text-sm text-slate-600 leading-relaxed"
                        x-text="faq.answer"
                    ></p>

                    <div x-show="faq.sub_heading" class="pt-1 space-y-1">
                        <h4
                            class="text-xs sm:text-sm font-bold text-slate-900"
                            x-text="faq.sub_heading"
                        ></h4>
                        <p
                            x-show="faq.sub_description"
                            class="text-xs sm:text-sm text-slate-600 leading-relaxed"
                            x-text="faq.sub_description"
                        ></p>
                    </div>

                    <ul
                        x-show="Array.isArray(faq.bullets) && faq.bullets.length > 0"
                        class="list-disc pl-5 space-y-1.5 text-xs sm:text-sm text-slate-600 pt-0.5"
                    >
                        <template x-for="(bullet, bIdx) in (faq.bullets || [])" :key="bIdx">
                            <li x-text="bullet"></li>
                        </template>
                    </ul>
                </div>
            </template>
        </div>
    </section>
</div>

<script>
    function enrollmentProcedureSection(payload) {
        const data = payload && typeof payload === 'object' ? payload : {};
        const meta = data.typesMeta || {};
        const dbSteps = Array.isArray(data.dbSteps) ? data.dbSteps : [];
        const dbRequirements = Array.isArray(data.dbRequirements) ? data.dbRequirements : [];
        const dbFaqs = Array.isArray(data.dbFaqs) ? data.dbFaqs : [];

        const studentTypes = Object.keys(meta).map(key => ({
            key,
            label: meta[key].label,
            heading: meta[key].heading,
            subtitle: meta[key].subtitle,
            items: dbRequirements.filter(r => r.student_type === key)
        }));

        return {
            steps: dbSteps,
            activeType: studentTypes.length > 0 ? studentTypes[0].key : 'freshmen',
            studentTypes,
            faqs: dbFaqs,
            get currentGroup() {
                return this.studentTypes.find(t => t.key === this.activeType) || {
                    heading: '',
                    subtitle: '',
                    items: []
                };
            }
        };
    }
</script>