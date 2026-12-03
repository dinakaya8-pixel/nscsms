<!-- ========================================================= -->
        <!-- TAB 3: ADMISSIONS VIEWS                                   -->
        <!-- ========================================================= -->
        <div x-show="activeTab === 'admissions-enrollment'" x-cloak x-transition.opacity.duration.300ms>
            <x-page-banner
                badge="Admissions"
                title="Enrollment Procedures"
                subtitle="Enrollment requirements and procedures for incoming and continuing students."
                image="images/nsc-people.jpg"
            />

            @include('landing.admissions.enrollment')
        </div>

        <div x-show="activeTab === 'admissions-course-guide'" x-cloak x-transition.opacity.duration.300ms>
            <x-page-banner
                badge="Admissions"
                title="Course Selection Guide"
                subtitle="Not sure which program to choose? Let us help you find your path."
                image="images/graduation-pic.jpg"
            />

            @include('landing.admissions.course-guide')
        </div>

        <div x-show="activeTab === 'admissions-tuition'" x-cloak x-transition.opacity.duration.300ms>
            <x-under-development
                badge="Admissions"
                title="Tuition & Fees"
                subtitle="Tuition schedules, assessment details, and payment options will be available here soon."
            />
        </div>

        <!-- ========================================================= -->