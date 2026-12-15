@props([
    'badge' => 'Coming Soon',
    'title' => 'Page Under Development',
    'subtitle' => 'We are currently preparing this section with updated institutional information and student resources.',
    'bannerImage' => 'images/nsc-people.jpg',
    'showBanner' => true,
])

<div>
    @if($showBanner)
        <x-page-banner
            :badge="$badge"
            :title="$title"
            :subtitle="$subtitle"
            :image="$bannerImage"
        />
    @endif

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
        <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs p-8 sm:p-12 text-center">
            <!-- Top Accent Bar -->
            <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-[#0b381b] via-emerald-700 to-amber-400"></div>

            <!-- Icon Badge -->
            <div class="mx-auto w-16 h-16 rounded-2xl bg-emerald-50 border border-emerald-200/80 flex items-center justify-center text-[#0b381b] mb-5 dark:bg-neutral-800 dark:border-neutral-700 dark:text-neutral-300">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437l1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008z" />
                </svg>
            </div>

            <!-- Status Pill -->
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-amber-300/90 text-slate-900 mb-3">
                <span class="w-1.5 h-1.5 rounded-full bg-[#0b381b] animate-pulse"></span>
                <span>In Progress</span>
            </span>

            <!-- Heading & Description -->
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                {{ $title }} is Currently Under Development
            </h2>
            <p class="text-sm text-slate-600 leading-relaxed max-w-xl mx-auto mt-2.5">
                {{ $subtitle }} For immediate inquiries or official assistance, please reach out to our campus offices.
            </p>

            <!-- Action Buttons -->
            <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                <button
                    type="button"
                    @click="activeTab = 'home'; window.scrollTo({ top: 0, behavior: 'smooth' })"
                    class="px-5 py-2.5 rounded-xl bg-[#0b381b] hover:bg-emerald-900 text-white text-xs sm:text-sm font-semibold shadow-2xs transition cursor-pointer"
                >
                    Back to Home
                </button>

                <button
                    type="button"
                    @click="activeTab = 'about-directory'; window.scrollTo({ top: 0, behavior: 'smooth' })"
                    class="px-5 py-2.5 rounded-xl bg-white hover:bg-slate-50 text-slate-800 border border-slate-300 text-xs sm:text-sm font-semibold transition cursor-pointer"
                >
                    Contact Office Directory
                </button>
            </div>
        </div>
    </div>
</div>