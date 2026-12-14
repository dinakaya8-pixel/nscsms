        <section
            x-data="{
                editingId: null,
                actionUrl: '{{ route('office-directories.store') }}',
                name: '',
                category: '',
                phone: '',
                email: '',
                sortOrder: 0,
                startEdit(office) {
                    this.editingId = office.id;
                    this.actionUrl = '/office-directories/' + office.id;
                    this.name = office.name;
                    this.category = office.category;
                    this.phone = office.phone ?? '';
                    this.email = office.email ?? '';
                    this.sortOrder = office.sort_order ?? 0;
                    window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                },
                resetForm() {
                    this.editingId = null;
                    this.actionUrl = '{{ route('office-directories.store') }}';
                    this.name = '';
                    this.category = '';
                    this.phone = '';
                    this.email = '';
                    this.sortOrder = 0;
                }
            }"
            class="grid grid-cols-1 lg:grid-cols-12 gap-8"
        >
            <!-- Add / Edit Form -->
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl shadow-xs border border-slate-200 h-fit">
                <div class="flex items-center justify-between mb-1">
                    <h2 class="text-xl font-bold text-slate-900" x-text="editingId ? 'Edit Directory Office' : 'Add Directory Office'"></h2>
                    <button
                        type="button"
                        x-show="editingId"
                        @click="resetForm()"
                        class="text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer"
                    >
                        Cancel Edit
                    </button>
                </div>
                <p class="text-xs text-slate-500 mb-5">Manage departments, offices, and contact channels on the Office Directory page.</p>

                <form :action="actionUrl" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_section" value="{{ $activeSection }}">
                    <template x-if="editingId">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Office / Department Name</label>
                        <input type="text" name="name" x-model="name" required placeholder="e.g. Office of the Registrar" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Category / Group</label>
                            <input
                                type="text"
                                name="category"
                                x-model="category"
                                list="office-category-suggestions"
                                required
                                placeholder="e.g. Colleges, Academics Support"
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                            >
                            <datalist id="office-category-suggestions">
                                @foreach($offices->pluck('category')->filter()->unique() as $existingCategory)
                                    <option value="{{ $existingCategory }}">
                                @endforeach
                            </datalist>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Order</label>
                            <input type="number" name="sort_order" x-model="sortOrder" min="0" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Phone / Mobile (Optional)</label>
                            <input type="text" name="phone" x-model="phone" placeholder="+63 917 000 0000" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Email Address (Optional)</label>
                            <input type="email" name="email" x-model="email" placeholder="office@nsc.edu.ph" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-[#0b381b] text-white text-sm font-semibold rounded-lg hover:bg-emerald-900 transition cursor-pointer">
                        <span x-text="editingId ? 'Save Office Changes' : '+ Add Office'"></span>
                    </button>
                </form>
            </div>

            <!-- Directory List -->
            <div class="lg:col-span-7 bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                <h2 class="text-xl font-bold text-slate-900 mb-4">Directory Offices ({{ $offices->count() }})</h2>
                <div class="space-y-3">
                    @forelse($offices as $office)
                        <div class="flex items-center justify-between gap-4 p-3 border border-slate-200 rounded-xl hover:bg-slate-50">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-emerald-100 text-[#0b381b] rounded">{{ $office->category }}</span>
                                    <span class="text-[10px] text-slate-400">Order: {{ $office->sort_order }}</span>
                                </div>
                                <h3 class="text-sm font-bold text-slate-900 mt-1">{{ $office->name }}</h3>
                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500 mt-0.5">
                                    @if($office->phone)
                                        <span>{{ $office->phone }}</span>
                                    @endif
                                    @if($office->email)
                                        <span>{{ $office->email }}</span>
                                    @endif
                                </div>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <button
                                    type="button"
                                    @click='startEdit(@json($office))'
                                    class="text-xs font-semibold text-[#0b381b] hover:text-emerald-900 px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition cursor-pointer"
                                >
                                    Edit
                                </button>
                                <form action="{{ route('office-directories.destroy', $office) }}" method="POST" onsubmit="return confirm('Delete this office?');">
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
                        <p class="text-sm text-slate-500 py-4 text-center">No directory offices added yet.</p>
                    @endforelse
                </div>
            </div>
        </section>
