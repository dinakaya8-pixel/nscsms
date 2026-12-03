<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($programs as $program)
        @php
            $programSlug = $program->programDetail?->slug ?: \Illuminate\Support\Str::slug($program->code ?: $program->title);
            $imagePath = $program->image_path ?: 'images/placeholder.png';
            $externalImageExtension = strtolower(pathinfo((string) parse_url($imagePath, PHP_URL_PATH), PATHINFO_EXTENSION));
            $isExternalImage = \Illuminate\Support\Str::startsWith($imagePath, ['http://', 'https://'])
                && in_array($externalImageExtension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif'], true);
            $imageExists = $isExternalImage
                || (\Illuminate\Support\Str::startsWith($imagePath, 'storage/')
                    ? \Illuminate\Support\Facades\Storage::disk('public')->exists(\Illuminate\Support\Str::after($imagePath, 'storage/'))
                    : \Illuminate\Support\Facades\File::exists(public_path($imagePath)));
            $programImage = $imageExists ? ($isExternalImage ? $imagePath : asset($imagePath)) : asset('images/placeholder.png');
        @endphp
        <div class="group relative h-72 rounded-2xl border border-slate-200 overflow-hidden bg-[#0b381b] shadow-xs hover:shadow-xl hover:shadow-emerald-950/20 hover:-translate-y-1 transition-all duration-300 ease-out flex flex-col justify-between">
            <!-- Background Image -->
            <img
                src="{{ $programImage }}"
                alt="{{ $program->code }}"
                onerror="this.onerror=null;this.src='{{ asset('images/placeholder.png') }}'"
                class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105"
            >

            <!-- Default Subtle Scrim + Hover Darkened Overlay (like the first card) -->
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/35 to-slate-950/15 group-hover:from-[#062110]/95 group-hover:via-[#0b381b]/85 group-hover:to-[#062110]/75 transition-all duration-300"></div>

            <!-- Card Content -->
            <div class="relative z-10 h-full p-6 flex flex-col justify-between text-white">
                <!-- Top Block: Code, Title & Hover-Revealed Description -->
                <div class="transition-transform duration-300 ease-out group-hover:translate-y-0">
                    <span class="inline-block text-xs font-extrabold uppercase tracking-widest text-amber-300 drop-shadow-2xs">
                        {{ $program->code }}
                    </span>

                    <h3 class="text-lg sm:text-xl font-extrabold text-white mt-1 leading-snug drop-shadow-2xs">
                        {{ $program->title }}
                    </h3>

                    <!-- Description smoothly reveals & expands on hover -->
                    <p class="mt-2.5 text-xs sm:text-sm text-slate-100/95 leading-relaxed line-clamp-3 opacity-0 max-h-0 translate-y-2 overflow-hidden group-hover:opacity-100 group-hover:max-h-40 group-hover:translate-y-0 transition-all duration-300 ease-out">
                        {{ $program->description }}
                    </p>
                </div>

                <!-- Bottom Action Button (matches the white button on the first card) -->
                <div class="pt-3 flex items-center justify-between gap-3">
                    <a
                        href="{{ route('programs.show', $programSlug) }}"
                        class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-white text-slate-900 hover:bg-amber-300 text-xs font-bold shadow-sm transition-colors duration-200 cursor-pointer"
                    >
                        View Program Page
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center">
            <p class="text-sm font-medium text-[#0b381b]">{{ $emptyMessage }}</p>
        </div>
    @endforelse
</div>