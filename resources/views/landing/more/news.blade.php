<div x-show="activeTab === 'more-news'" x-cloak x-transition.opacity.duration.300ms class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <x-page-banner
        badge="More"
        title="News & Events"
        subtitle="Read the latest campus announcements, updates, and stories."
        image="images/news-featured.jpg"
    />

    @if($newsList->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($newsList as $news)
                <article class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs flex gap-4 items-start">
                    <img src="{{ asset($news->image_path) }}" alt="" class="w-24 h-24 rounded-xl object-cover shrink-0">
                    <div>
                        <span class="text-xs font-semibold text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded">{{ $news->category }}</span>
                        <h2 class="text-base font-bold text-slate-900 mt-1">{{ $news->title }}</h2>
                        <p class="text-xs text-slate-600 mt-1">{{ $news->excerpt }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 sm:p-8">
            <h2 class="text-xl font-bold text-slate-900">News content</h2>
            <p class="text-sm text-slate-600 mt-2">Add news and events content here.</p>
        </div>
    @endif
</div>
