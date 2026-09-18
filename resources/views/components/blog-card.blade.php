@props([
    'title' => '',
    'date' => '',
    'author' => 'DigitalCoders',
    'image' => '',
    'excerpt' => ''
])

<div class="dc-card overflow-hidden flex flex-col group bg-white border border-slate-200">
    <div class="relative aspect-video w-full overflow-hidden bg-slate-100">
        <img src="{{ asset($image) }}" alt="{{ $title }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500" loading="lazy" width="600" height="337" />
    </div>
    <div class="p-6 md:p-8 flex flex-col justify-between flex-grow space-y-4">
        <div class="space-y-3">
            <div class="flex items-center gap-4 text-xs font-semibold text-slate-400">
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg>
                    {{ $date }}
                </span>
                <span>•</span>
                <span>By {{ $author }}</span>
            </div>
            <h3 class="text-xl font-bold text-slate-900 group-hover:text-blue-600 transition-colors leading-snug">
                {{ $title }}
            </h3>
            <p class="text-slate-600 text-sm leading-relaxed">
                {{ $excerpt }}
            </p>
        </div>

        <div class="pt-4 border-t border-slate-100 flex items-center gap-2 text-sm font-semibold text-blue-600 group-hover:text-blue-700">
            <span>Read Article</span>
            <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
            </svg>
        </div>
    </div>
</div>
