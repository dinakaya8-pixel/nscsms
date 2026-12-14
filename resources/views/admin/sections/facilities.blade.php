        <section
            x-data="{
                editingId: null,
                actionUrl: '{{ route('facilities.store') }}',
                name: '',
                category: '',
                description: '',
                featuresInput: '',
                sortOrder: 0,
                startEdit(facility) {
                    this.editingId = facility.id;
                    this.actionUrl = '/facilities/' + facility.id;
                    this.name = facility.name;
                    this.category = facility.category;
                    this.description = facility.description;
                    this.featuresInput = Array.isArray(facility.features) ? facility.features.join(', ') : '';
                    this.sortOrder = facility.sort_order ?? 0;
                    window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                },
                resetForm() {
                    this.editingId = null;
                    this.actionUrl = '{{ route('facilities.store') }}';
                    this.name = '';
                    this.category = '';
                    this.description = '';
                    this.featuresInput = '';
                    this.sortOrder = 0;
                }
            }"
            class="grid grid-cols-1 lg:grid-cols-12 gap-8"
        >
            <!-- Add / Edit Form -->
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl shadow-xs border border-slate-200 h-fit">
                <div class="flex items-center justify-between mb-1">
                    <h2 class="text-xl font-bold text-slate-900" x-text="editingId ? 'Edit Facility' : 'Add Facility'"></h2>
                    <button
                        type="button"
                        x-show="editingId"
                        @click="resetForm()"
                        class="text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer"
                    >
                        Cancel Edit
                    </button>
                </div>
                <p class="text-xs text-slate-500 mb-5">Manage campus rooms, labs, and amenities shown in the Facilities showcase.</p>

                <form :action="actionUrl" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_section" value="{{ $activeSection }}">
                    <template x-if="editingId">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Facility Name</label>
                        <input type="text" name="name" x-model="name" required placeholder="e.g. Audio Visual Room" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Category Badge</label>
                            <input
                                type="text"
                                name="category"
                                x-model="category"
                                list="facility-category-suggestions"
                                required
                                placeholder="e.g. Academic, Technology"
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                            >
                            <datalist id="facility-category-suggestions">
                                @foreach($facilities->pluck('category')->filter()->unique() as $existingCategory)
                                    <option value="{{ $existingCategory }}">
                                @endforeach
                            </datalist>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Order</label>
                            <input type="number" name="sort_order" x-model="sortOrder" min="0" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Description</label>
                        <textarea name="description" x-model="description" rows="3" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">
                            Equipment / Features <span class="text-slate-400 font-normal">(Comma-separated)</span>
                        </label>
                        <input
                            type="text"
                            name="features_input"
                            x-model="featuresInput"
                            placeholder="e.g. Projector, Sound System, Recording Equipment"
                            class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Facility Photo (4:3 Recommended)</label>
                        <input type="file" name="image" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-[#0b381b] hover:file:bg-emerald-100">
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-[#0b381b] text-white text-sm font-semibold rounded-lg hover:bg-emerald-900 transition cursor-pointer">
                        <span x-text="editingId ? 'Save Facility Changes' : '+ Add Facility'"></span>
                    </button>
                </form>
            </div>

            <!-- Saved Facilities List -->
            <div class="lg:col-span-7 bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                <h2 class="text-xl font-bold text-slate-900 mb-4">Campus Facilities ({{ $facilities->count() }})</h2>
                <div class="space-y-3">
                    @forelse($facilities as $facility)
                        <div class="flex items-center justify-between gap-4 p-3 border border-slate-200 rounded-xl hover:bg-slate-50">
                            <div class="flex items-center gap-3 min-w-0">
                                @if($facility->image_path)
                                    <img src="{{ asset($facility->image_path) }}" alt="{{ $facility->name }}" class="w-16 h-12 rounded-lg object-cover bg-slate-200 shrink-0">
                                @else
                                    <div class="w-16 h-12 rounded-lg bg-slate-100 text-slate-400 text-[10px] font-semibold flex items-center justify-center shrink-0">
                                        No Photo
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-amber-300/90 text-slate-900 rounded-full">{{ $facility->category }}</span>
                                        <span class="text-[10px] text-slate-400">Order: {{ $facility->sort_order }}</span>
                                    </div>
                                    <h3 class="text-sm font-bold text-slate-900 mt-1 truncate">{{ $facility->name }}</h3>
                                    @if(!empty($facility->features))
                                        <p class="text-xs text-slate-500 truncate">{{ implode(' • ', $facility->features) }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <button
                                    type="button"
                                    @click='startEdit(@json($facility))'
                                    class="text-xs font-semibold text-[#0b381b] hover:text-emerald-900 px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition cursor-pointer"
                                >
                                    Edit
                                </button>
                                <form action="{{ route('facilities.destroy', $facility) }}" method="POST" onsubmit="return confirm('Delete this facility?');">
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
                        <p class="text-sm text-slate-500 py-4 text-center">No facilities added yet.</p>
                    @endforelse
                </div>
            </div>
        </section>
