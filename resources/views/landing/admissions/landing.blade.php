<!-- TAB 3: ADMISSIONS VIEWS                                   -->
        <!-- ========================================================= -->
        <div x-show="activeTab.startsWith('admissions-')" x-cloak x-transition.opacity.duration.300ms class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <x-page-banner 
                badge="Admissions" 
                image="images/nsc-people.jpg"
                x-text="
                    activeTab === 'admissions-enrollment' ? 'Enrollment Procedures' : 
                    (activeTab === 'admissions-tuition' ? 'Tuition & Fees' : 'Scholarships & Financial Aid')
                "
            />
            <div class="bg-white p-8 rounded-2xl border border-slate-200 shadow-xs text-slate-600 leading-relaxed">
                <p>Detailed requirements, registrar schedules, and student financial assistance guidelines for incoming freshmen, transferees, and continuing students.</p>
            </div>
        </div>

        <!-- ========================================================= -->