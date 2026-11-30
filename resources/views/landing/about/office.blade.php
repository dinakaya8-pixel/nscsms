<!-- ========================================================= -->
        <!-- TAB 2F: About Us - Office Directory                       -->
        <!-- ========================================================= -->
        <div x-show="activeTab === 'about-directory'" x-cloak x-transition.opacity.duration.300ms>
            <x-page-banner
                badge="About Us"
                title="Office Directory"
                subtitle="Find contact information for various offices and departments."
                image="images/nsc-people.jpg"
            />

            <div
                x-data="{
                    search: '',
                    selectedDept: 'All',
                    offices: {{ Illuminate\Support\Js::from($offices) }},
                    get departments() {
                        return ['All', ...new Set(this.offices.map(o => o.category).filter(Boolean))];
                    },
                    get filteredOffices() {
                        const q = this.search.trim().toLowerCase();
                        return this.offices.filter(o => {
                            const matchesDept = this.selectedDept === 'All' || o.category === this.selectedDept;
                            const matchesQuery = !q ||
                                (o.name && o.name.toLowerCase().includes(q)) ||
                                (o.category && o.category.toLowerCase().includes(q)) ||
                                (o.phone && o.phone.toLowerCase().includes(q)) ||
                                (o.email && o.email.toLowerCase().includes(q));
                            return matchesDept && matchesQuery;
                        });
                    }
                }"
                class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16 space-y-8"
            >
                <!-- Section Intro Header -->
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-widest text-[#0b381b] mb-1">
                        Northern Samar Colleges
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                        How can we help you?
                    </h2>
                    <p class="text-sm text-slate-500 mt-1.5 max-w-2xl">
                        Browse our directory to find contact information for academic departments, administrative offices, and student services.
                    </p>
                </div>

                <!-- Search & Department Filter Card -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-5">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-end">
                        <!-- Search Input -->
                        <div class="lg:col-span-9">
                            <label for="directory-search" class="block text-xs font-bold text-slate-800 mb-2">
                                Search the directory
                            </label>
                            <div class="relative">
                                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                                <input
                                    id="directory-search"
                                    type="text"
                                    x-model="search"
                                    placeholder="Search by office, department, phone, or email..."
                                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#0b381b] focus:ring-1 focus:ring-[#0b381b] outline-none transition"
                                >
                            </div>
                        </div>

                        <!-- Offices Found Counter Box -->
                        <div class="lg:col-span-3">
                            <div class="flex items-center gap-3.5 bg-slate-100/90 border border-slate-200 rounded-xl px-4 py-2.5">
                                <div class="w-10 h-10 rounded-lg bg-emerald-100/80 text-[#0b381b] flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-xl font-extrabold text-slate-900 leading-none" x-text="filteredOffices.length"></div>
                                    <div class="text-[11px] font-medium text-slate-500 mt-1">Offices found</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Department Filter Pills -->
                    <div class="pt-4 border-t border-slate-200 flex flex-wrap items-center gap-2">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 mr-1.5">
                            Departments
                        </span>
                        <template x-for="dept in departments" :key="dept">
                            <button
                                type="button"
                                @click="selectedDept = dept"
                                :class="selectedDept === dept
                                    ? 'bg-[#0b381b] text-white border-[#0b381b] shadow-2xs'
                                    : 'bg-white text-slate-700 border-slate-300 hover:border-[#0b381b]/50 hover:text-[#0b381b]'"
                                class="px-3 py-1.5 rounded-lg border text-xs font-semibold transition cursor-pointer"
                                x-text="dept"
                            ></button>
                        </template>
                    </div>
                </div>

                <!-- Main 2-Column Content Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    <!-- Left Sidebar: Main Campus & Helper Note -->
                    <div class="lg:col-span-4 space-y-5">
                        <!-- Main Campus Card -->
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                            <!-- Top Forest Green Accent Bar -->
                            <div class="h-1.5 bg-[#0b381b]"></div>

                            <div class="p-6 space-y-5">
                                <!-- Header -->
                                <div class="flex items-center gap-3.5">
                                    <div class="w-11 h-11 rounded-xl bg-emerald-50 border border-emerald-200/70 text-[#0b381b] flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="text-[10px] font-bold uppercase tracking-widest text-[#0b381b]">Visit Us</div>
                                        <h3 class="text-base font-extrabold text-slate-900">Main Campus</h3>
                                    </div>
                                </div>

                                <!-- Campus Address -->
                                <div class="flex items-start gap-3">
                                    <svg class="w-4 h-4 text-[#0b381b] mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.686-6-10a6 6 0 1112 0c0 4.314-6 10-6 10z" />
                                        <circle cx="12" cy="11" r="2.5" />
                                    </svg>
                                    <div>
                                        <div class="text-xs font-bold text-slate-900">Campus Address</div>
                                        <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                                            Catarman, Northern Samar,<br>
                                            Philippines 6400
                                        </p>
                                    </div>
                                </div>

                                <!-- Telephone -->
                                <div class="flex items-start gap-3">
                                    <svg class="w-4 h-4 text-[#0b381b] mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                    <div>
                                        <div class="text-xs font-bold text-slate-900">Telephone</div>
                                        <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                                            (055) 500-0000<br>
                                            +63 917 000 0000
                                        </p>
                                    </div>
                                </div>

                                <!-- Office Hours -->
                                <div class="flex items-start gap-3">
                                    <svg class="w-4 h-4 text-[#0b381b] mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="9" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2" />
                                    </svg>
                                    <div>
                                        <div class="text-xs font-bold text-slate-900">Office Hours</div>
                                        <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                                            Monday &ndash; Friday<br>
                                            8:00 AM &ndash; 5:00 PM
                                        </p>
                                    </div>
                                </div>

                                <!-- Get Directions CTA -->
                                <a
                                    href="https://maps.google.com/?q=Northern+Samar+Colleges+Catarman"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-[#0b381b] hover:bg-emerald-900 text-white text-xs font-bold transition shadow-2xs"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                    </svg>
                                    <span>Get Directions</span>
                                </a>
                            </div>
                        </div>

                        <!-- Helper Info Card -->
                        <div class="bg-slate-50 rounded-2xl border border-slate-200 p-5 flex items-start gap-3.5">
                            <div class="w-8 h-8 rounded-lg bg-white border border-slate-200 text-[#0b381b] flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="9" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 11v5m0-8h.01" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-slate-900">Not sure where to go?</h4>
                                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                    Use the search above to find an office that can assist with your concern. Contact details may vary by department.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Departments & Offices Directory List -->
                    <div class="lg:col-span-8 space-y-4">
                        <!-- Directory Subheader -->
                        <div class="flex flex-wrap items-end justify-between gap-2">
                            <div>
                                <div class="text-[10px] font-bold uppercase tracking-widest text-[#0b381b]">
                                    Directory
                                </div>
                                <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900">
                                    Departments &amp; Offices
                                </h3>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    Official college contact information.
                                </p>
                            </div>
                            <div class="text-xs text-slate-500">
                                Showing <span class="font-bold text-slate-900" x-text="filteredOffices.length"></span> offices
                            </div>
                        </div>

                        <!-- Grouped List Container -->
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs divide-y divide-slate-200 overflow-hidden">
                            <template x-for="office in filteredOffices" :key="office.id">
                                <div class="p-5 sm:p-6 hover:bg-slate-50/80 transition flex items-start gap-4">
                                    <!-- Office Building Icon -->
                                    <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-200/60 text-[#0b381b] flex items-center justify-center shrink-0 mt-0.5">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01" />
                                        </svg>
                                    </div>

                                    <!-- Office Details & Actions -->
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-sm sm:text-base font-extrabold text-slate-900" x-text="office.name"></h4>
                                        <div class="text-xs font-medium text-slate-500 mt-0.5" x-text="office.category"></div>

                                        <!-- Phone & Email Row -->
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 mt-3.5 text-xs text-slate-600">
                                            <div class="flex items-center gap-2">
                                                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                                </svg>
                                                <span x-text="office.phone || 'N/A'"></span>
                                            </div>

                                            <div class="flex items-center gap-2 truncate">
                                                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                </svg>
                                                <span class="truncate" x-text="office.email || 'N/A'"></span>
                                            </div>
                                        </div>

                                        <!-- Action Links -->
                                        <div class="flex flex-wrap items-center gap-5 mt-4 pt-3 border-t border-slate-100">
                                            <a
                                                x-show="office.phone"
                                                :href="'tel:' + office.phone.replace(/\s+/g, '')"
                                                class="inline-flex items-center gap-1.5 text-xs font-bold text-[#0b381b] hover:text-emerald-800 transition"
                                            >
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                                </svg>
                                                <span>Call Office</span>
                                            </a>

                                            <a
                                                x-show="office.email"
                                                :href="'mailto:' + office.email"
                                                class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-700 hover:text-[#0b381b] transition"
                                            >
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                </svg>
                                                <span>Send Email</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </template>

                            <!-- Empty Search State -->
                            <div x-show="filteredOffices.length === 0" x-cloak class="p-10 text-center">
                                <p class="text-sm font-semibold text-slate-700">No matching offices found</p>
                                <p class="text-xs text-slate-500 mt-1">Try clearing your search term or selecting "All" departments.</p>
                                <button
                                    type="button"
                                    @click="search = ''; selectedDept = 'All'"
                                    class="mt-3 px-4 py-1.5 rounded-lg bg-[#0b381b] text-white text-xs font-semibold hover:bg-emerald-900 transition cursor-pointer"
                                >
                                    Reset Filters
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>