@props([
    'title' => '',
    'description' => '',
    'icon' => null
])

<div class="dc-card p-6 md:p-8 flex flex-col justify-between group hover:border-blue-300">
    <div class="space-y-4">
        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center border border-blue-100 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300 shadow-xs">
            @if ($icon)
                {!! $icon !!}
            @else
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5" />
                </svg>
            @endif
        </div>
        <h3 class="text-xl font-bold text-slate-900 group-hover:text-blue-600 transition-colors">
            {{ $title }}
        </h3>
        <p class="text-slate-600 text-sm leading-relaxed">
            {{ $description }}
        </p>
    </div>
    <div class="pt-6 mt-6 border-t border-slate-100 flex items-center gap-2 text-sm font-semibold text-blue-600 group-hover:text-blue-700">
        <span>Learn more</span>
        <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
        </svg>
    </div>
</div>
