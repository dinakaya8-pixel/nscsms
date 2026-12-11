@php
    $activeFeatured = $featuredNews ?? null;

    $activeNewsList = collect($activeFeatured ? [$activeFeatured] : [])
        ->concat($newsList ?? [])
        ->filter()
        ->unique('id')
        ->values();

    $newsPayload = $activeNewsList->map(function ($item, $idx) use ($activeFeatured) {
        $isFeaturedItem = $activeFeatured && (string) $item->id === (string) $activeFeatured->id;

        return [
            'id' => $item->id,
            'index' => $idx,
            'title' => $item->title,
            'excerpt' => $item->excerpt,
            'body' => $item->body,
            'category' => $item->category ?: 'Announcement',
            'image_url' => asset($item->image_path ?: 'images/placeholder.png'),
            'published_date' => $item->published_date,
            'is_featured' => $isFeaturedItem,
        ];
    })->values();
@endphp

@once
    <script>
        window.newsReader = function () {
            return {
                items: [],
                selectedNews: null,
                searchQuery: '',
                selectedCategory: 'All',
                categories: ['All', 'Announcement', 'Community Updates', 'News'],
                init() {
                    const dataEl = document.getElementById('news-reader-data');
                    if (dataEl) {
                        try {
                            this.items = JSON.parse(dataEl.textContent || '[]');
                        } catch (e) {
                            this.items = [];
                        }
                    }
                },
                get filteredItems() {
                    const q = this.searchQuery.trim().toLowerCase();
                    return this.items.filter(item => {
                        const matchesCat = this.selectedCategory === 'All' || item.category === this.selectedCategory;
                        const matchesSearch = !q
                            || String(item.title || '').toLowerCase().includes(q)
                            || String(item.excerpt || '').toLowerCase().includes(q)
                            || String(item.category || '').toLowerCase().includes(q);
                        return matchesCat && matchesSearch;
                    });
                },
                get featuredStory() {
                    const list = this.filteredItems;
                    if (!list.length) return null;
                    return list.find(i => i.is_featured) || list[0];
                },
                get moreStories() {
                    const feat = this.featuredStory;
                    if (!feat) return [];
                    return this.filteredItems.filter(i => i.id !== feat.id);
                },
                openArticle(item) {
                    if (!item) return;
                    this.selectedNews = item;
                    this.$nextTick(() => {
                        this.$root.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    });
                },
                backToList() {
                    this.selectedNews = null;
                    this.$nextTick(() => {
                        this.$root.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    });
                },
                resetFilters() {
                    this.searchQuery = '';
                    this.selectedCategory = 'All';
                },
                formatFullDate(dateStr) {
                    if (!dateStr) return '';
                    const clean = String(dateStr).slice(0, 10);
                    const [y, m, d] = clean.split('-').map(Number);
                    if (!y || !m || !d) return dateStr;
                    return new Date(Date.UTC(y, m - 1, d)).toLocaleDateString('en-US', {
                        month: 'long',
                        day: 'numeric',
                        year: 'numeric',
                        timeZone: 'UTC'
                    });
                },
                formatShortDate(dateStr) {
                    if (!dateStr) return '';
                    const clean = String(dateStr).slice(0, 10);
                    const [y, m, d] = clean.split('-').map(Number);
                    if (!y || !m || !d) return dateStr;
                    return new Date(Date.UTC(y, m - 1, d)).toLocaleDateString('en-US', {
                        month: 'short',
                        day: 'numeric',
                        year: 'numeric',
                        timeZone: 'UTC'
                    });
                },
                escapeHtml(value) {
                    const entities = {
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#039;'
                    };
                    return String(value).replace(/[&<>"']/g, character => entities[character]);
                },
                formatInline(value) {
                    return this.escapeHtml(value)
                        .replace(/\*\*(.+?)\*\*/g, '<strong class="font-bold text-slate-900">$1</strong>')
                        .replace(/(^|[^A-Za-z0-9_])(#[A-Za-z0-9_]+)/g, '$1<span class="font-semibold text-slate-800">$2</span>');
                },
                formatBody(item) {
                    const raw = item?.body || item?.content || item?.full_text || item?.excerpt || '';
                    const blocks = String(raw)
                        .split(/\r?\n\s*\r?\n/)
                        .map(block => block.trim())
                        .filter(Boolean);

                    return blocks.map(block => {
                        const lines = block.split(/\r?\n/).map(line => line.trim()).filter(Boolean);
                        const isList = lines.every(line => /^[-*•]\s+/.test(line));

                        if (isList) {
                            const itemsHtml = lines
                                .map(line => line.replace(/^[-*•]\s+/, ''))
                                .map(line => `<li>${this.formatInline(line)}</li>`)
                                .join('');
                            return `<ul class="list-disc pl-5 space-y-1.5 text-slate-700">${itemsHtml}</ul>`;
                        }

                        return `<p>${lines.map(line => this.formatInline(line)).join('<br>')}</p>`;
                    }).join('');
                }
            };
        };
    </script>
@endonce

<script type="application/json" id="news-reader-data">{!! json_encode($newsPayload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>

<div
    x-show="activeTab === 'more-news'"
    x-cloak
    x-transition.opacity.duration.300ms
    x-data="newsReader()"
    class="bg-slate-50/70 min-h-[60vh]"
>
    <!-- Green Header Bar + Search Input -->
    <div x-show="!selectedNews" x-cloak class="bg-[#0b381b] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-7 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <div class="text-[10px] sm:text-xs font-semibold uppercase tracking-wider text-emerald-200/90">
                    Northern Samar Colleges
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white mt-0.5">
                    News &amp; Updates
                </h1>
                <p class="text-xs sm:text-sm text-emerald-100/85 mt-1">
                    The latest news, achievements, events, and announcements from NSC.
                </p>
            </div>

            <div class="w-full md:w-72 relative">
                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400 text-xs">&#128269;</span>
                <input
                    type="search"
                    x-model="searchQuery"
                    placeholder="Search news..."
                    aria-label="Search news"
                    class="w-full pl-8 pr-3.5 py-2 rounded-lg bg-white text-slate-800 placeholder-slate-400 text-xs sm:text-sm shadow-2xs focus:outline-none focus:ring-2 focus:ring-amber-300"
                >
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-8">
        <!-- Breadcrumb Trail (Shown When Reading a Story) -->
        <template x-if="selectedNews">
            <nav aria-label="News breadcrumb" class="flex flex-wrap items-center gap-1.5 text-[11px] sm:text-xs text-slate-500">
                <a
                    href="#home"
                    @click.prevent="selectedNews = null; activeTab = 'home'; window.scrollTo({ top: 0, behavior: 'smooth' })"
                    class="hover:text-[#0b381b] transition"
                >
                    Home
                </a>
                <span>/</span>
                <button
                    type="button"
                    @click="backToList()"
                    class="hover:text-[#0b381b] transition cursor-pointer"
                >
                    News &amp; Updates
                </button>
                <span>/</span>
                <span class="font-medium text-slate-700 truncate max-w-[200px] sm:max-w-md" x-text="selectedNews.title"></span>
            </nav>
        </template>

        @if($activeNewsList->isNotEmpty())
            <!-- MODE A: DETAILED ARTICLE READER + RIGHT SIDEBAR -->
            <div x-show="selectedNews" x-cloak class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <!-- Left 8 Columns: Full Article Card -->
                <article class="lg:col-span-8 bg-white rounded-xl border border-slate-200/90 shadow-2xs p-5 sm:p-7 space-y-5">
                    <div class="flex items-start gap-3">
                        <img
                            src="{{ asset('images/nsc-logo.png') }}"
                            alt="Northern Samar Colleges"
                            onerror="this.style.display='none'"
                            class="w-10 h-10 rounded-full object-cover border border-slate-200 shrink-0 mt-0.5"
                        >
                        <div class="min-w-0">
                            <div class="text-sm font-bold text-slate-900 leading-tight">Northern Samar Colleges</div>
                            <div class="text-[11px] text-slate-500 flex items-center gap-1.5 mt-0.5">
                                <span x-text="formatFullDate(selectedNews?.published_date)"></span>
                                <span>&bull;</span>
                                <span>Public</span>
                            </div>
                            <span
                                class="inline-block mt-1.5 text-[11px] font-medium text-emerald-800 bg-emerald-50/90 border border-emerald-200/80 px-2.5 py-0.5 rounded"
                                x-text="selectedNews?.category"
                            ></span>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <h2 class="text-lg sm:text-xl font-bold text-slate-900 leading-snug" x-text="selectedNews?.title"></h2>
                        <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed" x-text="selectedNews?.excerpt"></p>
                    </div>

                    <div class="rounded-lg overflow-hidden border border-slate-200/80 bg-slate-100">
                        <img
                            :src="selectedNews?.image_url"
                            :alt="selectedNews?.title || 'News banner'"
                            class="w-full max-h-[420px] object-cover"
                        >
                    </div>

                    <div
                        class="space-y-4 text-xs sm:text-sm text-slate-700 leading-relaxed pt-1"
                        x-html="formatBody(selectedNews)"
                    ></div>

                    <div class="pt-4 border-t border-slate-200/80 space-y-4">
                        <div class="flex items-center gap-2 text-xs text-slate-600">
                            <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-[#0b381b] text-white text-[10px] font-bold">&rarr;</span>
                            <span>Shared by <strong class="font-bold text-slate-900">Northern Samar Colleges</strong></span>
                        </div>

                        <button
                            type="button"
                            @click="backToList()"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-[#0b381b] hover:bg-emerald-900 text-white text-xs font-semibold shadow-2xs transition cursor-pointer"
                        >
                            <span>&larr;</span>
                            <span>Back to News</span>
                        </button>
                    </div>
                </article>

                <!-- Right 4 Columns: About NSC + More News Sidebar -->
                <aside class="lg:col-span-4 space-y-5">
                    <div class="bg-white rounded-xl border border-slate-200/90 shadow-2xs p-5 space-y-4">
                        <div class="flex items-start gap-3">
                            <img
                                src="{{ asset('images/nsc-logo.png') }}"
                                alt="NSC Emblem"
                                onerror="this.style.display='none'"
                                class="w-10 h-10 rounded-md object-contain border border-slate-200/80 p-1 shrink-0"
                            >
                            <div>
                                <h3 class="text-sm font-bold text-slate-900 leading-snug">About NSC</h3>
                                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                    Empowering learners through quality education, character formation, and service to the community.
                                </p>
                            </div>
                        </div>

                        <button
                            type="button"
                            @click="selectedNews = null; activeTab = 'about-history'; window.scrollTo({ top: 0, behavior: 'smooth' })"
                            class="w-full py-2 px-4 rounded-md border border-slate-300 bg-white hover:bg-slate-50 text-xs font-medium text-slate-700 transition cursor-pointer"
                        >
                            About Northern Samar Colleges
                        </button>
                    </div>

                    <div class="bg-white rounded-xl border border-slate-200/90 shadow-2xs p-5 space-y-3">
                        <div class="flex items-center justify-between">
                            <h3 class="text-sm font-bold text-slate-900">More News</h3>
                            <button
                                type="button"
                                @click="backToList()"
                                class="text-[11px] font-medium text-slate-500 hover:text-[#0b381b] transition cursor-pointer"
                            >
                                See all
                            </button>
                        </div>

                        <div class="divide-y divide-slate-100">
                            <template x-for="item in items" :key="item.id">
                                <button
                                    type="button"
                                    @click="openArticle(item)"
                                    :class="selectedNews && selectedNews.id === item.id ? 'bg-emerald-50/70' : 'hover:bg-slate-50/90'"
                                    class="w-full py-2.5 first:pt-1 last:pb-1 px-1.5 rounded-md flex items-center gap-3 text-left transition cursor-pointer"
                                >
                                    <img
                                        :src="item.image_url"
                                        :alt="item.title"
                                        class="w-14 h-11 rounded-md object-cover shrink-0 border border-slate-200/80"
                                    >
                                    <div class="min-w-0 flex-1">
                                        <div class="text-xs font-semibold text-slate-900 line-clamp-2 leading-snug" x-text="item.title"></div>
                                        <div class="text-[11px] text-slate-400 mt-0.5" x-text="formatShortDate(item.published_date)"></div>
                                    </div>
                                </button>
                            </template>
                        </div>
                    </div>
                </aside>
            </div>

            <!-- MODE B: LATEST STORIES + FEATURED CARD + MORE NEWS GRID -->
            <div x-show="!selectedNews" class="space-y-8">
                <!-- Latest Stories Header + Category Pills -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h2 class="text-base sm:text-lg font-bold text-slate-900">Latest Stories</h2>
                        <p class="text-xs text-slate-500">News and updates from the NSC community.</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5">
                        <template x-for="cat in categories" :key="cat">
                            <button
                                type="button"
                                @click="selectedCategory = cat"
                                :class="selectedCategory === cat
                                    ? 'bg-[#0b381b] text-white border-[#0b381b]'
                                    : 'bg-white text-slate-600 border-slate-200 hover:border-slate-300 hover:text-slate-900'"
                                class="px-3 py-1 rounded-full text-xs font-medium border transition cursor-pointer"
                                x-text="cat"
                            ></button>
                        </template>
                    </div>
                </div>

                <!-- Filtered Empty State -->
                <template x-if="filteredItems.length === 0">
                    <div class="bg-white rounded-xl border border-dashed border-slate-300 p-8 text-center space-y-2">
                        <p class="text-sm font-semibold text-slate-700">No matching stories found.</p>
                        <p class="text-xs text-slate-500">Try clearing your search or switching categories.</p>
                        <button
                            type="button"
                            @click="resetFilters()"
                            class="mt-2 inline-flex items-center px-3.5 py-1.5 rounded-md bg-[#0b381b] text-white text-xs font-semibold hover:bg-emerald-900 transition cursor-pointer"
                        >
                            Reset filters
                        </button>
                    </div>
                </template>

                <!-- Horizontal Featured Story Card -->
                <template x-if="featuredStory">
                    <article
                        @click="openArticle(featuredStory)"
                        class="bg-white rounded-xl border border-slate-200/90 shadow-2xs hover:border-[#0b381b]/40 hover:shadow-sm overflow-hidden grid grid-cols-1 md:grid-cols-12 transition cursor-pointer group"
                    >
                        <div class="md:col-span-6 relative min-h-[220px] sm:min-h-[260px] bg-slate-100 overflow-hidden">
                            <img
                                :src="featuredStory.image_url"
                                :alt="featuredStory.title"
                                class="w-full h-full object-cover group-hover:scale-[1.02] transition duration-300"
                            >
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded text-[10px] font-bold uppercase tracking-wide bg-amber-400 text-slate-950 shadow-2xs">
                                Featured Story
                            </span>
                        </div>

                        <div class="md:col-span-6 p-5 sm:p-7 flex flex-col justify-center space-y-2.5">
                            <div class="flex items-center gap-2.5 text-[11px]">
                                <span
                                    class="font-semibold text-emerald-800 bg-emerald-50 border border-emerald-200/70 px-2 py-0.5 rounded"
                                    x-text="featuredStory.category"
                                ></span>
                                <span class="text-slate-400" x-text="formatShortDate(featuredStory.published_date)"></span>
                            </div>

                            <h3
                                class="text-lg sm:text-xl font-extrabold text-slate-900 group-hover:text-[#0b381b] leading-snug transition"
                                x-text="featuredStory.title"
                            ></h3>

                            <p
                                class="text-xs sm:text-sm text-slate-600 line-clamp-3 leading-relaxed"
                                x-text="featuredStory.excerpt"
                            ></p>

                            <div class="pt-1">
                                <span class="inline-flex items-center gap-1 text-xs font-bold text-[#0b381b] group-hover:underline">
                                    <span>Read Full Story</span>
                                    <span>&rarr;</span>
                                </span>
                            </div>
                        </div>
                    </article>
                </template>

                <!-- More News Section + 3-Column Grid -->
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm sm:text-base font-bold text-slate-900">More News</h3>
                        <span class="text-xs text-slate-400" x-text="filteredItems.length + (filteredItems.length === 1 ? ' story' : ' stories')"></span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <template x-for="item in moreStories" :key="item.id">
                            <article
                                @click="openArticle(item)"
                                class="bg-white rounded-xl border border-slate-200/90 shadow-2xs hover:border-[#0b381b]/40 hover:shadow-sm overflow-hidden flex flex-col transition cursor-pointer group"
                            >
                                <div class="relative h-44 bg-slate-100 overflow-hidden">
                                    <img
                                        :src="item.image_url"
                                        :alt="item.title"
                                        class="w-full h-full object-cover group-hover:scale-[1.03] transition duration-300"
                                    >
                                    <span
                                        class="absolute top-2.5 left-2.5 px-2 py-0.5 rounded text-[10px] font-semibold bg-white/95 text-emerald-900 shadow-2xs"
                                        x-text="item.category"
                                    ></span>
                                </div>

                                <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between space-y-2.5">
                                    <div class="space-y-1.5">
                                        <div class="text-[11px] text-slate-400" x-text="formatShortDate(item.published_date)"></div>
                                        <h4
                                            class="text-sm font-bold text-slate-900 group-hover:text-[#0b381b] line-clamp-2 leading-snug transition"
                                            x-text="item.title"
                                        ></h4>
                                        <p
                                            class="text-xs text-slate-600 line-clamp-2 leading-relaxed"
                                            x-text="item.excerpt"
                                        ></p>
                                    </div>

                                    <div class="pt-1">
                                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-[#0b381b] group-hover:underline">
                                            <span>Read More</span>
                                            <span>&rarr;</span>
                                        </span>
                                    </div>
                                </div>
                            </article>
                        </template>
                    </div>
                </div>
            </div>
        @else
            <x-under-development
                badge="More"
                title="News & Events"
                subtitle="Campus announcements, events, and stories will be published here soon."
                :show-banner="false"
            />
        @endif
    </div>
</div>php artisan db:seed --class=NewsItemSeeder