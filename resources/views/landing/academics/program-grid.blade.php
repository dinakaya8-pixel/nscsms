<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($programs as $program)
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-xl hover:shadow-emerald-950/15 transition-all duration-300 ease-out hover:scale-[1.03] hover:-translate-y-1 group flex flex-col">
            <div class="overflow-hidden h-48">
                <img src="{{ asset($program->image_path) }}" alt="{{ $program->code }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
            </div>
            <div class="p-6 flex-grow flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold text-[#0b381b] uppercase tracking-wider">{{ $program->code }}</span>
                    <h3 class="text-lg font-bold text-slate-900 mt-1 mb-2 group-hover:text-[#0b381b] transition-colors">{{ $program->title }}</h3>
                    <p class="text-sm text-slate-600">{{ $program->description }}</p>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center">
            <p class="text-sm font-medium text-[#0b381b]">{{ $emptyMessage }}</p>
        </div>
    @endforelse
</div>
