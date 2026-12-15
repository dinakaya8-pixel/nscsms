@php
    $storedProtocols = $healthProtocols->map(static fn ($protocol): array => [
        'title' => $protocol->title,
        'icon' => $protocol->icon,
        'items' => $protocol->items->pluck('detail')->all(),
    ])->all();

    $protocolSource = old('protocols', $storedProtocols);
    $protocolEditorData = collect(is_array($protocolSource) ? $protocolSource : [])
        ->map(static function ($protocol, $protocolIndex): array {
            $protocol = is_array($protocol) ? $protocol : [];
            $items = is_array($protocol['items'] ?? null) ? $protocol['items'] : [];

            return [
                '_key' => 'protocol-'.$protocolIndex,
                'title' => $protocol['title'] ?? '',
                'icon' => $protocol['icon'] ?? 'shield',
                'items' => collect($items)
                    ->map(static fn ($item, $itemIndex): array => [
                        '_key' => 'protocol-'.$protocolIndex.'-item-'.$itemIndex,
                        'detail' => is_array($item) ? ($item['detail'] ?? '') : (string) $item,
                    ])
                    ->values()
                    ->all(),
            ];
        })
        ->values()
        ->all();
@endphp

<section
    x-data="{
        protocols: @js($protocolEditorData),
        nextKey: 0,
        addProtocol() {
            this.protocols.push({
                _key: `new-protocol-${this.nextKey++}`,
                title: '',
                icon: 'shield',
                items: [],
            });
        },
        removeProtocol(index) {
            this.protocols.splice(index, 1);
        },
        moveProtocol(index, direction) {
            this.moveItemInList(this.protocols, index, direction);
        },
        addStep(protocolIndex) {
            this.protocols[protocolIndex].items.push({
                _key: `new-step-${this.nextKey++}`,
                detail: '',
            });
        },
        removeStep(protocolIndex, stepIndex) {
            this.protocols[protocolIndex].items.splice(stepIndex, 1);
        },
        moveStep(protocolIndex, stepIndex, direction) {
            this.moveItemInList(this.protocols[protocolIndex].items, stepIndex, direction);
        },
        moveItemInList(items, index, direction) {
            const targetIndex = index + direction;
            if (targetIndex < 0 || targetIndex >= items.length) {
                return;
            }

            items.splice(targetIndex, 0, items.splice(index, 1)[0]);
        },
    }"
    class="space-y-6"
>
    <div>
        <h2 class="text-xl font-bold text-slate-900">Safety and Health Office Protocol</h2>
        <p class="mt-1 text-xs text-slate-500">Build protocol cards and numbered steps. Changes appear in the preview as you edit.</p>
    </div>

    @if($errors->any())
        <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-900 dark:bg-red-950 dark:text-red-200">
            Please review the protocol titles, icons, and step text before saving.
        </div>
    @endif

    <form action="{{ route('health-protocols.save') }}" method="POST" class="space-y-6">
        @csrf
        <input type="hidden" name="_section" value="{{ $activeSection }}">

        <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-2">
            <div class="space-y-4">
                <div class="flex items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Protocol cards</h3>
                        <p class="mt-1 text-xs text-slate-500">Add, arrange, or remove cards and their steps.</p>
                    </div>
                    <button
                        type="button"
                        @click="addProtocol()"
                        :disabled="protocols.length >= 50"
                        class="shrink-0 rounded-lg bg-[#0b381b] px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-900 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        Add protocol
                    </button>
                </div>

                <template x-if="protocols.length === 0">
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500 dark:border-neutral-700 dark:bg-neutral-900">
                        No protocols yet. Select <span class="font-semibold text-slate-700">Add protocol</span> to create the first card.
                    </div>
                </template>

                <div class="grid grid-cols-1 gap-4 2xl:grid-cols-2">
                    <template x-for="(protocol, protocolIndex) in protocols" :key="protocol._key">
                        <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
                            <div class="flex items-center gap-3 border-b border-slate-200 bg-slate-50/90 p-4">
                                <span
                                    x-html="window.healthProtocolIconMarkup(protocol.icon)"
                                    class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-emerald-900/10 text-[#0b381b]"
                                ></span>
                                <div class="min-w-0 flex-1">
                                    <label :for="`protocol-title-${protocolIndex}`" class="sr-only">Protocol title</label>
                                    <input
                                        :id="`protocol-title-${protocolIndex}`"
                                        :name="`protocols[${protocolIndex}][title]`"
                                        x-model="protocol.title"
                                        type="text"
                                        maxlength="255"
                                        required
                                        placeholder="Protocol title"
                                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold focus:border-[#0b381b] focus:ring-[#0b381b]"
                                    >
                                </div>
                                <div class="flex shrink-0 items-center gap-1">
                                    <button
                                        type="button"
                                        @click="moveProtocol(protocolIndex, -1)"
                                        :disabled="protocolIndex === 0"
                                        :aria-label="`Move ${protocol.title || 'protocol'} up`"
                                        class="rounded-md px-2 py-1 text-xs font-semibold text-slate-600 transition hover:bg-slate-200 disabled:cursor-not-allowed disabled:opacity-40"
                                    >↑</button>
                                    <button
                                        type="button"
                                        @click="moveProtocol(protocolIndex, 1)"
                                        :disabled="protocolIndex === protocols.length - 1"
                                        :aria-label="`Move ${protocol.title || 'protocol'} down`"
                                        class="rounded-md px-2 py-1 text-xs font-semibold text-slate-600 transition hover:bg-slate-200 disabled:cursor-not-allowed disabled:opacity-40"
                                    >↓</button>
                                    <button
                                        type="button"
                                        @click="removeProtocol(protocolIndex)"
                                        :aria-label="`Delete ${protocol.title || 'protocol'}`"
                                        class="rounded-md px-2 py-1 text-xs font-semibold text-red-700 transition hover:bg-red-50 dark:text-red-300 dark:hover:bg-red-950"
                                    >Delete</button>
                                </div>
                            </div>

                            <div class="space-y-4 p-4">
                                <div>
                                    <label :for="`protocol-icon-${protocolIndex}`" class="mb-1 block text-xs font-semibold text-slate-700">Card icon</label>
                                    <select
                                        :id="`protocol-icon-${protocolIndex}`"
                                        :name="`protocols[${protocolIndex}][icon]`"
                                        x-model="protocol.icon"
                                        required
                                        class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                                    >
                                        @foreach(\App\Models\HealthProtocol::ICONS as $icon => $label)
                                            <option value="{{ $icon }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="flex items-center justify-between gap-3">
                                    <h4 class="text-xs font-bold uppercase tracking-wide text-slate-600">Numbered steps</h4>
                                    <button
                                        type="button"
                                        @click="addStep(protocolIndex)"
                                        :disabled="protocol.items.length >= 50"
                                        class="rounded-md px-2.5 py-1.5 text-xs font-semibold text-[#0b381b] transition hover:bg-emerald-50 disabled:cursor-not-allowed disabled:opacity-50"
                                    >Add step</button>
                                </div>

                                <template x-if="protocol.items.length === 0">
                                    <p class="rounded-lg bg-slate-50 px-3 py-3 text-xs text-slate-500">Add concise steps to this protocol.</p>
                                </template>

                                <ol class="divide-y divide-slate-200">
                                    <template x-for="(step, stepIndex) in protocol.items" :key="step._key">
                                        <li class="flex items-start gap-2.5 py-3 first:pt-0 last:pb-0">
                                            <span
                                                x-text="stepIndex + 1"
                                                class="mt-1 flex size-7 shrink-0 items-center justify-center rounded-full bg-emerald-900/10 text-xs font-bold text-[#0b381b]"
                                            ></span>
                                            <div class="min-w-0 flex-1">
                                                <label :for="`protocol-${protocolIndex}-step-${stepIndex}`" class="sr-only">Step detail</label>
                                                <input
                                                    :id="`protocol-${protocolIndex}-step-${stepIndex}`"
                                                    :name="`protocols[${protocolIndex}][items][${stepIndex}]`"
                                                    x-model="step.detail"
                                                    type="text"
                                                    maxlength="1000"
                                                    required
                                                    placeholder="Enter a concise step"
                                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                                                >
                                            </div>
                                            <div class="flex shrink-0 items-center gap-0.5">
                                                <button
                                                    type="button"
                                                    @click="moveStep(protocolIndex, stepIndex, -1)"
                                                    :disabled="stepIndex === 0"
                                                    :aria-label="`Move step ${stepIndex + 1} up`"
                                                    class="rounded-md px-1.5 py-1 text-xs font-semibold text-slate-600 transition hover:bg-slate-200 disabled:cursor-not-allowed disabled:opacity-40"
                                                >↑</button>
                                                <button
                                                    type="button"
                                                    @click="moveStep(protocolIndex, stepIndex, 1)"
                                                    :disabled="stepIndex === protocol.items.length - 1"
                                                    :aria-label="`Move step ${stepIndex + 1} down`"
                                                    class="rounded-md px-1.5 py-1 text-xs font-semibold text-slate-600 transition hover:bg-slate-200 disabled:cursor-not-allowed disabled:opacity-40"
                                                >↓</button>
                                                <button
                                                    type="button"
                                                    @click="removeStep(protocolIndex, stepIndex)"
                                                    :aria-label="`Delete step ${stepIndex + 1}`"
                                                    class="rounded-md px-1.5 py-1 text-xs font-semibold text-red-700 transition hover:bg-red-50 dark:text-red-300 dark:hover:bg-red-950"
                                                >×</button>
                                            </div>
                                        </li>
                                    </template>
                                </ol>
                            </div>
                        </article>
                    </template>
                </div>
            </div>

            <aside class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Live preview</h3>
                    <p class="mt-1 text-xs text-slate-500">This is how the protocol cards will appear on the public page.</p>
                </div>

                <template x-if="protocols.length === 0">
                    <div class="rounded-xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500">
                        Add a protocol to preview the page layout.
                    </div>
                </template>

                <div class="grid grid-cols-1 gap-4 2xl:grid-cols-2">
                    <template x-for="(protocol, protocolIndex) in protocols" :key="`preview-${protocol._key}`">
                        <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
                            <div class="flex items-center gap-3 border-b border-slate-200 bg-slate-50/90 px-4 py-3">
                                <span
                                    x-html="window.healthProtocolIconMarkup(protocol.icon)"
                                    class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-emerald-900/10 text-[#0b381b]"
                                ></span>
                                <h4 x-text="protocol.title || 'Untitled protocol'" class="text-sm font-bold text-slate-900"></h4>
                            </div>

                            <ol class="divide-y divide-slate-200 px-4">
                                <template x-for="(step, stepIndex) in protocol.items" :key="`preview-${step._key}`">
                                    <li class="flex items-start gap-3 py-3 first:pt-4">
                                        <span
                                            x-text="stepIndex + 1"
                                            class="flex size-6 shrink-0 items-center justify-center rounded-full bg-emerald-900/10 text-[11px] font-bold text-[#0b381b]"
                                        ></span>
                                        <p x-text="step.detail || 'Step details will appear here.'" class="min-w-0 flex-1 text-xs leading-relaxed text-slate-700"></p>
                                    </li>
                                </template>
                                <template x-if="protocol.items.length === 0">
                                    <li class="py-4 text-xs text-slate-500">No steps added yet.</li>
                                </template>
                            </ol>
                        </article>
                    </template>
                </div>
            </aside>
        </div>

        <div class="flex justify-end border-t border-slate-200 pt-5">
            <button type="submit" class="rounded-lg bg-[#0b381b] px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-900">
                Save protocols
            </button>
        </div>
    </form>
</section>
