<div id="health-protocols" x-show="activeTab === 'more-health'" x-cloak x-transition.opacity.duration.300ms>
    <x-page-banner
        badge="Safety and Health Office Protocol"
        title="Health Protocols"
        subtitle="Review the procedures below to support a safe and healthy NSC community."
        image="images/nsc-people.jpg"
    />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
        @if($healthProtocols->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500 dark:border-neutral-700 dark:bg-neutral-900">
                No safety and health protocols have been published yet.
            </div>
        @else
            <div class="grid grid-cols-1 items-stretch gap-6 lg:grid-cols-2">
                @foreach($healthProtocols as $protocol)
                    <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs dark:border-neutral-700 dark:bg-neutral-900">
                        <div class="flex items-center gap-3.5 border-b border-slate-200 bg-slate-50/90 px-6 py-4 dark:border-neutral-700 dark:bg-neutral-800">
                            <span
                                x-data="{ icon: @js($protocol->icon) }"
                                x-html="window.healthProtocolIconMarkup(icon)"
                                class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-emerald-900/10 text-[#0b381b] dark:bg-neutral-700 dark:text-neutral-200"
                            ></span>
                            <h2 class="text-base font-extrabold leading-snug text-slate-900">
                                {{ $protocol->title }}
                            </h2>
                        </div>

                        <ol class="divide-y divide-slate-200 px-6 dark:divide-neutral-700">
                            @forelse($protocol->items as $item)
                                <li class="flex items-start gap-3.5 py-4">
                                    <span class="mt-0.5 flex size-7 shrink-0 items-center justify-center rounded-full bg-emerald-900/10 text-xs font-bold text-[#0b381b] dark:bg-neutral-700 dark:text-neutral-200">
                                        {{ $loop->iteration }}
                                    </span>
                                    <p class="min-w-0 flex-1 text-sm leading-relaxed text-slate-700">
                                        {{ $item->detail }}
                                    </p>
                                </li>
                            @empty
                                <li class="py-5 text-sm text-slate-500">
                                    No steps have been added to this protocol yet.
                                </li>
                            @endforelse
                        </ol>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</div>
