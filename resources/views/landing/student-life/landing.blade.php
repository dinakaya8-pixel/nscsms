<!-- TAB 5: STUDENT LIFE & MORE VIEWS                          -->
        <!-- ========================================================= -->
        <div x-show="activeTab.startsWith('studentLife-')" x-cloak x-transition.opacity.duration.300ms class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <button @click="activeTab = 'home'" class="text-xs font-semibold text-[#0b381b] hover:underline mb-4 inline-block">&larr; Back to Home</button>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mb-6">Campus Updates & Services</h1>
            
            <!-- Reuses your dynamic $newsList data so nothing is hardcoded -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($newsList as $news)
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs flex gap-4 items-start">
                    <img src="{{ asset($news->image_path) }}" alt="News" class="w-24 h-24 rounded-xl object-cover shrink-0">
                    <div>
                        <span class="text-xs font-semibold text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded">{{ $news->category }}</span>
                        <h3 class="text-base font-bold text-slate-900 mt-1">{{ $news->title }}</h3>
                        <p class="text-xs text-slate-600 mt-1">{{ $news->excerpt }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>