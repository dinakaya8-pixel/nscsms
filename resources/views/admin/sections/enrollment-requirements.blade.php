        <section
            x-data="{
                editingId: null,
                actionUrl: '{{ route('enrollment-requirements.store') }}',
                studentType: 'freshmen',
                title: '',
                description: '',
                sortOrder: 0,
                filterType: 'all',
                startEdit(req) {
                    this.editingId = req.id;
                    this.actionUrl = '/enrollment-requirements/' + req.id;
                    this.studentType = req.student_type ?? 'freshmen';
                    this.title = req.title ?? '';
                    this.description = req.description ?? '';
                    this.sortOrder = req.sort_order ?? 0;
                    window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                },
                resetForm() {
                    this.editingId = null;
                    this.actionUrl = '{{ route('enrollment-requirements.store') }}';
                    this.studentType = 'freshmen';
                    this.title = '';
                    this.description = '';
                    this.sortOrder = 0;
                }
            }"
            class="grid grid-cols-1 lg:grid-cols-12 gap-8"
        >
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl shadow-xs border border-slate-200 h-fit">
                <div class="flex items-center justify-between mb-1">
                    <h2 class="text-xl font-bold text-slate-900" x-text="editingId ? 'Edit Document Requirement' : 'Add Document Requirement'"></h2>
                    <button type="button" x-show="editingId" @click="resetForm()" class="text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer">
                        Cancel Edit
                    </button>
                </div>
                <p class="text-xs text-slate-500 mb-5">Manage admission document requirements per student category.</p>

                <form :action="actionUrl" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_section" value="{{ $activeSection }}">
                    <template x-if="editingId">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Student Type</label>
                            <select name="student_type" x-model="studentType" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white focus:border-[#0b381b] focus:ring-[#0b381b]">
                                @foreach(\App\Models\EnrollmentRequirement::TYPES as $typeKey => $typeInfo)
                                    <option value="{{ $typeKey }}">{{ $typeInfo['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Order</label>
                            <input type="number" name="sort_order" x-model="sortOrder" min="0" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Document / Requirement Title</label>
                        <input type="text" name="title" x-model="title" required placeholder="e.g. Form 138 (Report Card)" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Details / Instructions (Optional)</label>
                        <textarea name="description" x-model="description" rows="2" placeholder="e.g. Original copy from Senior High School" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-[#0b381b] text-white text-sm font-semibold rounded-lg hover:bg-emerald-900 transition cursor-pointer">
                        <span x-text="editingId ? 'Save Requirement Changes' : '+ Add Document Requirement'"></span>
                    </button>
                </form>
            </div>

            <div class="lg:col-span-7 bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                    <h2 class="text-xl font-bold text-slate-900">Document Requirements ({{ $enrollmentRequirements->count() }})</h2>

                    <div class="flex flex-wrap gap-1.5">
                        <button type="button" @click="filterType = 'all'" :class="filterType === 'all' ? 'bg-[#0b381b] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-2.5 py-1 rounded-lg text-xs font-semibold transition cursor-pointer">All</button>
                        @foreach(\App\Models\EnrollmentRequirement::TYPES as $typeKey => $typeInfo)
                            <button type="button" @click="filterType = '{{ $typeKey }}'" :class="filterType === '{{ $typeKey }}' ? 'bg-[#0b381b] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-2.5 py-1 rounded-lg text-xs font-semibold transition cursor-pointer">{{ $typeInfo['label'] }}</button>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-3">
                    @forelse($enrollmentRequirements as $req)
                        @php
                            $typeLabel = \App\Models\EnrollmentRequirement::TYPES[$req->student_type]['label'] ?? ucfirst($req->student_type);
                        @endphp
                        <div
                            x-show="filterType === 'all' || filterType === '{{ $req->student_type }}'"
                            class="flex items-center justify-between gap-4 p-3 border border-slate-200 rounded-xl hover:bg-slate-50"
                        >
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full bg-emerald-100 text-[#0b381b]">{{ $typeLabel }}</span>
                                    <span class="text-[10px] text-slate-400">Order: {{ $req->sort_order }}</span>
                                </div>
                                <h3 class="text-sm font-bold text-slate-900 mt-1 truncate">{{ $req->title }}</h3>
                                @if($req->description)
                                    <p class="text-xs text-slate-500 truncate">{{ $req->description }}</p>
                                @endif
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <button type="button" @click='startEdit(@json($req))' class="text-xs font-semibold text-[#0b381b] hover:text-emerald-900 px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition cursor-pointer">
                                    Edit
                                </button>
                                <form action="{{ route('enrollment-requirements.destroy', $req) }}" method="POST" onsubmit="return confirm('Delete this requirement?');">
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
                        <p class="text-sm text-slate-500 py-4 text-center">No database requirements added yet (public view displays default items).</p>
                    @endforelse
                </div>
            </div>
        </section>
