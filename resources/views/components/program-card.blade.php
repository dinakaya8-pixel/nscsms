@props([
    'program',
    'layout' => 'grid',
])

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
    $layoutClasses = $layout === 'slider'
        ? 'h-[420px] w-[85%] shrink-0 snap-start p-6 sm:w-[320px] lg:w-[350px]'
        : 'h-[360px] w-full p-5';
@endphp

<article {{ $attributes->merge(['class' => "program-card group relative flex {$layoutClasses} flex-col justify-end overflow-hidden rounded-2xl bg-slate-900 shadow-lg ring-1 ring-white/10 transition-all duration-300 ease-out hover:-translate-y-1 hover:scale-[1.02] hover:shadow-2xl hover:shadow-emerald-950/30"]) }}>
    <img
        src="{{ $programImage }}"
        alt="{{ $program->code }}"
        onerror="this.onerror=null;this.src='{{ asset('images/placeholder.png') }}'"
        class="absolute inset-0 h-full w-full object-cover opacity-75 transition duration-500 group-hover:scale-105"
    >
    <div class="absolute inset-0 bg-gradient-to-t from-[#062110]/95 via-black/45 to-transparent"></div>
    <div class="relative z-10 flex flex-col gap-3">
        <div class="flex items-center justify-between gap-2">
            <span class="inline-block rounded-md border border-amber-300/30 bg-[#0b381b]/80 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-amber-300 backdrop-blur-md">
                {{ $program->code }}
            </span>
            {{ $slot }}
        </div>
        <h4 class="text-xl font-bold leading-snug text-white">{{ $program->title }}</h4>
        <p class="line-clamp-3 text-xs leading-relaxed text-slate-200">{{ $program->description }}</p>
        <a href="{{ route('programs.show', $programSlug) }}" class="inline-flex items-center gap-1 text-xs font-bold text-amber-300 transition hover:text-white">
            <span>View Program Page</span>
            <span class="transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true">&rarr;</span>
        </a>
    </div>
</article>
