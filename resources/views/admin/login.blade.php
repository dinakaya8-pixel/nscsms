<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | {{ config('app.name', 'NSC-SMS') }}</title>
    @include('components.theme-init')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-theme min-h-screen bg-slate-100 text-slate-800 antialiased">
    <div class="fixed right-4 top-4 z-10">
        @include('components.theme-toggle')
    </div>
    <main class="flex min-h-screen items-center justify-center px-4 py-12">
        <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-8 shadow-xl">
            <div class="mb-8 text-center">
                <p class="text-xs font-bold uppercase tracking-widest text-[#0b381b]">NSC-SMS</p>
                <h1 class="mt-2 text-2xl font-bold text-slate-900">Administrator Login</h1>
                <p class="mt-2 text-sm text-slate-500">Sign in to manage the public landing page.</p>
            </div>

            @if($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.login.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="mb-1 block text-sm font-semibold text-slate-700">Email address</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                    >
                </div>

                <div>
                    <label for="password" class="mb-1 block text-sm font-semibold text-slate-700">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                    >
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-[#0b381b] focus:ring-[#0b381b]">
                    Remember me
                </label>

                <button type="submit" class="w-full rounded-lg bg-[#0b381b] px-4 py-3 text-sm font-semibold text-white transition hover:bg-emerald-900">
                    Sign in
                </button>
            </form>
        </div>
    </main>
</body>
</html>
