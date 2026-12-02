<!-- ========================================================= -->
        <!-- MORE - EMERGENCY AND DISASTER PREPAREDNESS PLAN           -->
        <!-- ========================================================= -->
        <div x-show="activeTab === 'more-emergency'" x-cloak x-transition.opacity.duration.300ms>
            <x-page-banner
                badge="Campus Safety"
                title="Emergency and Disaster Preparedness Plan"
                subtitle="Essential campus hotlines and local emergency response offices for immediate assistance."
                image="images/nsc-people.jpg"
            />

            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pb-20 space-y-14">
                <!-- ================================================= -->
                <!-- PART 1: KEY CONTACT DETAILS                       -->
                <!-- ================================================= -->
                <div
                    x-data="emergencyContactsDirectory(@js($emergencyContacts ?? []))"
                    class="space-y-8"
                >
                    <!-- Section Eyebrow, Title & Subtitle -->
                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <span class="w-7 h-[2px] bg-[#0b381b]"></span>
                            <span class="text-[11px] font-bold uppercase tracking-widest text-[#0b381b]">
                                Campus Safety
                            </span>
                        </div>

                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                            Key Contact Details
                        </h2>

                        <p class="text-sm sm:text-base text-slate-500">
                            Save these numbers. In any emergency, knowing who to call can save lives.
                        </p>
                    </div>

                    <!-- 2-Column Contact Cards Grid -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
                        <!-- Left Card: NSC Emergency Response Team -->
                        <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-2xs flex flex-col">
                            <div class="px-6 py-4 bg-slate-50/90 border-b border-slate-200 flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-[#0b381b] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-900">
                                    NSC Emergency Response Team
                                </h3>
                            </div>

                            <template x-if="teamContacts.length === 0">
                                <div class="p-8 text-center text-xs sm:text-sm text-slate-500 flex-1 flex items-center justify-center">
                                    No emergency response team members listed yet.
                                </div>
                            </template>

                            <div class="divide-y divide-slate-200" x-show="teamContacts.length > 0">
                                <template x-for="person in teamContacts" :key="person.id">
                                    <div class="px-6 py-4 flex items-center justify-between gap-4 hover:bg-slate-50/70 transition">
                                        <div class="min-w-0">
                                            <div class="text-sm font-medium text-slate-800 truncate" x-text="person.name"></div>
                                            <div
                                                x-show="person.role_or_note"
                                                class="text-xs text-slate-400 truncate mt-0.5"
                                                x-text="person.role_or_note"
                                            ></div>
                                        </div>

                                        <a
                                            :href="'tel:' + sanitizeTel(person.phone)"
                                            class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-[#0b381b] hover:text-emerald-800 shrink-0"
                                        >
                                            <svg class="w-4 h-4 text-[#0b381b] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                            </svg>
                                            <span x-text="person.phone"></span>
                                        </a>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <!-- Right Card: Disaster & Emergency Response Offices -->
                        <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-2xs flex flex-col">
                            <div class="px-6 py-4 bg-slate-50/90 border-b border-slate-200 flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-[#0b381b] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01" />
                                </svg>
                                <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-900">
                                    Disaster &amp; Emergency Response Offices
                                </h3>
                            </div>

                            <template x-if="officeContacts.length === 0">
                                <div class="p-8 text-center text-xs sm:text-sm text-slate-500 flex-1 flex items-center justify-center">
                                    No emergency response offices listed yet.
                                </div>
                            </template>

                            <div class="divide-y divide-slate-200" x-show="officeContacts.length > 0">
                                <template x-for="office in officeContacts" :key="office.id">
                                    <div class="px-6 py-4 flex items-center justify-between gap-4 hover:bg-slate-50/70 transition">
                                        <div class="min-w-0">
                                            <div class="text-sm font-medium text-slate-800 truncate" x-text="office.name"></div>
                                            <div
                                                x-show="office.role_or_note"
                                                class="text-xs text-slate-400 truncate mt-0.5"
                                                x-text="office.role_or_note"
                                            ></div>
                                        </div>

                                        <a
                                            :href="'tel:' + sanitizeTel(office.phone)"
                                            class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-[#0b381b] hover:text-emerald-800 shrink-0"
                                        >
                                            <svg class="w-4 h-4 text-[#0b381b] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                            </svg>
                                            <span x-text="office.phone"></span>
                                        </a>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ================================================= -->
                <!-- PART 2: EMERGENCY PROCEDURES                      -->
                <!-- ================================================= -->
                <div
                    x-data="emergencyProceduresWidget(@js($emergencyProcedures ?? []))"
                    class="space-y-8 pt-2"
                >
                    <!-- Section Eyebrow, Title & Subtitle -->
                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <span class="w-7 h-[2px] bg-[#0b381b]"></span>
                            <span class="text-[11px] font-bold uppercase tracking-widest text-[#0b381b]">
                                Procedures
                            </span>
                        </div>

                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                            Emergency Procedures
                        </h2>

                        <p class="text-sm sm:text-base text-slate-500">
                            The following procedures should be followed in the event of an emergency.
                        </p>
                    </div>

                    <template x-if="procedures.length === 0">
                        <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">
                            No emergency procedures have been added yet.
                        </div>
                    </template>

                    <!-- 2-Column Procedure Cards Grid -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch" x-show="procedures.length > 0">
                        <template x-for="proc in procedures" :key="proc.id">
                            <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-2xs flex flex-col">
                                <!-- Card Header -->
                                <div class="px-6 py-4 bg-slate-50/90 border-b border-slate-200 flex items-center gap-3.5">
                                    <!-- Soft Forest-Green Icon Badge -->
                                    <div class="w-10 h-10 rounded-xl bg-emerald-900/10 text-[#0b381b] flex items-center justify-center shrink-0">
                                        <!-- Fire -->
                                        <svg x-show="proc.icon === 'fire'" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z" />
                                        </svg>
                                        <!-- Medical Emergency -->
                                        <svg x-show="proc.icon === 'medical'" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h2l1-2 2 4 1-2h2" />
                                        </svg>
                                        <!-- Severe Weather -->
                                        <svg x-show="proc.icon === 'weather'" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 13l-2 4h3l-1 4" />
                                        </svg>
                                        <!-- Earthquake -->
                                        <svg x-show="proc.icon === 'earthquake'" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7c2 0 2 2 4 2s2-2 4-2 2 2 4 2 2-2 4-2M3 12c2 0 2 2 4 2s2-2 4-2 2 2 4 2 2-2 4-2M3 17c2 0 2 2 4 2s2-2 4-2 2 2 4 2 2-2 4-2" />
                                        </svg>
                                        <!-- Urgent Situation (Warning Triangle) -->
                                        <svg x-show="proc.icon === 'alert' || !['fire','medical','weather','earthquake','shield'].includes(proc.icon)" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                        <!-- Violent Incident (Shield) -->
                                        <svg x-show="proc.icon === 'shield'" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                        </svg>
                                    </div>

                                    <div class="min-w-0">
                                        <h3 class="text-base font-extrabold text-slate-900 leading-snug" x-text="proc.title"></h3>
                                        <p
                                            x-show="proc.subtitle"
                                            class="text-xs text-slate-500 mt-0.5 leading-snug"
                                            x-text="proc.subtitle"
                                        ></p>
                                    </div>
                                </div>

                                <!-- Numbered Procedure Steps -->
                                <div class="p-6 flex-1 bg-white">
                                    <ol class="space-y-3.5">
                                        <template x-for="(step, idx) in normalizeSteps(proc.steps)" :key="idx">
                                            <li class="flex items-start gap-3.5">
                                                <!-- Number Circle Badge -->
                                                <span
                                                    class="w-6 h-6 rounded-full bg-emerald-900/10 text-[#0b381b] text-xs font-bold flex items-center justify-center shrink-0 mt-0.5"
                                                    x-text="idx + 1"
                                                ></span>

                                                <div class="min-w-0 flex-1 space-y-1.5">
                                                    <p class="text-xs sm:text-sm text-slate-700 leading-relaxed" x-text="step.text"></p>

                                                    <!-- Optional Sub-bullets -->
                                                    <ul
                                                        x-show="step.sub_items && step.sub_items.length > 0"
                                                        class="space-y-1 pl-1"
                                                    >
                                                        <template x-for="(sub, sIdx) in step.sub_items" :key="sIdx">
                                                            <li class="flex items-start gap-2 text-xs text-slate-500 leading-relaxed">
                                                                <span class="text-[#0b381b] font-bold">&bull;</span>
                                                                <span x-text="sub"></span>
                                                            </li>
                                                        </template>
                                                    </ul>
                                                </div>
                                            </li>
                                        </template>
                                    </ol>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function emergencyContactsDirectory(contacts) {
                const list = Array.isArray(contacts) ? contacts : [];
                return {
                    contacts: list,
                    get teamContacts() {
                        return this.contacts.filter(c => String(c.group_type || '').toLowerCase() === 'team');
                    },
                    get officeContacts() {
                        return this.contacts.filter(c => String(c.group_type || '').toLowerCase() === 'office');
                    },
                    sanitizeTel(phone) {
                        return String(phone || '').replace(/[^+\d]/g, '');
                    }
                };
            }

            function emergencyProceduresWidget(procedures) {
                return {
                    procedures: Array.isArray(procedures) ? procedures : [],
                    normalizeSteps(steps) {
                        if (!Array.isArray(steps)) return [];
                        return steps.map(step => {
                            if (typeof step === 'string') {
                                return { text: step, sub_items: [] };
                            }
                            return {
                                text: step.text || '',
                                sub_items: Array.isArray(step.sub_items) ? step.sub_items : []
                            };
                        });
                    }
                };
            }
        </script>