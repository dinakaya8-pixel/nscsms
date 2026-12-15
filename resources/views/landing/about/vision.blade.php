<div x-show="activeTab === 'about-vision'" x-cloak x-transition.opacity.duration.300ms class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <x-page-banner 
                badge="About Us" 
                title="Vision, Mission & Objectives" 
                subtitle="Our guiding philosophy to educate, innovate, serve, and excel."
                image="images/founding-pic.jpg" 
            />

            <div class="space-y-8">
                <!-- Top Row: Vision & Objectives -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
                    <!-- Vision Card (5 Cols) -->
                    <div class="lg:col-span-5 bg-white p-8 rounded-2xl border border-slate-200 shadow-xs hover:scale-[1.03] hover:shadow-2xl transition-all duration-300 flex flex-col justify-between dark:bg-neutral-900 dark:border-neutral-700">
                        <div>
                            <div class="flex items-center space-x-2 text-xs font-bold uppercase tracking-widest text-[#0b381b] mb-2">
                                <span class="w-5 h-[2px] bg-[#0b381b] rounded-full"></span>
                                <span>Institutional Direction</span>
                            </div>
                            <h2 class="text-2xl font-extrabold text-slate-900 mb-4">
                                Our <span class="font-serif text-[#0b381b]">Vision</span>
                            </h2>
                            <p class="text-slate-700 text-sm sm:text-base leading-relaxed font-medium">
                                Northern Samar Colleges as a premier school for community leaders, successful professionals, and workers with world-class technical skills and competencies.
                            </p>
                        </div>

                        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center space-x-2 text-xs font-semibold text-[#0b381b] dark:border-neutral-700 dark:text-neutral-300">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <span>Excellence &bull; Leadership &bull; Competency</span>
                        </div>
                    </div>

                    <!-- Objectives Card (7 Cols) -->
                    <div class="lg:col-span-7 bg-white p-8 rounded-2xl border border-slate-200 shadow-xs hover:scale-[1.03] hover:shadow-2xl transition-all duration-300 dark:bg-neutral-900 dark:border-neutral-700">
                        <div class="flex items-center space-x-2 text-xs font-bold uppercase tracking-widest text-[#0b381b] mb-2">
                            <span class="w-5 h-[2px] bg-[#0b381b] rounded-full"></span>
                            <span>Core Goals</span>
                        </div>
                        <h2 class="text-2xl font-extrabold text-slate-900 mb-3">
                            Our <span class="font-serif text-[#0b381b]">Objectives</span>
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-5">
                            Northern Samar Colleges as a premier school for community leaders, successful professionals, and workers with world-class technical skills and competencies.
                        </p>

                        <ol class="space-y-3">
                            <li class="flex items-start space-x-3 p-3 rounded-xl bg-slate-50/80 border border-slate-100 dark:bg-neutral-800 dark:border-neutral-700">
                                <span class="w-6 h-6 rounded-full bg-[#0b381b] text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">1</span>
                                <span class="text-xs sm:text-sm text-slate-700 leading-relaxed">To provide quality education with strong adherence to time-honored universal values.</span>
                            </li>
                            <li class="flex items-start space-x-3 p-3 rounded-xl bg-slate-50/80 border border-slate-100 dark:bg-neutral-800 dark:border-neutral-700">
                                <span class="w-6 h-6 rounded-full bg-[#0b381b] text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">2</span>
                                <span class="text-xs sm:text-sm text-slate-700 leading-relaxed">To enhance learning through school facilities and dynamic teaching staff.</span>
                            </li>
                            <li class="flex items-start space-x-3 p-3 rounded-xl bg-slate-50/80 border border-slate-100 dark:bg-neutral-800 dark:border-neutral-700">
                                <span class="w-6 h-6 rounded-full bg-[#0b381b] text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">3</span>
                                <span class="text-xs sm:text-sm text-slate-700 leading-relaxed">To strive to build the institution as a place for character formation with a high level of participation and unity in creating an atmosphere conducive to learning.</span>
                            </li>
                        </ol>
                    </div>
                </div>

                <!-- Bottom Row: Full-Width Mission Card (7 Numbered Pillars) -->
                <div class="bg-white p-8 sm:p-10 rounded-2xl border border-slate-200 shadow-xs dark:bg-neutral-900 dark:border-neutral-700">
                    <div class="mb-6 pb-4 border-b border-slate-100 dark:border-neutral-700">
                        <div class="flex items-center space-x-2 text-xs font-bold uppercase tracking-widest text-[#0b381b] mb-2">
                            <span class="w-5 h-[2px] bg-[#0b381b] rounded-full"></span>
                            <span>Institutional Mandate</span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                            Our <span class="font-serif text-[#0b381b]">Mission</span>
                        </h2>
                    </div>

                    <ol class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <li class="flex items-start space-x-3.5 p-4 rounded-xl border border-slate-200/80 bg-slate-50/50 hover:border-[#0b381b]/40 hover:bg-emerald-50/30 transition dark:bg-neutral-800 dark:border-neutral-700 dark:hover:bg-neutral-700">
                            <span class="w-7 h-7 rounded-lg bg-emerald-100 text-[#0b381b] text-xs font-extrabold flex items-center justify-center shrink-0 mt-0.5">1</span>
                            <span class="text-xs sm:text-sm text-slate-700 leading-relaxed">Strive to reach a level of excellence in its research and teaching programs that will earn for itself a place among the most prestigious educational institutions in the area.</span>
                        </li>

                        <li class="flex items-start space-x-3.5 p-4 rounded-xl border border-slate-200/80 bg-slate-50/50 hover:border-[#0b381b]/40 hover:bg-emerald-50/30 transition dark:bg-neutral-800 dark:border-neutral-700 dark:hover:bg-neutral-700">
                            <span class="w-7 h-7 rounded-lg bg-emerald-100 text-[#0b381b] text-xs font-extrabold flex items-center justify-center shrink-0 mt-0.5">2</span>
                            <span class="text-xs sm:text-sm text-slate-700 leading-relaxed">Adopt advanced research and teaching techniques so as to become a source of innovative forms of learning, as well as contribute to a better balance between the cost and quality of research, communication, and education.</span>
                        </li>

                        <li class="flex items-start space-x-3.5 p-4 rounded-xl border border-slate-200/80 bg-slate-50/50 hover:border-[#0b381b]/40 hover:bg-emerald-50/30 transition dark:bg-neutral-800 dark:border-neutral-700 dark:hover:bg-neutral-700">
                            <span class="w-7 h-7 rounded-lg bg-emerald-100 text-[#0b381b] text-xs font-extrabold flex items-center justify-center shrink-0 mt-0.5">3</span>
                            <span class="text-xs sm:text-sm text-slate-700 leading-relaxed">Adopt its teaching programs, founded upon basic research and the study of humanities, to the actual needs of a society undergoing progressive change and of a wide region promoting international cooperation.</span>
                        </li>

                        <li class="flex items-start space-x-3.5 p-4 rounded-xl border border-slate-200/80 bg-slate-50/50 hover:border-[#0b381b]/40 hover:bg-emerald-50/30 transition dark:bg-neutral-800 dark:border-neutral-700 dark:hover:bg-neutral-700">
                            <span class="w-7 h-7 rounded-lg bg-emerald-100 text-[#0b381b] text-xs font-extrabold flex items-center justify-center shrink-0 mt-0.5">4</span>
                            <span class="text-xs sm:text-sm text-slate-700 leading-relaxed">Seek, while working closely with other Philippine institutions, wider regional and international recognition so that it can be present in intellectual policy dialogues.</span>
                        </li>

                        <li class="flex items-start space-x-3.5 p-4 rounded-xl border border-slate-200/80 bg-slate-50/50 hover:border-[#0b381b]/40 hover:bg-emerald-50/30 transition dark:bg-neutral-800 dark:border-neutral-700 dark:hover:bg-neutral-700">
                            <span class="w-7 h-7 rounded-lg bg-emerald-100 text-[#0b381b] text-xs font-extrabold flex items-center justify-center shrink-0 mt-0.5">5</span>
                            <span class="text-xs sm:text-sm text-slate-700 leading-relaxed">Strengthen and broaden the avenues for cooperation so that it can effectively contribute to social development and obtain from various sectors of society the necessary support to carry out its extension work.</span>
                        </li>

                        <li class="flex items-start space-x-3.5 p-4 rounded-xl border border-slate-200/80 bg-slate-50/50 hover:border-[#0b381b]/40 hover:bg-emerald-50/30 transition dark:bg-neutral-800 dark:border-neutral-700 dark:hover:bg-neutral-700">
                            <span class="w-7 h-7 rounded-lg bg-emerald-100 text-[#0b381b] text-xs font-extrabold flex items-center justify-center shrink-0 mt-0.5">6</span>
                            <span class="text-xs sm:text-sm text-slate-700 leading-relaxed">Organize itself in a manner conducive to internal efficiency and effective coordination, while keeping enough flexibility, to enable all members of the school community to contribute freely and responsibly to the fulfillment of their common tasks.</span>
                        </li>

                        <li class="md:col-span-2 flex items-start space-x-3.5 p-4 rounded-xl border border-slate-200/80 bg-slate-50/50 hover:border-[#0b381b]/40 hover:bg-emerald-50/30 transition dark:bg-neutral-800 dark:border-neutral-700 dark:hover:bg-neutral-700">
                            <span class="w-7 h-7 rounded-lg bg-emerald-100 text-[#0b381b] text-xs font-extrabold flex items-center justify-center shrink-0 mt-0.5">7</span>
                            <span class="text-xs sm:text-sm text-slate-700 leading-relaxed">Strive to attain, as a necessary condition for its autonomous development, a level of economic self-sufficiency that will allow the school to firmly establish itself as a center of academic excellence to initiate projects, and to admit well-qualified students from the underprivileged sector of society.</span>
                        </li>
                    </ol>
                </div>
            </div>
        </div>

       <!-- ========================================================= -->