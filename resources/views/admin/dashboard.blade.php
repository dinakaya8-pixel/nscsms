<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NSC-SMS | Admin Dashboard</title>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased pb-20" x-data="{ activeSection: 'programs' }">
    <header class="bg-[#0b381b] text-white shadow">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <div class="flex items-center space-x-3">
                <span class="text-lg font-bold tracking-wide">NSC-SMS</span>
                <span class="rounded bg-amber-400 px-2 py-0.5 text-xs font-bold text-slate-900">Admin Dashboard</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="hidden text-xs text-emerald-100 sm:inline">{{ auth()->user()->name }}</span>
                <a href="/" target="_blank" class="rounded-lg bg-white px-4 py-2 text-xs font-semibold text-[#0b381b] transition hover:bg-emerald-50 sm:text-sm">
                    View Landing Page
                </a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="rounded-lg border border-white/40 px-4 py-2 text-xs font-semibold text-white transition hover:bg-white/10 sm:text-sm">
                        Log out
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 pt-8 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-6 rounded-xl border border-emerald-400 bg-emerald-100 px-4 py-3 text-sm font-medium text-emerald-900">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 rounded-xl border border-red-400 bg-red-100 px-4 py-3 text-sm text-red-900">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mb-8 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="mb-5">
                <h1 class="text-2xl font-bold text-slate-900">Landing Page Content</h1>
                <p class="mt-1 text-sm text-slate-600">Choose a domain and section to manage its public-facing content.</p>
            </div>

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
                <div class="rounded-xl border border-slate-200 p-4">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-[#0b381b]">Hero / News</h2>
                    <button type="button" @click="activeSection = 'news'" class="mt-3 w-full rounded-lg bg-slate-100 px-3 py-2 text-left text-sm font-semibold hover:bg-emerald-50">
                        News &amp; Events
                    </button>
                </div>

                <div class="rounded-xl border border-slate-200 p-4">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-[#0b381b]">Academics</h2>
                    <div class="mt-3 grid gap-2">
                        <button type="button" @click="activeSection = 'programs'" class="rounded-lg bg-slate-100 px-3 py-2 text-left text-sm font-semibold hover:bg-emerald-50">Programs</button>
                        <button type="button" @click="activeSection = 'course-guide'" class="rounded-lg bg-slate-100 px-3 py-2 text-left text-sm font-semibold hover:bg-emerald-50">Course Guide</button>
                        <button type="button" @click="activeSection = 'program-details'" class="rounded-lg bg-slate-100 px-3 py-2 text-left text-sm font-semibold hover:bg-emerald-50">Program Pages</button>
                        <button type="button" @click="activeSection = 'basic-education'" class="rounded-lg bg-slate-100 px-3 py-2 text-left text-sm font-semibold hover:bg-emerald-50">Basic Education</button>
                    </div>
                </div>

                <div class="rounded-xl border border-slate-200 p-4">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-[#0b381b]">About</h2>
                    <div class="mt-3 grid gap-2">
                        <button type="button" @click="activeSection = 'board'" class="rounded-lg bg-slate-100 px-3 py-2 text-left text-sm font-semibold hover:bg-emerald-50">Board &amp; Administration</button>
                        <button type="button" @click="activeSection = 'accreditations'" class="rounded-lg bg-slate-100 px-3 py-2 text-left text-sm font-semibold hover:bg-emerald-50">Accreditations</button>
                        <button type="button" @click="activeSection = 'offices'" class="rounded-lg bg-slate-100 px-3 py-2 text-left text-sm font-semibold hover:bg-emerald-50">Office Directory</button>
                        <button type="button" @click="activeSection = 'facilities'" class="rounded-lg bg-slate-100 px-3 py-2 text-left text-sm font-semibold hover:bg-emerald-50">Facilities</button>
                    </div>
                </div>

                <div class="rounded-xl border border-slate-200 p-4">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-[#0b381b]">Admissions</h2>
                    <div class="mt-3 grid gap-2">
                        <button type="button" @click="activeSection = 'enrollment-steps'" class="rounded-lg bg-slate-100 px-3 py-2 text-left text-sm font-semibold hover:bg-emerald-50">Enrollment Steps</button>
                        <button type="button" @click="activeSection = 'enrollment-requirements'" class="rounded-lg bg-slate-100 px-3 py-2 text-left text-sm font-semibold hover:bg-emerald-50">Requirements</button>
                        <button type="button" @click="activeSection = 'enrollment-faqs'" class="rounded-lg bg-slate-100 px-3 py-2 text-left text-sm font-semibold hover:bg-emerald-50">FAQs</button>
                        <button type="button" @click="activeSection = 'scholarships'" class="rounded-lg bg-slate-100 px-3 py-2 text-left text-sm font-semibold hover:bg-emerald-50">Scholarships</button>
                    </div>
                </div>

                <div class="rounded-xl border border-slate-200 p-4">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-[#0b381b]">OSAS / Calendar / Emergency</h2>
                    <div class="mt-3 grid gap-2">
                        <button type="button" @click="activeSection = 'calendar'" class="rounded-lg bg-slate-100 px-3 py-2 text-left text-sm font-semibold hover:bg-emerald-50">Calendar</button>
                        <button type="button" @click="activeSection = 'emergency-contacts'" class="rounded-lg bg-slate-100 px-3 py-2 text-left text-sm font-semibold hover:bg-emerald-50">Emergency Contacts</button>
                        <button type="button" @click="activeSection = 'emergency-procedures'" class="rounded-lg bg-slate-100 px-3 py-2 text-left text-sm font-semibold hover:bg-emerald-50">Emergency Procedures</button>
                        <button type="button" @click="activeSection = 'osas-profile'" class="rounded-lg bg-slate-100 px-3 py-2 text-left text-sm font-semibold hover:bg-emerald-50">OSAS Profile</button>
                        <button type="button" @click="activeSection = 'osas-organizations'" class="rounded-lg bg-slate-100 px-3 py-2 text-left text-sm font-semibold hover:bg-emerald-50">Organizations</button>
                        <button type="button" @click="activeSection = 'osas-service-cards'" class="rounded-lg bg-slate-100 px-3 py-2 text-left text-sm font-semibold hover:bg-emerald-50">OSAS Service Cards</button>
                    </div>
                </div>
            </div>
        </div>

        <div x-show="activeSection === 'programs'" x-cloak>@include('admin.sections.programs')</div>
        <div x-show="activeSection === 'course-guide'" x-cloak>@include('admin.sections.course-guide')</div>
        <div x-show="activeSection === 'program-details'" x-cloak>@include('admin.sections.program-details')</div>
        <div x-show="activeSection === 'basic-education'" x-cloak>@include('admin.sections.basic-education')</div>
        <div x-show="activeSection === 'news'" x-cloak>@include('admin.sections.news')</div>
        <div x-show="activeSection === 'board'" x-cloak>@include('admin.sections.board')</div>
        <div x-show="activeSection === 'accreditations'" x-cloak>@include('admin.sections.accreditations')</div>
        <div x-show="activeSection === 'offices'" x-cloak>@include('admin.sections.offices')</div>
        <div x-show="activeSection === 'facilities'" x-cloak>@include('admin.sections.facilities')</div>
        <div x-show="activeSection === 'calendar'" x-cloak>@include('admin.sections.calendar')</div>
        <div x-show="activeSection === 'enrollment-steps'" x-cloak>@include('admin.sections.enrollment-steps')</div>
        <div x-show="activeSection === 'enrollment-requirements'" x-cloak>@include('admin.sections.enrollment-requirements')</div>
        <div x-show="activeSection === 'enrollment-faqs'" x-cloak>@include('admin.sections.enrollment-faqs')</div>
        <div x-show="activeSection === 'scholarships'" x-cloak>@include('admin.sections.scholarships')</div>
        <div x-show="activeSection === 'emergency-contacts'" x-cloak>@include('admin.sections.emergency-contacts')</div>
        <div x-show="activeSection === 'emergency-procedures'" x-cloak>@include('admin.sections.emergency-procedures')</div>
        <div x-show="activeSection === 'osas-profile'" x-cloak>@include('admin.sections.osas-profile')</div>
        <div x-show="activeSection === 'osas-organizations'" x-cloak>@include('admin.sections.osas-organizations')</div>
        <div x-show="activeSection === 'osas-service-cards'" x-cloak>@include('admin.sections.osas-service-cards')</div>
    </main>
</body>
</html>
