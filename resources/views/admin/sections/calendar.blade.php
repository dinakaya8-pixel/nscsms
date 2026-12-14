        <section
            x-data="{
                editingId: null,
                actionUrl: '{{ route('academic-calendar.store') }}',
                updateUrl: '{{ route('academic-calendar.update', ['academicCalendarEvent' => '__event_id__']) }}',
                academicTerm: '',
                title: '',
                category: 'Academic',
                startDate: '',
                endDate: '',
                notes: '',
                sortOrder: 0,
                toInputDate(val) {
                    return val ? String(val).slice(0, 10) : '';
                },
                startEdit(entry) {
                    this.editingId = entry.id;
                    this.actionUrl = this.updateUrl.replace('__event_id__', entry.id);
                    this.academicTerm = entry.academic_term ?? '';
                    this.title = entry.title ?? '';
                    this.category = entry.category ?? 'Academic';
                    this.startDate = this.toInputDate(entry.start_date);
                    this.endDate = this.toInputDate(entry.end_date);
                    this.notes = entry.notes ?? '';
                    this.sortOrder = entry.sort_order ?? 0;
                    window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                },
                resetForm() {
                    this.editingId = null;
                    this.actionUrl = '{{ route('academic-calendar.store') }}';
                    this.academicTerm = '';
                    this.title = '';
                    this.category = 'Academic';
                    this.startDate = '';
                    this.endDate = '';
                    this.notes = '';
                    this.sortOrder = 0;
                }
            }"
            class="grid grid-cols-1 lg:grid-cols-12 gap-8"
        >
            <!-- Form -->
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl shadow-xs border border-slate-200 h-fit">
                <div class="flex items-center justify-between mb-1">
                    <h2 class="text-xl font-bold text-slate-900" x-text="editingId ? 'Edit Calendar Entry' : 'Add Calendar Entry'"></h2>
                    <button
                        type="button"
                        x-show="editingId"
                        @click="resetForm()"
                        class="text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer"
                    >
                        Cancel Edit
                    </button>
                </div>
                <p class="text-xs text-slate-500 mb-5">Manage semester milestones, exams, and school dates for the Academic Calendar.</p>

                <form :action="actionUrl" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_section" value="{{ $activeSection }}">
                    <template x-if="editingId">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Academic Term / Semester</label>
                        <input
                            type="text"
                            name="academic_term"
                            x-model="academicTerm"
                            list="calendar-term-suggestions"
                            required
                            placeholder="e.g. 1st Semester SY 2026–2027"
                            class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                        >
                        <datalist id="calendar-term-suggestions">
                            @foreach($calendarEvents->pluck('academic_term')->filter()->unique() as $existingTerm)
                                <option value="{{ $existingTerm }}">
                            @endforeach
                        </datalist>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Event / Milestone Title</label>
                        <input
                            type="text"
                            name="title"
                            x-model="title"
                            required
                            placeholder="e.g. Start of Classes"
                            class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                        >
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Category</label>
                            <input
                                type="text"
                                name="category"
                                x-model="category"
                                list="calendar-category-suggestions"
                                required
                                placeholder="e.g. Enrollment, Exams, Holiday"
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                            >
                            <datalist id="calendar-category-suggestions">
                                @foreach($calendarEvents->pluck('category')->filter()->unique() as $existingCat)
                                    <option value="{{ $existingCat }}">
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
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Start Date</label>
                            <input type="date" name="start_date" x-model="startDate" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">End Date (Optional)</label>
                            <input type="date" name="end_date" x-model="endDate" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Notes (Optional)</label>
                        <textarea name="notes" x-model="notes" rows="2" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-[#0b381b] text-white text-sm font-semibold rounded-lg hover:bg-emerald-900 transition cursor-pointer">
                        <span x-text="editingId ? 'Save Calendar Changes' : '+ Add Calendar Entry'"></span>
                    </button>
                </form>
            </div>

            <!-- Saved List -->
            <div class="lg:col-span-7 bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                <h2 class="text-xl font-bold text-slate-900 mb-4">Calendar Entries ({{ $calendarEvents->count() }})</h2>
                <div class="space-y-3">
                    @forelse($calendarEvents as $entry)
                        <div class="flex items-center justify-between gap-4 p-3 border border-slate-200 rounded-xl hover:bg-slate-50">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-amber-300/90 text-slate-900 rounded-full">{{ $entry->category }}</span>
                                    <span class="text-[11px] font-semibold text-[#0b381b]">{{ $entry->academic_term }}</span>
                                    <span class="text-[11px] text-slate-500">
                                        {{ $entry->start_date?->format('M d, Y') }}
                                        @if($entry->end_date && $entry->end_date->ne($entry->start_date))
                                            &ndash; {{ $entry->end_date->format('M d, Y') }}
                                        @endif
                                    </span>
                                </div>
                                <h3 class="text-sm font-bold text-slate-900 mt-1">{{ $entry->title }}</h3>
                                @if($entry->notes)
                                    <p class="text-xs text-slate-500 truncate">{{ $entry->notes }}</p>
                                @endif
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <button
                                    type="button"
                                    @click='startEdit(@json($entry))'
                                    class="text-xs font-semibold text-[#0b381b] hover:text-emerald-900 px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition cursor-pointer"
                                >
                                    Edit
                                </button>
                                <form action="{{ route('academic-calendar.destroy', $entry) }}" method="POST" onsubmit="return confirm('Delete this calendar entry?');">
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
                        <p class="text-sm text-slate-500 py-4 text-center">No calendar entries added yet.</p>
                    @endforelse
                </div>
            </div>
        </section>
