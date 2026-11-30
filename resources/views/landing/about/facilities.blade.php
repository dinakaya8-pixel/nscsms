<!-- ========================================================= -->
        <!-- TAB 2G: ABOUT US - FACILITIES                             -->
        <!-- ========================================================= -->
        <div x-show="activeTab === 'about-facilities'" x-cloak x-transition.opacity.duration.300ms>
            <x-page-banner
                badge="About Us"
                title="Facilities"
                subtitle="Discover the college's modern facilities and resources."
                image="images/nsc-people.jpg"
            />

            <div
                x-data="facilityShowcase({{ Illuminate\Support\Js::from($facilities) }}, {{ Illuminate\Support\Js::from(asset('/')) }})"
                class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16"
            >
                <template x-if="facilities.length === 0">
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">
                        No campus facilities added yet.
                    </div>
                </template>

                <template x-if="facilities.length > 0">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
                        <!-- Column 1: Select a Facility List -->
                        <div class="lg:col-span-3 space-y-3">
                            <div class="text-[11px] font-bold uppercase tracking-widest text-slate-500 px-3">
                                Select a Facility
                            </div>

                            <div class="space-y-1.5">
                                <template x-for="(item, index) in facilities" :key="item.id">
                                    <button
                                        type="button"
                                        @click="selectedIndex = index"
                                        :class="selectedIndex === index
                                            ? 'bg-[#0b381b] text-white shadow-md'
                                            : 'bg-transparent text-slate-800 hover:bg-slate-100'"
                                        class="w-full flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-left transition-all duration-200 cursor-pointer"
                                    >
                                        <span
                                            class="text-xs sm:text-sm font-semibold truncate"
                                            x-text="item.name"
                                        ></span>

                                        <span
                                            :class="selectedIndex === index
                                                ? 'bg-white/15 text-white border border-white/25'
                                                : 'bg-amber-300/90 text-slate-900 border border-amber-400/50'"
                                            class="shrink-0 px-2.5 py-0.5 rounded-full text-[10px] font-bold tracking-wide transition"
                                            x-text="item.category"
                                        ></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <!-- Column 2: 4:3 Facility Photo Preview -->
                        <div class="lg:col-span-5">
                            <div class="aspect-4/3 w-full rounded-2xl bg-slate-200 overflow-hidden border border-slate-200 shadow-xs relative">
                                <template x-if="current && current.image_path">
                                    <img
                                        :src="assetBase + current.image_path"
                                        :alt="current.name"
                                        class="w-full h-full object-cover transition-all duration-300"
                                    >
                                </template>

                                <template x-if="!current || !current.image_path">
                                    <div class="w-full h-full flex flex-col items-center justify-center text-slate-400 p-6 text-center">
                                        <svg class="w-12 h-12 mb-2 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01" />
                                        </svg>
                                        <span class="text-xs font-semibold text-slate-500" x-text="current ? current.name : 'Facility Preview'"></span>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <!-- Column 3: Details, Feature Chips & Schedule CTA -->
                        <div class="lg:col-span-4 space-y-6 pt-1" x-show="current">
                            <div>
                                <h2
                                    class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight"
                                    x-text="current?.name"
                                ></h2>
                                <p
                                    class="text-sm text-slate-500 leading-relaxed mt-3"
                                    x-text="current?.description"
                                ></p>
                            </div>

                            <hr class="border-slate-200">

                            <!-- Feature Chips Grid -->
                            <div x-show="current?.features && current.features.length > 0">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                    <template x-for="(feature, fIndex) in (current?.features || [])" :key="fIndex">
                                        <div class="px-3.5 py-2.5 rounded-xl bg-slate-100/90 border border-slate-200/70 text-xs font-semibold text-slate-800">
                                            <span x-text="feature"></span>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <script>
            function facilityShowcase(facilities, assetBase) {
                return {
                    facilities: Array.isArray(facilities) ? facilities : [],
                    assetBase: assetBase || '/',
                    selectedIndex: 0,
                    get current() {
                        return this.facilities[this.selectedIndex] ?? this.facilities[0] ?? null;
                    }
                };
            }
        </script>