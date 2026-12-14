        <section
            x-data="{
                editingId: null,
                actionUrl: '{{ route('osas-service-cards.store') }}',
                title: '',
                subtitle: '',
                summary: '',
                icon: 'users',
                showInOverview: true,
                showInDetails: true,
                detailDescription: '',
                locationNote: '',
                scheduleNote: '',
                contactEmail: '',
                contactPhone: '',
                itemsHeading: 'Services',
                itemsInput: '',
                sortOrder: 0,
                startEdit(card) {
                    this.editingId = card.id;
                    this.actionUrl = '/osas-service-cards/' + card.id;
                    this.title = card.title ?? '';
                    this.subtitle = card.subtitle ?? '';
                    this.summary = card.summary ?? '';
                    this.icon = card.icon ?? 'users';
                    this.showInOverview = Boolean(card.show_in_overview);
                    this.showInDetails = Boolean(card.show_in_details);
                    this.detailDescription = card.detail_description ?? '';
                    this.locationNote = card.location_note ?? '';
                    this.scheduleNote = card.schedule_note ?? '';
                    this.contactEmail = card.contact_email ?? '';
                    this.contactPhone = card.contact_phone ?? '';
                    this.itemsHeading = card.items_heading ?? 'Services';
                    this.itemsInput = Array.isArray(card.items_list) ? card.items_list.join('\n') : '';
                    this.sortOrder = card.sort_order ?? 0;
                    window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                },
                resetForm() {
                    this.editingId = null;
                    this.actionUrl = '{{ route('osas-service-cards.store') }}';
                    this.title = '';
                    this.subtitle = '';
                    this.summary = '';
                    this.icon = 'users';
                    this.showInOverview = true;
                    this.showInDetails = true;
                    this.detailDescription = '';
                    this.locationNote = '';
                    this.scheduleNote = '';
                    this.contactEmail = '';
                    this.contactPhone = '';
                    this.itemsHeading = 'Services';
                    this.itemsInput = '';
                    this.sortOrder = 0;
                }
            }"
            class="grid grid-cols-1 lg:grid-cols-12 gap-8"
        >
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl shadow-xs border border-slate-200 h-fit">
                <div class="flex items-center justify-between mb-1">
                    <h2 class="text-xl font-bold text-slate-900" x-text="editingId ? 'Edit OSAS Program Card' : 'Add OSAS Program Card'"></h2>
                    <button type="button" x-show="editingId" @click="resetForm()" class="text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer">
                        Cancel Edit
                    </button>
                </div>
                <p class="text-xs text-slate-500 mb-5">Configure cards for "What We Offer" and the detailed service cards below.</p>

                <form :action="actionUrl" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_section" value="{{ $activeSection }}">
                    <template x-if="editingId">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Card Title</label>
                        <input type="text" name="title" x-model="title" required placeholder="e.g. Sports Development" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Subtitle (Detailed Card)</label>
                        <input type="text" name="subtitle" x-model="subtitle" placeholder="e.g. On-campus & off-campus sports programs" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Short Summary ("What We Offer")</label>
                        <textarea name="summary" x-model="summary" rows="2" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Icon</label>
                            <select name="icon" x-model="icon" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white focus:border-[#0b381b] focus:ring-[#0b381b]">
                                <option value="users">Organizations (People)</option>
                                <option value="trophy">Sports (Trophy)</option>
                                <option value="heart">Guidance (Heart)</option>
                                <option value="briefcase">Career (Briefcase)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Order</label>
                            <input type="number" name="sort_order" x-model="sortOrder" min="0" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-5 pt-1">
                        <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                            <input type="checkbox" name="show_in_overview" value="1" x-model="showInOverview" class="rounded border-slate-300 text-[#0b381b] focus:ring-[#0b381b]">
                            <span>Show in "What We Offer"</span>
                        </label>
                        <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                            <input type="checkbox" name="show_in_details" value="1" x-model="showInDetails" class="rounded border-slate-300 text-[#0b381b] focus:ring-[#0b381b]">
                            <span>Show in Detailed Cards</span>
                        </label>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Detailed Description (Optional)</label>
                        <textarea name="detail_description" x-model="detailDescription" rows="2" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Location Note (Optional)</label>
                            <input type="text" name="location_note" x-model="locationNote" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Schedule Note (Optional)</label>
                            <input type="text" name="schedule_note" x-model="scheduleNote" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Email (Optional)</label>
                            <input type="text" name="contact_email" x-model="contactEmail" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Phone (Optional)</label>
                            <input type="text" name="contact_phone" x-model="contactPhone" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">List Heading</label>
                            <input type="text" name="items_heading" x-model="itemsHeading" placeholder="e.g. Common Sports" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Bullet Items <span class="text-slate-400 font-normal">(1 per line)</span></label>
                            <textarea name="items_input" x-model="itemsInput" rows="3" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-[#0b381b] text-white text-sm font-semibold rounded-lg hover:bg-emerald-900 transition cursor-pointer">
                        <span x-text="editingId ? 'Save Card Changes' : '+ Add OSAS Program Card'"></span>
                    </button>
                </form>
            </div>

            <div class="lg:col-span-7 bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                <h2 class="text-xl font-bold text-slate-900 mb-4">OSAS Program Cards ({{ $osasServiceCards->count() }})</h2>
                <div class="space-y-3">
                    @forelse($osasServiceCards as $card)
                        <div class="flex items-center justify-between gap-4 p-3 border border-slate-200 rounded-xl hover:bg-slate-50">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full bg-emerald-100 text-[#0b381b]">{{ ucfirst($card->icon) }}</span>
                                    @if($card->show_in_overview)
                                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-amber-200/80 text-slate-800">Overview</span>
                                    @endif
                                    @if($card->show_in_details)
                                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-slate-100 text-slate-700">Detail Card</span>
                                    @endif
                                    <span class="text-[10px] text-slate-400">Order: {{ $card->sort_order }}</span>
                                </div>
                                <h3 class="text-sm font-bold text-slate-900 mt-1 truncate">{{ $card->title }}</h3>
                                <p class="text-xs text-slate-500 truncate">{{ $card->summary }}</p>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <button type="button" @click='startEdit(@json($card))' class="text-xs font-semibold text-[#0b381b] hover:text-emerald-900 px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition cursor-pointer">
                                    Edit
                                </button>
                                <form action="{{ route('osas-service-cards.destroy', $card) }}" method="POST" onsubmit="return confirm('Delete this program card?');">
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
                        <p class="text-sm text-slate-500 py-4 text-center">No OSAS program cards added yet.</p>
                    @endforelse
                </div>
            </div>
        </section>
