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
    x-init="initCascade()"
    class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-24"
>
    <!-- ===================================================== -->
    <!-- 1. ENROLLMENT PROCESS: SOLID OPPOSITE-DIRECTION COMB  -->
    <!-- ===================================================== -->
    <section class="space-y-8" aria-labelledby="enrollment-process-heading">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
            <div class="space-y-2.5">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-[2px] bg-[#0b381b]"></span>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-[#0b381b]">
                        Enrollment Process
                    </span>
                </div>

                <h2 id="enrollment-process-heading" class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    How to Enroll at NSC
                </h2>

                <p class="text-sm sm:text-base text-slate-500 max-w-3xl leading-relaxed">
                    Northern Samar Colleges implements a systematic enrollment process to ensure that all students are properly registered and credited for their academic work. The following steps apply to new students, returning students, and transferees.
                </p>
            </div>

            <!-- Step Switch Controls + View All Toggle -->
            <div x-show="steps.length > 0" class="flex flex-wrap items-center gap-2 shrink-0">
                <template x-if="!showAllSteps && steps.length > 1">
                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            @click="prevStep()"
                            :disabled="pageIndex === 0 || isCombing"
                            class="px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs sm:text-sm font-bold text-slate-700 hover:border-[#0b381b] hover:text-[#0b381b] disabled:opacity-40 disabled:pointer-events-none transition cursor-pointer"
                        >
                            ← Prev Step
                        </button>
                        <span class="text-xs font-bold text-slate-500 px-2">
                            Step <span class="text-[#0b381b]" x-text="pageIndex + 1"></span> / <span x-text="steps.length"></span>
                        </span>
                        <button
                            type="button"
                            @click="nextStep()"
                            :disabled="pageIndex >= steps.length - 1 || isCombing"
                            class="px-3.5 py-2 rounded-xl bg-[#0b381b] text-white text-xs sm:text-sm font-bold hover:bg-emerald-900 disabled:opacity-40 disabled:pointer-events-none transition cursor-pointer"
                        >
                            Next Step →
                        </button>
                    </div>
                </template>

                <button
                    type="button"
                    @click="toggleAllSteps()"
                    :aria-pressed="showAllSteps"
                    :class="showAllSteps
                        ? 'bg-emerald-900/10 text-[#0b381b] border-[#0b381b]/40'
                        : 'bg-white text-slate-700 border-slate-200 hover:border-[#0b381b] hover:text-[#0b381b]'"
                    class="px-3.5 py-2 rounded-xl border text-xs sm:text-sm font-bold transition cursor-pointer inline-flex items-center gap-1.5"
                >
                    <span x-text="showAllSteps ? 'Step-by-Step View' : 'View All Steps'"></span>
                </button>
            </div>
        </div>

        <template x-if="steps.length === 0">
            <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50/70 p-8 text-center text-sm text-slate-500">
                No enrollment steps configured yet.
            </div>
        </template>

        <!-- Step-by-Step Interactive Comb Stage -->
        <div x-show="steps.length > 0 && !showAllSteps" class="space-y-5">
            <!-- Step Selector Pills -->
            <div class="flex flex-wrap gap-2">
                <template x-for="(step, sIdx) in steps" :key="step.id || sIdx">
                    <button
                        type="button"
                        @click="goToStep(sIdx)"
                        :class="pageIndex === sIdx
                            ? 'bg-[#0b381b] text-white ring-2 ring-emerald-400/80'
                            : 'bg-slate-100 text-slate-700 hover:bg-slate-200/80'"
                        class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold transition cursor-pointer"
                    >
                        <span x-text="step.step_number || (sIdx + 1)"></span>
                        <span class="hidden sm:inline truncate max-w-[160px]" x-text="step.title"></span>
                    </button>
                </template>
            </div>

            <!-- Dark Blue Outer Holder with Hover Shadow -->
            <div
                :class="steps.length > 1 ? 'comb-outer-holder--interactive' : ''"
                class="comb-outer-holder relative rounded-2xl border border-blue-950/90 bg-[#0f2342] p-2 sm:p-3 shadow-sm overflow-hidden"
            >
                <div
                    @click="advanceCard()"
                    @keydown.enter.prevent="advanceCard()"
                    @keydown.space.prevent="advanceCard()"
                    :role="steps.length > 1 ? 'button' : null"
                    :tabindex="steps.length > 1 ? 0 : null"
                    :aria-label="steps.length > 1 ? 'Click card to go to the next enrollment step' : null"
                    :class="steps.length > 1 ? 'cursor-pointer group' : ''"
                    class="comb-stage relative overflow-hidden rounded-xl border border-slate-200/80 bg-white p-6 sm:p-9 min-h-[225px] flex items-center select-none shadow-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500"
                >
                    <!-- Very Light Shadow Veil (Clears Immediately on Step Swap) -->
                    <div
                        :class="isContentDimmed ? 'opacity-100' : 'opacity-0'"
                        class="comb-shadow-veil pointer-events-none transition-opacity duration-100"
                        aria-hidden="true"
                    ></div>

                    <!-- Active Step Content (Immediately Normal on Step Change) -->
                    <div
                        :class="[
                            isContentDimmed ? 'comb-content--swapping' : 'comb-content--settled',
                            cardSlideDir === 'left' ? 'comb-content--from-left' : 'comb-content--from-right'
                        ]"
                        class="comb-content relative z-10 flex flex-col sm:flex-row sm:items-start gap-5 w-full"
                    >
                        <div
                            class="w-12 h-12 rounded-full bg-[#0b381b] text-emerald-200 text-base font-extrabold flex items-center justify-center shrink-0 ring-4 ring-emerald-400/35 shadow-xs transition-colors duration-150"
                            x-text="activeStep?.step_number || (pageIndex + 1)"
                        ></div>

                        <div class="min-w-0 flex-1 space-y-2">
                            <div class="flex items-center justify-between gap-3">
                                <div class="text-[11px] font-bold uppercase tracking-widest text-emerald-700">
                                    Step <span x-text="activeStep?.step_number || (pageIndex + 1)"></span>
                                </div>

                                <span
                                    x-show="steps.length > 1"
                                    class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-400 group-hover:text-[#0b381b] transition-colors"
                                >
                                    <span x-text="pageIndex < steps.length - 1 ? 'Click card for next step' : 'Click card to restart'"></span>
                                    <span aria-hidden="true">→</span>
                                </span>
                            </div>

                            <h3
                                class="text-xl sm:text-2xl font-extrabold text-slate-900 group-hover:text-[#0b381b] transition-colors leading-snug"
                                x-text="activeStep?.title || ''"
                            ></h3>

                            <p
                                class="text-sm sm:text-base text-slate-600 leading-relaxed pt-1"
                                x-text="activeStep?.description || ''"
                            ></p>
                        </div>
                    </div>

                    <!-- Solid Opposite-Direction Horizontal Comb Bars -->
                    <div
                        x-show="isCombing"
                        class="comb-layer pointer-events-none"
                        aria-hidden="true"
                    >
                        <template x-for="bar in combBars" :key="`${combKey}-${bar.id}`">
                            <span
                                class="comb-bar"
                                :class="[
                                    bar.toneClass,
                                    bar.index % 2 === 0 ? 'comb-bar--even' : 'comb-bar--odd'
                                ]"
                                :style="`top: ${bar.top}%; height: ${bar.height}%; animation-delay: ${bar.delay}ms;`"
                            ></span>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <!-- All Steps Displayed at Once with 2D Deck-Deal Animation -->
        <div
            x-show="steps.length > 0 && showAllSteps"
            :key="`all-steps-${allStepsDealKey}`"
            class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5"
        >
            <template x-for="(step, sIdx) in steps" :key="step.id || sIdx">
                <div
                    :style="`animation-delay: ${Math.min(sIdx * 85, 680)}ms; --deal-x: ${sIdx % 2 === 0 ? '-32px' : '32px'};`"
                    class="step-card-deal rounded-2xl border border-slate-200 bg-white p-6 shadow-xs flex items-start gap-4 hover:border-[#0b381b]/35 hover:shadow-md transition-shadow duration-200"
                >
                    <div
                        class="w-10 h-10 rounded-full bg-[#0b381b] text-emerald-200 text-sm font-extrabold flex items-center justify-center shrink-0 ring-4 ring-emerald-400/25"
                        x-text="step.step_number || (sIdx + 1)"
                    ></div>

                    <div class="min-w-0 flex-1 space-y-1.5">
                        <div class="text-[11px] font-bold uppercase tracking-widest text-emerald-700">
                            Step <span x-text="step.step_number || (sIdx + 1)"></span>
                        </div>
                        <h3
                            class="text-lg font-extrabold text-slate-900 leading-snug"
                            x-text="step.title"
                        ></h3>
                        <p
                            class="text-xs sm:text-sm text-slate-600 leading-relaxed"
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
    <section class="space-y-8" aria-labelledby="document-requirements-heading">
        <div class="space-y-2.5">
            <div class="flex items-center gap-3">
                <span class="w-8 h-[2px] bg-[#0b381b]"></span>
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#0b381b]">
                    Enrollment Documents
                </span>
            </div>

            <h2 id="document-requirements-heading" class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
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
                            @click="selectStudentType(type.key)"
                            :class="activeType === type.key
                                ? 'bg-[#0b381b] text-white font-bold shadow-sm ring-2 ring-emerald-400/80 lg:translate-x-1'
                                : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200/60 font-medium'"
                            class="w-auto lg:w-full shrink-0 text-left px-4 py-3 rounded-xl text-xs sm:text-sm transition-all duration-300 ease-out cursor-pointer flex items-center justify-between gap-2"
                        >
                            <span x-text="type.label"></span>
                            <span
                                :class="activeType === type.key ? 'bg-white/20 text-emerald-200' : 'bg-slate-200/80 text-slate-600'"
                                class="text-[10px] font-bold px-2 py-0.5 rounded-full transition-colors"
                                x-text="type.items.length"
                            ></span>
                        </button>
                    </template>
                </nav>
            </aside>

            <!-- Right Requirements Panel with Cascading Page Turn -->
            <div class="lg:col-span-9 p-6 sm:p-8 lg:p-10 bg-white doc-page-stage">
                <div
                    :key="`head-${docCascadeKey}`"
                    class="doc-page-turn mb-7 flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-4"
                >
                    <div>
                        <h3
                            class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight"
                            x-text="currentGroup.heading"
                        ></h3>
                        <p
                            class="text-xs sm:text-sm text-slate-500 mt-1"
                            x-text="currentGroup.subtitle"
                        ></p>
                    </div>
                </div>

                <template x-if="currentGroup.items.length === 0">
                    <div
                        :key="`empty-${docCascadeKey}`"
                        class="doc-page-turn rounded-xl border border-dashed border-slate-300 bg-slate-50/70 p-8 text-center text-sm text-slate-500"
                    >
                        No document requirements configured for this student type yet.
                    </div>
                </template>

                <div
                    :key="`grid-${docCascadeKey}`"
                    class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5"
                    x-show="currentGroup.items.length > 0"
                >
                    <template x-for="(req, idx) in currentGroup.items" :key="req.id || idx">
                        <div
                            :style="`animation-delay: ${Math.min((idx + 1) * 55, 420)}ms`"
                            class="doc-page-turn rounded-xl border border-slate-200/90 bg-slate-50/75 p-5 flex items-start gap-4 hover:border-[#0b381b]/35 hover:bg-white hover:shadow-sm transition-colors duration-200"
                        >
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
    <section class="space-y-8" aria-labelledby="faq-heading">
        <div class="space-y-2">
            <div class="flex items-center gap-3">
                <span class="w-8 h-[2px] bg-[#0b381b]"></span>
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#0b381b]">
                    FAQ
                </span>
            </div>

            <h2 id="faq-heading" class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Frequently Asked Questions
            </h2>
        </div>

        <template x-if="faqs.length === 0">
            <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50/70 p-8 text-center text-sm text-slate-500">
                No enrollment FAQs configured yet.
            </div>
        </template>

        <div class="divide-y divide-slate-200/80 rounded-2xl border border-slate-200 bg-white px-5 sm:px-8" x-show="faqs.length > 0">
            <template x-for="(faq, qIdx) in faqs" :key="faq.id || qIdx">
                <div class="py-5" x-data="{ open: qIdx === 0 }">
                    <button
                        type="button"
                        @click="open = !open"
                        :aria-expanded="open"
                        class="w-full flex items-start justify-between gap-4 text-left cursor-pointer group"
                    >
                        <h3
                            class="text-base sm:text-lg font-bold text-slate-900 group-hover:text-[#0b381b] transition-colors leading-snug"
                            x-text="faq.question"
                        ></h3>
                        <span
                            :class="open ? 'rotate-45 bg-[#0b381b] text-white' : 'bg-slate-100 text-slate-700 group-hover:bg-emerald-900/10 group-hover:text-[#0b381b]'"
                            class="w-7 h-7 rounded-full flex items-center justify-center text-sm font-bold shrink-0 transition-all duration-300"
                            aria-hidden="true"
                        >+</span>
                    </button>

                    <div
                        x-show="open"
                        x-collapse
                        class="pt-3 space-y-2.5"
                    >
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
                </div>
            </template>
        </div>
    </section>
</div>

<style>
    .comb-outer-holder {
        transition: box-shadow 0.18s ease-out, border-color 0.18s ease-out;
    }

    .comb-outer-holder--interactive:hover {
        border-color: rgba(16, 185, 129, 0.55);
        box-shadow:
            0 20px 38px -8px rgba(9, 22, 43, 0.45),
            0 8px 18px -4px rgba(15, 35, 66, 0.28),
            0 0 0 2px rgba(16, 185, 129, 0.22);
    }

    .comb-stage {
        position: relative;
        backface-visibility: hidden;
        -webkit-font-smoothing: subpixel-antialiased;
    }

    /* Very light shadow veil so the card background remains visible */
    .comb-shadow-veil {
        position: absolute;
        inset: 0;
        z-index: 15;
        background: rgba(15, 35, 66, 0.12);
        box-shadow: inset 0 0 28px rgba(15, 35, 66, 0.16);
    }

    /* Instant snap back to normal when leaving swapping state */
    .comb-content {
        backface-visibility: hidden;
    }

    .comb-content--swapping.comb-content--from-left {
        opacity: 0.55;
        transform: translate3d(14px, 0, 0);
        transition: transform 0.16s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.14s ease-out;
    }

    .comb-content--swapping.comb-content--from-right {
        opacity: 0.55;
        transform: translate3d(-14px, 0, 0);
        transition: transform 0.16s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.14s ease-out;
    }

    .comb-content--settled {
        opacity: 1;
        transform: translate3d(0, 0, 0);
        transition: none;
    }

    .comb-layer {
        position: absolute;
        inset: 0;
        z-index: 20;
        overflow: hidden;
    }

    /* Solid horizontal comb blocks flying in opposite directions without fade-out */
    .comb-bar {
        position: absolute;
        left: 0;
        right: 0;
        opacity: 0.96;
        will-change: transform;
        backface-visibility: hidden;
    }

    /* Even bars fly left -> right across the card */
    .comb-bar--even {
        transform: translate3d(-105%, 0, 0);
        animation: combFlightLeftToRight 0.72s cubic-bezier(0.25, 0.85, 0.35, 1) forwards;
    }

    /* Odd bars fly right -> left across the card */
    .comb-bar--odd {
        transform: translate3d(105%, 0, 0);
        animation: combFlightRightToLeft 0.72s cubic-bezier(0.25, 0.85, 0.35, 1) forwards;
    }

    /* Palette inspired directly by the #0f2342 dark blue holder */
    .comb-bar--navy {
        background: linear-gradient(90deg, #09162b 0%, #0f2342 100%);
    }

    .comb-bar--indigo {
        background: linear-gradient(90deg, #13294b 0%, #1d3a66 100%);
    }

    .comb-bar--steel {
        background: linear-gradient(90deg, #1e4273 0%, #2a5894 100%);
    }

    @keyframes combFlightLeftToRight {
        0% {
            transform: translate3d(-105%, 0, 0);
        }
        42% {
            transform: translate3d(0%, 0, 0);
        }
        100% {
            transform: translate3d(105%, 0, 0);
        }
    }

    @keyframes combFlightRightToLeft {
        0% {
            transform: translate3d(105%, 0, 0);
        }
        42% {
            transform: translate3d(0%, 0, 0);
        }
        100% {
            transform: translate3d(-105%, 0, 0);
        }
    }

    /* Flat 2D deck-of-cards deal effect (no Z-depth or 3D tilt blur) */
    @keyframes cleanDeckSettle {
        0% {
            opacity: 0;
            transform: translate3d(var(--deal-x, 0px), -26px, 0);
        }
        100% {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }
    }

    .step-card-deal {
        opacity: 0;
        backface-visibility: hidden;
        animation: cleanDeckSettle 0.36s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    /* Cascading page-turn effect for Document Requirements */
    .doc-page-stage {
        perspective: 1100px;
    }

    @keyframes docPageTurnIn {
        0% {
            opacity: 0;
            transform-origin: left center;
            transform: rotateY(-14deg) translate3d(18px, 8px, 0);
        }
        100% {
            opacity: 1;
            transform-origin: left center;
            transform: rotateY(0deg) translate3d(0, 0, 0);
        }
    }

    .doc-page-turn {
        opacity: 0;
        transform-origin: left center;
        backface-visibility: hidden;
        animation: docPageTurnIn 0.42s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    @media (prefers-reduced-motion: reduce) {
        .comb-shadow-veil,
        .comb-layer,
        .comb-bar,
        .step-card-deal,
        .doc-page-turn {
            display: none !important;
            opacity: 1 !important;
            transform: none !important;
            animation: none !important;
            transition: none !important;
        }
    }
</style>

<script>
    function enrollmentProcedureSection(payload) {
        const data = payload && typeof payload === 'object' ? payload : {};
        const meta = data.typesMeta || {};
        const rawSteps = Array.isArray(data.dbSteps) ? data.dbSteps : [];
        const dbRequirements = Array.isArray(data.dbRequirements) ? data.dbRequirements : [];
        const dbFaqs = Array.isArray(data.dbFaqs) ? data.dbFaqs : [];

        const steps = [...rawSteps].sort((a, b) => {
            const sortA = Number(a.sort_order ?? a.step_number ?? 0);
            const sortB = Number(b.sort_order ?? b.step_number ?? 0);
            if (sortA !== sortB) return sortA - sortB;
            return Number(a.step_number ?? 0) - Number(b.step_number ?? 0);
        });

        const studentTypes = Object.keys(meta).map(key => ({
            key,
            label: meta[key].label,
            heading: meta[key].heading,
            subtitle: meta[key].subtitle,
            items: dbRequirements.filter(r => r.student_type === key)
        }));

        const initialType = studentTypes.length > 0 ? studentTypes[0].key : 'freshmen';

        function buildCombBars() {
            const count = 12;
            const height = 100 / count;
            const tones = ['comb-bar--navy', 'comb-bar--indigo', 'comb-bar--steel'];
            const list = [];

            for (let i = 0; i < count; i++) {
                list.push({
                    id: i,
                    index: i,
                    top: (i * height).toFixed(3),
                    height: (height + 0.15).toFixed(3),
                    delay: i * 22,
                    toneClass: tones[i % tones.length]
                });
            }

            return list;
        }

        return {
            steps,
            activeType: initialType,
            studentTypes,
            faqs: dbFaqs,
            pageIndex: 0,
            showAllSteps: false,
            allStepsDealKey: 0,
            isCombing: false,
            isContentDimmed: false,
            cardSlideDir: 'left',
            combKey: 0,
            combBars: buildCombBars(),
            docCascadeKey: 0,
            _combTimer: null,
            _doneTimer: null,

            get activeStep() {
                if (!this.steps.length) return null;
                return this.steps[this.pageIndex] || this.steps[0];
            },

            get currentGroup() {
                return this.studentTypes.find(t => t.key === this.activeType) || {
                    key: this.activeType,
                    label: '',
                    heading: 'Requirements',
                    subtitle: '',
                    items: []
                };
            },

            toggleAllSteps() {
                clearTimeout(this._combTimer);
                clearTimeout(this._doneTimer);
                this.isCombing = false;
                this.isContentDimmed = false;
                this.showAllSteps = !this.showAllSteps;

                if (this.showAllSteps) {
                    this.allStepsDealKey += 1;
                }
            },

            goToStep(targetIndex) {
                if (this.showAllSteps) {
                    this.showAllSteps = false;
                }

                if (
                    targetIndex < 0 ||
                    targetIndex >= this.steps.length ||
                    targetIndex === this.pageIndex ||
                    this.isCombing
                ) {
                    return;
                }

                clearTimeout(this._combTimer);
                clearTimeout(this._doneTimer);

                this.cardSlideDir = targetIndex > this.pageIndex ? 'left' : 'right';
                this.combKey += 1;
                this.combBars = buildCombBars();
                this.isCombing = true;
                this.isContentDimmed = true;

                // Swap step and immediately restore normal card opacity/position at the swap point
                this._combTimer = setTimeout(() => {
                    this.pageIndex = targetIndex;
                    this.isContentDimmed = false;
                }, 390);

                this._doneTimer = setTimeout(() => {
                    this.isCombing = false;
                }, 960);
            },

            advanceCard() {
                if (this.steps.length <= 1 || this.isCombing || this.showAllSteps) return;
                const nextIndex = this.pageIndex < this.steps.length - 1
                    ? this.pageIndex + 1
                    : 0;
                this.goToStep(nextIndex);
            },

            nextStep() {
                this.goToStep(this.pageIndex + 1);
            },

            prevStep() {
                this.goToStep(this.pageIndex - 1);
            },

            selectStudentType(key) {
                this.activeType = key;
                this.docCascadeKey += 1;
            },

            initCascade() {
                this.pageIndex = 0;
            }
        };
    }
</script>