        <section
            x-data="{
                editingId: null,
                actionUrl: '{{ route('emergency-procedures.store') }}',
                title: '',
                subtitle: '',
                icon: 'fire',
                stepsInput: '',
                sortOrder: 0,
                formatStepsForTextarea(steps) {
                    if (!Array.isArray(steps)) return '';
                    const lines = [];
                    steps.forEach(step => {
                        if (typeof step === 'string') {
                            lines.push(step);
                        } else {
                            if (step.text) lines.push(step.text);
                            if (Array.isArray(step.sub_items)) {
                                step.sub_items.forEach(sub => lines.push('- ' + sub));
                            }
                        }
                    });
                    return lines.join('\n');
                },
                startEdit(proc) {
                    this.editingId = proc.id;
                    this.actionUrl = '/emergency-procedures/' + proc.id;
                    this.title = proc.title ?? '';
                    this.subtitle = proc.subtitle ?? '';
                    this.icon = proc.icon ?? 'alert';
                    this.stepsInput = this.formatStepsForTextarea(proc.steps);
                    this.sortOrder = proc.sort_order ?? 0;
                    window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                },
                resetForm() {
                    this.editingId = null;
                    this.actionUrl = '{{ route('emergency-procedures.store') }}';
                    this.title = '';
                    this.subtitle = '';
                    this.icon = 'fire';
                    this.stepsInput = '';
                    this.sortOrder = 0;
                }
            }"
            class="grid grid-cols-1 lg:grid-cols-12 gap-8"
        >
            <!-- Add / Edit Form -->
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl shadow-xs border border-slate-200 h-fit">
                <div class="flex items-center justify-between mb-1">
                    <h2 class="text-xl font-bold text-slate-900" x-text="editingId ? 'Edit Emergency Procedure' : 'Add Emergency Procedure'"></h2>
                    <button
                        type="button"
                        x-show="editingId"
                        @click="resetForm()"
                        class="text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer"
                    >
                        Cancel Edit
                    </button>
                </div>
                <p class="text-xs text-slate-500 mb-5">Create step-by-step emergency response cards (Fire, Earthquake, Severe Weather, Medical, etc.).</p>

                <form :action="actionUrl" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_section" value="{{ $activeSection }}">
                    <template x-if="editingId">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Procedure Title</label>
                        <input
                            type="text"
                            name="title"
                            x-model="title"
                            required
                            placeholder="e.g. Fire, Earthquake, Severe Weather"
                            class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Subtitle (Optional)</label>
                        <input
                            type="text"
                            name="subtitle"
                            x-model="subtitle"
                            placeholder="e.g. Suspicious person, package, activity, or bomb threat"
                            class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                        >
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Card Icon</label>
                            <select name="icon" x-model="icon" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white focus:border-[#0b381b] focus:ring-[#0b381b]">
                                <option value="fire">Fire</option>
                                <option value="medical">Medical Emergency</option>
                                <option value="weather">Severe Weather</option>
                                <option value="earthquake">Earthquake</option>
                                <option value="alert">Urgent Situation (Warning)</option>
                                <option value="shield">Violent Incident (Shield)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Order</label>
                            <input type="number" name="sort_order" x-model="sortOrder" min="0" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">
                            Procedure Steps <span class="text-slate-400 font-normal">(1 step per line; start line with <code class="text-slate-600">- </code> for sub-bullets)</span>
                        </label>
                        <textarea
                            name="steps_input"
                            x-model="stepsInput"
                            rows="6"
                            required
                            placeholder="Call the authorities.&#10;- Bureau of Fire Protection: 0917-000-0000&#10;- Municipal Police Station: 0918-000-0000&#10;State who, what, where, when, why, and how the situation occurred."
                            class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                        ></textarea>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-[#0b381b] text-white text-sm font-semibold rounded-lg hover:bg-emerald-900 transition cursor-pointer">
                        <span x-text="editingId ? 'Save Procedure Changes' : '+ Add Emergency Procedure'"></span>
                    </button>
                </form>
            </div>

            <!-- Saved Procedures List -->
            <div class="lg:col-span-7 bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                <h2 class="text-xl font-bold text-slate-900 mb-4">Emergency Procedures ({{ $emergencyProcedures->count() }})</h2>
                <div class="space-y-3">
                    @forelse($emergencyProcedures as $proc)
                        <div class="flex items-center justify-between gap-4 p-3 border border-slate-200 rounded-xl hover:bg-slate-50">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full bg-emerald-100 text-[#0b381b]">
                                        {{ ucfirst($proc->icon) }}
                                    </span>
                                    <span class="text-[10px] text-slate-400">
                                        {{ count($proc->steps ?? []) }} steps &bull; Order: {{ $proc->sort_order }}
                                    </span>
                                </div>
                                <h3 class="text-sm font-bold text-slate-900 mt-1 truncate">{{ $proc->title }}</h3>
                                @if($proc->subtitle)
                                    <p class="text-xs text-slate-500 truncate">{{ $proc->subtitle }}</p>
                                @endif
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <button
                                    type="button"
                                    @click='startEdit(@json($proc))'
                                    class="text-xs font-semibold text-[#0b381b] hover:text-emerald-900 px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition cursor-pointer"
                                >
                                    Edit
                                </button>
                                <form action="{{ route('emergency-procedures.destroy', $proc) }}" method="POST" onsubmit="return confirm('Delete this emergency procedure?');">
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
                        <p class="text-sm text-slate-500 py-4 text-center">No emergency procedures added yet.</p>
                    @endforelse
                </div>
            </div>
        </section>
