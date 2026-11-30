<!-- TAB 2E: ABOUT US - ACCREDITATIONS & ACHIEVEMENTS           -->
        <!-- ========================================================= -->
        <div x-show="activeTab === 'about-accreditations'" x-cloak x-transition.opacity.duration.300ms>
            <x-page-banner
                badge="About Us"
                title="Accreditations & Achievements"
                subtitle="Explore the college's accreditations, quality standards, and institutional recognitions."
                image="images/nsc-people.jpg"
            />

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
                <x-accreditation-grid :items="$accreditations" />
            </div>
        </div>

        <!-- ========================================================= -->