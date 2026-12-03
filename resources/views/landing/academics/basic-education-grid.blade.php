@php
    $levelsByStage = $basicEducationLevels->groupBy('stage');
    $tracksByCategory = $seniorHighTracks->groupBy('category');
    $stageLabels = \App\Models\BasicEducationLevel::STAGES;
    $trackCategories = \App\Models\SeniorHighTrack::CATEGORIES;

    $stageMeta = [
        'pre_school' => ['step' => 'Stage 01', 'sub' => 'Early Childhood Foundation'],
        'elementary' => ['step' => 'Stage 02', 'sub' => 'Primary Education (Grades 1–6)'],
        'junior_high' => ['step' => 'Stage 03', 'sub' => 'Secondary Foundation (Grades 7–10)'],
        'senior_high' => ['step' => 'Stage 04', 'sub' => 'Specialized Tracks (Grades 11–12)'],
    ];
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 items-stretch">
    @foreach($stageLabels as $stage => $stageLabel)
        @php
            $stageLevels = $levelsByStage->get($stage, collect());
            $isShs = $stage === 'senior_high';
            $meta = $stageMeta[$stage] ?? ['step' => 'Stage ' . str_pad($loop->iteration, 2, '0', STR_PAD_LEFT), 'sub' => 'Basic Education'];
        @endphp

        <article class="group relative rounded-2xl border border-slate-200/90 bg-white overflow-hidden shadow-xs hover:shadow-xl hover:shadow-emerald-950/10 hover:-translate-y-1 transition-all duration-300 flex flex-col">
            <!-- Top Accent Bar -->
            <div class="h-1.5 w-full {{ $isShs ? 'bg-gradient-to-r from-[#0b381b] via-emerald-700 to-amber-400' : 'bg-[#0b381b]' }}"></div>

            <!-- Card Header -->
            <div class="px-5 pt-5 pb-4 bg-slate-50/70 border-b border-slate-100">
                <div class="flex items-center justify-between gap-2 mb-2">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $isShs ? 'bg-amber-300/90 text-slate-900' : 'bg-emerald-900/10 text-[#0b381b]' }}">
                        {{ $meta['step'] }}
                    </span>

                    @if($stageLevels->isNotEmpty())
                        <span class="text-[11px] font-semibold text-slate-400">
                            {{ $stageLevels->count() }} {{ \Illuminate\Support\Str::plural('Level', $stageLevels->count()) }}
                        </span>
                    @endif
                </div>

                <h3 class="text-lg font-extrabold text-slate-900 tracking-tight group-hover:text-[#0b381b] transition-colors">
                    {{ $stageLabel }}
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">{{ $meta['sub'] }}</p>
            </div>

            <!-- Card Body -->
            <div class="p-5 flex-1 flex flex-col justify-between space-y-5">
                <!-- Grade Levels -->
                <div>
                    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-2.5">
                        Grade Levels
                    </div>

                    @if($stageLevels->isNotEmpty())
                        <div class="flex flex-wrap gap-2">
                            @foreach($stageLevels as $level)
                                <span class="inline-flex items-center gap-1.5 rounded-xl border border-emerald-200/80 bg-emerald-50/70 px-3 py-1.5 text-xs font-bold text-[#0b381b] shadow-2xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#0b381b]"></span>
                                    <span>{{ $level->name }}</span>
                                </span>
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50/60 px-3.5 py-3 text-xs text-slate-400 text-center">
                            No levels added yet.
                        </div>
                    @endif
                </div>

                <!-- Senior High School Tracks Section -->
                @if($isShs)
                    <div class="space-y-3.5 border-t border-slate-200/80 pt-4">
                        @foreach($trackCategories as $category => $categoryLabel)
                            @php
                                $categoryTracks = $tracksByCategory->get($category, collect());
                            @endphp
                            <div class="rounded-xl bg-slate-50/90 border border-slate-200/70 p-3.5">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="w-2 h-2 rounded-full bg-amber-400 shrink-0"></span>
                                    <h4 class="text-[11px] font-extrabold uppercase tracking-wider text-[#0b381b]">
                                        {{ $categoryLabel }}
                                    </h4>
                                </div>

                                @if($categoryTracks->isNotEmpty())
                                    <ul class="space-y-1.5">
                                        @foreach($categoryTracks as $track)
                                            <li class="flex items-start gap-2 text-xs font-medium text-slate-700 leading-snug">
                                                <svg class="w-3.5 h-3.5 text-[#0b381b] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                </svg>
                                                <span>{{ $track->name }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="text-[11px] text-slate-400 italic">No tracks added yet.</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </article>
    @endforeach
</div>