@php
    $levelsByStage = $basicEducationLevels->groupBy('stage');
    $tracksByCategory = $seniorHighTracks->groupBy('category');
    $stageLabels = \App\Models\BasicEducationLevel::STAGES;
    $trackCategories = \App\Models\SeniorHighTrack::CATEGORIES;
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
    @foreach($stageLabels as $stage => $stageLabel)
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <h3 class="text-lg font-bold text-slate-900">{{ $stageLabel }}</h3>

            <div class="mt-4 flex flex-wrap gap-2">
                @forelse($levelsByStage->get($stage, collect()) as $level)
                    <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-[#0b381b]">
                        {{ $level->name }}
                    </span>
                @empty
                    <p class="text-sm text-slate-500">No levels added yet.</p>
                @endforelse
            </div>

            @if($stage === 'senior_high')
                <div class="mt-5 space-y-4 border-t border-slate-200 pt-4">
                    @foreach($trackCategories as $category => $categoryLabel)
                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-wide text-slate-600">{{ $categoryLabel }}</h4>
                            <ul class="mt-2 space-y-1.5">
                                @forelse($tracksByCategory->get($category, collect()) as $track)
                                    <li class="text-sm text-slate-700">{{ $track->name }}</li>
                                @empty
                                    <li class="text-xs text-slate-500">No tracks added yet.</li>
                                @endforelse
                            </ul>
                        </div>
                    @endforeach
                </div>
            @endif
        </article>
    @endforeach
</div>
