        <section
            x-data="{
                editingId: null,
                actionUrl: '{{ route('admin.news.store') }}',
                title: '',
                category: 'Announcement',
                publishedDate: '{{ date('Y-m-d') }}',
                expiresAt: '',
                excerpt: '',
                body: '',
                isFeatured: false,
                formatDateInput(val) {
                    if (!val) return '';
                    return String(val).slice(0, 10);
                },
                startEdit(news) {
                    this.editingId = news.id;
                    this.actionUrl = '/admin-test/news/' + news.id;
                    this.title = news.title;
                    this.category = news.category;
                    this.publishedDate = this.formatDateInput(news.published_date);
                    this.expiresAt = this.formatDateInput(news.expires_at);
                    this.excerpt = news.excerpt;
                    this.body = news.body || '';
                    this.isFeatured = Boolean(news.is_featured);
                    window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                },
                resetForm() {
                    this.editingId = null;
                    this.actionUrl = '{{ route('admin.news.store') }}';
                    this.title = '';
                    this.category = 'Announcement';
                    this.publishedDate = '{{ date('Y-m-d') }}';
                    this.expiresAt = '';
                    this.excerpt = '';
                    this.body = '';
                    this.isFeatured = false;
                }
            }"
            class="grid grid-cols-1 lg:grid-cols-12 gap-8"
        >
            <!-- Form -->
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl shadow-xs border border-slate-200 h-fit">
                <div class="flex items-center justify-between mb-1">
                    <h2 class="text-xl font-bold text-slate-900" x-text="editingId ? 'Edit News / Event' : 'Publish News / Event'"></h2>
                    <button type="button" x-show="editingId" @click="resetForm()" class="text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer">
                        Cancel Edit
                    </button>
                </div>
                <p class="text-xs text-slate-500 mb-5">Publish or adjust an article in the News & Events section.</p>

                <form :action="actionUrl" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_section" value="{{ $activeSection }}">
                    <template x-if="editingId">
                        <input type="hidden" name="_method" value="PUT">
                    </template>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Headline / Title</label>
                        <input type="text" name="title" x-model="title" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Category</label>
                            <select name="category" x-model="category" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                                <option value="Announcement">Announcement</option>
                                <option value="News">News</option>
                                <option value="Community Updates">Community Updates</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Publish Date</label>
                            <input type="date" name="published_date" x-model="publishedDate" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Expiration Date</label>
                            <input type="date" name="expires_at" x-model="expiresAt" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                    </div>
                    <p class="text-[11px] text-slate-500 -mt-2">Leave Expiration Date blank to keep the post active without a deadline.</p>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Excerpt / Summary</label>
                        <textarea name="excerpt" x-model="excerpt" rows="3" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Detailed Article Body</label>
                        <textarea name="body" x-model="body" rows="7" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                        <p class="text-[11px] text-slate-500 mt-1">Supports blank-line paragraphs, **bold** text, bullet lines, and #hashtags.</p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Cover Image</label>
                        <input type="file" name="image" accept="image/*" :required="!editingId" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-[#0b381b] hover:file:bg-emerald-100">
                    </div>
                    <div class="flex items-center space-x-2 pt-1">
                        <input type="checkbox" name="is_featured" id="is_featured" x-model="isFeatured" class="rounded border-slate-300 text-[#0b381b] focus:ring-[#0b381b]">
                        <label for="is_featured" class="text-xs font-medium text-slate-700">Set as Main Featured Banner (Left Card)</label>
                    </div>
                    <button type="submit" class="w-full py-2.5 bg-[#0b381b] text-white text-sm font-semibold rounded-lg hover:bg-emerald-900 transition">
                        <span x-text="editingId ? 'Save News Changes' : '+ Publish News'"></span>
                    </button>
                </form>
            </div>

            <!-- List -->
            <div class="lg:col-span-7 bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                <h2 class="text-xl font-bold text-slate-900 mb-4">Published News ({{ $newsItems->count() }})</h2>
                <div class="space-y-3">
                    @forelse($newsItems as $news)
                        @php
                            $isExpired = $news->expires_at
                                ? \Carbon\Carbon::parse($news->expires_at)->toDateString() < now()->toDateString()
                                : false;
                        @endphp
                        <div class="flex items-center justify-between p-3 border border-slate-200 rounded-xl hover:bg-slate-50">
                            <div class="flex items-center space-x-3">
                                <img src="{{ asset($news->image_path) }}" alt="Thumbnail" class="w-14 h-14 rounded-lg object-cover bg-slate-200">
                                <div>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-slate-200 text-slate-700 rounded">{{ $news->category }}</span>
                                        @if($news->is_featured)
                                            <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-amber-200 text-amber-900 rounded">Featured Banner</span>
                                        @endif
                                        @if($isExpired)
                                            <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-rose-100 text-rose-700 rounded">Expired (Hidden)</span>
                                        @elseif($news->expires_at)
                                            <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded">Active</span>
                                        @else
                                            <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-slate-100 text-slate-700 rounded">No expiration</span>
                                        @endif
                                    </div>
                                    <h3 class="text-sm font-bold text-slate-900 mt-0.5">{{ $news->title }}</h3>
                                    <p class="text-xs text-slate-500">
                                        Published {{ \Carbon\Carbon::parse($news->published_date)->format('M j, Y') }}
                                        @if($news->expires_at)
                                            · Expires {{ \Carbon\Carbon::parse($news->expires_at)->format('M j, Y') }}
                                        @else
                                            · No expiration
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <form action="{{ route('admin.news.featured', $news) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="_section" value="{{ $activeSection }}">
                                    @method('PATCH')
                                    <button type="submit" class="text-xs font-semibold text-amber-700 hover:text-amber-900 px-3 py-1.5 rounded-lg hover:bg-amber-50 transition">
                                        {{ $news->is_featured ? 'Unfeature' : 'Feature' }}
                                    </button>
                                </form>
                                <button type="button" @click='startEdit(@json($news))' class="text-xs font-semibold text-[#0b381b] hover:text-emerald-900 px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition cursor-pointer">
                                    Edit
                                </button>
                                <form action="{{ route('admin.news.destroy', $news) }}" method="POST" onsubmit="return confirm('Delete this news item?');">
                                    @csrf
                                    <input type="hidden" name="_section" value="{{ $activeSection }}">
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 px-3 py-1.5 rounded-lg hover:bg-red-50 transition">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 py-4 text-center">No news items found in the database.</p>
                    @endforelse
                </div>
            </div>
        </section>
