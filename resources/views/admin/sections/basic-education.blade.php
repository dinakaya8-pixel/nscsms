        <section class="space-y-6">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Manage Basic Education</h2>
                <p class="mt-1 text-sm text-slate-600">Add, edit, reorder, or remove school levels and Senior High School tracks.</p>
            </div>

            <div class="grid grid-cols-1 gap-8 xl:grid-cols-2">
                <div
                    x-data="{
                        editingId: null,
                        actionUrl: '{{ route('admin.basic-education-levels.store') }}',
                        stage: 'early_childhood',
                        name: '',
                        sortOrder: 0,
                        startEdit(level) {
                            this.editingId = level.id;
                            this.actionUrl = '/admin-test/basic-education-levels/' + level.id;
                            this.stage = level.stage;
                            this.name = level.name;
                            this.sortOrder = level.sort_order;
                            window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                        },
                        resetForm() {
                            this.editingId = null;
                            this.actionUrl = '{{ route('admin.basic-education-levels.store') }}';
                            this.stage = 'early_childhood';
                            this.name = '';
                            this.sortOrder = 0;
                        }
                    }"
                    class="space-y-6"
                >
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                        <div class="mb-1 flex items-center justify-between">
                            <h3 class="text-lg font-bold text-slate-900" x-text="editingId ? 'Edit School Level' : 'Add School Level'"></h3>
                            <button type="button" x-show="editingId" @click="resetForm()" class="text-xs font-semibold text-slate-500 hover:text-slate-800">Cancel Edit</button>
                        </div>
                        <p class="mb-5 text-xs text-slate-500">The level list is configurable from Nursery through Senior High School.</p>

                        <form :action="actionUrl" method="POST" class="space-y-4">
                            @csrf
                            <input type="hidden" name="_section" value="{{ $activeSection }}">
                            <template x-if="editingId">
                                <input type="hidden" name="_method" value="PUT">
                            </template>
                            <div>
                                <label for="basic-education-stage" class="mb-1 block text-xs font-semibold text-slate-700">School Stage</label>
                                <select id="basic-education-stage" name="stage" x-model="stage" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                                    @foreach(\App\Models\BasicEducationLevel::STAGES as $stageValue => $stageLabel)
                                        <option value="{{ $stageValue }}">{{ $stageLabel }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="basic-education-name" class="mb-1 block text-xs font-semibold text-slate-700">Level Name</label>
                                <input id="basic-education-name" type="text" name="name" x-model="name" maxlength="100" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                            </div>
                            <div>
                                <label for="basic-education-sort-order" class="mb-1 block text-xs font-semibold text-slate-700">Display Order</label>
                                <input id="basic-education-sort-order" type="number" name="sort_order" x-model.number="sortOrder" min="0" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                            </div>
                            <button type="submit" class="w-full rounded-lg bg-[#0b381b] py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-900">
                                <span x-text="editingId ? 'Save Level Changes' : '+ Add School Level'"></span>
                            </button>
                        </form>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                        <h3 class="mb-4 text-lg font-bold text-slate-900">School Levels ({{ $basicEducationLevels->count() }})</h3>
                        <div class="space-y-5">
                            @foreach(\App\Models\BasicEducationLevel::STAGES as $stageValue => $stageLabel)
                                <div class="space-y-2">
                                    <h4 class="text-xs font-bold uppercase tracking-wide text-slate-500">{{ $stageLabel }}</h4>
                                    @forelse($basicEducationLevels->where('stage', $stageValue) as $basicEducationLevel)
                                        <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 p-3">
                                            <div class="min-w-0">
                                                <p class="text-sm font-semibold text-slate-900">{{ $basicEducationLevel->name }}</p>
                                                <p class="text-xs text-slate-500">Order {{ $basicEducationLevel->sort_order }}</p>
                                            </div>
                                            <div class="flex shrink-0 items-center gap-2">
                                                <button type="button" @click='startEdit(@json($basicEducationLevel))' class="rounded-lg px-3 py-1.5 text-xs font-semibold text-[#0b381b] hover:bg-emerald-50">Edit</button>
                                                <form action="{{ route('admin.basic-education-levels.destroy', $basicEducationLevel) }}" method="POST" onsubmit="return confirm('Delete this school level?');">
                                                    @csrf
                                                    <input type="hidden" name="_section" value="{{ $activeSection }}">
                                                    @method('DELETE')
                                                    <button type="submit" class="rounded-lg px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">Delete</button>
                                                </form>
                                            </div>
                                        </div>
                                    @empty
                                        <p class="rounded-xl border border-dashed border-slate-200 p-3 text-xs text-slate-500">No levels in this stage yet.</p>
                                    @endforelse
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div
                    x-data="{
                        editingId: null,
                        actionUrl: '{{ route('admin.senior-high-tracks.store') }}',
                        category: 'academic',
                        name: '',
                        sortOrder: 0,
                        startEdit(track) {
                            this.editingId = track.id;
                            this.actionUrl = '/admin-test/senior-high-tracks/' + track.id;
                            this.category = track.category;
                            this.name = track.name;
                            this.sortOrder = track.sort_order;
                            window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                        },
                        resetForm() {
                            this.editingId = null;
                            this.actionUrl = '{{ route('admin.senior-high-tracks.store') }}';
                            this.category = 'academic';
                            this.name = '';
                            this.sortOrder = 0;
                        }
                    }"
                    class="space-y-6"
                >
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                        <div class="mb-1 flex items-center justify-between">
                            <h3 class="text-lg font-bold text-slate-900" x-text="editingId ? 'Edit Senior High Track' : 'Add Senior High Track'"></h3>
                            <button type="button" x-show="editingId" @click="resetForm()" class="text-xs font-semibold text-slate-500 hover:text-slate-800">Cancel Edit</button>
                        </div>
                        <p class="mb-5 text-xs text-slate-500">Manage Academic and Technical Vocational tracks and strands displayed under Senior High School.</p>

                        <form :action="actionUrl" method="POST" class="space-y-4">
                            @csrf
                            <input type="hidden" name="_section" value="{{ $activeSection }}">
                            <template x-if="editingId">
                                <input type="hidden" name="_method" value="PUT">
                            </template>
                            <div>
                                <label for="senior-high-category" class="mb-1 block text-xs font-semibold text-slate-700">Track Category</label>
                                <select id="senior-high-category" name="category" x-model="category" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                                    @foreach(\App\Models\SeniorHighTrack::CATEGORIES as $categoryValue => $categoryLabel)
                                        <option value="{{ $categoryValue }}">{{ $categoryLabel }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="senior-high-track-name" class="mb-1 block text-xs font-semibold text-slate-700">Track or Strand Name</label>
                                <input id="senior-high-track-name" type="text" name="name" x-model="name" maxlength="150" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                            </div>
                            <div>
                                <label for="senior-high-track-sort-order" class="mb-1 block text-xs font-semibold text-slate-700">Display Order</label>
                                <input id="senior-high-track-sort-order" type="number" name="sort_order" x-model.number="sortOrder" min="0" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                            </div>
                            <button type="submit" class="w-full rounded-lg bg-[#0b381b] py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-900">
                                <span x-text="editingId ? 'Save Track Changes' : '+ Add Senior High Track'"></span>
                            </button>
                        </form>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                        <h3 class="mb-4 text-lg font-bold text-slate-900">Senior High Tracks ({{ $seniorHighTracks->count() }})</h3>
                        <div class="space-y-3">
                            @forelse($seniorHighTracks as $seniorHighTrack)
                                <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 p-3">
                                    <div class="min-w-0">
                                        <span class="text-[10px] font-bold uppercase text-[#0b381b]">
                                            {{ \App\Models\SeniorHighTrack::CATEGORIES[$seniorHighTrack->category] ?? $seniorHighTrack->category }}
                                        </span>
                                        <p class="text-sm font-semibold text-slate-900">{{ $seniorHighTrack->name }}</p>
                                        <p class="text-xs text-slate-500">Order {{ $seniorHighTrack->sort_order }}</p>
                                    </div>
                                    <div class="flex shrink-0 items-center gap-2">
                                        <button type="button" @click='startEdit(@json($seniorHighTrack))' class="rounded-lg px-3 py-1.5 text-xs font-semibold text-[#0b381b] hover:bg-emerald-50">Edit</button>
                                        <form action="{{ route('admin.senior-high-tracks.destroy', $seniorHighTrack) }}" method="POST" onsubmit="return confirm('Delete this Senior High track?');">
                                            @csrf
                                            <input type="hidden" name="_section" value="{{ $activeSection }}">
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <p class="py-4 text-center text-sm text-slate-500">No Senior High tracks configured yet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </section>
