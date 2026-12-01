<!-- TAB 5: STUDENT LIFE & MORE VIEWS                          -->
        <!-- ========================================================= -->
        <div x-show="activeTab === 'studentLife-campus'" x-cloak x-transition.opacity.duration.300ms>
            <x-under-development
                badge="Student Life"
                title="Campus Activities"
                subtitle="Campus events, cultural celebrations, and athletics information will be available here soon."
            />
        </div>

        <div x-show="activeTab === 'studentLife-organizations'" x-cloak x-transition.opacity.duration.300ms>
            <x-under-development
                badge="Student Life"
                title="Student Organizations"
                subtitle="Information about student government, academic clubs, and campus organizations will be available here soon."
            />
        </div>

        <div x-show="activeTab === 'studentLife-portal'" x-cloak x-transition.opacity.duration.300ms>
            <x-under-development
                badge="Student Life"
                title="Portal Services"
                subtitle="Online student records, grades, and service requests will be available here soon."
            />
        </div>