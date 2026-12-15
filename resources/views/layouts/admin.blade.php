<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'NSC-SMS | Admin Dashboard')</title>
    @include('components.theme-init')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="admin-theme bg-slate-100 text-slate-800 antialiased pb-20">
    <header class="bg-[#0b381b] text-white shadow">
        <div class="mx-auto flex h-18 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <img
                    src="{{ asset('images/nsc-logo.png') }}"
                    alt="NSC Logo"
                    class="nsc-logo-backdrop h-12 w-12 shrink-0 rounded-full object-contain p-1.5"
                >
                <span class="text-lg font-bold tracking-wide">NSC-SMS</span>
                <span class="rounded bg-amber-400 px-2 py-0.5 text-xs font-bold text-slate-900">Admin Dashboard</span>
            </div>
            <div class="ml-auto flex shrink-0 items-center gap-3">
                <span class="hidden text-xs text-emerald-100 sm:inline">{{ auth()->user()->name }}</span>
                <a href="{{ route('admin.dashboard') }}" class="rounded-lg border border-white/40 px-4 py-2 text-xs font-semibold text-white transition hover:bg-white/10 sm:text-sm">
                    Dashboard
                </a>
                <a href="{{ route('admin.contact-messages.index') }}" class="rounded-lg border border-white/40 px-4 py-2 text-xs font-semibold text-white transition hover:bg-white/10 sm:text-sm">
                    Contact Messages
                </a>
                <a href="/" target="_blank" class="rounded-lg bg-white px-4 py-2 text-xs font-semibold text-[#0b381b] transition hover:bg-emerald-50 sm:text-sm">
                    View Landing Page
                </a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="rounded-lg border border-white/40 px-4 py-2 text-xs font-semibold text-white transition hover:bg-white/10 sm:text-sm">
                        Log out
                    </button>
                </form>
                @include('components.theme-toggle')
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

        @yield('content')
    </main>
</body>
</html>