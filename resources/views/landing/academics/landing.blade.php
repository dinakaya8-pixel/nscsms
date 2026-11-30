<!-- TAB 4: ACADEMICS VIEWS (USES YOUR DYNAMIC $programs DATA) -->
        <!-- ========================================================= -->
        <div x-show="activeTab === 'academics-programs'" x-cloak x-transition.opacity.duration.300ms class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <x-page-banner
                badge="Academics"
                title="Baccalaureate Programs"
                subtitle="Explore our undergraduate degree offerings built for modern careers."
                image="images/graduation-pic.jpg"
            />

            @include('landing.academics.program-grid', [
                'programs' => $baccalaureatePrograms,
                'emptyMessage' => 'No baccalaureate programs are currently available.',
            ])
        </div>

        <div x-show="activeTab === 'academics-unit-earner'" x-cloak x-transition.opacity.duration.300ms class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <x-page-banner
                badge="Academics"
                title="Unit Earner Program"
                subtitle="Explore the PTCP program offered by Northern Samar Colleges."
                image="images/graduation-pic.jpg"
            />

            @include('landing.academics.program-grid', [
                'programs' => $unitEarnerPrograms,
                'emptyMessage' => 'The PTCP program is not currently listed.',
            ])
        </div>

        <div x-show="activeTab === 'academics-departments'" x-cloak x-transition.opacity.duration.300ms class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <x-page-banner
                badge="Academics"
                title="Academic Programs & Departments"
                subtitle="Explore our degree offerings built for modern careers."
                image="images/graduation-pic.jpg"
            />

            @include('landing.academics.program-grid', [
                'programs' => $baccalaureatePrograms,
                'emptyMessage' => 'No baccalaureate programs are currently available.',
            ])
        </div>

        <!-- ========================================================= -->