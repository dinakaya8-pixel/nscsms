        <section
            x-data="{
                editingId: null,
                actionUrl: '{{ route('board-members.store') }}',
                parentId: '',
                name: '',
                role: '',
                department: '',
                groupLabel: '',
                sortOrder: 0,
                startEdit(member) {
                    this.editingId = member.id;
                    this.actionUrl = '/board-members/' + member.id;
                    this.parentId = member.parent_id ?? '';
                    this.name = member.name;
                    this.role = member.role;
                    this.department = member.department ?? '';
                    this.groupLabel = member.group_label ?? '';
                    this.sortOrder = member.sort_order ?? 0;
                    window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                },
                resetForm() {
                    this.editingId = null;
                    this.actionUrl = '{{ route('board-members.store') }}';
                    this.parentId = '';
                    this.name = '';
                    this.role = '';
                    this.department = '';
                    this.groupLabel = '';
                    this.sortOrder = 0;
                }
            }"
            class="space-y-8"
        >
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- Add / Edit Form -->
                <div class="lg:col-span-5 bg-white p-6 rounded-2xl shadow-xs border border-slate-200 h-fit">
                    <div class="flex items-center justify-between mb-1">
                        <h2 class="text-xl font-bold text-slate-900" x-text="editingId ? 'Edit Board Member' : 'Add Board Member'"></h2>
                        <button
                            type="button"
                            x-show="editingId"
                            @click="resetForm()"
                            class="text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer"
                        >
                            Cancel Edit
                        </button>
                    </div>
                    <p class="text-xs text-slate-500 mb-5">Build or adjust the Administration &amp; Board hierarchy.</p>

                    <form action="{{ route('board-members.store') }}" :action="actionUrl" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <input type="hidden" name="_section" value="{{ $activeSection }}">
                        <template x-if="editingId">
                            <input type="hidden" name="_method" value="PUT">
                        </template>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Reports To (Parent Position)</label>
                            <select name="parent_id" x-model="parentId" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                                <option value="">— Top Level (Root Node) —</option>
                                @foreach($allBoardMembers as $member)
                                    <option value="{{ $member->id }}">{{ $member->name }} ({{ $member->role }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Full Name</label>
                            <input type="text" name="name" x-model="name" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Position / Role</label>
                            <input type="text" name="role" x-model="role" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>

                        <div class="grid grid-cols-3 gap-3">
                            <div class="col-span-2">
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Office / Unit (Optional)</label>
                                <input type="text" name="department" x-model="department" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Order</label>
                                <input type="number" name="sort_order" x-model="sortOrder" min="0" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">
                                Umbrella / Category Label <span class="text-slate-400 font-normal">(Optional)</span>
                            </label>
                            <input
                                type="text"
                                name="group_label"
                                x-model="groupLabel"
                                list="group-label-suggestions"
                                placeholder="e.g. Board of Trustees, Academic Deans"
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                            >
                            <datalist id="group-label-suggestions">
                                @foreach($allBoardMembers->pluck('group_label')->filter()->unique() as $existingLabel)
                                    <option value="{{ $existingLabel }}">
                                @endforeach
                            </datalist>
                            <p class="text-[11px] text-slate-400 mt-1">Members under the same parent with the same label are grouped together.</p>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Portrait Photo</label>
                            <input type="file" name="photo" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-[#0b381b] hover:file:bg-emerald-100">
                        </div>

                        <button type="submit" class="w-full py-2.5 bg-[#0b381b] text-white text-sm font-semibold rounded-lg hover:bg-emerald-900 transition cursor-pointer">
                            <span x-text="editingId ? 'Save Changes' : '+ Add Board Member'"></span>
                        </button>
                    </form>
                </div>

                <!-- Member Directory List -->
                <div class="lg:col-span-7 bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                    <h2 class="text-xl font-bold text-slate-900 mb-4">Board &amp; Administration Members ({{ $allBoardMembers->count() }})</h2>
                    <div class="space-y-3">
                        @forelse($allBoardMembers as $member)
                            <div class="flex items-center justify-between p-3 border border-slate-200 rounded-xl hover:bg-slate-50">
                                <div class="flex items-center space-x-3">
                                    @if($member->photo)
                                        <img src="{{ asset($member->photo) }}" alt="{{ $member->name }}" class="w-12 h-12 rounded-full object-cover object-top bg-slate-200">
                                    @else
                                        <div class="w-12 h-12 rounded-full bg-emerald-100 text-[#0b381b] font-bold text-xs flex items-center justify-center">
                                            {{ collect(explode(' ', $member->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('') }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="flex items-center space-x-2">
                                            <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-emerald-100 text-[#0b381b] rounded">{{ $member->role }}</span>
                                            @if($member->parent)
                                                <span class="text-[10px] text-slate-500">Reports to: {{ $member->parent->name }}</span>
                                            @else
                                                <span class="text-[10px] font-semibold text-amber-700">Top Level</span>
                                            @endif
                                        </div>
                                        <h3 class="text-sm font-bold text-slate-900 mt-0.5">{{ $member->name }}</h3>
                                        @if($member->department)
                                            <p class="text-xs text-slate-500">{{ $member->department }}</p>
                                        @endif
                                        @if($member->group_label)
                                            <span class="inline-block mt-1 text-[10px] font-bold uppercase px-2 py-0.5 bg-amber-100 text-amber-900 rounded">
                                                {{ $member->group_label }}
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="flex items-center space-x-2">
                                    <button
                                        type="button"
                                        @click='startEdit(@json($member))'
                                        class="text-xs font-semibold text-[#0b381b] hover:text-emerald-900 px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition cursor-pointer"
                                    >
                                        Edit
                                    </button>
                                    <form action="{{ route('board-members.destroy', $member) }}" method="POST" onsubmit="return confirm('Delete this member?');">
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
                            <p class="text-sm text-slate-500 py-4 text-center">No board members found in the database.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Live Tree Preview in Sandbox -->
            <div class="bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                <h3 class="text-base font-bold text-slate-900 mb-4">Live Tree Preview</h3>
                <div class="bg-slate-50 rounded-2xl border border-slate-200 p-6">
                    @if($boardRoots->isEmpty())
                        <p class="text-xs text-slate-500 text-center py-6">Add a board member above to preview the tree.</p>
                    @else
                        <x-org-chart :roots="$boardRoots" :members="$allBoardMembers" />
                    @endif
                </div>
            </div>
        </section>
