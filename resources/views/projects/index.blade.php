<x-layouts.app
    title="Our Projects & Portfolio | DigitalCoders"
    description="Explore our latest web development, mobile app, and custom software projects built by DigitalCoders for businesses across India and globally."
    keywords="digitalcoders projects, software development portfolio, web development projects, mobile app portfolio, custom software"
    canonical="{{ route('projects.index') }}"
    ogType="website"
    :ogImage="asset('images/logo.png')"
>
    <!-- Hero Header -->
    <section class="relative bg-gradient-to-br from-[#F5E6D3] via-[#BAF0E3] to-[#D9EDFF] -mt-[90px] pt-[130px] pb-14 font-['Manrope']">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/80 border border-slate-200 text-xs font-extrabold tracking-wider text-[#0052FE] uppercase shadow-2xs mb-4">
                <i class="bi bi-briefcase-fill"></i>
                Our Portfolio
            </span>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight">
                Our Recent <span class="text-[#0052FE]">Best Works</span>
            </h1>
            <p class="mt-4 max-w-2xl mx-auto text-sm sm:text-base text-slate-600 font-medium">
                Discover scalable websites, mobile applications, and enterprise software crafted by our engineering team.
            </p>

            <!-- Category Filter Pills -->
            <div class="mt-8 flex flex-wrap items-center justify-center gap-2.5">
                @foreach (['all' => 'All Projects', 'Website' => 'Website', 'Mobile App' => 'Mobile App', 'Software' => 'Software'] as $typeKey => $typeLabel)
                    <a href="{{ route('projects.index', $typeKey === 'all' ? [] : ['type' => $typeKey]) }}"
                        class="px-5 py-2 rounded-full text-xs sm:text-sm font-bold transition-all {{ $activeType === $typeKey ? 'bg-[#0052FE] text-white shadow-md shadow-blue-500/20' : 'bg-white text-slate-700 border border-slate-200 hover:border-[#0052FE] hover:text-[#0052FE]' }}">
                        {{ $typeLabel }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Projects Grid -->
    <section class="py-14 bg-slate-50 font-['Manrope']">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (count($projects) > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($projects as $project)
                        <div class="group bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-2xs hover:shadow-xl hover:border-[#0052FE]/30 transition-all duration-300 hover:-translate-y-1 flex flex-col justify-between">
                            <div>
                                <div class="relative aspect-[19/9] w-full bg-slate-50 overflow-hidden">
                                    <img
                                        src="{{ $project['image_url'] ?? asset('images/portfolio_project1.jpg') }}"
                                        alt="{{ $project['title'] ?? 'Project' }}"
                                        loading="lazy"
                                        class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500"
                                    >
                                    @if (! empty($project['type']))
                                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-white/95 backdrop-blur-xs text-[11px] font-extrabold text-[#0052FE] shadow-xs">
                                            {{ $project['type'] }}
                                        </span>
                                    @endif
                                </div>
                                <div class="p-5">
                                    <h2 class="text-lg font-extrabold text-slate-900 group-hover:text-[#0052FE] transition-colors leading-snug">
                                        {{ $project['title'] ?? 'Untitled Project' }}
                                    </h2>
                                    @if (! empty($project['description']))
                                        <p class="mt-2 text-xs sm:text-sm text-slate-600 line-clamp-3 leading-relaxed">
                                            {{ $project['description'] }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                            <div class="px-5 pb-5 pt-2 flex items-center justify-between gap-2 border-t border-slate-100">
                                <span class="text-xs font-bold text-slate-500">{{ $project['type'] ?? 'Project' }}</span>
                                <div class="flex items-center gap-3">
                                    @php
                                        $linkStatus = $project['link_status'] ?? false;
                                        $hasLiveLink = ! empty($project['url']) && ($linkStatus === true || $linkStatus === 'true' || $linkStatus === 1 || $linkStatus === '1');
                                    @endphp
                                    @if ($hasLiveLink)
                                        <a href="{{ $project['url'] }}" target="_blank" rel="noopener noreferrer"
                                            class="inline-flex items-center gap-1 text-xs font-extrabold text-emerald-600 hover:text-emerald-700 transition-colors">
                                            <span>View Live</span>
                                            <i class="bi bi-box-arrow-up-right text-[11px]"></i>
                                        </a>
                                    @endif
                                    <button type="button"
                                        data-consultation-trigger="true"
                                        data-consultation-title="{{ $project['title'] ?? 'Project Enquiry' }}"
                                        onclick="window.openConsultationModal('{{ addslashes($project['title'] ?? 'Project Enquiry') }}'); return false;"
                                        class="btn-open-consultation-modal inline-flex items-center gap-1 text-xs font-extrabold text-[#0052FE] hover:text-slate-900 transition-colors cursor-pointer">
                                        <span>Enquire</span>
                                        <i class="bi bi-arrow-up-right"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($projects->hasPages())
                    <div class="mt-12 flex flex-wrap items-center justify-center gap-2">
                        @if ($projects->onFirstPage())
                            <span class="px-4 py-2 rounded-full bg-white border border-slate-200 text-xs font-bold text-slate-400 cursor-not-allowed">
                                &laquo; Previous
                            </span>
                        @else
                            <a href="{{ $projects->previousPageUrl() }}"
                                class="px-4 py-2 rounded-full bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:border-[#0052FE] hover:text-[#0052FE] transition-colors">
                                &laquo; Previous
                            </a>
                        @endif

                        @php
                            $current = $projects->currentPage();
                            $last = $projects->lastPage();
                            $start = max(1, $current - 2);
                            $end = min($last, $start + 5);
                            if ($end - $start < 5) {
                                $start = max(1, $end - 5);
                            }
                        @endphp

                        @if ($start > 1)
                            <a href="{{ $projects->url(1) }}"
                                class="w-9 h-9 rounded-full bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:border-[#0052FE] hover:text-[#0052FE] flex items-center justify-center transition-colors">
                                1
                            </a>
                            @if ($start > 2)
                                <span class="px-1.5 text-xs font-bold text-slate-400">...</span>
                            @endif
                        @endif

                        @foreach ($projects->getUrlRange($start, $end) as $page => $url)
                            @if ($page == $current)
                                <span class="w-9 h-9 rounded-full bg-[#0052FE] text-white text-xs font-extrabold flex items-center justify-center shadow-sm">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}"
                                    class="w-9 h-9 rounded-full bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:border-[#0052FE] hover:text-[#0052FE] flex items-center justify-center transition-colors">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach

                        @if ($end < $last)
                            @if ($end < $last - 1)
                                <span class="px-1.5 text-xs font-bold text-slate-400">...</span>
                            @endif
                            <a href="{{ $projects->url($last) }}"
                                class="w-9 h-9 rounded-full bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:border-[#0052FE] hover:text-[#0052FE] flex items-center justify-center transition-colors">
                                {{ $last }}
                            </a>
                        @endif

                        @if ($projects->hasMorePages())
                            <a href="{{ $projects->nextPageUrl() }}"
                                class="px-4 py-2 rounded-full bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:border-[#0052FE] hover:text-[#0052FE] transition-colors">
                                Next &raquo;
                            </a>
                        @else
                            <span class="px-4 py-2 rounded-full bg-white border border-slate-200 text-xs font-bold text-slate-400 cursor-not-allowed">
                                Next &raquo;
                            </span>
                        @endif
                    </div>
                @endif
            @else
                <div class="text-center py-16 bg-white rounded-3xl border border-slate-200">
                    <p class="text-slate-600 font-semibold">No projects found in this category right now.</p>
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>
