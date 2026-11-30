<!-- TAB 1: HOME (DEFAULT LANDING PAGE)                        -->
        <!-- ========================================================= -->
        <div x-show="activeTab === 'home'" x-transition.opacity.duration.300ms>
            <!-- Full-Width Sliding Banner Hero Section -->
            <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 pt-4 sm:pt-6">
                <div 
                    x-data="{ 
                        activeSlide: 0, 
                        slides: [
                            '{{ asset('images/founding-pic.jpg') }}',
                            '{{ asset('images/graduation-pic.jpg') }}',
                            '{{ asset('images/nsc-people.jpg') }}'
                        ],
                        init() {
                            setInterval(() => {
                                this.activeSlide = (this.activeSlide + 1) % this.slides.length;
                            }, 5000);
                        }
                    }" 
                    class="relative w-full h-[280px] sm:h-[380px] lg:h-[450px] rounded-xl sm:rounded-2xl overflow-hidden shadow-md"
                >
                    <template x-for="(slide, index) in slides" :key="index">
                        <div 
                            x-show="activeSlide === index" 
                            x-transition:enter="transition-opacity duration-1000 ease-in-out"
                            x-transition:enter-start="opacity-0"
                            x-transition:enter-end="opacity-100"
                            x-transition:leave="transition-opacity duration-1000 ease-in-out"
                            x-transition:leave-start="opacity-100"
                            x-transition:leave-end="opacity-0"
                            class="absolute inset-0 w-full h-full"
                        >
                            <img :src="slide" alt="Campus Banner" class="w-full h-full object-cover">
                        </div>
                    </template>

                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-black/20 pointer-events-none"></div>

                    <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-4 sm:px-6 z-10">
                        <span class="inline-block px-3 py-1 mb-2 sm:mb-3 text-[10px] sm:text-xs font-semibold tracking-wider text-emerald-200 uppercase bg-emerald-900/80 rounded-full border border-emerald-700/50">
                            System Online
                        </span>
                        <h1 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight mb-2 sm:mb-4 drop-shadow-md">
                            Welcome to <span class="text-amber-300">NSC-SMS</span>
                        </h1>
                        <p class="max-w-xl sm:max-w-2xl mx-auto text-xs sm:text-sm lg:text-base text-slate-200 mb-6 sm:mb-8 drop-shadow px-2">
                            A clean, fast, and responsive management platform powered by Laravel and Tailwind CSS.
                        </p>
                        <div class="flex flex-col sm:flex-row justify-center gap-3 sm:gap-4 w-full sm:w-auto px-6 sm:px-0">
                            <a href="#programs" @click.prevent="activeTab = 'academics-programs'; window.scrollTo({top: 0, behavior: 'smooth'})" class="px-5 py-2.5 text-xs sm:text-sm font-medium text-white bg-[#0b381b] border border-emerald-600 rounded-lg shadow hover:bg-emerald-900 transition">
                                Explore Programs
                            </a>
                            <a href="#admissions" @click.prevent="activeTab = 'admissions-enrollment'; window.scrollTo({top: 0, behavior: 'smooth'})" class="px-5 py-2.5 text-xs sm:text-sm font-medium text-slate-900 bg-white rounded-lg shadow hover:bg-slate-100 transition">
                                Admissions Info
                            </a>
                        </div>
                    </div>

                    <div class="absolute bottom-3 sm:bottom-4 left-0 right-0 flex justify-center space-x-2 z-20">
                        <template x-for="(slide, index) in slides" :key="index">
                            <button 
                                @click="activeSlide = index" 
                                :class="activeSlide === index ? 'bg-amber-400 w-5 sm:w-6' : 'bg-white/50 w-2 sm:w-2.5'"
                                class="h-2 sm:h-2.5 rounded-full transition-all duration-300"
                            ></button>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Centered Big Font Motto Text -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 sm:pt-14 pb-4 text-center">
                <h2 class="text-lg sm:text-2xl lg:text-4xl font-serif font-bold text-[#0b381b] tracking-wider px-2">
                    Educate &bull; Innovate &bull; Serve &bull; Excel
                </h2>
                <div class="w-24 sm:w-40 h-1 bg-amber-400 mx-auto mt-3 rounded-full"></div>
            </div>

            <!-- Our History Section (Summary & Philosophy) -->
            <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-12">
                <!-- Top Row: History Summary & Overlapping Circular Photos -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                    <div class="lg:col-span-6 space-y-6">
                        <div>
                            <div class="flex items-center space-x-2.5 text-[#0b381b] text-xs font-bold uppercase tracking-widest mb-2">
                                <span class="w-6 h-[2px] bg-[#0b381b] rounded-full"></span>
                                <span>Our History &bull; Est. 1949</span>
                            </div>
                            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                                Northern Samar <br>
                                <span class="font-serif italic font-normal text-[#0b381b]">Colleges</span>
                            </h2>
                        </div>

                        <div class="border-l-4 border-[#0b381b] pl-4 sm:pl-6 space-y-4 text-sm sm:text-base text-slate-600 leading-relaxed">
                            <p>
                                Established in <strong class="text-[#0b381b] font-semibold">1949</strong> and incorporated in <strong class="text-[#0b381b] font-semibold">1950</strong> as an accessible school for Catarman townsfolk, <strong class="text-slate-900 font-semibold">Northern Samar Colleges</strong> began as a secondary and teacher-training institution before operating as <strong class="text-slate-900 font-semibold">Northern Samar Academy (NSA)</strong> with high school and short-term vocational courses.
                            </p>
                            <p>
                                On its 50th anniversary in <strong class="text-[#0b381b] font-semibold">SY 2000</strong>, it became a non-stock corporation expanding into basic education, TESDA technical-vocational courses, and collegiate programs—later moving college classes to <strong class="text-slate-900 font-semibold">Brgy. Dalakit</strong> in <strong class="text-[#0b381b] font-semibold">2018</strong> while keeping Basic Education in <strong class="text-slate-900 font-semibold">Brgy. J. P. Rizal</strong>.
                            </p>
                        </div>

                        <div class="pt-1">
                            <button 
                                type="button"
                                @click="activeTab = 'about-history'; window.scrollTo({top: 0, behavior: 'smooth'})" 
                                class="inline-flex items-center text-xs sm:text-sm font-bold text-[#0b381b] hover:text-emerald-800 transition cursor-pointer"
                            >
                                Explore Full History &amp; Heritage &rarr;
                            </button>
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

                <!-- Bottom Row: Compact Educational Philosophy Summary -->
                <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-xs">
                    <div class="mb-5">
                        <div class="flex items-center space-x-2 text-[#0b381b] text-xs font-bold uppercase tracking-widest mb-1.5">
                            <span class="w-5 h-[2px] bg-[#0b381b] rounded-full"></span>
                            <span>Philosophy</span>
                        </div>
                        <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900">
                            Educational <span class="font-serif text-[#0b381b]">Philosophy</span>
                        </h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        <div class="p-4 rounded-xl bg-slate-50/80 border border-slate-100 hover:scale-[1.03] hover:shadow-2xl transition-all duration-300">
                            <strong class="block text-slate-900 font-semibold mb-1">Holistic &amp; Lifelong Growth</strong>
                            Develops the total person and nurtures creative, critical thinkers and lifelong learners.
                        </div>

                        <div class="p-4 rounded-xl bg-slate-50/80 border border-slate-100 hover:scale-[1.03] hover:shadow-2xl transition-all duration-300">
                            <strong class="block text-slate-900 font-semibold mb-1">Family &amp; Moral Character</strong>
                            Partners with families to form competent, enterprising individuals who make morally upright choices.
                        </div>

                        <div class="p-4 rounded-xl bg-slate-50/80 border border-slate-100 hover:scale-[1.03] hover:shadow-2xl transition-all duration-300 md:col-span-2 lg:col-span-1">
                            <strong class="block text-slate-900 font-semibold mb-1">Community Upliftment</strong>
                            Responds to community needs to help uplift society's moral, cultural, and material well-being.
                        </div>
                    </div>
                </div>
            </section>

            <!-- Programs Offered Section (DYNAMIC DATABASE LOOP) -->
            <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16" x-data="{ 
                scrollLeft() { this.$refs.slider.scrollBy({ left: -340, behavior: 'smooth' }); },
                scrollRight() { this.$refs.slider.scrollBy({ left: 340, behavior: 'smooth' }); }
            }">
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-8">
                    <div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-emerald-100 text-[#0b381b] mb-3">
                            <span class="w-1.5 h-1.5 mr-1.5 bg-[#0b381b] rounded-full"></span>
                            Academic Excellence
                        </span>
                        <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                            Programs Offered
                        </h2>
                        <p class="text-sm sm:text-base text-slate-600 mt-2 max-w-xl">
                            Discover our academic programs designed to prepare students for meaningful careers and lifelong learning.
                        </p>
                    </div>

                    <div class="flex items-center space-x-4 mt-4 md:mt-0">
                        <a href="#programs" @click.prevent="activeTab = 'academics-programs'; window.scrollTo({top: 0, behavior: 'smooth'})" class="hidden sm:inline-flex items-center text-sm font-semibold text-[#0b381b] hover:text-emerald-800 transition mr-2">
                            Explore All Programs <span class="ml-1.5">&rarr;</span>
                        </a>
                        <div class="flex space-x-2">
                            <button @click="scrollLeft()" class="w-10 h-10 rounded-full border border-slate-300 flex items-center justify-center bg-white hover:bg-slate-100 text-slate-700 transition shadow-xs focus:outline-hidden">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                            </button>
                            <button @click="scrollRight()" class="w-10 h-10 rounded-full border border-slate-300 flex items-center justify-center bg-white hover:bg-slate-100 text-slate-700 transition shadow-xs focus:outline-hidden">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Horizontal Scrollable Container Loop (Added py-4 so hover shadow/scale isn't clipped) -->
                <div x-ref="slider" class="flex gap-6 overflow-x-auto no-scrollbar scroll-smooth snap-x snap-mandatory py-4 px-1">
                    @foreach($programs as $program)
                    <div class="program-card shrink-0 w-[85%] sm:w-[320px] lg:w-[350px] snap-start relative h-[420px] rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl hover:shadow-emerald-950/30 transition-all duration-300 ease-out hover:scale-[1.03] hover:-translate-y-1 group flex flex-col justify-end p-6 bg-slate-900">
                        <img src="{{ asset($program->image_path) }}" alt="{{ $program->code }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500 opacity-70">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent"></div>
                        <div class="relative z-10">
                            <span class="inline-block px-2.5 py-1 mb-3 text-[10px] font-bold tracking-wider text-white uppercase bg-black/40 backdrop-blur-md rounded-md border border-white/20">
                                {{ $program->code }}
                            </span>
                            <h3 class="text-xl font-bold text-white mb-2 leading-snug">{{ $program->title }}</h3>
                            <p class="text-xs text-slate-200 mb-4 line-clamp-3">{{ $program->description }}</p>
                            <a href="#programs" @click.prevent="activeTab = 'academics-programs'; window.scrollTo({top: 0, behavior: 'smooth'})" class="inline-flex items-center text-xs font-semibold text-amber-300 hover:text-white transition">
                                Explore Program &rarr;
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </section>

            <!-- Campus Stats Highlights Section -->
            <section class="relative w-full py-16 sm:py-20 my-6 overflow-hidden">
                <!-- Background Campus Photo -->
                <img 
                    src="{{ asset('images/nsc-people.jpg') }}" 
                    alt="Northern Samar Colleges Campus Life" 
                    class="absolute inset-0 w-full h-full object-cover object-center"
                >

                <!-- Equal Top & Bottom Fade (Subtle / Lessened) -->
                <div class="absolute inset-0 bg-gradient-to-b from-slate-50/85 via-slate-900/15 to-slate-50/85 pointer-events-none"></div>

                <!-- 4 Metric Cards -->
                <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6">
                        
                        <!-- Stat 1 -->
                        <div class="bg-white/80 backdrop-blur-md border border-white/70 rounded-2xl p-6 sm:p-7 shadow-lg hover:bg-white/90 transition">
                            <div class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                                1,500+
                            </div>
                            <div class="text-xs font-bold uppercase tracking-wider text-slate-600 mt-1.5">
                                Students
                            </div>
                        </div>

                        <!-- Stat 2 -->
                        <div class="bg-white/80 backdrop-blur-md border border-white/70 rounded-2xl p-6 sm:p-7 shadow-lg hover:bg-white/90 transition">
                            <div class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                                70+
                            </div>
                            <div class="text-xs font-bold uppercase tracking-wider text-slate-600 mt-1.5">
                                Faculty &amp; Staff
                            </div>
                        </div>

                        <!-- Stat 3 -->
                        <div class="bg-white/80 backdrop-blur-md border border-white/70 rounded-2xl p-6 sm:p-7 shadow-lg hover:bg-white/90 transition">
                            <div class="text-3xl sm:text-4xl font-extrabold text-[#0b381b] tracking-tight">
                                15
                            </div>
                            <div class="text-xs font-bold uppercase tracking-wider text-slate-600 mt-1.5">
                                Academic Programs
                            </div>
                        </div>

                        <!-- Stat 4 -->
                        <div class="bg-white/80 backdrop-blur-md border border-white/70 rounded-2xl p-6 sm:p-7 shadow-lg hover:bg-white/90 transition">
                            <div class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                                35
                            </div>
                            <div class="text-xs font-bold uppercase tracking-wider text-slate-600 mt-1.5">
                                Years of Excellence
                            </div>
                        </div>

                    </div>
                </div>
            </section>

            <!-- News & Events Section (DYNAMIC DATABASE LOOP) -->
            <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-10">
                    <div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-900 mb-3">
                            <span class="w-1.5 h-1.5 mr-1.5 bg-amber-600 rounded-full"></span>
                            Stay Updated
                        </span>
                        <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                            News & Events
                        </h2>
                        <p class="text-sm sm:text-base text-slate-600 mt-2 max-w-xl">
                            Discover the latest announcements, activities, and stories from Northern Samar Colleges.
                        </p>
                    </div>
                    <div class="mt-4 md:mt-0">
                        <a href="#news" @click.prevent="activeTab = 'more-news'; window.scrollTo({top: 0, behavior: 'smooth'})" class="inline-flex items-center text-sm font-semibold text-[#0b381b] hover:text-emerald-800 transition">
                            View Newsroom <span class="ml-1.5">&rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    @if(isset($featuredNews))
                    <div class="lg:col-span-7 relative h-[400px] sm:h-[480px] rounded-2xl overflow-hidden shadow-lg group flex flex-col justify-end p-6 sm:p-8 bg-slate-900">
                        <img src="{{ asset($featuredNews->image_path) }}" alt="Featured News" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500 opacity-80">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-black/10"></div>
                        
                        <div class="relative z-10">
                            <span class="inline-block px-3 py-1 mb-3 text-xs font-bold tracking-wider text-white uppercase bg-emerald-700/90 rounded-md">
                                {{ $featuredNews->category }}
                            </span>
                            <h3 class="text-2xl sm:text-3xl font-bold text-white mb-3 leading-snug">
                                {{ $featuredNews->title }}
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-200 mb-4 line-clamp-2">
                                {{ $featuredNews->excerpt }}
                            </p>
                            <div class="flex items-center text-xs text-slate-300 space-x-2">
                                <span>🕒 {{ \Carbon\Carbon::parse($featuredNews->published_date)->format('F j, Y') }}</span>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="lg:col-span-5 flex flex-col gap-4 max-h-[480px] overflow-y-auto pr-2 no-scrollbar">
                        @foreach($newsList as $news)
                        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs flex flex-col sm:flex-row gap-4 items-center hover:shadow-md transition">
                            <img src="{{ asset($news->image_path) }}" alt="News Thumbnail" class="w-full sm:w-28 h-24 object-cover rounded-lg shrink-0">
                            <div class="flex flex-col justify-between w-full">
                                <div class="flex items-center justify-between text-[11px] text-slate-500 mb-1">
                                    <span class="bg-emerald-50 text-emerald-800 font-semibold px-2 py-0.5 rounded">{{ $news->category }}</span>
                                    <span>{{ \Carbon\Carbon::parse($news->published_date)->format('M j, Y') }}</span>
                                </div>
                                <h4 class="text-sm font-bold text-slate-900 line-clamp-2 mb-1 hover:text-[#0b381b]">
                                    <a href="#news" @click.prevent="activeTab = 'more-news'; window.scrollTo({top: 0, behavior: 'smooth'})">{{ $news->title }}</a>
                                </h4>
                                <a href="#news" @click.prevent="activeTab = 'more-news'; window.scrollTo({top: 0, behavior: 'smooth'})" class="text-xs font-semibold text-[#0b381b] hover:underline mt-1">Read more &rarr;</a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- Extra Section -->
            <section id="about" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
                <div class="bg-[#0b381b] rounded-2xl p-6 sm:p-12 text-white text-center">
                    <h2 class="text-xl sm:text-2xl lg:text-3xl font-bold mb-3 sm:mb-4">Built for Speed & Scalability</h2>
                    <p class="max-w-xl mx-auto text-xs sm:text-sm lg:text-base text-emerald-100 mb-6">
                        Scroll up and down to see the header and footer work seamlessly together.
                    </p>
                    <a href="#home" @click.prevent="window.scrollTo({top: 0, behavior: 'smooth'})" class="inline-block px-5 py-2.5 text-xs sm:text-sm font-semibold text-[#0b381b] bg-white rounded-lg hover:bg-emerald-50 transition">
                        Back to Top
                    </a>
                </div>
            </section>
        </div>

       <!-- ========================================================= -->