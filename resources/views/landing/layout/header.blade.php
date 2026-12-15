    <!-- Sticky Header with 50% Opacity & Institutional Layout -->
    <header class="sticky top-0 z-50 bg-white/50 backdrop-blur-md border-b border-slate-200/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            
            <!-- Left: Real Logo Image + Stacked Title with Green Divider -->
            <a href="/" class="flex items-center space-x-3 group">
                <img src="{{ asset('images/nsc-logo.png') }}" alt="NSC Logo" class="nsc-logo-backdrop w-10 h-10 sm:w-12 sm:h-12 object-contain p-1 shrink-0">
                
                <div class="flex flex-col">
                    <span class="font-serif text-sm sm:text-lg font-bold tracking-wide text-slate-900 uppercase leading-tight">
                        Northern Samar Colleges
                    </span>
                    <div class="h-[2px] w-full bg-[#15803d] my-0.5"></div>
                    <span class="font-serif text-[9px] sm:text-xs tracking-[0.15em] sm:tracking-[0.2em] text-slate-700 uppercase text-center">
                        School Management System
                    </span>
                </div>
            </a>
            
            <!-- Desktop Navigation Links with Mega-Menu Hover Cards -->
            <nav class="hidden lg:flex items-center space-x-7 text-sm font-medium text-slate-900">
                <!-- Home -->
                <a href="/" @click.prevent="activeTab = 'home'; window.scrollTo({top: 0, behavior: 'smooth'})" 
                    :class="activeTab === 'home' ? 'text-[#0b381b] font-bold border-b-2 border-[#0b381b]' : 'hover:text-[#0b381b] border-b-2 border-transparent'"
                    class="transition py-3">
                    Home
                </a>

                <!-- About Us Mega-Menu -->
                <div class="relative group">
                    <button type="button"
                            :class="activeTab.startsWith('about') ? 'text-[#0b381b] font-bold border-b-2 border-[#0b381b]' : 'hover:text-[#0b381b] border-b-2 border-transparent group-hover:border-[#0b381b]'"
                            class="flex items-center space-x-1.5 transition py-3 cursor-pointer">
                        <span>About Us</span>
                        <svg class="w-3.5 h-3.5 text-slate-700 group-hover:rotate-180 group-hover:text-[#0b381b] transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div class="absolute left-1/2 -translate-x-1/3 mt-0 w-[620px] bg-white rounded-2xl shadow-2xl border border-slate-200/80 p-7 opacity-0 invisible translate-y-2 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-200 ease-out z-50">
                        <div class="grid grid-cols-2 gap-x-8 gap-y-6">
                            <!-- Column 1: Overview & Campus -->
                            <div class="space-y-5">
                                <div>
                                    <div class="flex items-center space-x-2 text-[#0b381b] font-bold text-sm mb-3">
                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                        <span>Overview</span>
                                    </div>
                                    <div class="space-y-1.5">
                                        <a href="#history" @click.prevent="activeTab = 'about-history'; window.scrollTo({top: 0, behavior: 'smooth'})" class="block p-2.5 -mx-2.5 rounded-xl hover:bg-emerald-50/70 transition group/item">
                                            <div class="text-sm font-semibold text-slate-900 group-hover/item:text-[#0b381b]">History &amp; Heritage</div>
                                            <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Discover the roots and milestones of Northern Samar Colleges</p>
                                        </a>
                                        <a href="#vision" @click.prevent="activeTab = 'about-vision'; window.scrollTo({top: 0, behavior: 'smooth'})" class="block p-2.5 -mx-2.5 rounded-xl hover:bg-emerald-50/70 transition group/item">
                                            <div class="text-sm font-semibold text-slate-900 group-hover/item:text-[#0b381b]">Vision &amp; Mission</div>
                                            <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Our institutional foundation, goals, and guiding values</p>
                                        </a>
                                        <a href="#contact" @click.prevent="activeTab = 'about-contact'; window.scrollTo({top: 0, behavior: 'smooth'})" class="block p-2.5 -mx-2.5 rounded-xl hover:bg-emerald-50/70 transition group/item">
                                            <div class="text-sm font-semibold text-slate-900 group-hover/item:text-[#0b381b]">Contact Us</div>
                                            <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Campus location map, office hours, and direct inquiries</p>
                                        </a>
                                    </div>
                                </div>

                                <div>
                                    <div class="flex items-center space-x-2 text-[#0b381b] font-bold text-sm mb-2">
                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                                        </svg>
                                        <span>Campus</span>
                                    </div>
                                    <a href="#facilities" @click.prevent="activeTab = 'about-facilities'; window.scrollTo({top: 0, behavior: 'smooth'})" class="block p-2.5 -mx-2.5 rounded-xl hover:bg-emerald-50/70 transition group/item">
                                        <div class="text-sm font-semibold text-slate-900 group-hover/item:text-[#0b381b]">Campus Facilities</div>
                                        <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Explore our laboratories, library, and campus grounds</p>
                                    </a>
                                </div>
                            </div>

                            <!-- Column 2: Governance & Quality -->
                            <div>
                                <div class="flex items-center space-x-2 text-[#0b381b] font-bold text-sm mb-3">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                    </svg>
                                    <span>Governance &amp; Quality</span>
                                </div>
                                <div class="space-y-1.5">
                                    <a href="#board" @click.prevent="activeTab = 'about-board'; window.scrollTo({top: 0, behavior: 'smooth'})" class="block p-2.5 -mx-2.5 rounded-xl hover:bg-emerald-50/70 transition group/item">
                                        <div class="text-sm font-semibold text-slate-900 group-hover/item:text-[#0b381b]">Administration &amp; Board</div>
                                        <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Explore the college's organizational leadership</p>
                                    </a>
                                    <a href="#accreditations" @click.prevent="activeTab = 'about-accreditations'; window.scrollTo({top: 0, behavior: 'smooth'})" class="block p-2.5 -mx-2.5 rounded-xl hover:bg-emerald-50/70 transition group/item">
                                        <div class="text-sm font-semibold text-slate-900 group-hover/item:text-[#0b381b]">Accreditations &amp; Achievements</div>
                                        <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Our quality standards and institutional recognitions</p>
                                    </a>
                                    <a href="#office-directory" @click.prevent="activeTab = 'about-directory'; window.scrollTo({top: 0, behavior: 'smooth'})" class="block p-2.5 -mx-2.5 rounded-xl hover:bg-emerald-50/70 transition group/item">
                                        <div class="text-sm font-semibold text-slate-900 group-hover/item:text-[#0b381b]">Office Directory</div>
                                        <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Find college offices, locations, and contact channels</p>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Admissions Mega-Menu -->
                <div class="relative group">
                    <button type="button" 
                            :class="activeTab.startsWith('admissions') ? 'text-[#0b381b] font-bold border-b-2 border-[#0b381b]' : 'hover:text-[#0b381b] border-b-2 border-transparent group-hover:border-[#0b381b]'"
                            class="flex items-center space-x-1.5 transition py-3 cursor-pointer">
                        <span>Admissions</span>
                        <svg class="w-3.5 h-3.5 text-slate-700 group-hover:rotate-180 group-hover:text-[#0b381b] transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div class="absolute left-0 mt-0 w-[380px] bg-white rounded-2xl shadow-2xl border border-slate-200/80 p-6 opacity-0 invisible translate-y-2 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-200 ease-out z-50">
                        <div class="flex items-center space-x-2 text-[#0b381b] font-bold text-sm mb-3">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>Admissions</span>
                        </div>
                        <div class="space-y-1.5">
                            <a href="#enrollment" @click.prevent="activeTab = 'admissions-enrollment'; window.scrollTo({top: 0, behavior: 'smooth'})" :class="activeTab === 'admissions-enrollment' ? 'bg-emerald-50/90' : ''" class="block p-2.5 -mx-2.5 rounded-xl hover:bg-emerald-50/70 transition group/item">
                                <div class="text-sm font-semibold text-slate-900 group-hover/item:text-[#0b381b]">Enrollment Procedures</div>
                                <p class="text-xs text-slate-500 mt-0.5">Step-by-step guide, document requirements, and FAQs</p>
                            </a>
                            <a href="#course-guide" @click.prevent="activeTab = 'admissions-course-guide'; window.scrollTo({top: 0, behavior: 'smooth'})" :class="activeTab === 'admissions-course-guide' ? 'bg-emerald-50/90' : ''" class="block p-2.5 -mx-2.5 rounded-xl hover:bg-emerald-50/70 transition group/item">
                                <div class="text-sm font-semibold text-slate-900 group-hover/item:text-[#0b381b]">Course Selection Guide</div>
                                <p class="text-xs text-slate-500 mt-0.5">Match your interests and career goals to NSC programs</p>
                            </a>
                            <a href="#scholarships" @click.prevent="activeTab = 'admissions-scholarships'; window.scrollTo({top: 0, behavior: 'smooth'})" :class="activeTab === 'admissions-scholarships' ? 'bg-emerald-50/90' : ''" class="block p-2.5 -mx-2.5 rounded-xl hover:bg-emerald-50/70 transition group/item">
                                <div class="text-sm font-semibold text-slate-900 group-hover/item:text-[#0b381b]">Scholarships &amp; Financial Aid</div>
                                <p class="text-xs text-slate-500 mt-0.5">CHED, government, and partner financial assistance programs</p>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Academics Mega-Menu -->
                <div class="relative group">
                    <button type="button" 
                            :class="activeTab.startsWith('academics') ? 'text-[#0b381b] font-bold border-b-2 border-[#0b381b]' : 'hover:text-[#0b381b] border-b-2 border-transparent group-hover:border-[#0b381b]'"
                            class="flex items-center space-x-1.5 transition py-3 cursor-pointer">
                        <span>Academics</span>
                        <svg class="w-3.5 h-3.5 text-slate-700 group-hover:rotate-180 group-hover:text-[#0b381b] transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div class="absolute left-0 mt-0 w-[360px] bg-white rounded-2xl shadow-2xl border border-slate-200/80 p-6 opacity-0 invisible translate-y-2 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-200 ease-out z-50">
                        <div class="flex items-center space-x-2 text-[#0b381b] font-bold text-sm mb-3">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                            </svg>
                            <span>Programs</span>
                        </div>
                        <div class="space-y-1.5">
                            <a href="#basic-education" @click.prevent="activeTab = 'academics-basic-education'; window.scrollTo({top: 0, behavior: 'smooth'})" class="block p-2.5 -mx-2.5 rounded-xl hover:bg-emerald-50/70 transition group/item">
                                <div class="text-sm font-semibold text-slate-900 group-hover/item:text-[#0b381b]">Basic Education</div>
                                <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Early childhood through Senior High School</p>
                            </a>
                            <a href="#programs" @click.prevent="activeTab = 'academics-programs'; window.scrollTo({top: 0, behavior: 'smooth'})" class="block p-2.5 -mx-2.5 rounded-xl hover:bg-emerald-50/70 transition group/item">
                                <div class="text-sm font-semibold text-slate-900 group-hover/item:text-[#0b381b]">College Degree Programs</div>
                                <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Undergraduate degrees</p>
                            </a>
                            <a href="#unit-earner" @click.prevent="activeTab = 'academics-unit-earner'; window.scrollTo({top: 0, behavior: 'smooth'})" class="block p-2.5 -mx-2.5 rounded-xl hover:bg-emerald-50/70 transition group/item">
                                <div class="text-sm font-semibold text-slate-900 group-hover/item:text-[#0b381b]">Professional Teaching Certificate Program (PTCP)</div>
                                <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Teacher certification coursework</p>
                            </a>
                        </div>
                    </div>
                </div>

               <!-- Student Life Mega-Menu -->
                <div class="relative group">
                    <button type="button"
                            :class="activeTab.startsWith('studentLife') ? 'text-[#0b381b] font-bold border-b-2 border-[#0b381b]' : 'hover:text-[#0b381b] border-b-2 border-transparent group-hover:border-[#0b381b]'" 
                            class="flex items-center space-x-1.5 transition py-3 cursor-pointer">
                        <span>Student Life</span>
                        <svg class="w-3.5 h-3.5 text-slate-700 group-hover:rotate-180 group-hover:text-[#0b381b] transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div class="absolute right-0 mt-0 w-[380px] bg-white rounded-2xl shadow-2xl border border-slate-200/80 p-6 opacity-0 invisible translate-y-2 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-200 ease-out z-50">
                        <div class="flex items-center space-x-2 text-[#0b381b] font-bold text-sm mb-3">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>Campus Experience</span>
                        </div>
                        <div class="space-y-1.5">
                            <a href="#osas" @click.prevent="activeTab = 'studentLife-osas'; window.scrollTo({top: 0, behavior: 'smooth'})" :class="activeTab === 'studentLife-osas' ? 'bg-emerald-50/90' : ''" class="block p-2.5 -mx-2.5 rounded-xl hover:bg-emerald-50/70 transition group/item">
                                <div class="text-sm font-semibold text-slate-900 group-hover/item:text-[#0b381b]">Office of Student Affairs &amp; Services</div>
                                <p class="text-xs text-slate-500 mt-0.5">Student organizations, sports, guidance, and career services</p>
                            </a>
                            <a href="#campus" @click.prevent="activeTab = 'studentLife-campus'; window.scrollTo({top: 0, behavior: 'smooth'})" :class="activeTab === 'studentLife-campus' ? 'bg-emerald-50/90' : ''" class="block p-2.5 -mx-2.5 rounded-xl hover:bg-emerald-50/70 transition group/item">
                                <div class="text-sm font-semibold text-slate-900 group-hover/item:text-[#0b381b]">Campus Activities</div>
                                <p class="text-xs text-slate-500 mt-0.5">Events, cultural celebrations, and athletics</p>
                            </a>
                            <a href="#portal" @click.prevent="activeTab = 'studentLife-portal'; window.scrollTo({top: 0, behavior: 'smooth'})" :class="activeTab === 'studentLife-portal' ? 'bg-emerald-50/90' : ''" class="block p-2.5 -mx-2.5 rounded-xl hover:bg-emerald-50/70 transition group/item">
                                <div class="text-sm font-semibold text-slate-900 group-hover/item:text-[#0b381b]">Portal Services</div>
                                <p class="text-xs text-slate-500 mt-0.5">Online student records, grades, and requests</p>
                            </a>
                        </div>
                    </div>
                </div>

               <!-- Highlighted "More" Button with Mega-Menu -->
                <div class="relative group">
                    <button type="button" 
                            :class="activeTab.startsWith('more') ? 'text-[#0b381b] font-bold' : 'hover:text-[#0b381b]'" 
                            class="px-4 py-2 rounded-xl border-2 border-amber-300/90 bg-white/70 hover:bg-white transition flex flex-col items-center cursor-pointer">
                        <span class="flex items-center space-x-1 text-slate-900">
                            <span>More</span>
                            <svg class="w-3.5 h-3.5 text-slate-700 group-hover:rotate-180 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                        <span class="w-full h-[2.5px] bg-[#0b381b] rounded-full mt-0.5"></span>
                    </button>

                    <div class="absolute right-0 mt-0 w-[560px] bg-white rounded-2xl shadow-2xl border border-slate-200/80 p-6 opacity-0 invisible translate-y-2 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-200 ease-out z-50">
                        <div class="grid grid-cols-2 gap-8">
                            <!-- Column 1: Student Resources -->
                            <div>
                                <div class="flex items-center space-x-2 text-[#0b381b] font-bold text-sm mb-3">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                    </svg>
                                    <span>Student Resources</span>
                                </div>
                                <div class="space-y-1.5">
                                    <a href="#calendar" @click.prevent="activeTab = 'more-calendar'; window.scrollTo({top: 0, behavior: 'smooth'})" :class="activeTab === 'more-calendar' ? 'bg-emerald-50/90' : ''" class="block p-2.5 -mx-2.5 rounded-xl hover:bg-emerald-50/70 transition group/item">
                                        <div class="text-sm font-semibold text-slate-900 group-hover/item:text-[#0b381b]">Academic Calendar</div>
                                        <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Important dates</p>
                                    </a>
                                    <a href="#news" @click.prevent="activeTab = 'more-news'; window.scrollTo({top: 0, behavior: 'smooth'})" :class="activeTab === 'more-news' ? 'bg-emerald-50/90' : ''" class="block p-2.5 -mx-2.5 rounded-xl hover:bg-emerald-50/70 transition group/item">
                                        <div class="text-sm font-semibold text-slate-900 group-hover/item:text-[#0b381b]">News &amp; Events</div>
                                        <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Campus updates and stories</p>
                                    </a>
                                    <a href="#student-guide" @click.prevent="activeTab = 'more-guide'; window.scrollTo({top: 0, behavior: 'smooth'})" :class="activeTab === 'more-guide' ? 'bg-emerald-50/90' : ''" class="block p-2.5 -mx-2.5 rounded-xl hover:bg-emerald-50/70 transition group/item">
                                        <div class="text-sm font-semibold text-slate-900 group-hover/item:text-[#0b381b]">Student Guide</div>
                                        <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Rules and guidelines</p>
                                    </a>
                                    <a href="#guidance-counseling" @click.prevent="activeTab = 'more-guidance'; window.scrollTo({top: 0, behavior: 'smooth'})" :class="activeTab === 'more-guidance' ? 'bg-emerald-50/90' : ''" class="block p-2.5 -mx-2.5 rounded-xl hover:bg-emerald-50/70 transition group/item">
                                        <div class="text-sm font-semibold text-slate-900 group-hover/item:text-[#0b381b]">Guidance and Counseling</div>
                                        <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Counseling and student development</p>
                                    </a>
                                    <a href="#portal" @click.prevent="activeTab = 'more-portal'; window.scrollTo({top: 0, behavior: 'smooth'})" :class="activeTab === 'more-portal' ? 'bg-emerald-50/90' : ''" class="block p-2.5 -mx-2.5 rounded-xl hover:bg-emerald-50/70 transition group/item">
                                        <div class="text-sm font-semibold text-slate-900 group-hover/item:text-[#0b381b]">NSC-SMS Portal</div>
                                        <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Student &amp; faculty portal</p>
                                    </a>
                                    <a href="#sitemap" @click.prevent="activeTab = 'more-sitemap'; window.scrollTo({top: 0, behavior: 'smooth'})" :class="activeTab === 'more-sitemap' ? 'bg-emerald-50/90' : ''" class="block p-2.5 -mx-2.5 rounded-xl hover:bg-emerald-50/70 transition group/item">
                                        <div class="text-sm font-semibold text-slate-900 group-hover/item:text-[#0b381b]">Search and Site Map</div>
                                        <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Find what you need</p>
                                    </a>
                                </div>
                            </div>

                            <!-- Column 2: Campus Safety -->
                            <div>
                                <div class="flex items-center space-x-2 text-[#0b381b] font-bold text-sm mb-3">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                                    </svg>
                                    <span>Campus Safety</span>
                                </div>
                                <div class="space-y-1.5">
                                    <a href="#emergency-plan" @click.prevent="activeTab = 'more-emergency'; window.scrollTo({top: 0, behavior: 'smooth'})" :class="activeTab === 'more-emergency' ? 'bg-emerald-50/90' : ''" class="block p-2.5 -mx-2.5 rounded-xl hover:bg-emerald-50/70 transition group/item">
                                        <div class="text-sm font-semibold text-slate-900 group-hover/item:text-[#0b381b]">Emergency and Disaster Preparedness Plan</div>
                                        <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Key campus hotlines and emergency response offices</p>
                                    </a>
                                    <a href="#health-protocols" @click.prevent="activeTab = 'more-health'; window.scrollTo({top: 0, behavior: 'smooth'})" :class="activeTab === 'more-health' ? 'bg-emerald-50/90' : ''" class="block p-2.5 -mx-2.5 rounded-xl hover:bg-emerald-50/70 transition group/item">
                                        <div class="text-sm font-semibold text-slate-900 group-hover/item:text-[#0b381b]">Health Protocols</div>
                                        <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Health and safety</p>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>

            <div class="hidden lg:block">
                @include('components.theme-toggle')
            </div>

            <!-- Mobile Hamburger and Theme Buttons -->
            <div class="flex items-center gap-2 lg:hidden">
                @include('components.theme-toggle')
                <button @click="mobileMenuOpen = !mobileMenuOpen" type="button" class="p-2 rounded-lg text-slate-700 hover:text-[#0b381b] hover:bg-slate-100 focus:outline-hidden">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

        </div>

        <!-- Mobile Dropdown Navigation Menu -->
        <div x-show="mobileMenuOpen" @click.away="mobileMenuOpen = false" x-transition class="lg:hidden bg-white/95 backdrop-blur-md border-b border-slate-200 px-4 pt-2 pb-6 space-y-3 shadow-lg">
            <a href="/" @click.prevent="activeTab = 'home'; mobileMenuOpen = false; openDropdown = null; window.scrollTo({top: 0, behavior: 'smooth'})" class="block py-2 text-sm font-medium text-slate-800 hover:text-[#0b381b]">
                Home
            </a>
            
            <!-- Mobile Accordion Item: About Us -->
            <div>
                <button type="button" @click="openDropdown = openDropdown === 'about' ? null : 'about'" class="w-full flex justify-between items-center py-2 text-sm font-medium text-slate-800">
                    <span>About Us</span>
                    <svg class="w-4 h-4 transition-transform" :class="openDropdown === 'about' ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="openDropdown === 'about'" class="pl-4 space-y-2 py-2 border-l-2 border-emerald-600/30">
                    <a href="#history" @click.prevent="activeTab = 'about-history'; mobileMenuOpen = false; openDropdown = null; window.scrollTo({top: 0, behavior: 'smooth'})" class="block py-1 text-xs text-slate-600 hover:text-[#0b381b]">History &amp; Heritage</a>
                    <a href="#vision" @click.prevent="activeTab = 'about-vision'; mobileMenuOpen = false; openDropdown = null; window.scrollTo({top: 0, behavior: 'smooth'})" class="block py-1 text-xs text-slate-600 hover:text-[#0b381b]">Vision &amp; Mission</a>
                    <a href="#facilities" @click.prevent="activeTab = 'about-facilities'; mobileMenuOpen = false; openDropdown = null; window.scrollTo({top: 0, behavior: 'smooth'})" class="block py-1 text-xs text-slate-600 hover:text-[#0b381b]">Campus Facilities</a>
                    <a href="#board" @click.prevent="activeTab = 'about-board'; mobileMenuOpen = false; openDropdown = null; window.scrollTo({top: 0, behavior: 'smooth'})" class="block py-1 text-xs text-slate-600 hover:text-[#0b381b]">Administration &amp; Board</a>
                    <a href="#accreditations" @click.prevent="activeTab = 'about-accreditations'; mobileMenuOpen = false; openDropdown = null; window.scrollTo({top: 0, behavior: 'smooth'})" class="block py-1 text-xs text-slate-600 hover:text-[#0b381b]">Accreditations &amp; Achievements</a>
                    <a href="#office-directory" @click.prevent="activeTab = 'about-directory'; mobileMenuOpen = false; openDropdown = null; window.scrollTo({top: 0, behavior: 'smooth'})" class="block py-1 text-xs text-slate-600 hover:text-[#0b381b]">Office Directory</a>
                    <a href="#contact" @click.prevent="activeTab = 'about-contact'; mobileMenuOpen = false; openDropdown = null; window.scrollTo({top: 0, behavior: 'smooth'})" class="block py-1 text-xs text-slate-600 hover:text-[#0b381b]">Contact Us</a>
                </div>
            </div>

          <!-- Mobile Accordion Item: Admissions -->
            <div>
                <button type="button"
                        @click="openDropdown = openDropdown === 'admissions' ? null : 'admissions'"
                        :class="activeTab.startsWith('admissions') ? 'text-[#0b381b] font-bold' : 'font-medium text-slate-800'"
                        class="w-full flex justify-between items-center py-2 text-sm transition">
                    <span>Admissions</span>
                    <svg class="w-4 h-4 transition-transform" :class="openDropdown === 'admissions' ? 'rotate-180 text-[#0b381b]' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="openDropdown === 'admissions'" class="pl-4 space-y-2 py-2 border-l-2 border-[#0b381b]/40">
                    <a href="#enrollment"
                       @click.prevent="activeTab = 'admissions-enrollment'; mobileMenuOpen = false; openDropdown = null; window.scrollTo({top: 0, behavior: 'smooth'})"
                       :class="activeTab === 'admissions-enrollment' ? 'text-[#0b381b] font-bold' : 'text-slate-600 hover:text-[#0b381b]'"
                       class="block py-1 text-xs transition">
                        Enrollment Procedures
                    </a>
                    <a href="#course-guide"
                       @click.prevent="activeTab = 'admissions-course-guide'; mobileMenuOpen = false; openDropdown = null; window.scrollTo({top: 0, behavior: 'smooth'})"
                       :class="activeTab === 'admissions-course-guide' ? 'text-[#0b381b] font-bold' : 'text-slate-600 hover:text-[#0b381b]'"
                       class="block py-1 text-xs transition">
                        Course Selection Guide
                    </a>
                    <a href="#scholarships"
                       @click.prevent="activeTab = 'admissions-scholarships'; mobileMenuOpen = false; openDropdown = null; window.scrollTo({top: 0, behavior: 'smooth'})"
                       :class="activeTab === 'admissions-scholarships' ? 'text-[#0b381b] font-bold' : 'text-slate-600 hover:text-[#0b381b]'"
                       class="block py-1 text-xs transition">
                        Scholarships &amp; Financial Aid
                    </a>
                </div>
            </div>

            <!-- Mobile Accordion Item: Academics -->
            <div>
                <button type="button" @click="openDropdown = openDropdown === 'academics' ? null : 'academics'" class="w-full flex justify-between items-center py-2 text-sm font-medium text-slate-800">
                    <span>Academics</span>
                    <svg class="w-4 h-4 transition-transform" :class="openDropdown === 'academics' ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="openDropdown === 'academics'" class="pl-4 space-y-2 py-2 border-l-2 border-emerald-600/30">
                    <a href="#basic-education" @click.prevent="activeTab = 'academics-basic-education'; mobileMenuOpen = false; openDropdown = null; window.scrollTo({top: 0, behavior: 'smooth'})" class="block py-1 text-xs text-slate-600 hover:text-[#0b381b]">Basic Education</a>
                    <a href="#programs" @click.prevent="activeTab = 'academics-programs'; mobileMenuOpen = false; openDropdown = null; window.scrollTo({top: 0, behavior: 'smooth'})" class="block py-1 text-xs text-slate-600 hover:text-[#0b381b]">College Degree Programs</a>
                    <a href="#unit-earner" @click.prevent="activeTab = 'academics-unit-earner'; mobileMenuOpen = false; openDropdown = null; window.scrollTo({top: 0, behavior: 'smooth'})" class="block py-1 text-xs text-slate-600 hover:text-[#0b381b]">Professional Teaching Certificate Program (PTCP)</a>
                    <a href="#departments" @click.prevent="activeTab = 'academics-departments'; mobileMenuOpen = false; openDropdown = null; window.scrollTo({top: 0, behavior: 'smooth'})" class="block py-1 text-xs text-slate-600 hover:text-[#0b381b]">Departments</a>
                </div>
            </div>

            <!-- Mobile Accordion Item: Student Life -->
            <div>
                <button type="button" @click="openDropdown = openDropdown === 'studentLife' ? null : 'studentLife'" class="w-full flex justify-between items-center py-2 text-sm font-medium text-slate-800">
                    <span>Student Life</span>
                    <svg class="w-4 h-4 transition-transform" :class="openDropdown === 'studentLife' ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="openDropdown === 'studentLife'" class="pl-4 space-y-2 py-2 border-l-2 border-emerald-600/30">
                    <a href="#osas" @click.prevent="activeTab = 'studentLife-osas'; mobileMenuOpen = false; openDropdown = null; window.scrollTo({top: 0, behavior: 'smooth'})" class="block py-1 text-xs text-slate-600 hover:text-[#0b381b]">Office of Student Affairs &amp; Services</a>
                    <a href="#campus" @click.prevent="activeTab = 'studentLife-campus'; mobileMenuOpen = false; openDropdown = null; window.scrollTo({top: 0, behavior: 'smooth'})" class="block py-1 text-xs text-slate-600 hover:text-[#0b381b]">Campus Activities</a>
                    <a href="#portal" @click.prevent="activeTab = 'studentLife-portal'; mobileMenuOpen = false; openDropdown = null; window.scrollTo({top: 0, behavior: 'smooth'})" class="block py-1 text-xs text-slate-600 hover:text-[#0b381b]">Portal Services</a>
                </div>
            </div>
            
            <!-- Mobile Accordion Item: More -->
            <div>
                <button type="button" @click="openDropdown = openDropdown === 'more' ? null : 'more'" class="w-full flex justify-between items-center py-2 text-sm font-medium text-slate-800">
                    <span>More</span>
                    <svg class="w-4 h-4 transition-transform" :class="openDropdown === 'more' ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="openDropdown === 'more'" class="pl-4 space-y-2 py-2 border-l-2 border-emerald-600/30">
                    <a href="#calendar" @click.prevent="activeTab = 'more-calendar'; mobileMenuOpen = false; openDropdown = null; window.scrollTo({top: 0, behavior: 'smooth'})" class="block py-1 text-xs text-slate-600 hover:text-[#0b381b]">Academic Calendar</a>
                    <a href="#emergency-plan" @click.prevent="activeTab = 'more-emergency'; mobileMenuOpen = false; openDropdown = null; window.scrollTo({top: 0, behavior: 'smooth'})" class="block py-1 text-xs text-slate-600 hover:text-[#0b381b]">Emergency and Disaster Preparedness Plan</a>
                    <a href="#health-protocols" @click.prevent="activeTab = 'more-health'; mobileMenuOpen = false; openDropdown = null; window.scrollTo({top: 0, behavior: 'smooth'})" class="block py-1 text-xs text-slate-600 hover:text-[#0b381b]">Health Protocols</a>
                    <a href="#guidance-counseling" @click.prevent="activeTab = 'more-guidance'; mobileMenuOpen = false; openDropdown = null; window.scrollTo({top: 0, behavior: 'smooth'})" class="block py-1 text-xs text-slate-600 hover:text-[#0b381b]">Guidance and Counseling</a>
                    <a href="#news" @click.prevent="activeTab = 'more-news'; mobileMenuOpen = false; openDropdown = null; window.scrollTo({top: 0, behavior: 'smooth'})" class="block py-1 text-xs text-slate-600 hover:text-[#0b381b]">News &amp; Events</a>
                    <a href="#portal" @click.prevent="activeTab = 'more-portal'; mobileMenuOpen = false; openDropdown = null; window.scrollTo({top: 0, behavior: 'smooth'})" class="block py-1 text-xs text-slate-600 hover:text-[#0b381b]">NSC-SMS Portal</a>
                    <a href="#alumni" @click.prevent="activeTab = 'more-alumni'; mobileMenuOpen = false; openDropdown = null; window.scrollTo({top: 0, behavior: 'smooth'})" class="block py-1 text-xs text-slate-600 hover:text-[#0b381b]">Alumni Network</a>
                    <a href="#directory" @click.prevent="activeTab = 'more-directory'; mobileMenuOpen = false; openDropdown = null; window.scrollTo({top: 0, behavior: 'smooth'})" class="block py-1 text-xs text-slate-600 hover:text-[#0b381b]">Contact Directory</a>
                </div>
            </div>
        </div>
    </header>