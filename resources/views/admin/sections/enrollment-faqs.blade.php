        <section
            x-data="{
                editingId: null,
                actionUrl: '{{ route('enrollment-faqs.store') }}',
                question: '',
                answer: '',
                subHeading: '',
                subDescription: '',
                bulletsInput: '',
                sortOrder: 0,
                startEdit(faq) {
                    this.editingId = faq.id;
                    this.actionUrl = '/enrollment-faqs/' + faq.id;
                    this.question = faq.question ?? '';
                    this.answer = faq.answer ?? '';
                    this.subHeading = faq.sub_heading ?? '';
                    this.subDescription = faq.sub_description ?? '';
                    this.bulletsInput = Array.isArray(faq.bullets) ? faq.bullets.join('\n') : '';
                    this.sortOrder = faq.sort_order ?? 0;
                    window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                },
                resetForm() {
                    this.editingId = null;
                    this.actionUrl = '{{ route('enrollment-faqs.store') }}';
                    this.question = '';
                    this.answer = '';
                    this.subHeading = '';
                    this.subDescription = '';
                    this.bulletsInput = '';
                    this.sortOrder = 0;
                }
            }"
            class="grid grid-cols-1 lg:grid-cols-12 gap-8"
        >
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl shadow-xs border border-slate-200 h-fit">
                <div class="flex items-center justify-between mb-1">
                    <h2 class="text-xl font-bold text-slate-900" x-text="editingId ? 'Edit Enrollment FAQ' : 'Add Enrollment FAQ'"></h2>
                    <button type="button" x-show="editingId" @click="resetForm()" class="text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer">
                        Cancel Edit
                    </button>
                </div>
                <p class="text-xs text-slate-500 mb-5">Manage admission questions, sub-headings, and bullet guidelines.</p>

                <form :action="actionUrl" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_section" value="{{ $activeSection }}">
                    <template x-if="editingId">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="grid grid-cols-4 gap-3">
                        <div class="col-span-3">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Question</label>
                            <input type="text" name="question" x-model="question" required placeholder="e.g. What if I am a former student who wants to be readmitted?" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Order</label>
                            <input type="number" name="sort_order" x-model="sortOrder" min="0" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Answer Paragraph (Optional)</label>
                        <textarea name="answer" x-model="answer" rows="3" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Sub-heading (Optional)</label>
                        <input type="text" name="sub_heading" x-model="subHeading" placeholder="e.g. Categories of International Student Applicants" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Sub-heading Note (Optional)</label>
                        <textarea name="sub_description" x-model="subDescription" rows="2" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Bullet Items <span class="text-slate-400 font-normal">(1 per line)</span></label>
                        <textarea name="bullets_input" x-model="bulletsInput" rows="4" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-[#0b381b] text-white text-sm font-semibold rounded-lg hover:bg-emerald-900 transition cursor-pointer">
                        <span x-text="editingId ? 'Save FAQ Changes' : '+ Add Enrollment FAQ'"></span>
                    </button>
                </form>
            </div>

            <div class="lg:col-span-7 bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                <h2 class="text-xl font-bold text-slate-900 mb-4">Enrollment FAQs ({{ $enrollmentFaqs->count() }})</h2>
                <div class="space-y-3">
                    @forelse($enrollmentFaqs as $faq)
                        <div class="flex items-center justify-between gap-4 p-3 border border-slate-200 rounded-xl hover:bg-slate-50">
                            <div class="min-w-0">
                                <span class="text-[10px] text-slate-400">Order: {{ $faq->sort_order }}</span>
                                <h3 class="text-sm font-bold text-slate-900 truncate">{{ $faq->question }}</h3>
                                <p class="text-xs text-slate-500 truncate">
                                    {{ $faq->answer ?: ($faq->sub_heading ?: 'Bullet list FAQ') }}
                                </p>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <button type="button" @click='startEdit(@json($faq))' class="text-xs font-semibold text-[#0b381b] hover:text-emerald-900 px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition cursor-pointer">
                                    Edit
                                </button>
                                <form action="{{ route('enrollment-faqs.destroy', $faq) }}" method="POST" onsubmit="return confirm('Delete this FAQ?');">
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
                        <p class="text-sm text-slate-500 py-4 text-center">No database FAQs added yet (public view displays default FAQs).</p>
                    @endforelse
                </div>
            </div>
        </section>
