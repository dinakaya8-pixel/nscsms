        <section id="course-guide-options" class="space-y-6">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Manage Course Guide Selections</h2>
                <p class="mt-1 text-sm text-slate-600">
                    Create interest options and choose which college programs each option recommends.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
                <form action="{{ route('course-guide-options.store') }}" method="POST" class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs lg:col-span-5">
                    @csrf
                    <input type="hidden" name="_section" value="{{ $activeSection }}">
                    <h3 class="text-base font-bold text-slate-900">Add Selection Option</h3>

                    <div>
                        <label for="course-guide-title" class="mb-1 block text-xs font-semibold text-slate-700">Option Title</label>
                        <input
                            id="course-guide-title"
                            type="text"
                            name="title"
                            value="{{ old('title') }}"
                            required
                            maxlength="255"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                        >
                    </div>

                    <div>
                        <label for="course-guide-description" class="mb-1 block text-xs font-semibold text-slate-700">Description</label>
                        <textarea
                            id="course-guide-description"
                            name="description"
                            rows="3"
                            required
                            maxlength="1000"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                        >{{ old('description') }}</textarea>
                    </div>

                    <div>
                        <label for="course-guide-sort-order" class="mb-1 block text-xs font-semibold text-slate-700">Display Order</label>
                        <input
                            id="course-guide-sort-order"
                            type="number"
                            name="sort_order"
                            value="{{ old('sort_order', 0) }}"
                            min="0"
                            required
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                        >
                    </div>

                    <fieldset class="space-y-2">
                        <legend class="text-xs font-semibold text-slate-700">Connected College Programs</legend>
                        @forelse($courseGuidePrograms as $program)
                            <label class="flex items-start gap-2 rounded-lg border border-slate-200 p-3 text-sm text-slate-700">
                                <input
                                    type="checkbox"
                                    name="program_ids[]"
                                    value="{{ $program->id }}"
                                    @checked(in_array($program->id, (array) old('program_ids', [])))
                                    class="mt-0.5 rounded border-slate-300 text-[#0b381b] focus:ring-[#0b381b]"
                                >
                                <span>
                                    <span class="font-semibold">{{ $program->code }}</span>
                                    <span class="block text-xs text-slate-500">{{ $program->title }}</span>
                                </span>
                            </label>
                        @empty
                            <p class="rounded-lg border border-dashed border-slate-300 p-3 text-xs text-slate-500">
                                Add college programs before connecting them to a selection.
                            </p>
                        @endforelse
                    </fieldset>

                    <button type="submit" class="w-full rounded-lg bg-[#0b381b] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-900">
                        Add Selection Option
                    </button>
                </form>

                <div class="space-y-3 lg:col-span-7">
                    <h3 class="text-base font-bold text-slate-900">Existing Selection Options ({{ $courseGuideOptions->count() }})</h3>
                    @forelse($courseGuideOptions as $option)
                        <details class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
                            <summary class="cursor-pointer list-none">
                                <span class="font-semibold text-slate-900">{{ $option->title }}</span>
                                <span class="ml-2 text-xs text-slate-500">Order {{ $option->sort_order }}</span>
                                <span class="mt-1 block text-xs text-slate-500">
                                    Connected programs: {{ $option->programs->pluck('code')->join(', ') ?: 'None' }}
                                </span>
                            </summary>

                            <form action="{{ route('course-guide-options.update', $option) }}" method="POST" class="mt-4 space-y-4 border-t border-slate-100 pt-4">
                                @csrf
                                <input type="hidden" name="_section" value="{{ $activeSection }}">
                                @method('PUT')

                                <div>
                                    <label for="course-guide-title-{{ $option->id }}" class="mb-1 block text-xs font-semibold text-slate-700">Option Title</label>
                                    <input
                                        id="course-guide-title-{{ $option->id }}"
                                        type="text"
                                        name="title"
                                        value="{{ $option->title }}"
                                        required
                                        maxlength="255"
                                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                                    >
                                </div>

                                <div>
                                    <label for="course-guide-description-{{ $option->id }}" class="mb-1 block text-xs font-semibold text-slate-700">Description</label>
                                    <textarea
                                        id="course-guide-description-{{ $option->id }}"
                                        name="description"
                                        rows="3"
                                        required
                                        maxlength="1000"
                                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                                    >{{ $option->description }}</textarea>
                                </div>

                                <div>
                                    <label for="course-guide-sort-order-{{ $option->id }}" class="mb-1 block text-xs font-semibold text-slate-700">Display Order</label>
                                    <input
                                        id="course-guide-sort-order-{{ $option->id }}"
                                        type="number"
                                        name="sort_order"
                                        value="{{ $option->sort_order }}"
                                        min="0"
                                        required
                                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                                    >
                                </div>

                                <fieldset class="space-y-2">
                                    <legend class="text-xs font-semibold text-slate-700">Connected College Programs</legend>
                                    @forelse($courseGuidePrograms as $program)
                                        <label class="flex items-start gap-2 rounded-lg border border-slate-200 p-3 text-sm text-slate-700">
                                            <input
                                                type="checkbox"
                                                name="program_ids[]"
                                                value="{{ $program->id }}"
                                                @checked($option->programs->contains('id', $program->id))
                                                class="mt-0.5 rounded border-slate-300 text-[#0b381b] focus:ring-[#0b381b]"
                                            >
                                            <span>
                                                <span class="font-semibold">{{ $program->code }}</span>
                                                <span class="block text-xs text-slate-500">{{ $program->title }}</span>
                                            </span>
                                        </label>
                                    @empty
                                        <p class="rounded-lg border border-dashed border-slate-300 p-3 text-xs text-slate-500">
                                            Add college programs before connecting them to a selection.
                                        </p>
                                    @endforelse
                                </fieldset>

                                <button type="submit" class="rounded-lg bg-[#0b381b] px-4 py-2 text-xs font-semibold text-white transition hover:bg-emerald-900">
                                    Save Changes
                                </button>
                            </form>

                            <form action="{{ route('course-guide-options.destroy', $option) }}" method="POST" class="mt-3" onsubmit="return confirm('Delete this course guide selection?');">
                                @csrf
                                <input type="hidden" name="_section" value="{{ $activeSection }}">
                                @method('DELETE')
                                <button type="submit" class="rounded-lg px-4 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-50 hover:text-red-800">
                                    Delete Selection
                                </button>
                            </form>
                        </details>
                    @empty
                        <p class="rounded-xl border border-dashed border-slate-300 bg-white p-6 text-sm text-slate-500">
                            No course guide selections have been created yet.
                        </p>
                    @endforelse
                </div>
            </div>
        </section>
