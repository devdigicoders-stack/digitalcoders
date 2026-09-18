@props([
    'id' => 'faq-' . uniqid(),
    'question' => '',
    'answer' => ''
])

<div class="accordion-item dc-card transition-all duration-300 border border-slate-200 overflow-hidden">
    <button type="button" 
            class="faq-accordion-btn w-full p-6 text-left flex items-center justify-between gap-4 focus:outline-none focus:bg-slate-50 hover:bg-slate-50/80 transition-colors"
            aria-expanded="false" 
            aria-controls="panel-{{ $id }}" 
            id="button-{{ $id }}">
        <span class="text-base md:text-lg font-bold text-slate-900 leading-snug">
            {{ $question }}
        </span>
        <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center flex-shrink-0 text-slate-600 accordion-icon">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
            </svg>
        </div>
    </button>

    <div id="panel-{{ $id }}" 
         class="accordion-content px-6" 
         role="region" 
         aria-labelledby="button-{{ $id }}">
        <div class="pb-6 pt-2 text-slate-600 text-sm md:text-base leading-relaxed border-t border-slate-100">
            {{ $answer }}
        </div>
    </div>
</div>
