        <section
            x-data="{
                editingId: null,
                actionUrl: '{{ route('admin.programs.store') }}',
                code: '',
                title: '',
                description: '',
                startEdit(program) {
                    this.editingId = program.id;
                    this.actionUrl = '/admin-test/programs/' + program.id;
                    this.code = program.code;
                    this.title = program.title;
                    this.description = program.description;
                    window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                },
                resetForm() {
                    this.editingId = null;
                    this.actionUrl = '{{ route('admin.programs.store') }}';
                    this.code = '';
                    this.title = '';
                    this.description = '';
                }
            }"
            class="grid grid-cols-1 lg:grid-cols-12 gap-8"
        >
            <!-- Form -->
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl shadow-xs border border-slate-200 h-fit">
                <div class="flex items-center justify-between mb-1">
                    <h2 class="text-xl font-bold text-slate-900" x-text="editingId ? 'Edit Program Card' : 'Add Program Card'"></h2>
                    <button type="button" x-show="editingId" @click="resetForm()" class="text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer">
                        Cancel Edit
                    </button>
                </div>
                <p class="text-xs text-slate-500 mb-5">Manage College degree and Professional Teaching Certificate Program (PTCP) cards in their landing-page sections.</p>

                <form :action="actionUrl" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_section" value="{{ $activeSection }}">
                    <template x-if="editingId">
                        <input type="hidden" name="_method" value="PUT">
                    </template>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Program Code (e.g., BSIT, BSOA, BSHM, BSED, BEED, PTCP)</label>
                        <input type="text" name="code" x-model="code" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Full Program Title</label>
                        <input type="text" name="title" x-model="title" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Short Description</label>
                        <textarea name="description" x-model="description" rows="3" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Background Image</label>
                        <input type="file" name="image" accept="image/*" :required="!editingId" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-[#0b381b] hover:file:bg-emerald-100">
                    </div>
                    <button type="submit" class="w-full py-2.5 bg-[#0b381b] text-white text-sm font-semibold rounded-lg hover:bg-emerald-900 transition">
                        <span x-text="editingId ? 'Save Program Changes' : '+ Add Program'"></span>
                    </button>
                </form>
            </div>

            <!-- List -->
            <div class="lg:col-span-7 bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                <h2 class="text-xl font-bold text-slate-900 mb-4">College and PTCP Programs ({{ $programs->count() }})</h2>
                <div class="space-y-3">
                    @forelse($programs as $program)
                        <div class="flex items-center justify-between p-3 border border-slate-200 rounded-xl hover:bg-slate-50">
                            <div class="flex items-center space-x-3">
                                <img src="{{ asset($program->image_path) }}" alt="{{ $program->code }}" class="w-14 h-14 rounded-lg object-cover bg-slate-200">
                                <div>
                                    <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-emerald-100 text-[#0b381b] rounded">{{ $program->code }}</span>
                                    <h3 class="text-sm font-bold text-slate-900 mt-0.5">{{ $program->title }}</h3>
                                    <p class="text-xs text-slate-500 line-clamp-1">{{ $program->description }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" @click='startEdit(@json($program))' class="text-xs font-semibold text-[#0b381b] hover:text-emerald-900 px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition cursor-pointer">
                                    Edit
                                </button>
                                <form action="{{ route('admin.programs.destroy', $program) }}" method="POST" onsubmit="return confirm('Delete this program?');">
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
                        <p class="text-sm text-slate-500 py-4 text-center">No programs found in the database.</p>
                    @endforelse
                </div>
            </div>
        </section>
