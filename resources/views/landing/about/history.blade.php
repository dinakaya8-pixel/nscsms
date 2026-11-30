<!-- TAB 2: ABOUT US VIEWS                                     -->
        <!-- ========================================================= -->
        <div x-show="activeTab === 'about-history'" x-cloak x-transition.opacity.duration.300ms>
            <x-page-banner 
                badge="About Us" 
                title="History & Heritage" 
                subtitle="Discover the roots, milestones, and legacy of Northern Samar Colleges since 1949."
                image="images/heritage-pic.jpg" 
            />

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16 space-y-16">
                
                <!-- Part 1: Founding Narrative & Overlapping Circular Heritage Photos -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                    <div class="lg:col-span-6 space-y-6">
                        <div>
                            <div class="flex items-center space-x-2.5 text-[#0b381b] text-xs font-bold uppercase tracking-widest mb-2">
                                <span class="w-6 h-[2px] bg-[#0b381b] rounded-full"></span>
                                <span>Our Roots &bull; Est. 1949</span>
                            </div>
                            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
                                From Northern Samar Academy to <span class="font-serif italic font-normal text-[#0b381b]">Northern Samar Colleges</span>
                            </h2>
                        </div>

                        <div class="border-l-4 border-[#0b381b] pl-4 sm:pl-6 space-y-4 text-sm text-slate-600 leading-relaxed">
                            <p>
                                <strong class="text-slate-900 font-semibold">Northern Samar Colleges</strong>, formerly <strong class="text-slate-900 font-semibold">Northern Samar Academy</strong>, located along Annunciacion corner Roxas Streets, Brgy. J. P. Rizal, Catarman, Northern Samar, was established in <strong class="text-[#0b381b] font-semibold">1949</strong> and incorporated in <strong class="text-[#0b381b] font-semibold">1950</strong> in response to the clamor for a school that could meet the needs of a particular segment of the town populace.
                            </p>
                            <p>
                                At that time, there were only two schools in town: a private Roman Catholic high school and a public agricultural school about three kilometers away from the town proper across the river. With no bridge connecting the town, no tricycles or pedicabs, and scarce public buses, students had to cross by <em>banca</em> and hike the remaining distance.
                            </p>
                            <p>
                                To provide an affordable and accessible alternative in the town proper, concerned citizens incorporated <strong class="text-slate-900 font-semibold">Northern Samar Colleges, Inc.</strong>, initially offering high school and "inverted education" courses for public school teachers before focusing on secondary education and short-term vocational courses as <strong class="text-slate-900 font-semibold">Northern Samar Academy (NSA)</strong> through its 50th anniversary.
                            </p>
                        </div>
                    </div>

                    <!-- Right Column: Overlapping Interactive Circular Photos -->
                    <div class="lg:col-span-6 flex justify-center items-center py-6" x-data="{ topImage: 'left' }">
                        <div class="relative flex items-center justify-center w-full max-w-lg h-[320px] sm:h-[380px]">
                            <div 
                                @mouseenter="topImage = 'left'"
                                @click="topImage = 'left'"
                                :class="topImage === 'left' ? 'z-30 scale-105 -translate-y-2' : 'z-10 scale-100'"
                                class="absolute left-4 sm:left-8 w-60 h-60 sm:w-72 sm:h-72 rounded-full overflow-hidden shadow-2xl border-4 border-white transition-all duration-300 cursor-pointer"
                            >
                                <img src="{{ asset('images/heritage-pic.jpg') }}" alt="Campus History" class="w-full h-full object-cover">
                            </div>

                            <div 
                                @mouseenter="topImage = 'right'"
                                @click="topImage = 'right'"
                                :class="topImage === 'right' ? 'z-30 scale-105 -translate-y-2' : 'z-20 scale-100'"
                                class="absolute right-4 sm:right-8 w-60 h-60 sm:w-72 sm:h-72 rounded-full overflow-hidden shadow-2xl border-4 border-white transition-all duration-300 cursor-pointer"
                            >
                                <img src="{{ asset('images/heritage-pic2.jpg') }}" alt="Student Life & Programs" class="w-full h-full object-cover">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Part 2: Historical Milestones Timeline Cards -->
                <div class="pt-12 border-t border-slate-200/80">
                    <div class="mb-8">
                        <div class="flex items-center space-x-2.5 text-[#0b381b] text-xs font-bold uppercase tracking-widest mb-2">
                            <span class="w-6 h-[2px] bg-[#0b381b] rounded-full"></span>
                            <span>Institutional Evolution</span>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                            Key <span class="font-serif text-[#0b381b]">Milestones</span>
                        </h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <!-- Milestone 1: 1949 – 1950 -->
                        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs hover:scale-[1.03] hover:shadow-2xl transition-all duration-300 flex flex-col justify-between">
                            <div>
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-[#0b381b] mb-3">
                                    1949 – 1950
                                </span>
                                <h4 class="text-base font-bold text-slate-900 mb-2">Foundation &amp; Incorporation</h4>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    Established in 1949 and incorporated in 1950 along Annunciacion cor. Roxas Sts., Brgy. J.P. Rizal to give Catarman townsfolk an accessible, affordable secondary and teacher-training school without crossing the river by <em>banca</em>.
                                </p>
                            </div>
                        </div>

                        <!-- Milestone 2: The NSA Era -->
                        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs hover:scale-[1.03] hover:shadow-2xl transition-all duration-300 flex flex-col justify-between">
                            <div>
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-[#0b381b] mb-3">
                                    50-Year Era
                                </span>
                                <h4 class="text-base font-bold text-slate-900 mb-2">Northern Samar Academy</h4>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    Renamed Northern Samar Academy (NSA), focusing on secondary education alongside practical short-term vocational courses—including tailoring, dressmaking, and cosmetology—until its 50th anniversary.
                                </p>
                            </div>
                        </div>

                        <!-- Milestone 3: School Year 2000 -->
                        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs hover:scale-[1.03] hover:shadow-2xl transition-all duration-300 flex flex-col justify-between">
                            <div>
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-[#0b381b] mb-3">
                                    SY 2000
                                </span>
                                <h4 class="text-base font-bold text-slate-900 mb-2">Golden Jubilee &amp; Collegiate Expansion</h4>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    Converted into a non-stock corporation during its 50th Jubilee Year, adding Preschool, Grades 1–6, TESDA technical-vocational courses, and collegiate degrees in Education, IT, Office Administration, Hospitality Management, and Business Administration.
                                </p>
                            </div>
                        </div>

                        <!-- Milestone 4: 2018 Campus Expansion -->
                        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs hover:scale-[1.03] hover:shadow-2xl transition-all duration-300 flex flex-col justify-between">
                            <div>
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-[#0b381b] mb-3">
                                    2018 – Present
                                </span>
                                <h4 class="text-base font-bold text-slate-900 mb-2">Two-Campus Expansion</h4>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    Growing enrollment prompted the transfer of collegiate programs to Barangay Dalakit along JP Rizal Highway, while Basic Education (Preschool, Elementary, Junior High, and Senior High School) remained concentrated at the historic Brgy. J.P. Rizal town proper campus.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Part 3: Educational Philosophy Section -->
                <div class="pt-12 border-t border-slate-200/80">
                    <div class="bg-white p-8 sm:p-10 rounded-3xl border border-slate-200 shadow-xs">
                        <div class="max-w-3xl mb-8">
                            <div class="flex items-center space-x-2.5 text-[#0b381b] text-xs font-bold uppercase tracking-widest mb-2">
                                <span class="w-6 h-[2px] bg-[#0b381b] rounded-full"></span>
                                <span>Guiding Beliefs</span>
                            </div>
                            <h3 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                                Educational <span class="font-serif text-[#0b381b]">Philosophy</span>
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">
                                Northern Samar Colleges embraces and operates on the following core educational philosophies:
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Philosophy 1 -->
                            <div class="flex items-start space-x-3.5 p-5 rounded-2xl bg-slate-50/70 border border-slate-200/80 hover:border-[#0b381b]/40 hover:bg-emerald-50/30 transition">
                                <span class="w-7 h-7 rounded-full bg-[#0b381b] text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">1</span>
                                <p class="text-xs sm:text-sm text-slate-700 leading-relaxed">
                                    Education shall develop the total person—everything that is human in the individual.
                                </p>
                            </div>

                            <!-- Philosophy 2 -->
                            <div class="flex items-start space-x-3.5 p-5 rounded-2xl bg-slate-50/70 border border-slate-200/80 hover:border-[#0b381b]/40 hover:bg-emerald-50/30 transition">
                                <span class="w-7 h-7 rounded-full bg-[#0b381b] text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">2</span>
                                <p class="text-xs sm:text-sm text-slate-700 leading-relaxed">
                                    Education enables the individual to become creative and critical thinkers and lifelong learners.
                                </p>
                            </div>

                            <!-- Philosophy 3 -->
                            <div class="flex items-start space-x-3.5 p-5 rounded-2xl bg-slate-50/70 border border-slate-200/80 hover:border-[#0b381b]/40 hover:bg-emerald-50/30 transition">
                                <span class="w-7 h-7 rounded-full bg-[#0b381b] text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">3</span>
                                <p class="text-xs sm:text-sm text-slate-700 leading-relaxed">
                                    The school and the family are partners in the exercise of the educational rights and duties of the family.
                                </p>
                            </div>

                            <!-- Philosophy 4 -->
                            <div class="flex items-start space-x-3.5 p-5 rounded-2xl bg-slate-50/70 border border-slate-200/80 hover:border-[#0b381b]/40 hover:bg-emerald-50/30 transition">
                                <span class="w-7 h-7 rounded-full bg-[#0b381b] text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">4</span>
                                <p class="text-xs sm:text-sm text-slate-700 leading-relaxed">
                                    The school shall form individuals who are concerned for the common good, professionally competent, enterprising and creative, capable of making free and morally upright choices, and can act as positive agents of change in society.
                                </p>
                            </div>

                            <!-- Philosophy 5 (Spans Full Width on Desktop) -->
                            <div class="md:col-span-2 flex items-start space-x-3.5 p-5 rounded-2xl bg-slate-50/70 border border-slate-200/80 hover:border-[#0b381b]/40 hover:bg-emerald-50/30 transition">
                                <span class="w-7 h-7 rounded-full bg-[#0b381b] text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">5</span>
                                <p class="text-xs sm:text-sm text-slate-700 leading-relaxed">
                                    The school shall be sensitive and responsive to the needs of the community which sustains it, and it must strive to uplift the moral, cultural, and material level of society.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>