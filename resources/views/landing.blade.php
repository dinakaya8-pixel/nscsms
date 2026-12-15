<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'NSCSMS') }}</title>
    @include('components.theme-init')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body
    class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen"
    x-data="{ mobileMenuOpen: false, openDropdown: null, activeTab: 'home' }"
    x-init="
        const tabFromUrl = new URLSearchParams(window.location.search).get('tab');
        const isKnownTab = Array.from(document.querySelectorAll('[x-show]')).some(
            (element) => element.getAttribute('x-show') === `activeTab === '${tabFromUrl}'`
        );

        if (isKnownTab) {
            activeTab = tabFromUrl;
        }

        $watch('activeTab', (tab) => {
            const url = new URL(window.location.href);

            if (tab === 'home') {
                url.searchParams.delete('tab');
            } else {
                url.searchParams.set('tab', tab);
            }

            window.history.replaceState(null, '', url);
        });
    "
>

    @include('landing.layout.header')

    <main id="home" class="flex-grow">
        @include('landing.home.landing')
        @include('landing.about.history')
        @include('landing.about.vision')
        @include('landing.about.contact')
        @include('landing.about.facilities')
        @include('landing.about.board')
        @include('landing.about.accreditations')
        @include('landing.about.office')
        @include('landing.admissions.landing')
        @include('landing.admissions.scholarships')
        @include('landing.academics.landing')
        @include('landing.student-life.landing')
        @include('landing.student-life.osas')
        @include('landing.more.calendar')
        @include('landing.more.news')
        @include('landing.more.alumni')
        @include('landing.more.directory')
        @include('landing.more.health')
        @include('landing.more.guidance')
        @include('landing.more.emergency')
        @include('landing.more.under-development')
    </main>

    @include('landing.layout.footer')

</body>
</html>
