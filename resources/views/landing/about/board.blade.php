<!-- TAB 2D: ABOUT US - ADMINISTRATION & BOARD                 -->
        <!-- ========================================================= -->
        <div x-show="activeTab === 'about-board'" x-cloak x-transition.opacity.duration.300ms>
            <x-page-banner
                badge="About Us"
                title="Administration & Board"
                subtitle="Meet the leadership, board of trustees, and academic administrators guiding Northern Samar Colleges."
                image="images/nsc-people.jpg"
            />

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16 space-y-8">
                <div>
                    <div class="flex items-center space-x-2.5 text-[#0b381b] text-xs font-bold uppercase tracking-widest mb-1.5">
                        <span class="w-6 h-[2px] bg-[#0b381b] rounded-full"></span>
                        <span>Organizational Structure</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                        Administrative <span class="font-serif text-[#0b381b]">Chart</span>
                    </h2>
                </div>

                <div class="bg-slate-50/70 rounded-3xl border border-slate-200/90 p-6 sm:p-10 overflow-x-auto">
                    @if($boardRoots->isEmpty())
                        <p class="text-sm text-slate-500 text-center py-10">
                            Organizational chart entries will appear here once added in the admin panel.
                        </p>
                    @else
                        <div class="min-w-max flex items-start justify-center gap-10 mx-auto">
                            @foreach($boardRoots as $root)
                                <x-org-node :node="$root" />
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- ========================================================= -->