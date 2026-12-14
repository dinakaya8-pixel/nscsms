        <section
            x-data="{
                editingId: null,
                actionUrl: '{{ route('osas-organizations.store') }}',
                name: '',
                specialization: '',
                facultyAdviser: '',
                presidentHead: '',
                sortOrder: 0,
                startEdit(org) {
                    this.editingId = org.id;
                    this.actionUrl = '/osas-organizations/' + org.id;
                    this.name = org.name ?? '';
                    this.specialization = org.specialization ?? '';
                    this.facultyAdviser = org.faculty_adviser ?? '';
                    this.presidentHead = org.president_head ?? '';
                    this.sortOrder = org.sort_order ?? 0;
                    window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                },
                resetForm() {
                    this.editingId = null;
                    this.actionUrl = '{{ route('osas-organizations.store') }}';
                    this.name = '';
                    this.specialization = '';
                    this.facultyAdviser = '';
                    this.presidentHead = '';
                    this.sortOrder = 0;
                }
            }"
            class="grid grid-cols-1 lg:grid-cols-12 gap-8"
        >
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl shadow-xs border border-slate-200 h-fit">
                <div class="flex items-center justify-between mb-1">
                    <h2 class="text-xl font-bold text-slate-900" x-text="editingId ? 'Edit Student Organization' : 'Add Student Organization'"></h2>
                    <button type="button" x-show="editingId" @click="resetForm()" class="text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer">
                        Cancel Edit
                    </button>
                </div>
                <p class="text-xs text-slate-500 mb-5">Manage accredited student organizations, councils, and officers.</p>

                <form :action="actionUrl" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_section" value="{{ $activeSection }}">
                    <template x-if="editingId">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Organization Name</label>
                        <input type="text" name="name" x-model="name" required placeholder="e.g. Student Council of Leaders (SCL)" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Specialization</label>
                            <input type="text" name="specialization" x-model="specialization" required placeholder="e.g. Student Government — General" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Order</label>
                            <input type="number" name="sort_order" x-model="sortOrder" min="0" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Faculty Adviser (Optional)</label>
                        <input type="text" name="faculty_adviser" x-model="facultyAdviser" placeholder="e.g. Juan Dela Cruz" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">President / Head (Optional)</label>
                        <input type="text" name="president_head" x-model="presidentHead" placeholder="e.g. Maria Santos" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-[#0b381b] text-white text-sm font-semibold rounded-lg hover:bg-emerald-900 transition cursor-pointer">
                        <span x-text="editingId ? 'Save Organization Changes' : '+ Add Student Organization'"></span>
                    </button>
                </form>
            </div>

            <div class="lg:col-span-7 bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                <h2 class="text-xl font-bold text-slate-900 mb-4">Accredited Organizations ({{ $osasOrganizations->count() }})</h2>
                <div class="space-y-3">
                    @forelse($osasOrganizations as $org)
                        <div class="flex items-center justify-between gap-4 p-3 border border-slate-200 rounded-xl hover:bg-slate-50">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full bg-emerald-100 text-[#0b381b]">{{ $org->specialization }}</span>
                                    <span class="text-[10px] text-slate-400">Order: {{ $org->sort_order }}</span>
                                </div>
                                <h3 class="text-sm font-bold text-slate-900 mt-1 truncate">{{ $org->name }}</h3>
                                <p class="text-xs text-slate-500 truncate">
                                    Adviser: {{ $org->faculty_adviser ?: '—' }} &bull; Head: {{ $org->president_head ?: '—' }}
                                </p>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <button type="button" @click='startEdit(@json($org))' class="text-xs font-semibold text-[#0b381b] hover:text-emerald-900 px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition cursor-pointer">
                                    Edit
                                </button>
                                <form action="{{ route('osas-organizations.destroy', $org) }}" method="POST" onsubmit="return confirm('Delete this organization?');">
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
                        <p class="text-sm text-slate-500 py-4 text-center">No student organizations added yet.</p>
                    @endforelse
                </div>
            </div>
        </section>
