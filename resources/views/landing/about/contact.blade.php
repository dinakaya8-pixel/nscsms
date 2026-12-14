<!-- TAB 2C: ABOUT US - CONTACT US & CAMPUS MAP                -->
        <!-- ========================================================= -->
        <div x-show="activeTab === 'about-contact'" x-cloak x-transition.opacity.duration.300ms>
            <x-page-banner 
                badge="About Us" 
                title="Contact Us" 
                subtitle="Reach out to our admissions, registrar, and administrative offices, or visit our campus."
                image="images/nsc-people.jpg" 
            />

            <!-- Single Shared Container for Both Map & Reach Out Sections -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
                    
                    <!-- Left Column: Campus Details Card -->
                    <div class="lg:col-span-5 bg-white p-8 rounded-2xl border border-slate-200 shadow-xs flex flex-col justify-between space-y-6">
                        <div class="space-y-6">
                            <div>
                                <span class="text-xs font-bold uppercase tracking-wider text-[#0b381b]">Main Campus</span>
                                <h2 class="text-2xl font-extrabold text-slate-900 mt-1">Northern Samar Colleges</h2>
                                <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                                    We welcome prospective students, parents, and alumni to visit our campus during regular office hours.
                                </p>
                            </div>

                            <div class="space-y-4 text-sm text-slate-700">
                                <!-- Address -->
                                <div class="flex items-start space-x-3">
                                    <div class="w-9 h-9 rounded-lg bg-emerald-50 text-[#0b381b] flex items-center justify-center shrink-0 mt-0.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="font-semibold text-slate-900">Campus Address</div>
                                        <div class="text-slate-600 text-xs mt-0.5">Catarman, Northern Samar, 6400 Philippines</div>
                                    </div>
                                </div>

                                <!-- Office Hours -->
                                <div class="flex items-start space-x-3">
                                    <div class="w-9 h-9 rounded-lg bg-emerald-50 text-[#0b381b] flex items-center justify-center shrink-0 mt-0.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="font-semibold text-slate-900">Office Hours</div>
                                        <div class="text-slate-600 text-xs mt-0.5">Monday – Friday: 8:00 AM – 5:00 PM</div>
                                    </div>
                                </div>

                                <!-- Email / Phone -->
                                <div class="flex items-start space-x-3">
                                    <div class="w-9 h-9 rounded-lg bg-emerald-50 text-[#0b381b] flex items-center justify-center shrink-0 mt-0.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="font-semibold text-slate-900">Email &amp; Inquiries</div>
                                        <div class="text-slate-600 text-xs mt-0.5">info@nsc.edu.ph</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Direct Google Maps Directions Button -->
                        <div class="pt-4 border-t border-slate-100">
                            <a 
                                href="https://maps.app.goo.gl/ZRAFy4EKEcB4eTeY9" 
                                target="_blank" 
                                rel="noopener noreferrer"
                                class="w-full inline-flex items-center justify-center px-5 py-2.5 text-xs font-semibold text-white bg-[#0b381b] hover:bg-emerald-900 rounded-xl shadow-xs transition"
                            >
                                Open in Google Maps &rarr;
                            </a>
                        </div>
                    </div>

                    <!-- Right Column: Embedded Google Map -->
                    <div class="lg:col-span-7 bg-white p-2 rounded-2xl border border-slate-200 shadow-xs min-h-[380px] sm:min-h-[440px] flex">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d31161.95496402972!2d124.6033566!3d12.4999552!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x330a0252b492aa0f%3A0x6678c569e3a33bcc!2sNorthern%20Samar%20Colleges%20-%20Dalakit%20College%20Campus!5e0!3m2!1sen!2sph!4v1795138628924!5m2!1sen!2sph" 
                            class="w-full h-full min-h-[360px] rounded-xl border-0" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="strict-origin-when-cross-origin">
                        </iframe>
                    </div>

                </div>

                <!-- ========================================================= -->
                <!-- REACH OUT / CONTACT INFORMATION SECTION (Inside Container)  -->
                <!-- ========================================================= -->
                <div class="mt-14 pt-12 border-t border-slate-200/80">
                    <!-- Top Eyebrow & Dual-Tone Heading -->
                    <div class="mb-10">
                        <div class="flex items-center space-x-2.5 text-[#0b381b] text-xs font-bold uppercase tracking-widest mb-2">
                            <span class="w-6 h-[2px] bg-[#0b381b] rounded-full"></span>
                            <span>Reach Out</span>
                        </div>
                        <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                            Contact <span class="font-serif text-[#0b381b]">Information</span>
                        </h2>
                    </div>

                    <!-- Two-Column Layout: Left Info Cards + Right Inquiry Form -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                        
                        <!-- Left Column (5 Cols): Intro, Contact Cards & Social Links -->
                        <div class="lg:col-span-5 space-y-6">
                            <div>
                                <h3 class="text-lg font-bold text-slate-900">Have any inquiries or concerns?</h3>
                                <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                                    Fill out our form details to send us a message. We will get back to you as soon as possible. Alternatively, you may visit our directory to contact the offices or departments directly.
                                </p>
                                <p class="text-xs text-slate-500 mt-3">
                                    Use <span class="font-semibold text-slate-700">"N/A"</span> if information does not apply to you.
                                </p>
                            </div>

                            <!-- Stacked Bordered Info Cards -->
                            <div class="space-y-3.5">
                                <!-- Address Card -->
                                <div class="flex items-start space-x-3.5 p-4 rounded-2xl border border-slate-200 bg-white shadow-2xs hover:border-[#0b381b]/40 transition">
                                    <div class="text-[#0b381b] mt-0.5 shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Address</div>
                                        <div class="text-xs sm:text-sm font-medium text-slate-800 mt-1 leading-snug">
                                            Northern Samar Colleges — Dalakit Campus<br>
                                            Catarman, Northern Samar, Philippines
                                        </div>
                                    </div>
                                </div>

                                <!-- Phone Card -->
                                <div class="flex items-start space-x-3.5 p-4 rounded-2xl border border-slate-200 bg-white shadow-2xs hover:border-[#0b381b]/40 transition">
                                    <div class="text-[#0b381b] mt-0.5 shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Phone</div>
                                        <div class="text-xs sm:text-sm font-medium text-slate-800 mt-1">
                                            +63 (055) 500-9124
                                        </div>
                                    </div>
                                </div>

                                <!-- Email Card -->
                                <div class="flex items-start space-x-3.5 p-4 rounded-2xl border border-slate-200 bg-white shadow-2xs hover:border-[#0b381b]/40 transition">
                                    <div class="text-[#0b381b] mt-0.5 shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Email</div>
                                        <div class="text-xs sm:text-sm font-medium text-slate-800 mt-1">
                                            communications@nsc.edu.ph
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Connect With Us Social Icons -->
                            <div class="pt-4 border-t border-slate-200">
                                <div class="text-xs font-bold text-slate-900 mb-3">Connect With Us</div>
                                <div class="flex items-center space-x-2.5">
                                    <!-- Facebook -->
                                    <a href="#" aria-label="Facebook" class="w-9 h-9 rounded-lg bg-slate-100 hover:bg-[#0b381b] text-slate-800 hover:text-white flex items-center justify-center transition">
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                            <path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/>
                                        </svg>
                                    </a>
                                    <!-- YouTube -->
                                    <a href="#" aria-label="YouTube" class="w-9 h-9 rounded-lg bg-red-50 hover:bg-red-600 text-red-700 hover:text-white flex items-center justify-center transition">
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                            <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                                        </svg>
                                    </a>
                                    <!-- Website / Portal -->
                                    <a href="/" @click.prevent="activeTab = 'home'; window.scrollTo({top: 0, behavior: 'smooth'})" aria-label="NSC Portal" class="w-9 h-9 rounded-lg bg-emerald-50 hover:bg-[#0b381b] text-[#0b381b] hover:text-white flex items-center justify-center transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column (7 Cols): Floating White Inquiry Form Card -->
                        <div 
                            x-data="{ submitted: @js(session('contact_success') !== null), submitting: false, studentType: @js(old('student_type', 'college')), basicEducationStage: @js(old('basic_education_stage', '')) }"
                            class="lg:col-span-7 bg-white rounded-3xl border border-slate-200/90 shadow-xl shadow-slate-200/60 p-6 sm:p-8"
                        >
                            <!-- Confirmation Alert on Submit -->
                            <div x-show="submitted" x-cloak x-transition class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs text-[#0b381b] flex items-center justify-between">
                                <span class="font-semibold">{{ session('contact_success') }}</span>
                                <button type="button" @click="submitted = false" class="font-bold underline ml-4 cursor-pointer">Send another</button>
                            </div>

                            @if($errors->any())
                                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-xs text-red-800">
                                    <ul class="list-disc space-y-1 pl-5">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form
                                action="{{ route('contact-messages.store') }}"
                                method="POST"
                                @submit="submitting = true"
                                class="space-y-4"
                            >
                                @csrf
                                <input type="hidden" name="form_started_at" value="{{ $contactFormStartedAt }}">

                                <div class="absolute left-[-9999px]" aria-hidden="true">
                                    <label for="website">Website</label>
                                    <input
                                        id="website"
                                        type="text"
                                        name="website"
                                        tabindex="-1"
                                        autocomplete="off"
                                    >
                                </div>

                                <!-- Name -->
                                <div>
                                    <label class="block text-xs font-semibold text-slate-800 mb-1.5">Name</label>
                                    <input
                                        type="text"
                                        name="name"
                                        value="{{ old('name') }}"
                                        required
                                        placeholder="Enter your full name"
                                        class="w-full px-4 py-2.5 text-xs sm:text-sm text-slate-900 bg-white rounded-xl border border-slate-200 focus:outline-none focus:border-[#0b381b] focus:ring-2 focus:ring-[#0b381b]/15 transition"
                                    >
                                </div>

                                <!-- Email -->
                                <div>
                                    <label class="block text-xs font-semibold text-slate-800 mb-1.5">Email</label>
                                    <input
                                        type="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        required
                                        placeholder="Enter your email address"
                                        class="w-full px-4 py-2.5 text-xs sm:text-sm text-slate-900 bg-white rounded-xl border border-slate-200 focus:outline-none focus:border-[#0b381b] focus:ring-2 focus:ring-[#0b381b]/15 transition"
                                    >
                                </div>

                                <!-- Student Type -->
                                <div>
                                    <label class="block text-xs font-semibold text-slate-800 mb-1.5">Student Type</label>
                                    <select
                                        name="student_type"
                                        x-model="studentType"
                                        required
                                        class="w-full px-4 py-2.5 text-xs sm:text-sm text-slate-700 bg-white rounded-xl border border-slate-200 focus:outline-none focus:border-[#0b381b] focus:ring-2 focus:ring-[#0b381b]/15 transition"
                                    >
                                        <option value="college" @selected(old('student_type', 'college') === 'college')>College Student</option>
                                        <option value="basic_education" @selected(old('student_type') === 'basic_education')>Basic Education Student</option>
                                        <option value="prospective" @selected(old('student_type') === 'prospective')>Prospective Student / Guest</option>
                                    </select>
                                </div>

                                <!-- ID Number -->
                                <div>
                                    <label class="block text-xs font-semibold text-slate-800 mb-1.5">ID Number</label>
                                    <input
                                        type="text"
                                        name="id_number"
                                        value="{{ old('id_number') }}"
                                        placeholder="e.g. 2026-00123 or N/A"
                                        class="w-full px-4 py-2.5 text-xs sm:text-sm text-slate-900 bg-white rounded-xl border border-slate-200 focus:outline-none focus:border-[#0b381b] focus:ring-2 focus:ring-[#0b381b]/15 transition"
                                    >
                                </div>

                                <!-- College Year Level / Course -->
                                <div x-show="studentType === 'college'" x-cloak class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-800 mb-1.5">Year Level / Year Graduated</label>
                                        <input 
                                            type="text" 
                                            name="year_level"
                                            value="{{ old('year_level') }}"
                                            x-bind:disabled="studentType !== 'college'"
                                            placeholder="e.g. 1st Year, 2024, or N/A"
                                            class="w-full px-4 py-2.5 text-xs sm:text-sm text-slate-900 bg-white rounded-xl border border-slate-200 focus:outline-none focus:border-[#0b381b] focus:ring-2 focus:ring-[#0b381b]/15 transition"
                                        >
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-800 mb-1.5">Course</label>
                                        <select
                                            name="course"
                                            x-bind:disabled="studentType !== 'college'"
                                            class="w-full px-4 py-2.5 text-xs sm:text-sm text-slate-700 bg-white rounded-xl border border-slate-200 focus:outline-none focus:border-[#0b381b] focus:ring-2 focus:ring-[#0b381b]/15 transition"
                                        >
                                            <option value="">Select Course</option>
                                            @foreach($programs as $program)
                                                <option value="{{ $program->code }}" @selected(old('course') === $program->code)>{{ $program->code }} — {{ $program->title }}</option>
                                            @endforeach
                                            <option value="na" @selected(old('course') === 'na')>N/A</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Basic Education Stage / Level -->
                                <div x-show="studentType === 'basic_education'" x-cloak class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-800 mb-1.5">Basic Education Stage</label>
                                        <select
                                            name="basic_education_stage"
                                            x-model="basicEducationStage"
                                            x-bind:disabled="studentType !== 'basic_education'"
                                            required
                                            class="w-full px-4 py-2.5 text-xs sm:text-sm text-slate-700 bg-white rounded-xl border border-slate-200 focus:outline-none focus:border-[#0b381b] focus:ring-2 focus:ring-[#0b381b]/15 transition"
                                        >
                                            <option value="">Select Stage</option>
                                            @foreach(\App\Models\BasicEducationLevel::STAGES as $stage => $stageLabel)
                                                <option value="{{ $stage }}" @selected(old('basic_education_stage') === $stage)>{{ $stageLabel }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-800 mb-1.5">Grade / Year Level</label>
                                        @foreach(\App\Models\BasicEducationLevel::STAGES as $stage => $stageLabel)
                                            <select
                                                name="year_level"
                                                x-show="basicEducationStage === '{{ $stage }}'"
                                                x-bind:disabled="studentType !== 'basic_education' || basicEducationStage !== '{{ $stage }}'"
                                                x-cloak
                                                required
                                                class="w-full px-4 py-2.5 text-xs sm:text-sm text-slate-700 bg-white rounded-xl border border-slate-200 focus:outline-none focus:border-[#0b381b] focus:ring-2 focus:ring-[#0b381b]/15 transition"
                                            >
                                                <option value="">Select Level</option>
                                                @foreach($basicEducationLevels->where('stage', $stage) as $level)
                                                    <option value="{{ $level->name }}" @selected(old('year_level') === $level->name)>{{ $level->name }}</option>
                                                @endforeach
                                                <option value="N/A" @selected(old('year_level') === 'N/A')>N/A</option>
                                            </select>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Senior High Academic Track -->
                                <div x-show="studentType === 'basic_education' && basicEducationStage === 'senior_high'" x-cloak>
                                    <label class="block text-xs font-semibold text-slate-800 mb-1.5">Academic Track</label>
                                    <select
                                        name="course"
                                        x-bind:disabled="studentType !== 'basic_education' || basicEducationStage !== 'senior_high'"
                                        class="w-full px-4 py-2.5 text-xs sm:text-sm text-slate-700 bg-white rounded-xl border border-slate-200 focus:outline-none focus:border-[#0b381b] focus:ring-2 focus:ring-[#0b381b]/15 transition"
                                    >
                                        <option value="">Select Academic Track</option>
                                        @foreach(\App\Models\SeniorHighTrack::CATEGORIES as $category => $categoryLabel)
                                            <optgroup label="{{ $categoryLabel }}">
                                                @foreach($seniorHighTracks->where('category', $category) as $track)
                                                    <option value="{{ $track->name }}" @selected(old('course') === $track->name)>{{ $track->name }}</option>
                                                @endforeach
                                            </optgroup>
                                        @endforeach
                                        <option value="na" @selected(old('course') === 'na')>N/A</option>
                                    </select>
                                </div>

                                <!-- Office or Department Concerned -->
                                <div>
                                    <label class="block text-xs font-semibold text-slate-800 mb-1.5">Office or Department Concerned</label>
                                    <select name="subject" required class="w-full px-4 py-2.5 text-xs sm:text-sm text-slate-700 bg-white rounded-xl border-2 border-[#0b381b]/80 focus:outline-none focus:border-[#0b381b] focus:ring-2 focus:ring-[#0b381b]/15 transition">
                                        <option value="">Select Office/Department</option>
                                        <option value="admissions" @selected(old('subject') === 'admissions')>Admissions &amp; Scholarships Office</option>
                                        <option value="registrar" @selected(old('subject') === 'registrar')>Office of the College Registrar</option>
                                        <option value="accounting" @selected(old('subject') === 'accounting')>Accounting &amp; Cashier's Office</option>
                                        <option value="osa" @selected(old('subject') === 'osa')>Office of Student Affairs (OSA)</option>
                                        <option value="president" @selected(old('subject') === 'president')>Office of the President</option>
                                    </select>
                                </div>

                                <!-- Concern Textarea -->
                                <div>
                                    <label class="block text-xs font-semibold text-slate-800 mb-1.5">Concern</label>
                                    <textarea 
                                        rows="4" 
                                        name="message"
                                        required
                                        placeholder="Write your message, question, or concern here..."
                                        class="w-full px-4 py-3 text-xs sm:text-sm text-slate-900 bg-white rounded-xl border border-slate-200 focus:outline-none focus:border-[#0b381b] focus:ring-2 focus:ring-[#0b381b]/15 transition resize-y"
                                    >{{ old('message') }}</textarea>
                                </div>

                                <!-- Full-Width Pill Submit Button -->
                                <div class="pt-2">
                                    <button 
                                        type="submit" 
                                        x-bind:disabled="submitting"
                                        x-bind:class="submitting ? 'opacity-60 cursor-wait' : 'cursor-pointer'"
                                        class="w-full py-3.5 px-6 rounded-full bg-[#0b381b] hover:bg-emerald-900 text-white text-xs sm:text-sm font-bold tracking-wide shadow-md hover:shadow-lg transition"
                                    >
                                        Send Message
                                    </button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
                <!-- ========================================================= -->
                <!-- OFFICE DIRECTORY SECTION (3-Column Grid)                  -->
                <!-- ========================================================= -->
                <div class="mt-16 pt-14 border-t border-slate-200/80">
                    <!-- Section Header with Institutional Seal on Right -->
                    <div class="flex items-start justify-between gap-4 mb-10">
                        <div>
                            <div class="flex items-center space-x-2.5 text-[#0b381b] text-xs font-bold uppercase tracking-widest mb-2">
                                <span class="w-6 h-[2px] bg-[#0b381b] rounded-full"></span>
                                <span>Directory</span>
                            </div>
                            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                                Office <span class="font-serif text-[#0b381b]">Directory</span>
                            </h2>
                        </div>

                        <!-- School Seal / Crest (Swap src with your NSC logo path) -->
                        <img 
                            src="{{ asset('images/nsc-logo.png') }}" 
                            alt="Northern Samar Colleges Seal" 
                            class="w-12 h-12 sm:w-14 sm:h-14 object-contain shrink-0 opacity-90"
                        >
                    </div>

                    <!-- 3-Column Office Cards Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        
                        <!-- Card 1: Accounting Office -->
                        <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-2xs hover:shadow-md hover:border-[#0b381b]/30 transition">
                            <h3 class="text-base font-bold text-[#0b381b] pb-3.5 mb-4 border-b border-slate-100">
                                Accounting Office
                            </h3>
                            <div class="space-y-3 text-xs sm:text-sm text-slate-700">
                                <div class="flex items-center space-x-3">
                                    <span class="w-8 h-8 rounded-full bg-emerald-50/90 text-[#0b381b] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                    </span>
                                    <span>0908 885 4520</span>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <span class="w-8 h-8 rounded-full bg-emerald-50/90 text-[#0b381b] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </span>
                                    <a href="mailto:accounting@nsc.edu.ph" class="hover:text-[#0b381b] hover:underline break-all">accounting@nsc.edu.ph</a>
                                </div>
                            </div>
                        </div>

                        <!-- Card 2: Finance Office -->
                        <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-2xs hover:shadow-md hover:border-[#0b381b]/30 transition">
                            <h3 class="text-base font-bold text-[#0b381b] pb-3.5 mb-4 border-b border-slate-100">
                                Finance Office
                            </h3>
                            <div class="space-y-3 text-xs sm:text-sm text-slate-700">
                                <div class="flex items-center space-x-3">
                                    <span class="w-8 h-8 rounded-full bg-emerald-50/90 text-[#0b381b] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                    </span>
                                    <span>0908 885 3694</span>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <span class="w-8 h-8 rounded-full bg-emerald-50/90 text-[#0b381b] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </span>
                                    <a href="mailto:finance@nsc.edu.ph" class="hover:text-[#0b381b] hover:underline break-all">finance@nsc.edu.ph</a>
                                </div>
                            </div>
                        </div>

                        <!-- Card 3: Human Resources Office -->
                        <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-2xs hover:shadow-md hover:border-[#0b381b]/30 transition">
                            <h3 class="text-base font-bold text-[#0b381b] pb-3.5 mb-4 border-b border-slate-100">
                                Human Resources Office
                            </h3>
                            <div class="space-y-3 text-xs sm:text-sm text-slate-700">
                                <div class="flex items-center space-x-3">
                                    <span class="w-8 h-8 rounded-full bg-emerald-50/90 text-[#0b381b] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                    </span>
                                    <span>0955 620 6455</span>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <span class="w-8 h-8 rounded-full bg-emerald-50/90 text-[#0b381b] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </span>
                                    <a href="mailto:hr@nsc.edu.ph" class="hover:text-[#0b381b] hover:underline break-all">hr@nsc.edu.ph</a>
                                </div>
                            </div>
                        </div>

                        <!-- Card 4: Admissions & Marketing Office -->
                        <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-2xs hover:shadow-md hover:border-[#0b381b]/30 transition">
                            <h3 class="text-base font-bold text-[#0b381b] pb-3.5 mb-4 border-b border-slate-100">
                                Admissions &amp; Marketing Office
                            </h3>
                            <div class="space-y-3 text-xs sm:text-sm text-slate-700">
                                <div class="flex items-center space-x-3">
                                    <span class="w-8 h-8 rounded-full bg-emerald-50/90 text-[#0b381b] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                    </span>
                                    <span>0908 885 5380</span>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <span class="w-8 h-8 rounded-full bg-emerald-50/90 text-[#0b381b] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </span>
                                    <a href="mailto:admissions@nsc.edu.ph" class="hover:text-[#0b381b] hover:underline break-all">admissions@nsc.edu.ph</a>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <span class="w-8 h-8 rounded-full bg-emerald-50/90 text-[#0b381b] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </span>
                                    <a href="mailto:marketing@nsc.edu.ph" class="hover:text-[#0b381b] hover:underline break-all">marketing@nsc.edu.ph</a>
                                </div>
                            </div>
                        </div>

                        <!-- Card 5: OSAS and Guidance Office -->
                        <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-2xs hover:shadow-md hover:border-[#0b381b]/30 transition">
                            <h3 class="text-base font-bold text-[#0b381b] pb-3.5 mb-4 border-b border-slate-100">
                                OSAS and Guidance Office
                            </h3>
                            <div class="space-y-3 text-xs sm:text-sm text-slate-700">
                                <div class="flex items-center space-x-3">
                                    <span class="w-8 h-8 rounded-full bg-emerald-50/90 text-[#0b381b] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                    </span>
                                    <span>0908 885 6201</span>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <span class="w-8 h-8 rounded-full bg-emerald-50/90 text-[#0b381b] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </span>
                                    <a href="mailto:osas@nsc.edu.ph" class="hover:text-[#0b381b] hover:underline break-all">osas@nsc.edu.ph</a>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <span class="w-8 h-8 rounded-full bg-emerald-50/90 text-[#0b381b] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </span>
                                    <a href="mailto:guidance@nsc.edu.ph" class="hover:text-[#0b381b] hover:underline break-all">guidance@nsc.edu.ph</a>
                                </div>
                            </div>
                        </div>

                        <!-- Card 6: Registrar Office -->
                        <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-2xs hover:shadow-md hover:border-[#0b381b]/30 transition">
                            <h3 class="text-base font-bold text-[#0b381b] pb-3.5 mb-4 border-b border-slate-100">
                                Registrar Office
                            </h3>
                            <div class="space-y-3 text-xs sm:text-sm text-slate-700">
                                <div class="flex items-center space-x-3">
                                    <span class="w-8 h-8 rounded-full bg-emerald-50/90 text-[#0b381b] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                    </span>
                                    <span>0908 885 3687</span>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <span class="w-8 h-8 rounded-full bg-emerald-50/90 text-[#0b381b] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </span>
                                    <a href="mailto:registrar@nsc.edu.ph" class="hover:text-[#0b381b] hover:underline break-all">registrar@nsc.edu.ph</a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================================= -->