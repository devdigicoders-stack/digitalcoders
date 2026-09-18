@props([
    'title' => 'Project One',
    'category' => 'Web Application',
    'description' => 'A custom software solution built for enterprise scalability and performance.',
    'image' => '',
    'tags' => []
])

<div class="dc-card overflow-hidden flex flex-col group hover:border-blue-300">
    <div class="relative aspect-video w-full overflow-hidden bg-slate-100 border-b border-slate-200/80">
        <img src="{{ asset($image) }}" alt="{{ $title }} - {{ $category }}" class="w-full h-full object-cover object-top transform group-hover:scale-105 transition-transform duration-500" loading="lazy" width="640" height="360" />
        <div class="absolute top-3 left-3">
            <span class="badge-subtle text-xs bg-white/90 backdrop-blur-md shadow-xs">
                {{ $category }}
            </span>
        </div>
    </div>
    <div class="p-6 md:p-8 flex flex-col justify-between flex-grow space-y-4">
        <div class="space-y-3">
            <h3 class="text-xl font-bold text-slate-900 group-hover:text-blue-600 transition-colors">
                {{ $title }}
            </h3>
            <p class="text-slate-600 text-sm leading-relaxed">
                {{ $description }}
            </p>
        </div>

        <div class="pt-4 space-y-4">
            <div class="flex flex-wrap gap-2">
                @foreach ($tags as $tag)
                    <span class="px-2.5 py-1 text-xs font-medium text-slate-600 bg-slate-100 rounded-md border border-slate-200">
                        {{ $tag }}
                    </span>
                @endforeach
            </div>

            <div class="pt-2 flex items-center gap-2 text-sm font-semibold text-blue-600 group-hover:text-blue-700">
                <span>View Project Details</span>
                <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </div>
        </div>
    </div>
</div>
