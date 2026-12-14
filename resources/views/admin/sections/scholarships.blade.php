        <section
            x-data="{
                editingId: null,
                actionUrl: '{{ route('scholarships.store') }}',
                section: 'ched',
                title: '',
                benefitHighlight: '',
                description: '',
                requirementsInput: '',
                stepsInput: '',
                sortOrder: 0,
                startEdit(item) {
                    this.editingId = item.id;
                    this.actionUrl = '/scholarships/' + item.id;
                    this.section = item.section ?? 'ched';
                    this.title = item.title ?? '';
                    this.benefitHighlight = item.benefit_highlight ?? '';
                    this.description = item.description ?? '';
                    this.requirementsInput = Array.isArray(item.requirements) ? item.requirements.join('\n') : '';
                    this.stepsInput = Array.isArray(item.application_steps) ? item.application_steps.join('\n') : '';
                    this.sortOrder = item.sort_order ?? 0;
                    window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                },
                resetForm() {
                    this.editingId = null;
                    this.actionUrl = '{{ route('scholarships.store') }}';
                    this.section = 'ched';
                    this.title = '';
                    this.benefitHighlight = '';
                    this.description = '';
                    this.requirementsInput = '';
                    this.stepsInput = '';
                    this.sortOrder = 0;
                }
            }"
            class="grid grid-cols-1 lg:grid-cols-12 gap-8"
        >
            <!-- Add / Edit Form -->
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl shadow-xs border border-slate-200 h-fit">
                <div class="flex items-center justify-between mb-1">
                    <h2 class="text-xl font-bold text-slate-900" x-text="editingId ? 'Edit Scholarship' : 'Add Scholarship'"></h2>
                    <button
                        type="button"
                        x-show="editingId"
                        @click="resetForm()"
                        class="text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer"
                    >
                        Cancel Edit
                    </button>
                </div>
                <p class="text-xs text-slate-500 mb-5">Manage CHED and government/partner financial aid accordions.</p>

                <form :action="actionUrl" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_section" value="{{ $activeSection }}">
                    <template x-if="editingId">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Section Group</label>
                            <select name="section" x-model="section" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white focus:border-[#0b381b] focus:ring-[#0b381b]">
                                <option value="ched">CHED Scholarship Programs</option>
                                <option value="government">Other / Government Scholarships</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Order</label>
                            <input type="number" name="sort_order" x-model="sortOrder" min="0" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Program Title</label>
                        <input type="text" name="title" x-model="title" required placeholder="e.g. Tertiary Education Subsidy (TES)" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Benefit / Grant Highlight (Optional)</label>
                        <input type="text" name="benefit_highlight" x-model="benefitHighlight" placeholder="e.g. ₱13,500 per semester, or ₱27,000 per school year." class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Overview Description</label>
                        <textarea name="description" x-model="description" rows="3" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">
                            Requirements <span class="text-slate-400 font-normal">(One bullet per line)</span>
                        </label>
                        <textarea name="requirements_input" x-model="requirementsInput" rows="3" placeholder="A bona fide student officially enrolled at NSC." class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">
                            Application Steps <span class="text-slate-400 font-normal">(One step per line)</span>
                        </label>
                        <textarea name="steps_input" x-model="stepsInput" rows="3" placeholder="Complete enrollment at NSC.&#10;Submit required documents to the Scholarship Office." class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-[#0b381b] text-white text-sm font-semibold rounded-lg hover:bg-emerald-900 transition cursor-pointer">
                        <span x-text="editingId ? 'Save Scholarship Changes' : '+ Add Scholarship Program'"></span>
                    </button>
                </form>
            </div>

            <!-- Saved Scholarships List -->
            <div class="lg:col-span-7 bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                <h2 class="text-xl font-bold text-slate-900 mb-4">Scholarship Programs ({{ $scholarships->count() }})</h2>
                <div class="space-y-3">
                    @forelse($scholarships as $item)
                        <div class="flex items-center justify-between gap-4 p-3 border border-slate-200 rounded-xl hover:bg-slate-50">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full {{ $item->section === 'ched' ? 'bg-emerald-100 text-[#0b381b]' : 'bg-amber-300/90 text-slate-900' }}">
                                        {{ $item->section === 'ched' ? 'CHED Program' : 'Government / Other' }}
                                    </span>
                                    <span class="text-[10px] text-slate-400">Order: {{ $item->sort_order }}</span>
                                </div>
                                <h3 class="text-sm font-bold text-slate-900 mt-1 truncate">{{ $item->title }}</h3>
                                @if($item->benefit_highlight)
                                    <p class="text-xs font-medium text-[#0b381b] truncate">{{ $item->benefit_highlight }}</p>
                                @endif
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <button
                                    type="button"
                                    @click='startEdit(@json($item))'
                                    class="text-xs font-semibold text-[#0b381b] hover:text-emerald-900 px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition cursor-pointer"
                                >
                                    Edit
                                </button>
                                <form action="{{ route('scholarships.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete this scholarship program?');">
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
                        <p class="text-sm text-slate-500 py-4 text-center">No scholarship programs added yet.</p>
                    @endforelse
                </div>
            </div>
        </section>
