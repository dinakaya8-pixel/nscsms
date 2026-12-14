@extends('layouts.admin')

@section('content')
    <div class="mb-8 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
        <div class="mb-5">
            <h1 class="text-2xl font-bold text-slate-900">Landing Page Content</h1>
            <p class="mt-1 text-sm text-slate-600">Choose a domain and section to manage its public-facing content.</p>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
            @foreach($dashboardSections as $domain => $sections)
                <div class="rounded-xl border border-slate-200 p-4">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-[#0b381b]">{{ $domain }}</h2>
                    <div class="mt-3 grid gap-2">
                        @foreach($sections as $sectionKey => $section)
                            <a
                                href="{{ route('admin.dashboard', ['section' => $sectionKey]) }}"
                                aria-current="{{ $activeSection === $sectionKey ? 'page' : 'false' }}"
                                @class([
                                    'rounded-lg px-3 py-2 text-left text-sm font-semibold transition',
                                    'bg-[#0b381b] text-white shadow-sm' => $activeSection === $sectionKey,
                                    'bg-slate-100 text-slate-800 hover:bg-emerald-50' => $activeSection !== $sectionKey,
                                ])
                            >
                                {{ $section['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    @include($activeSectionPartial)
@endsection
