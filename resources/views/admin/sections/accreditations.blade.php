        <section
            x-data="{
                editingId: null,
                actionUrl: '{{ route('accreditations.store') }}',
                badgeNumber: '01',
                title: '',
                subtitle: '',
                description: '',
                theme: 'forest',
                icon: 'award',
                sortOrder: 0,
                startEdit(card) {
                    this.editingId = card.id;
                    this.actionUrl = '/accreditations/' + card.id;
                    this.badgeNumber = card.badge_number ?? '01';
                    this.title = card.title;
                    this.subtitle = card.subtitle ?? '';
                    this.description = card.description;
                    this.theme = card.theme ?? 'forest';
                    this.icon = card.icon ?? 'award';
                    this.sortOrder = card.sort_order ?? 0;
                    window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                },
                resetForm() {
                    this.editingId = null;
                    this.actionUrl = '{{ route('accreditations.store') }}';
                    this.badgeNumber = '01';
                    this.title = '';
                    this.subtitle = '';
                    this.description = '';
                    this.theme = 'forest';
                    this.icon = 'award';
                    this.sortOrder = 0;
                }
            }"
            class="space-y-8"
        >
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- Add / Edit Form -->
                <div class="lg:col-span-5 bg-white p-6 rounded-2xl shadow-xs border border-slate-200 h-fit">
                    <div class="flex items-center justify-between mb-1">
                        <h2 class="text-xl font-bold text-slate-900" x-text="editingId ? 'Edit Recognition Card' : 'Add Recognition Card'"></h2>
                        <button
                            type="button"
                            x-show="editingId"
                            @click="resetForm()"
                            class="text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer"
                        >
                            Cancel Edit
                        </button>
                    </div>
                    <p class="text-xs text-slate-500 mb-5">Customize accreditation and recognition tiles for the About Us page.</p>

                    <form action="{{ route('accreditations.store') }}" :action="actionUrl" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="_section" value="{{ $activeSection }}">
                        <template x-if="editingId">
                            <input type="hidden" name="_method" value="PUT">
                        </template>

                        <div class="grid grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Number</label>
                                <input type="text" name="badge_number" x-model="badgeNumber" maxlength="10" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                            </div>
                            <div class="col-span-2">
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Card Title</label>
                                <input type="text" name="title" x-model="title" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Subtitle / Body (Optional)</label>
                            <input type="text" name="subtitle" x-model="subtitle" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Details / Description</label>
                            <textarea name="description" x-model="description" rows="3" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                        </div>

                        <div class="grid grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Palette Shade</label>
                                <select name="theme" x-model="theme" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                                    <option value="forest">Forest Green</option>
                                    <option value="gold">Warm Gold</option>
                                    <option value="emerald">Emerald</option>
                                    <option value="pine">Deep Pine</option>
                                    <option value="amber">Rich Amber</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Icon</label>
                                <select name="icon" x-model="icon" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                                    <option value="award">Shield Check</option>
                                    <option value="book">Book</option>
                                    <option value="chart">Growth Bars</option>
                                    <option value="check">Check Circle</option>
                                    <option value="bulb">Lightbulb</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Order</label>
                                <input type="number" name="sort_order" x-model="sortOrder" min="0" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                            </div>
                        </div>

                        <button type="submit" class="w-full py-2.5 bg-[#0b381b] text-white text-sm font-semibold rounded-lg hover:bg-emerald-900 transition cursor-pointer">
                            <span x-text="editingId ? 'Save Card Changes' : '+ Add Recognition Card'"></span>
                        </button>
                    </form>
                </div>

                <!-- Saved Cards List -->
                <div class="lg:col-span-7 bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                    <h2 class="text-xl font-bold text-slate-900 mb-4">Configured Cards ({{ $accreditations->count() }})</h2>
                    <div class="space-y-3">
                        @forelse($accreditations as $card)
                            <div class="flex items-center justify-between gap-4 p-3 border border-slate-200 rounded-xl hover:bg-slate-50">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-emerald-100 text-[#0b381b] rounded">#{{ $card->badge_number }}</span>
                                        <span class="text-[10px] font-semibold uppercase px-2 py-0.5 bg-slate-100 text-slate-700 rounded">{{ $card->theme }}</span>
                                        <span class="text-[10px] text-slate-400">Order: {{ $card->sort_order }}</span>
                                    </div>
                                    <h3 class="text-sm font-bold text-slate-900 mt-1">{{ $card->title }}</h3>
                                    <p class="text-xs text-slate-500 line-clamp-1">{{ $card->description }}</p>
                                </div>

                                <div class="flex items-center gap-2 shrink-0">
                                    <button
                                        type="button"
                                        @click='startEdit(@json($card))'
                                        class="text-xs font-semibold text-[#0b381b] hover:text-emerald-900 px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition cursor-pointer"
                                    >
                                        Edit
                                    </button>
                                    <form action="{{ route('accreditations.destroy', $card) }}" method="POST" onsubmit="return confirm('Delete this card?');">
                                        @csrf
                                        <input type="hidden" name="_section" value="{{ $activeSection }}">
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 px-3 py-1.5 rounded-lg hover:bg-red-50 transition cursor-pointer">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500 py-4 text-center">No cards in the database yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Live Grid Preview -->
            <div class="bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                <h3 class="text-base font-bold text-slate-900 mb-4">Live Grid Preview</h3>
                <x-accreditation-grid :items="$accreditations" />
            </div>
        </section>
