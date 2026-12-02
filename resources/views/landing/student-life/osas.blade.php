<!-- ========================================================= -->
        <!-- OFFICE OF STUDENT AFFAIRS AND SERVICES (COMPLETE PAGE)      -->
        <!-- ========================================================= -->
        <div x-show="activeTab === 'studentLife-osas'" x-cloak x-transition.opacity.duration.300ms>
            <x-page-banner
                badge="Student Services"
                title="Office of Student Affairs and Services"
                subtitle="Supporting student welfare, leadership, campus life, and holistic development at Northern Samar Colleges."
                image="images/nsc-people.jpg"
            />

            <div
                x-data='osasFullPage({
                    profile: @js($osasProfile),
                    organizations: @js($osasOrganizations ?? []),
                    serviceCards: @js($osasServiceCards ?? [])
                })'
                class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pb-20 space-y-16"
            >
                <!-- ================================================= -->
                <!-- 1. WHO WE ARE + OSAS OFFICE CONTACT CARD          -->
                <!-- ================================================= -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
                    <!-- Left Column -->
                    <div class="lg:col-span-7 space-y-8">
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <span class="w-7 h-[2px] bg-[#0b381b]"></span>
                                <span
                                    class="text-[11px] font-bold uppercase tracking-widest text-[#0b381b]"
                                    x-text="profile.eyebrow || 'About'"
                                ></span>
                            </div>

                            <h2
                                class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight"
                                x-text="profile.heading || 'Who We Are'"
                            ></h2>

                            <p
                                class="text-sm sm:text-base text-slate-600 leading-relaxed"
                                x-text="profile.description"
                            ></p>
                        </div>

                        <!-- Services Offered Pills -->
                        <div class="space-y-3.5">
                            <h3
                                class="text-[11px] font-bold uppercase tracking-widest text-slate-500"
                                x-text="profile.services_label || 'Services Offered'"
                            ></h3>

                            <div class="flex flex-wrap gap-2.5">
                                <template x-for="(service, sIdx) in servicesList" :key="sIdx">
                                    <span
                                        class="px-4 py-2 rounded-full bg-white border border-slate-200/90 text-xs sm:text-sm font-medium text-slate-700 shadow-2xs"
                                        x-text="service"
                                    ></span>
                                </template>
                            </div>
                        </div>

                        <!-- Basic Processes -->
                        <div class="space-y-2 pt-1" x-show="profile.basic_processes">
                            <h3
                                class="text-[11px] font-bold uppercase tracking-widest text-slate-500"
                                x-text="profile.processes_label || 'Basic Processes'"
                            ></h3>
                            <p
                                class="text-xs sm:text-sm text-slate-500 leading-relaxed"
                                x-text="profile.basic_processes"
                            ></p>
                        </div>
                    </div>

                    <!-- Right Column: OSAS Office Card -->
                    <div class="lg:col-span-5">
                        <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-2xs">
                            <div class="px-6 py-4 bg-slate-50/90 border-b border-slate-200 flex items-center gap-3">
                                <svg class="w-4 h-4 text-[#0b381b] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                                </svg>
                                <h3
                                    class="text-xs font-extrabold uppercase tracking-wider text-slate-900"
                                    x-text="profile.office_title || 'OSAS Office'"
                                ></h3>
                            </div>

                            <div class="divide-y divide-slate-200">
                                <div class="px-6 py-4 flex items-start gap-3.5" x-show="profile.location">
                                    <svg class="w-4 h-4 text-[#0b381b] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <div class="min-w-0">
                                        <div class="text-xs text-slate-400">Location</div>
                                        <div class="text-sm font-medium text-slate-800 mt-0.5" x-text="profile.location"></div>
                                    </div>
                                </div>

                                <div class="px-6 py-4 flex items-start gap-3.5" x-show="profile.office_hours">
                                    <svg class="w-4 h-4 text-[#0b381b] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <div class="min-w-0">
                                        <div class="text-xs text-slate-400">Office Hours</div>
                                        <div class="text-sm font-medium text-slate-800 mt-0.5" x-text="profile.office_hours"></div>
                                    </div>
                                </div>

                                <div class="px-6 py-4 flex items-start gap-3.5" x-show="profile.phone">
                                    <svg class="w-4 h-4 text-[#0b381b] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                    <div class="min-w-0">
                                        <div class="text-xs text-slate-400">Phone</div>
                                        <a
                                            :href="'tel:' + sanitizeTel(profile.phone)"
                                            class="inline-block text-sm font-bold text-[#0b381b] hover:underline mt-0.5"
                                            x-text="profile.phone"
                                        ></a>
                                    </div>
                                </div>

                                <div class="px-6 py-4 flex items-start gap-3.5" x-show="profile.email">
                                    <svg class="w-4 h-4 text-[#0b381b] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    <div class="min-w-0">
                                        <div class="text-xs text-slate-400">Email</div>
                                        <a
                                            :href="'mailto:' + profile.email"
                                            class="inline-block text-sm font-bold text-[#0b381b] hover:underline mt-0.5 break-all"
                                            x-text="profile.email"
                                        ></a>
                                    </div>
                                </div>

                                <div class="px-6 py-4 flex items-start gap-3.5" x-show="profile.facebook_label || profile.facebook_url">
                                    <svg class="w-4 h-4 text-[#0b381b] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                    <div class="min-w-0">
                                        <div class="text-xs text-slate-400">Facebook</div>
                                        <a
                                            :href="normalizeUrl(profile.facebook_url || profile.facebook_label)"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-block text-sm font-bold text-[#0b381b] hover:underline mt-0.5 break-all"
                                            x-text="profile.facebook_label || profile.facebook_url"
                                        ></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ================================================= -->
                <!-- 2. WHAT WE OFFER (4-CARD OVERVIEW GRID)           -->
                <!-- ================================================= -->
                <div class="space-y-7 pt-2">
                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <span class="w-7 h-[2px] bg-[#0b381b]"></span>
                            <span class="text-[11px] font-bold uppercase tracking-widest text-[#0b381b]">
                                Programs &amp; Services
                            </span>
                        </div>

                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                            What We Offer
                        </h2>
                    </div>

                    <template x-if="overviewCards.length === 0">
                        <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">
                            No OSAS overview cards configured yet.
                        </div>
                    </template>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5" x-show="overviewCards.length > 0">
                        <template x-for="(card, cIdx) in overviewCards" :key="card.id">
                            <div
                                :class="cIdx === 1 ? 'bg-slate-50/90 border-slate-200/90' : 'bg-white border-slate-200'"
                                class="rounded-2xl border p-6 shadow-2xs flex flex-col justify-between transition hover:border-[#0b381b]/40"
                            >
                                <div>
                                    <div class="w-11 h-11 rounded-xl bg-emerald-900/10 text-[#0b381b] flex items-center justify-center mb-5">
                                        <svg x-show="card.icon === 'users'" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <svg x-show="card.icon === 'trophy'" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8m-4-4v4m-5-9a5 5 0 0010 0V5H7v7zm0-5H5a2 2 0 00-2 2v1a3 3 0 003 3h1m10-5h2a2 2 0 012 2v1a3 3 0 01-3 3h-1" />
                                        </svg>
                                        <svg x-show="card.icon === 'heart'" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                        </svg>
                                        <svg x-show="card.icon === 'briefcase'" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </div>

                                    <h3 class="text-sm font-extrabold text-slate-900 leading-snug" x-text="card.title"></h3>
                                    <p class="text-xs text-slate-500 leading-relaxed mt-2" x-text="card.summary"></p>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- ================================================= -->
                <!-- 3. STUDENT ORGANIZATIONS & CLUBS (TABLE)          -->
                <!-- ================================================= -->
                <div class="space-y-6 pt-2">
                    <div class="space-y-2.5">
                        <div class="flex items-center gap-3">
                            <span class="w-7 h-[2px] bg-[#0b381b]"></span>
                            <span class="text-[11px] font-bold uppercase tracking-widest text-[#0b381b]">
                                Campus Life
                            </span>
                        </div>

                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                            Student Organizations &amp; Clubs
                        </h2>

                        <p class="text-sm sm:text-base text-slate-500">
                            Accredited, recognized, and authorized student organizations, councils, and governments at NSC.
                        </p>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-2xs">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-slate-50/90 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                        <th class="py-3.5 px-5 w-14">#</th>
                                        <th class="py-3.5 px-5">Organization</th>
                                        <th class="py-3.5 px-5">Specialization</th>
                                        <th class="py-3.5 px-5">Faculty Adviser</th>
                                        <th class="py-3.5 px-5">President / Head</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200 text-xs sm:text-sm">
                                    <template x-if="organizations.length === 0">
                                        <tr>
                                            <td colspan="5" class="py-8 px-5 text-center text-slate-500">
                                                No accredited student organizations listed yet.
                                            </td>
                                        </tr>
                                    </template>

                                    <template x-for="(org, oIdx) in organizations" :key="org.id">
                                        <tr class="hover:bg-slate-50/70 transition">
                                            <td class="py-4 px-5 text-slate-400 font-medium" x-text="oIdx + 1"></td>
                                            <td class="py-4 px-5 font-bold text-slate-900" x-text="org.name"></td>
                                            <td class="py-4 px-5">
                                                <span
                                                    class="inline-block px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-medium"
                                                    x-text="org.specialization"
                                                ></span>
                                            </td>
                                            <td class="py-4 px-5 text-slate-600" x-text="org.faculty_adviser || '—'"></td>
                                            <td class="py-4 px-5 text-slate-600" x-text="org.president_head || '—'"></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ================================================= -->
                <!-- 4. DETAILED PROGRAM CARDS (3-COLUMN GRID)         -->
                <!-- ================================================= -->
                <div class="pt-2" x-show="detailCards.length > 0">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
                        <template x-for="card in detailCards" :key="card.id">
                            <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-2xs flex flex-col">
                                <div class="px-6 py-4 bg-slate-50/90 border-b border-slate-200 flex items-center gap-3.5">
                                    <div class="w-10 h-10 rounded-xl bg-emerald-900/10 text-[#0b381b] flex items-center justify-center shrink-0">
                                        <svg x-show="card.icon === 'users'" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <svg x-show="card.icon === 'trophy'" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8m-4-4v4m-5-9a5 5 0 0010 0V5H7v7zm0-5H5a2 2 0 00-2 2v1a3 3 0 003 3h1m10-5h2a2 2 0 012 2v1a3 3 0 01-3 3h-1" />
                                        </svg>
                                        <svg x-show="card.icon === 'heart'" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                        </svg>
                                        <svg x-show="card.icon === 'briefcase'" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="text-sm font-extrabold text-slate-900 leading-snug" x-text="card.title"></h3>
                                        <p x-show="card.subtitle" class="text-xs text-slate-500 mt-0.5 truncate" x-text="card.subtitle"></p>
                                    </div>
                                </div>

                                <div class="p-6 space-y-5 flex-1 flex flex-col justify-between bg-white">
                                    <div class="space-y-5">
                                        <p
                                            class="text-xs sm:text-sm text-slate-600 leading-relaxed"
                                            x-text="card.detail_description || card.summary"
                                        ></p>

                                        <div
                                            class="space-y-2 text-xs text-slate-600"
                                            x-show="card.location_note || card.schedule_note || card.contact_email || card.contact_phone"
                                        >
                                            <div x-show="card.location_note" class="flex items-start gap-2.5">
                                                <svg class="w-4 h-4 text-[#0b381b] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                                </svg>
                                                <span x-text="card.location_note"></span>
                                            </div>

                                            <div x-show="card.schedule_note" class="flex items-start gap-2.5">
                                                <svg class="w-4 h-4 text-[#0b381b] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <span x-text="card.schedule_note"></span>
                                            </div>

                                            <div x-show="card.contact_email" class="flex items-start gap-2.5">
                                                <svg class="w-4 h-4 text-[#0b381b] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                </svg>
                                                <a :href="'mailto:' + card.contact_email" class="font-semibold text-[#0b381b] hover:underline break-all" x-text="card.contact_email"></a>
                                            </div>

                                            <div x-show="card.contact_phone" class="flex items-start gap-2.5">
                                                <svg class="w-4 h-4 text-[#0b381b] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                                </svg>
                                                <a :href="'tel:' + sanitizeTel(card.contact_phone)" class="font-semibold text-[#0b381b] hover:underline" x-text="card.contact_phone"></a>
                                            </div>
                                        </div>

                                        <div x-show="card.items_list && card.items_list.length > 0" class="space-y-2.5">
                                            <div
                                                class="text-[11px] font-bold uppercase tracking-wider text-slate-400"
                                                x-text="card.items_heading || 'Services'"
                                            ></div>
                                            <ul class="space-y-2 text-xs sm:text-sm text-slate-700">
                                                <template x-for="(entry, eIdx) in card.items_list" :key="eIdx">
                                                    <li class="flex items-start gap-2.5">
                                                        <span class="text-[#0b381b] font-bold mt-0.5">&bull;</span>
                                                        <span x-text="entry"></span>
                                                    </li>
                                                </template>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function osasFullPage(payload) {
                const data = payload && typeof payload === 'object' ? payload : {};
                const p = (data.profile && typeof data.profile === 'object') ? data.profile : {};

                const defaultServices = [
                    'Information & Orientation',
                    'Guidance & Counseling',
                    'Career & Job Placement',
                    'Student Handbook Development',
                    'Student Discipline',
                    'Student Activities',
                    'Student Government & Organization',
                    'Health Services',
                    'Safety & Security',
                    'Multi-faith Services',
                    'Services for Students with Special Needs & PWD',
                    'Culture & Arts',
                    'Sports Development Programs'
                ];

                const defaultOverviewCards = [
                    {
                        id: 'ov-1',
                        title: 'Student Organizations & Clubs',
                        subtitle: 'Accredited student organizations & councils',
                        summary: 'Recognized student organizations across student government, academics, sports, arts, and advocacy.',
                        icon: 'users',
                        show_in_overview: true,
                        show_in_details: false,
                        items_list: []
                    },
                    {
                        id: 'ov-2',
                        title: 'Sports Development',
                        subtitle: 'On-campus & off-campus sports programs',
                        summary: 'Annual intramural games and invitational sports events promoting teamwork and a healthy lifestyle.',
                        icon: 'trophy',
                        show_in_overview: true,
                        show_in_details: true,
                        detail_description: 'The Sports Development Program offers on-campus and off-campus sports activities, including annual intramural games and invitational events that build teamwork, discipline, leadership, and wellness.',
                        items_heading: 'Common Sports',
                        items_list: ['Basketball 5x5 & 3x3', 'Volleyball', 'Sepak Takraw', 'Table Tennis', 'Badminton', 'Chess', 'E-Games']
                    },
                    {
                        id: 'ov-3',
                        title: 'Guidance Office',
                        subtitle: 'Counseling & psychosocial support',
                        summary: 'Personal, academic, and emotional counseling support to help students achieve holistic growth.',
                        icon: 'heart',
                        show_in_overview: true,
                        show_in_details: true,
                        detail_description: 'The Guidance and Counseling Office provides support services to help students navigate personal, academic, and emotional concerns while promoting well-being and growth.',
                        location_note: 'Inside OSAS, 2nd Floor Admin Bldg.',
                        schedule_note: 'Mon–Fri, 8:00 AM–5:00 PM',
                        contact_email: 'guidance@nsc.edu.ph',
                        contact_phone: '+63 917 000 0000',
                        items_heading: 'Services',
                        items_list: ['Individual / Group Counseling', 'Testing', 'Psychosocial Support', 'Career Counseling / Consultation', 'Referral Services']
                    },
                    {
                        id: 'ov-4',
                        title: 'Career Services',
                        subtitle: 'Job placement & career guidance',
                        summary: 'Career guidance, job opportunities, and placement support for smooth school-to-work transition.',
                        icon: 'briefcase',
                        show_in_overview: true,
                        show_in_details: true,
                        detail_description: 'The Career and Job Placement Office assists students in preparing for employment through career guidance, job opportunities, and placement support for a smooth transition from college to work.',
                        location_note: 'Operated under the Guidance Office',
                        items_heading: 'Services',
                        items_list: ['Career Counseling / Consultation', 'Annual Pre-employment & Job Readiness']
                    }
                ];

                const rawCards = Array.isArray(data.serviceCards) && data.serviceCards.length > 0
                    ? data.serviceCards
                    : defaultOverviewCards;

                return {
                    profile: {
                        eyebrow: p.eyebrow || 'About',
                        heading: p.heading || 'Who We Are',
                        description: p.description || 'The Office of Student Affairs and Services (OSAS) is responsible for implementing student services and programs at Northern Samar Colleges that support students\' academic experiences and promote holistic student development.',
                        services_label: p.services_label || 'Services Offered',
                        services: Array.isArray(p.services) && p.services.length > 0 ? p.services : defaultServices,
                        processes_label: p.processes_label || 'Basic Processes',
                        basic_processes: p.basic_processes || 'Student programs & services · Clearance · Complaints · Student concerns · All other engagement involving students.',
                        office_title: p.office_title || 'OSAS Office',
                        location: p.location || '2nd Floor, NSC Administrative Building',
                        office_hours: p.office_hours || 'Monday – Friday · 8:00 AM – 5:00 PM',
                        phone: p.phone || '+63 917 000 0000',
                        email: p.email || 'osas@nsc.edu.ph',
                        facebook_label: p.facebook_label || 'facebook.com/nscosas',
                        facebook_url: p.facebook_url || 'https://facebook.com/nscosas'
                    },
                    organizations: Array.isArray(data.organizations) ? data.organizations : [],
                    cards: rawCards,
                    get servicesList() {
                        return Array.isArray(this.profile.services) ? this.profile.services : [];
                    },
                    get overviewCards() {
                        return this.cards.filter(c => Boolean(c.show_in_overview));
                    },
                    get detailCards() {
                        return this.cards.filter(c => Boolean(c.show_in_details));
                    },
                    sanitizeTel(phone) {
                        return String(phone || '').replace(/[^+\d]/g, '');
                    },
                    normalizeUrl(url) {
                        const val = String(url || '').trim();
                        if (!val) return '#';
                        if (val.startsWith('http://') || val.startsWith('https://')) return val;
                        return 'https://' + val.replace(/^\/+/, '');
                    }
                };
            }
        </script>