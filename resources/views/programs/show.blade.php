<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $detail->title }} — Northern Samar Colleges</title>
    @include('components.theme-init')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    @php
        $resolveProgramImage = static function (?string $path, string $fallback): string {
            if (!$path) {
                return asset($fallback);
            }

            if (\Illuminate\Support\Str::startsWith($path, ['http://', 'https://'])) {
                $extension = strtolower(pathinfo((string) parse_url($path, PHP_URL_PATH), PATHINFO_EXTENSION));

                return in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif'], true)
                    ? $path
                    : asset($fallback);
            }

            $exists = \Illuminate\Support\Str::startsWith($path, 'storage/')
                ? \Illuminate\Support\Facades\Storage::disk('public')->exists(\Illuminate\Support\Str::after($path, 'storage/'))
                : \Illuminate\Support\Facades\File::exists(public_path($path));

            return $exists ? asset($path) : asset($fallback);
        };
        $bannerSrc = $resolveProgramImage($detail->banner_image, 'images/nsc-people.jpg');
        $headPhotoSrc = $resolveProgramImage($detail->head_photo, 'images/placeholder.png');
    @endphp

    <!-- Top Return Bar -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-14 flex items-center justify-between gap-4">
            <a href="{{ url('/?tab=academics-programs') }}" class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-[#0b381b] hover:text-emerald-900 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
                <span>Back to Programs</span>
            </a>

            <div class="flex items-center gap-3">
                <span class="text-xs font-extrabold uppercase tracking-widest text-slate-500">
                    {{ $detail->code }}
                </span>
                @include('components.theme-toggle')
            </div>
        </div>
    </header>

    <!-- 1. Hero Banner -->
    <section class="relative h-64 sm:h-72 bg-[#0b381b] overflow-hidden flex items-center">
        <img
            src="{{ $bannerSrc }}"
            alt="{{ $detail->title }}"
            onerror="this.onerror=null;this.src='{{ asset('images/nsc-people.jpg') }}'"
            class="absolute inset-0 w-full h-full object-cover opacity-35"
        >
        <div class="absolute inset-0 bg-gradient-to-r from-[#062110]/95 via-[#0b381b]/80 to-[#062110]/60"></div>

        <div class="relative z-10 max-w-6xl mx-auto w-full px-4 sm:px-6 lg:px-8 text-white space-y-2">
            <span class="inline-block text-[11px] font-bold uppercase tracking-widest text-amber-300">
                Academic Program &bull; {{ $detail->code }}
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                {{ $detail->title }}
            </h1>
            @if($detail->banner_subtitle)
                <p class="text-xs sm:text-base text-slate-200 max-w-2xl leading-relaxed">
                    {{ $detail->banner_subtitle }}
                </p>
            @endif
        </div>
    </section>

    <!-- Main Content Container -->
    <main
        x-data="{
            openKeys: ['prog-0'],
            toggleKey(key) {
                if (this.openKeys.includes(key)) {
                    this.openKeys = this.openKeys.filter(k => k !== key);
                } else {
                    this.openKeys.push(key);
                }
            },
            isOpen(key) {
                return this.openKeys.includes(key);
            }
        }"
        class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-14"
    >
        <!-- 2. Program Overview + Majors Callout (Left) & Program Head Card (Right) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
            <!-- Left Column -->
            <div class="lg:col-span-8 space-y-6">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    {{ $detail->title }}
                </h2>

                <p class="text-sm sm:text-base text-slate-600 leading-relaxed whitespace-pre-line">
                    {{ $detail->overview }}
                </p>

                @if(is_array($detail->majors) && count($detail->majors) > 0)
                    <div class="rounded-xl border border-slate-200 border-l-4 border-l-[#0b381b] bg-slate-50/90 p-5 sm:p-6 space-y-3 shadow-2xs">
                        <h3 class="text-xs sm:text-sm font-extrabold uppercase tracking-wide text-slate-900">
                            {{ $detail->majors_callout_title ?: 'NORTHERN SAMAR COLLEGES OFFERS THE FOLLOWING MAJORS UNDER THIS PROGRAM:' }}
                        </h3>
                        <ul class="space-y-1.5 text-sm">
                            @foreach($detail->majors as $mIdx => $major)
                                <li>
                                    <a
                                        href="#major-{{ $mIdx }}"
                                        class="inline-flex items-center gap-2 font-semibold text-[#0b381b] hover:underline"
                                    >
                                        <span class="text-[#0b381b]">&bull;</span>
                                        <span>{{ $major['title'] ?? 'Specialization' }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <!-- Right Column: Program Head & Contact Card -->
            <div class="lg:col-span-4">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-md space-y-5">
                    <div class="aspect-square w-full rounded-xl bg-slate-100 overflow-hidden">
                        <img src="{{ $headPhotoSrc }}" alt="{{ $detail->head_name ?: 'NSC program head' }}" onerror="this.onerror=null;this.src='{{ asset('images/placeholder.png') }}'" class="w-full h-full object-cover">
                    </div>

                    <div>
                        <h3 class="text-base font-extrabold uppercase tracking-wide text-[#0b381b]">
                            {{ $detail->head_name ?: 'Program Head' }}
                        </h3>
                        @if($detail->head_role)
                            <p class="text-xs text-slate-500 mt-0.5">{{ $detail->head_role }}</p>
                        @endif
                    </div>

                    @if($detail->contact_email || $detail->contact_phone || $detail->contact_location)
                        <div class="border-t border-slate-200 pt-4 space-y-2.5 text-xs sm:text-sm">
                            <h4 class="text-sm font-extrabold text-slate-900">Program Contact Information</h4>

                            @if($detail->contact_email)
                                <div class="flex items-start gap-2">
                                    <span class="text-slate-400 shrink-0">Email:</span>
                                    <a href="mailto:{{ $detail->contact_email }}" class="font-medium text-slate-800 hover:text-[#0b381b] break-all">
                                        {{ $detail->contact_email }}
                                    </a>
                                </div>
                            @endif

                            @if($detail->contact_phone)
                                <div class="flex items-start gap-2">
                                    <span class="text-slate-400 shrink-0">Phone:</span>
                                    <a href="tel:{{ preg_replace('/[^+\d]/', '', $detail->contact_phone) }}" class="font-medium text-slate-800 hover:text-[#0b381b]">
                                        {{ $detail->contact_phone }}
                                    </a>
                                </div>
                            @endif

                            @if($detail->contact_location)
                                <div class="flex items-start gap-2">
                                    <span class="text-slate-400 shrink-0">Location:</span>
                                    <span class="font-medium text-slate-800">{{ $detail->contact_location }}</span>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- 3. Program Details Accordion Section -->
        @if(is_array($detail->program_faqs) && count($detail->program_faqs) > 0)
            <section class="space-y-4">
                <div class="border-b border-slate-200 pb-2.5">
                    <h2 class="text-xl sm:text-2xl font-extrabold text-[#0b381b]">
                        Program Details &amp; Frequently Asked Questions
                    </h2>
                </div>

                <div class="space-y-3">
                    @foreach($detail->program_faqs as $fIdx => $faq)
                        @php $faqKey = 'prog-' . $fIdx; @endphp
                        <div class="rounded-xl border border-slate-200 bg-white shadow-2xs overflow-hidden">
                            <button
                                type="button"
                                @click="toggleKey('{{ $faqKey }}')"
                                class="w-full px-5 py-4 bg-slate-50/80 hover:bg-slate-100/80 flex items-center gap-3.5 text-left transition cursor-pointer"
                            >
                                <span class="text-base font-bold text-[#0b381b] w-4 text-center shrink-0 select-none" x-text="isOpen('{{ $faqKey }}') ? '−' : '+'"></span>
                                <span class="text-xs sm:text-sm font-extrabold uppercase tracking-wide text-slate-900">
                                    {{ $faq['question'] ?? '' }}
                                </span>
                            </button>
                            <div
                                x-show="isOpen('{{ $faqKey }}')"
                                x-cloak
                                class="px-6 py-4 border-t border-slate-200 text-xs sm:text-sm text-slate-600 leading-relaxed bg-white whitespace-pre-line"
                            >
                                {{ $faq['answer'] ?? '' }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- 4. Majors and Specializations -->
        @if(is_array($detail->majors) && count($detail->majors) > 0)
            <section class="space-y-6">
                <div class="border-b border-slate-200 pb-2.5">
                    <h2 class="text-xl sm:text-2xl font-extrabold text-[#0b381b]">Majors and Specializations</h2>
                </div>

                @foreach($detail->majors as $mIdx => $major)
                    <section id="major-{{ $mIdx }}" class="space-y-4 scroll-mt-20">
                        <div class="border-b border-slate-200 pb-2.5">
                            <h3 class="text-lg sm:text-xl font-extrabold text-[#0b381b]">
                                {{ $major['title'] ?? '' }}
                            </h3>
                        </div>

                        @if(!empty($major['description']))
                            <p class="text-sm sm:text-base text-slate-600 leading-relaxed whitespace-pre-line">
                                {{ $major['description'] }}
                            </p>
                        @endif

                        @if(!empty($major['faqs']) && is_array($major['faqs']))
                            <div class="space-y-3 pt-1">
                                @foreach($major['faqs'] as $mfIdx => $mFaq)
                                    @php $mFaqKey = 'major-' . $mIdx . '-' . $mfIdx; @endphp
                                    <div class="rounded-xl border border-slate-200 bg-white shadow-2xs overflow-hidden">
                                        <button
                                            type="button"
                                            @click="toggleKey('{{ $mFaqKey }}')"
                                            class="w-full px-5 py-4 bg-slate-50/80 hover:bg-slate-100/80 flex items-center gap-3.5 text-left transition cursor-pointer"
                                        >
                                            <span class="text-base font-bold text-[#0b381b] w-4 text-center shrink-0 select-none" x-text="isOpen('{{ $mFaqKey }}') ? '−' : '+'"></span>
                                            <span class="text-xs sm:text-sm font-extrabold uppercase tracking-wide text-slate-900">
                                                {{ $mFaq['question'] ?? '' }}
                                            </span>
                                        </button>
                                        <div
                                            x-show="isOpen('{{ $mFaqKey }}')"
                                            x-cloak
                                            class="space-y-3 px-6 py-4 border-t border-slate-200 text-xs sm:text-sm text-slate-600 leading-relaxed bg-white"
                                        >
                                            @php
                                                $faqIntro = $mFaq['intro'] ?? null;
                                                if (!is_string($faqIntro) || trim($faqIntro) === '') {
                                                    $faqIntro = $mFaq['answer'] ?? '';
                                                }
                                                $faqBullets = $mFaq['bullets'] ?? [];
                                            @endphp

                                            @if(is_string($faqIntro) && trim($faqIntro) !== '')
                                                <p class="whitespace-pre-line">{{ $faqIntro }}</p>
                                            @endif

                                            @if(is_array($faqBullets) && count($faqBullets) > 0)
                                                <ul class="list-disc space-y-1.5 pl-5">
                                                    @foreach($faqBullets as $bullet)
                                                        @if(is_string($bullet) && trim($bullet) !== '')
                                                            <li>{{ $bullet }}</li>
                                                        @endif
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </section>
                @endforeach
            </section>
        @endif

        <!-- 5. Program Updates Cards Grid -->
        @if(is_array($detail->updates) && count($detail->updates) > 0)
            <section class="space-y-5">
                <div class="border-b border-slate-200 pb-2.5">
                    <h2 class="text-xl sm:text-2xl font-extrabold text-[#0b381b]">
                        Program Updates &amp; Announcements
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
                    @foreach($detail->updates as $upd)
                        @php $updImg = $resolveProgramImage($upd['image'] ?? null, 'images/placeholder.png'); @endphp
                        <article class="rounded-2xl border border-slate-200 bg-white shadow-md overflow-hidden flex flex-col">
                            <!-- Top Media Frame -->
                            <div class="h-48 bg-slate-950 flex items-center justify-center text-white overflow-hidden">
                                <img src="{{ $updImg }}" alt="{{ $upd['title'] ?? 'Program update' }}" onerror="this.onerror=null;this.src='{{ asset('images/placeholder.png') }}'" class="w-full h-full object-cover">
                            </div>

                            <!-- Card Body -->
                            <div class="p-6 flex-1 flex flex-col justify-between space-y-3">
                                <div class="space-y-2.5">
                                    @if(!empty($upd['badge']))
                                        <span class="inline-block px-3 py-0.5 rounded-full bg-amber-300 text-slate-900 text-[11px] font-bold">
                                            {{ $upd['badge'] }}
                                        </span>
                                    @endif

                                    <h3 class="text-lg font-extrabold text-slate-900 leading-snug">
                                        {{ $upd['title'] ?? '' }}
                                    </h3>

                                    <div class="flex flex-wrap items-center gap-3 text-[11px] text-slate-400">
                                        @if(!empty($upd['author']))
                                            <span>by: {{ $upd['author'] }}</span>
                                        @endif
                                        @if(!empty($upd['date']))
                                            <span>{{ $upd['date'] }}</span>
                                        @endif
                                    </div>

                                    @if(!empty($upd['excerpt']))
                                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed pt-1">
                                            {{ $upd['excerpt'] }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </main>

</body>
</html>