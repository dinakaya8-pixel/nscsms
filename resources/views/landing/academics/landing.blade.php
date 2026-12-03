<!-- TAB 4: ACADEMICS VIEWS (USES YOUR DYNAMIC $programs DATA) -->
        <!-- ========================================================= -->
        <div x-show="activeTab === 'academics-basic-education'" x-cloak x-transition.opacity.duration.300ms class="max-w-7xl mx-auto space-y-8 px-4 py-16 sm:px-6 lg:px-8">
            <x-page-banner
                badge="Basic Education"
                title="Basic Education"
                subtitle="Explore our early childhood, elementary, junior high, and senior high school levels."
                image="images/graduation-pic.jpg"
            />

            @include('landing.academics.basic-education-grid')
        </div>

        <div x-show="activeTab === 'academics-programs'" x-cloak x-transition.opacity.duration.300ms class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <x-page-banner
                badge="College"
                title="College Degree Programs"
                subtitle="Explore our undergraduate degree offerings built for modern careers."
                image="images/graduation-pic.jpg"
            />

            @include('landing.academics.program-grid', [
                'programs' => $baccalaureatePrograms,
                'emptyMessage' => 'No college degree programs are currently available.',
            ])
        </div>

        <div x-show="activeTab === 'academics-unit-earner'" x-cloak x-transition.opacity.duration.300ms class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <x-page-banner
                badge="PTCP"
                title="Professional Teaching Certificate Program (PTCP)"
                subtitle="Explore the Professional Teaching Certificate Program offered by Northern Samar Colleges (NSC)."
                image="images/graduation-pic.jpg"
            />

            @include('landing.academics.program-grid', [
                'programs' => $unitEarnerPrograms,
                'emptyMessage' => 'The Professional Teaching Certificate Program (PTCP) is not currently listed.',
            ])
        </div>

        <div x-show="activeTab === 'academics-departments'" x-cloak x-transition.opacity.duration.300ms class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <x-under-development
                badge="Academics"
                title="Academic Programs & Departments"
                subtitle="Department information and academic offerings will be available here soon."
            />
        </div>

        <!-- ========================================================= -->