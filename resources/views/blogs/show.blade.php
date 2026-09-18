
@php
    $showTitle = !empty($blog['meta_title']) ? $blog['meta_title'] : ($blog['title'] . ' | DigitalCoders Blog');
    $showDescription = !empty($blog['meta_description']) ? $blog['meta_description'] : \Illuminate\Support\Str::limit(strip_tags($blog['content'] ?? ''), 160);
    $showKeywords = !empty($blog['keywords']) ? $blog['keywords'] : ($blog['title'] . ', software development company in india, digitalcoders blog');
    $showCanonical = !empty($blog['canonical_url']) ? $blog['canonical_url'] : route('blogs.show', $blog['url'] ?? $blog['id']);
    $showImage = !empty($blog['img']) ? $blog['img'] : asset('images/logo.png');
    $showAuthor = !empty($blog['author_name']) ? $blog['author_name'] : 'DigitalCoders Team';
    $showDate = !empty($blog['date']) ? $blog['date'] : (!empty($blog['created_at']) ? $blog['created_at'] : null);
@endphp
<x-layouts.app
    :title="$showTitle"
    :description="$showDescription"
    :keywords="$showKeywords"
    :canonical="$showCanonical"
    ogType="article"
    :ogImage="$showImage"
    :author="$showAuthor"
    :publishedTime="$showDate"
>
    @push('head')
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => $showCanonical,
        ],
        'headline' => $blog['title'] ?? '',
        'description' => $showDescription,
        'image' => $showImage,
        'author' => [
            '@type' => 'Person',
            'name' => $showAuthor,
            'jobTitle' => $blog['author_designation'] ?? 'Tech Expert',
        ],
        'publisher' => [
            '@type' => 'Organization',
            'name' => 'DigitalCoders',
            'url' => 'https://digitalcoders.in/',
            'logo' => [
                '@type' => 'ImageObject',
                'url' => asset('images/hero_visual.jpg'),
            ],
        ],
        'datePublished' => !empty($showDate) ? \Carbon\Carbon::parse($showDate)->toIso8601String() : '',
        'dateModified' => !empty($showDate) ? \Carbon\Carbon::parse($showDate)->toIso8601String() : '',
    ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Home',
                'item' => url('/'),
            ],
            [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => 'Blogs',
                'item' => route('blogs.index'),
            ],
            [
                '@type' => 'ListItem',
                'position' => 3,
                'name' => $blog['title'] ?? '',
                'item' => $showCanonical,
            ],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>
    @endpush
    <!-- Top Breadcrumb & Hero Header (Tecnefy Theme Gradient + Floating Bubbles + Multi-Layer Wave Divider) -->
    <header class="relative bg-gradient-to-br from-[#F5E6D3] via-[#BAF0E3] to-[#D9EDFF] -mt-[90px] pt-[130px] pb-16 lg:pb-24 overflow-hidden font-['Manrope']">
        

        <!-- Theme-Colored Floating SVG Bubbles Backdrop Overlay -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
            <svg class="w-full h-full" viewBox="0 0 1440 500" fill="none" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <!-- Mint Teal Theme Bubble -->
                    <radialGradient id="theme-bubble-mint-show" cx="35%" cy="35%" r="65%">
                        <stop offset="0%" stop-color="#BAF0E3" stop-opacity="0.95" />
                        <stop offset="45%" stop-color="#2DD4BF" stop-opacity="0.55" />
                        <stop offset="100%" stop-color="#0D9488" stop-opacity="0.1" />
                    </radialGradient>
                    <!-- Royal Electric Blue Theme Bubble -->
                    <radialGradient id="theme-bubble-blue-show" cx="30%" cy="30%" r="70%">
                        <stop offset="0%" stop-color="#80A4FF" stop-opacity="0.95" />
                        <stop offset="45%" stop-color="#1D63FE" stop-opacity="0.55" />
                        <stop offset="100%" stop-color="#1E40AF" stop-opacity="0.1" />
                    </radialGradient>
                    <!-- Peach Coral Theme Bubble -->
                    <radialGradient id="theme-bubble-peach-show" cx="35%" cy="35%" r="65%">
                        <stop offset="0%" stop-color="#F5E6D3" stop-opacity="0.95" />
                        <stop offset="50%" stop-color="#FB923C" stop-opacity="0.55" />
                        <stop offset="100%" stop-color="#EA580C" stop-opacity="0.1" />
                    </radialGradient>
                    <!-- Soft Sky Blue Theme Bubble -->
                    <radialGradient id="theme-bubble-sky-show" cx="35%" cy="35%" r="65%">
                        <stop offset="0%" stop-color="#D9EDFF" stop-opacity="0.95" />
                        <stop offset="50%" stop-color="#60A5FA" stop-opacity="0.5" />
                        <stop offset="100%" stop-color="#2563EB" stop-opacity="0.1" />
                    </radialGradient>
                </defs>

                <!-- Floating Theme Colored Bubbles (Refined Smaller Sizes) -->
                <g class="animate-pulse" style="animation-duration: 6s;">
                    <circle cx="110" cy="140" r="42" fill="url(#theme-bubble-mint-show)" stroke="#2DD4BF" stroke-opacity="0.6" stroke-width="1.5" />
                    <circle cx="98" cy="128" r="9" fill="white" fill-opacity="0.7" />
                </g>

                <g class="animate-bounce" style="animation-duration: 8s;">
                    <circle cx="220" cy="350" r="48" fill="url(#theme-bubble-peach-show)" stroke="#FB923C" stroke-opacity="0.6" stroke-width="1.5" />
                    <circle cx="208" cy="338" r="10" fill="white" fill-opacity="0.7" />
                </g>

                <g class="animate-pulse" style="animation-duration: 5s;">
                    <circle cx="560" cy="95" r="30" fill="url(#theme-bubble-blue-show)" stroke="#1D63FE" stroke-opacity="0.5" stroke-width="1.5" />
                    <circle cx="552" cy="87" r="6" fill="white" fill-opacity="0.7" />
                </g>

                <circle cx="730" cy="410" r="22" fill="url(#theme-bubble-mint-show)" stroke="#2DD4BF" stroke-opacity="0.5" stroke-width="1.5" />
                <circle cx="724" cy="404" r="5" fill="white" fill-opacity="0.6" />

                <g class="animate-bounce" style="animation-duration: 7s;">
                    <circle cx="1200" cy="130" r="52" fill="url(#theme-bubble-sky-show)" stroke="#80A4FF" stroke-opacity="0.7" stroke-width="1.5" />
                    <circle cx="1186" cy="116" r="11" fill="white" fill-opacity="0.8" />
                </g>

                <g class="animate-pulse" style="animation-duration: 6s;">
                    <circle cx="1320" cy="360" r="40" fill="url(#theme-bubble-peach-show)" stroke="#FB923C" stroke-opacity="0.6" stroke-width="1.5" />
                    <circle cx="1308" cy="348" r="8" fill="white" fill-opacity="0.7" />
                </g>

                <!-- Accent Mini Floating Bubbles -->
                <circle cx="390" cy="210" r="12" fill="url(#theme-bubble-blue-show)" stroke="#1D63FE" stroke-opacity="0.4" stroke-width="1" />
                <circle cx="940" cy="290" r="14" fill="url(#theme-bubble-mint-show)" stroke="#2DD4BF" stroke-opacity="0.5" stroke-width="1" />
                <circle cx="1070" cy="420" r="10" fill="url(#theme-bubble-peach-show)" stroke="#FB923C" stroke-opacity="0.4" stroke-width="1" />
            </svg>
        </div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 space-y-5 text-left">
            <!-- Breadcrumbs -->
            <nav class="flex flex-wrap items-center gap-2 text-xs font-bold text-slate-600 font-['Manrope']" aria-label="Breadcrumb">
                <a href="/" class="hover:text-[#1D63FE] transition-colors">Home</a>
                <span class="text-slate-400">/</span>
                <a href="{{ route('blogs.index') }}" class="hover:text-[#1D63FE] transition-colors">Blogs</a>
                <span class="text-slate-400">/</span>
                <span class="text-[#1D63FE] truncate max-w-[240px] sm:max-w-md font-extrabold">{{ $blog['title'] }}</span>
            </nav>

            <!-- Location & Tag Badges -->
            <div class="flex flex-wrap items-center gap-3 pt-1">
                @php
                    $locationTag = !empty($blog['location']) ? ucwords(str_replace(['_', '-'], ' ', $blog['location'])) : 'DigitalCoders';
                @endphp
                <div class="relative inline-flex items-center px-3.5 py-1.5 rounded-xs bg-white/90 backdrop-blur-sm shadow-xs border border-slate-300/80 text-[11px] font-extrabold text-slate-800 tracking-wide uppercase">
                    <!-- Top-Left Corner Bracket -->
                    <span class="absolute -top-1 -left-1 w-2.5 h-2.5 border-t-2 border-l-2 border-[#1D63FE]"></span>
                    <!-- Bottom-Right Corner Bracket -->
                    <span class="absolute -bottom-1 -right-1 w-2.5 h-2.5 border-b-2 border-r-2 border-[#1D63FE]"></span>
                    {{ $locationTag }}
                </div>

                <span class="px-3.5 py-1.5 rounded-full text-[11px] font-extrabold bg-white/80 text-slate-700 border border-slate-200/80 uppercase shadow-2xs">
                    Published Article
                </span>
            </div>

            <!-- Blog Title -->
            <h1 class="text-2xl sm:text-4xl lg:text-5xl font-black text-slate-900 font-['Manrope'] tracking-tight leading-snug sm:leading-tight">
                {{ $blog['title'] }}
            </h1>
        </div>

        <!-- Attractive Multi-Layer Bottom SVG Wave Shape Divider -->
        <div class="absolute bottom-0 left-0 right-0 pointer-events-none overflow-hidden leading-none z-10">
            <svg class="relative block w-full h-12 sm:h-16 lg:h-20 text-slate-50" viewBox="0 0 1200 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Layer 1: Semi-transparent Blue Glow Wave Accent -->
                <path d="M0,0 C150,90 350,-40 500,65 C650,165 900,10 1200,45 L1200,120 L0,120 Z" fill="rgba(29, 99, 254, 0.25)"></path>
                <!-- Layer 2: Main Solid Color Transition Matching Slate-50 Background -->
                <path d="M0,30 C200,110 450,10 700,75 C950,140 1100,30 1200,60 L1200,120 L0,120 Z" fill="currentColor"></path>
            </svg>
        </div>
    </header>

    <!-- Main Body Container -->
    <section class="py-10 sm:py-14 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
                
                <!-- Left Column: Metadata Bar, Short Description, Image, Content & FAQs (Col 8) -->
                <main class="lg:col-span-8 space-y-6 w-full min-w-0">

                    <!-- Top Metadata & Social Share Bar (Above Image & Short Description) -->
                    <div class="bg-white p-5 sm:p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <!-- Author Details -->
                            <div class="flex items-center gap-3">
                                <div class="w-11 h-11 rounded-full bg-gradient-to-tr from-[#1D63FE] to-blue-600 text-white font-black text-base flex items-center justify-center shadow-md border border-white/20 flex-shrink-0">
                                    {{ strtoupper(substr($blog['author_name'] ?: 'T', 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-extrabold text-slate-900 text-sm sm:text-base leading-tight font-['Manrope']">
                                        {{ $blog['author_name'] ?: 'Technical Team' }}
                                    </p>
                                    <p class="text-slate-500 text-xs font-medium mt-0.5">
                                        {{ $blog['author_designation'] ?: 'Tech Expert' }} • DigitalCoders
                                    </p>
                                </div>
                            </div>

                            <!-- Live Views Badge & Publish Date & Time -->
                            <div class="flex flex-wrap items-center gap-2.5">
                                <!-- Live Views Counter Badge -->
                                <span class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-2xl bg-emerald-50 text-emerald-800 border border-emerald-200/80 font-extrabold text-xs sm:text-sm shadow-2xs">
                                    <span class="relative flex h-2 w-2">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                                    </span>
                                    <i class="bi bi-eye-fill text-emerald-600 text-sm"></i>
                                    <span id="live-views-count">{{ number_format($blog['views_count'] ?? 0) }} Views</span>
                                </span>

                                <!-- Publish Date & Time -->
                                <div class="flex items-center gap-3 text-xs sm:text-sm text-slate-600 font-semibold bg-slate-50 px-4 py-2 rounded-2xl border border-slate-200/60">
                                    <span class="flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-[#1D63FE]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        {{ \Carbon\Carbon::parse($blog['date'])->format('F d, Y') }}
                                    </span>
                                    <span class="text-slate-300">•</span>
                                    <span class="flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-[#1D63FE]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        {{ $blog['time'] ?: '02:41 PM' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Top Share & Google Source Bar -->
                        <div class="pt-3.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                            <!-- Left: Google Source Button -->
                            <a
                                href="https://www.google.com/preferences/source?q=digitalcoders.in"
                                target="_blank"
                                rel="noopener"
                                class="px-3.5 py-1.5 sm:px-4 sm:py-2 rounded-full bg-white text-slate-800 font-extrabold text-xs sm:text-sm hover:bg-slate-50 transition-all flex items-center gap-2 border border-slate-300 shadow-2xs group hover:border-slate-400"
                                title="Follow DigitalCoders on Google"
                            >
                                <svg class="w-4 h-4 sm:w-4.5 sm:h-4.5 flex-shrink-0" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/>
                                    <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.92l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.27v3.15C3.25 21.3 7.31 24 12 24z"/>
                                    <path fill="#FBBC05" d="M5.28 14.26c-.25-.72-.38-1.49-.38-2.26s.13-1.54.38-2.26V6.59H1.27C.46 8.2.0 10.05.0 12s.46 3.8 1.27 5.41l4.01-3.15z"/>
                                    <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.25 2.7 1.27 6.59l4.01 3.15c.95-2.83 3.6-4.99 6.72-4.99z"/>
                                </svg>
                                <span class="font-extrabold text-slate-800 group-hover:text-blue-600 transition-colors">Google Source</span>
                            </a>

                            <!-- Right: Share Article Label & Social Icon Buttons -->
                            <div class="flex items-center gap-2.5">
                                <span class="text-xs font-extrabold text-slate-700 uppercase tracking-wider flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-[#1D63FE]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 100-5.367 3 3 0 000 5.367zm0 8.002a3 3 0 100-5.367 3 3 0 000 5.367z" />
                                    </svg>
                                    Share:
                                </span>

                                <div class="flex items-center gap-2">
                                    <!-- WhatsApp -->
                                    <a
                                        href="https://api.whatsapp.com/send?text={{ urlencode($blog['title'] . ' - ' . route('blogs.show', $blog['url'])) }}"
                                        target="_blank"
                                        rel="noopener"
                                        class="w-9 h-9 sm:w-10 sm:h-10 rounded-full text-white shadow-xs hover:scale-115 hover:shadow-lg hover:brightness-110 active:scale-95 transition-all duration-300 flex items-center justify-center cursor-pointer"
                                        style="background-color: #25D366;"
                                        title="Share on WhatsApp"
                                        aria-label="Share on WhatsApp"
                                    >
                                        <i class="bi bi-whatsapp text-lg sm:text-xl"></i>
                                    </a>

                                    <!-- LinkedIn -->
                                    <a
                                        href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(route('blogs.show', $blog['url'])) }}"
                                        target="_blank"
                                        rel="noopener"
                                        class="w-9 h-9 sm:w-10 sm:h-10 rounded-full text-white shadow-xs hover:scale-115 hover:shadow-lg hover:brightness-110 active:scale-95 transition-all duration-300 flex items-center justify-center cursor-pointer"
                                        style="background-color: #0A66C2;"
                                        title="Share on LinkedIn"
                                        aria-label="Share on LinkedIn"
                                    >
                                        <i class="bi bi-linkedin text-base sm:text-lg"></i>
                                    </a>

                                    <!-- Twitter / X -->
                                    <a
                                        href="https://twitter.com/intent/tweet?text={{ urlencode($blog['title']) }}&url={{ urlencode(route('blogs.show', $blog['url'])) }}"
                                        target="_blank"
                                        rel="noopener"
                                        class="w-9 h-9 sm:w-10 sm:h-10 rounded-full text-white shadow-xs hover:scale-115 hover:shadow-lg hover:brightness-110 active:scale-95 transition-all duration-300 flex items-center justify-center cursor-pointer"
                                        style="background-color: #000000;"
                                        title="Share on Twitter / X"
                                        aria-label="Share on Twitter / X"
                                    >
                                        <i class="bi bi-twitter-x text-base sm:text-lg"></i>
                                    </a>

                                    <!-- Facebook -->
                                    <a
                                        href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('blogs.show', $blog['url'])) }}"
                                        target="_blank"
                                        rel="noopener"
                                        class="w-9 h-9 sm:w-10 sm:h-10 rounded-full text-white shadow-xs hover:scale-115 hover:shadow-lg hover:brightness-110 active:scale-95 transition-all duration-300 flex items-center justify-center cursor-pointer"
                                        style="background-color: #1877F2;"
                                        title="Share on Facebook"
                                        aria-label="Share on Facebook"
                                    >
                                        <i class="bi bi-facebook text-base sm:text-lg"></i>
                                    </a>

                                    <!-- Copy Link -->
                                    <button
                                        type="button"
                                        onclick="navigator.clipboard.writeText('{{ route('blogs.show', $blog['url']) }}'); alert('Link copied to clipboard!');"
                                        class="w-9 h-9 sm:w-10 sm:h-10 rounded-full text-white shadow-xs hover:scale-115 hover:shadow-lg hover:brightness-110 active:scale-95 transition-all duration-300 flex items-center justify-center cursor-pointer"
                                        style="background-color: #334155;"
                                        title="Copy Article Link"
                                        aria-label="Copy Article Link"
                                    >
                                        <i class="bi bi-link-45deg text-lg sm:text-xl"></i>
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Short Description / Summary Overview (Above Cover Image) -->
                    @if(!empty($blog['meta_description']))
                        <div class="bg-gradient-to-r from-blue-50/90 via-indigo-50/60 to-blue-50/90 border-l-4 border-[#1D63FE] p-5 sm:p-6 rounded-3xl shadow-xs hover:shadow-sm transition-all duration-300 space-y-1.5">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-[#1D63FE] animate-pulse"></span>
                                <span class="text-[11px] font-black uppercase tracking-widest text-[#1D63FE]">
                                    Short Overview
                                </span>
                            </div>
                            <p class="text-slate-700 text-sm sm:text-base font-medium leading-relaxed italic font-['Manrope']">
                                "{{ $blog['meta_description'] }}"
                            </p>
                        </div>
                    @endif
                    
                    <!-- Main Featured Cover Image Banner -->
                    @if(!empty($blog['img']))
                        <div class="bg-white p-3 sm:p-4 rounded-3xl border border-slate-200/80 shadow-md hover:shadow-xl hover:border-blue-200 transition-all duration-300 overflow-hidden group">
                            <div class="relative w-full aspect-[16/9] sm:aspect-[21/9] lg:aspect-[16/9] rounded-2xl overflow-hidden bg-slate-900/5 flex items-center justify-center">
                                <img
                                    src="{{ $blog['img'] }}"
                                    alt="{{ $blog['img_alt'] ?: $blog['title'] }}"
                                    class="w-full h-full object-cover sm:object-contain group-hover:scale-105 transition-transform duration-500 ease-out"
                                    loading="eager"
                                >
                            </div>
                            @if(!empty($blog['img_alt']))
                                <p class="text-center text-xs text-slate-500 mt-2.5 font-medium italic">
                                    {{ $blog['img_alt'] }}
                                </p>
                            @endif
                        </div>
                    @endif

                    <!-- Article Body Rendered HTML Card with Expandable / Collapsible Read More -->
                    <article id="blog-article-card" class="bg-white p-6 sm:p-10 md:p-12 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow duration-300 relative">
                        
                        <!-- Rich Text Content Wrapper -->
                        <div id="article-content-wrapper" class="max-h-[550px] overflow-hidden transition-all duration-500 relative">
                            <div class="blog-rich-content">
                                {!! $blog['content'] !!}
                            </div>
                            
                            <!-- Gradient Fade Overlay when Truncated -->
                            <div id="article-fade-overlay" class="absolute bottom-0 left-0 right-0 h-48 bg-gradient-to-t from-white via-white/90 to-transparent pointer-events-none z-10 transition-opacity duration-300"></div>
                        </div>

                        <!-- Toggle Button Action Container -->
                        <div id="article-toggle-container" class="pt-6 flex justify-center relative z-20">
                            <button
                                type="button"
                                id="article-toggle-btn"
                                class="px-7 py-3 rounded-full bg-[#1D63FE] hover:bg-blue-700 hover:scale-105 active:scale-95 text-white font-extrabold text-xs sm:text-sm shadow-lg hover:shadow-blue-500/25 transition-all duration-300 flex items-center gap-2 cursor-pointer group"
                            >
                                <span id="article-toggle-text">Read More</span>
                                <svg id="article-toggle-icon" class="w-4 h-4 transition-transform duration-300 group-hover:translate-y-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                        </div>

                    </article>

                    <!-- FAQs Accordion Section -->
                    @if(count($faqs) > 0)
                        <div class="bg-white p-6 sm:p-10 rounded-3xl border border-slate-200/80 shadow-sm space-y-6">
                            <div class="flex items-center gap-3.5 pb-4 border-b border-slate-100">
                                <div class="w-10 h-10 rounded-2xl bg-blue-50 text-[#1D63FE] flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8.25 18.75a1.5 1.5 0 01-1.5-1.5V12a1.5 1.5 0 011.5-1.5h1.5a1.5 1.5 0 011.5 1.5v5.25a1.5 1.5 0 01-1.5 1.5h-1.5zm6 0a1.5 1.5 0 01-1.5-1.5V12a1.5 1.5 0 011.5-1.5h1.5a1.5 1.5 0 011.5 1.5v5.25a1.5 1.5 0 01-1.5 1.5h-1.5z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-xl font-black text-slate-900 font-['Manrope']">Frequently Asked Questions</h3>
                                    <p class="text-xs text-slate-500 mt-0.5">Quick answers to key queries about this topic</p>
                                </div>
                            </div>

                            <div class="space-y-3.5">
                                @foreach($faqs as $faqIndex => $faq)
                                    <div class="faq-accordion-item border border-slate-200/80 rounded-2xl overflow-hidden transition-all bg-slate-50/60">
                                        <button
                                            type="button"
                                            class="faq-toggle-btn w-full text-left p-4 sm:p-5 flex items-center justify-between gap-4 font-bold text-slate-900 text-sm sm:text-base font-['Manrope'] hover:text-[#1D63FE] transition-colors focus:outline-none"
                                            aria-expanded="false"
                                        >
                                            <span class="leading-snug">{{ $faq['question'] }}</span>
                                            <span class="faq-icon-arrow transition-transform duration-300 flex-shrink-0 text-slate-400">
                                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                            </span>
                                        </button>
                                        <div class="faq-content-body hidden px-4 sm:px-5 pb-5 pt-1 text-slate-600 text-xs sm:text-sm leading-relaxed border-t border-slate-200/60 bg-white">
                                            {{ $faq['answer'] }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                  

                    <!-- Bottom Share & Google Source Bar -->
                    <div class="bg-white p-5 sm:p-6 rounded-3xl border border-slate-200/80 shadow-sm flex flex-wrap items-center justify-between gap-3">
                        <!-- Left: Google Source Button -->
                        <a
                            href="https://www.google.com/preferences/source?q=digitalcoders.in"
                            target="_blank"
                            rel="noopener"
                            class="px-3.5 py-1.5 sm:px-4 sm:py-2 rounded-full bg-white text-slate-800 font-extrabold text-xs sm:text-sm hover:bg-slate-50 transition-all flex items-center gap-2 border border-slate-300 shadow-2xs group hover:border-slate-400"
                            title="Follow DigitalCoders on Google"
                        >
                            <svg class="w-4 h-4 sm:w-4.5 sm:h-4.5 flex-shrink-0" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/>
                                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.92l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.27v3.15C3.25 21.3 7.31 24 12 24z"/>
                                <path fill="#FBBC05" d="M5.28 14.26c-.25-.72-.38-1.49-.38-2.26s.13-1.54.38-2.26V6.59H1.27C.46 8.2.0 10.05.0 12s.46 3.8 1.27 5.41l4.01-3.15z"/>
                                <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.25 2.7 1.27 6.59l4.01 3.15c.95-2.83 3.6-4.99 6.72-4.99z"/>
                            </svg>
                            <span class="font-extrabold text-slate-800 group-hover:text-blue-600 transition-colors">Google Source</span>
                        </a>

                        <!-- Right: Share Article Label & Social Icon Buttons -->
                        <div class="flex items-center gap-2.5">
                            <span class="text-xs font-extrabold text-slate-700 uppercase tracking-wider flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-[#1D63FE]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 100-5.367 3 3 0 000 5.367zm0 8.002a3 3 0 100-5.367 3 3 0 000 5.367z" />
                                </svg>
                                Share:
                            </span>

                            <div class="flex items-center gap-2">
                                <!-- WhatsApp -->
                                <a
                                    href="https://api.whatsapp.com/send?text={{ urlencode($blog['title'] . ' - ' . route('blogs.show', $blog['url'])) }}"
                                    target="_blank"
                                    rel="noopener"
                                    class="w-9 h-9 sm:w-10 sm:h-10 rounded-full text-white shadow-xs hover:scale-115 hover:shadow-lg hover:brightness-110 active:scale-95 transition-all duration-300 flex items-center justify-center cursor-pointer"
                                    style="background-color: #25D366;"
                                    title="Share on WhatsApp"
                                    aria-label="Share on WhatsApp"
                                >
                                    <i class="bi bi-whatsapp text-lg sm:text-xl"></i>
                                </a>

                                <!-- LinkedIn -->
                                <a
                                    href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(route('blogs.show', $blog['url'])) }}"
                                    target="_blank"
                                    rel="noopener"
                                    class="w-9 h-9 sm:w-10 sm:h-10 rounded-full text-white shadow-xs hover:scale-115 hover:shadow-lg hover:brightness-110 active:scale-95 transition-all duration-300 flex items-center justify-center cursor-pointer"
                                    style="background-color: #0A66C2;"
                                    title="Share on LinkedIn"
                                    aria-label="Share on LinkedIn"
                                >
                                    <i class="bi bi-linkedin text-base sm:text-lg"></i>
                                </a>

                                <!-- Twitter / X -->
                                <a
                                    href="https://twitter.com/intent/tweet?text={{ urlencode($blog['title']) }}&url={{ urlencode(route('blogs.show', $blog['url'])) }}"
                                    target="_blank"
                                    rel="noopener"
                                    class="w-9 h-9 sm:w-10 sm:h-10 rounded-full text-white shadow-xs hover:scale-115 hover:shadow-lg hover:brightness-110 active:scale-95 transition-all duration-300 flex items-center justify-center cursor-pointer"
                                    style="background-color: #000000;"
                                    title="Share on Twitter / X"
                                    aria-label="Share on Twitter / X"
                                >
                                    <i class="bi bi-twitter-x text-base sm:text-lg"></i>
                                </a>

                                <!-- Facebook -->
                                <a
                                    href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('blogs.show', $blog['url'])) }}"
                                    target="_blank"
                                    rel="noopener"
                                    class="w-9 h-9 sm:w-10 sm:h-10 rounded-full text-white shadow-xs hover:scale-115 hover:shadow-lg hover:brightness-110 active:scale-95 transition-all duration-300 flex items-center justify-center cursor-pointer"
                                    style="background-color: #1877F2;"
                                    title="Share on Facebook"
                                    aria-label="Share on Facebook"
                                >
                                    <i class="bi bi-facebook text-base sm:text-lg"></i>
                                </a>

                                <!-- Copy Link -->
                                <button
                                    type="button"
                                    onclick="navigator.clipboard.writeText('{{ route('blogs.show', $blog['url']) }}'); alert('Link copied to clipboard!');"
                                    class="w-9 h-9 sm:w-10 sm:h-10 rounded-full text-white shadow-xs hover:scale-115 hover:shadow-lg hover:brightness-110 active:scale-95 transition-all duration-300 flex items-center justify-center cursor-pointer"
                                    style="background-color: #334155;"
                                    title="Copy Article Link"
                                    aria-label="Copy Article Link"
                                >
                                    <i class="bi bi-link-45deg text-lg sm:text-xl"></i>
                                </button>
                            </div>
                        </div>

                    </div>

                </main>

                <!-- Right Column: Sticky Sidebar (Col 4) -->
                <aside class="lg:col-span-4 w-full">
                    <div class="sidebar-sticky-wrapper space-y-6">

                        <!-- 1. Table of Contents Widget (Sabse Pahle) -->
                        <div id="toc-container" class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-md space-y-3 hidden">
                            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                                <h4 class="text-base font-black text-slate-900 font-['Manrope'] flex items-center gap-2">
                                    <svg class="w-4.5 h-4.5 text-[#1D63FE]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h12" />
                                    </svg>
                                    Table of Contents
                                </h4>
                                <span id="toc-count" class="text-[11px] font-extrabold text-[#1D63FE] bg-blue-50 px-2.5 py-0.5 rounded-full border border-blue-200/60"></span>
                            </div>

                            <div class="max-h-[260px] overflow-y-auto pr-2 custom-scrollbar">
                                <ul id="toc-list" class="space-y-2.5 text-xs text-slate-600 font-medium pl-1">
                                    <!-- Dynamic Bulleted Heading Links -->
                                </ul>
                            </div>
                        </div>

                        <!-- 2. Recent Posts Widget (Phir) -->
                        @if(isset($relatedBlogs) && count($relatedBlogs) > 0)
                            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
                                <h4 class="text-base font-black text-slate-900 font-['Manrope'] pb-3 border-b border-slate-100 flex items-center justify-between">
                                    <span>Recent Posts</span>
                                    <a href="{{ route('blogs.index') }}" class="text-xs font-bold text-[#1D63FE] hover:underline">View all</a>
                                </h4>

                                <div class="space-y-4">
                                    @foreach($relatedBlogs as $relBlog)
                                        <a href="{{ route('blogs.show', $relBlog['url']) }}" class="flex items-center gap-3.5 group">
                                            <div class="w-16 h-16 rounded-xl bg-slate-100 overflow-hidden flex-shrink-0 border border-slate-100">
                                                <img
                                                    src="{{ $relBlog['img'] }}"
                                                    alt="{{ $relBlog['title'] }}"
                                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                                >
                                            </div>
                                            <div class="space-y-1 min-w-0">
                                                <h5 class="text-xs font-bold text-slate-900 group-hover:text-[#1D63FE] line-clamp-2 transition-colors leading-snug">
                                                    {{ $relBlog['title'] }}
                                                </h5>
                                                <p class="text-[10px] text-slate-400 font-medium">
                                                    {{ \Carbon\Carbon::parse($relBlog['date'])->format('M d, Y') }}
                                                </p>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                                           <!-- 3. Quick Enquiry Form Widget (Light Theme Match) -->
                        <div class="bg-white p-6 rounded-3xl text-slate-900 shadow-md space-y-4 border border-slate-200/80 relative overflow-hidden">
                            <!-- Subtle Top-Right Ambient Glow -->
                            <div class="absolute -top-10 -right-10 w-28 h-28 bg-blue-500/10 rounded-full blur-xl pointer-events-none"></div>

                            <div class="space-y-1">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-widest bg-blue-50 text-[#1D63FE] border border-blue-200/60">
                                    Quick Callback
                                </span>
                                <h4 class="text-lg font-black text-slate-900 font-['Manrope'] leading-snug">
                                    Request a Callback
                                </h4>
                                <p class="text-slate-600 text-xs leading-relaxed">
                                    Have a query? Leave your details and we will call you back!
                                </p>
                            </div>

                            <form id="sidebar-enquiry-form" class="space-y-3 pt-1" onsubmit="return handleSidebarEnquiry(event)">
                                <!-- Name Input -->
                                <div>
                                    <label for="enquiry-name" class="block text-[10px] font-bold text-slate-700 uppercase tracking-wider mb-1">
                                        Your Name <span class="text-rose-500">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        id="enquiry-name"
                                        name="name"
                                        required
                                        placeholder="Enter your name"
                                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-[#1D63FE] focus:ring-1 focus:ring-[#1D63FE] transition-all font-medium"
                                    >
                                </div>

                                <!-- Mobile Input (10 Digits starting 6,7,8,9) -->
                                <div>
                                    <label for="enquiry-mobile" class="block text-[10px] font-bold text-slate-700 uppercase tracking-wider mb-1">
                                        Mobile Number <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-extrabold text-slate-500">+91</span>
                                        <input
                                            type="tel"
                                            id="enquiry-mobile"
                                            name="mobile"
                                            required
                                            maxlength="10"
                                            minlength="10"
                                            pattern="[6-9][0-9]{9}"
                                            placeholder="9876543210"
                                            oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)"
                                            class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-12 pr-3.5 py-2 text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-[#1D63FE] focus:ring-1 focus:ring-[#1D63FE] transition-all font-mono font-medium"
                                        >
                                    </div>
                                    <p id="enquiry-mobile-error" class="hidden text-[10px] text-rose-700 font-bold mt-1 bg-rose-50 p-1.5 rounded-lg border border-rose-200">
                                        ⚠ Mobile number must be 10 digits starting with 6, 7, 8, or 9
                                    </p>
                                </div>

                                <!-- Submit Button -->
                                <button
                                    type="submit"
                                    id="enquiry-submit-btn"
                                    class="w-full py-2.5 px-4 rounded-xl bg-[#1D63FE] hover:bg-blue-600 text-white text-center font-extrabold text-xs shadow-md transition-all flex items-center justify-center gap-1.5 cursor-pointer mt-2"
                                >
                                    <span>Submit Enquiry ↗</span>
                                </button>

                                <!-- Success Message -->
                                <div id="enquiry-success-msg" class="hidden p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold text-center">
                                    ✓ Enquiry submitted! We will contact you soon.
                                </div>
                            </form>
                        </div>

                        <!-- 4. Lead CTA Banner Card (Light Theme Match) -->
                        <div class="bg-gradient-to-br from-blue-50/90 via-teal-50/60 to-indigo-50/90 p-6 rounded-3xl text-slate-900 shadow-md space-y-4 border border-blue-200/80 relative overflow-hidden">
                            <div class="space-y-1">
                                <span class="inline-block px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-widest bg-[#1D63FE] text-white shadow-2xs">
                                    Learn & Grow
                                </span>
                                <h3 class="text-xl font-black font-['Manrope'] text-slate-900 leading-tight pt-1">
                                    Take Your Coding Skills to Next Level!
                                </h3>
                            </div>
                            <p class="text-slate-600 text-xs leading-relaxed font-medium">
                                Join DigitalCoders Summer Training & Internship programs. Hands-on real-world projects guided by industry experts.
                            </p>
                            <div class="pt-1 space-y-2.5">
                                <a href="/#contact" class="w-full py-2.5 px-4 rounded-xl bg-[#1D63FE] hover:bg-blue-600 text-white text-center font-extrabold text-xs shadow-md transition-all block">
                                    Enquire Now ↗
                                </a>
                                <a href="tel:+919140967607" class="w-full py-2 px-4 rounded-xl bg-white hover:bg-slate-50 text-[#1D63FE] border border-[#1D63FE]/40 text-center font-bold text-xs shadow-2xs transition-all block">
                                    Call +91 9140967607
                                </a>
                            </div>
                        </div>

                    </div>
                </aside>

            </div>
        </div>
    </section>

    <!-- Scoped CSS for Rich Content HTML from Google Docs / External Editors -->
    <style>
        @media (min-width: 1024px) {
            .sidebar-sticky-wrapper {
                position: -webkit-sticky !important;
                position: sticky !important;
                top: 110px !important;
                z-index: 20 !important;
            }
        }

        .blog-rich-content {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: #334155;
            font-size: 1rem;
            line-height: 1.8;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        /* Internal Scrollbar for Table of Contents */
        .custom-scrollbar::-webkit-scrollbar {
            width: 5px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 9999px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #1D63FE;
        }

        /* Override Google Docs inline styles */
        .blog-rich-content * {
            max-width: 100% !important;
            box-sizing: border-box !important;
        }

        .blog-rich-content span {
            font-family: inherit !important;
            white-space: normal !important;
            background-color: transparent !important;
        }

        .blog-rich-content h1, 
        .blog-rich-content h2, 
        .blog-rich-content h3, 
        .blog-rich-content h4, 
        .blog-rich-content h5, 
        .blog-rich-content h6 {
            font-family: 'Manrope', system-ui, sans-serif !important;
            font-weight: 800 !important;
            color: #0f172a !important;
            letter-spacing: -0.025em;
            line-height: 1.3 !important;
            clear: both;
            scroll-margin-top: 120px;
        }

        .blog-rich-content h1 {
            font-size: 1.875rem !important;
            margin-top: 2rem !important;
            margin-bottom: 1rem !important;
            padding-bottom: 0.5rem;
            border-b: 2px solid #f1f5f9;
        }

        .blog-rich-content h2 {
            font-size: 1.5rem !important;
            margin-top: 1.75rem !important;
            margin-bottom: 0.875rem !important;
        }

        .blog-rich-content h3 {
            font-size: 1.25rem !important;
            margin-top: 1.5rem !important;
            margin-bottom: 0.75rem !important;
        }

        .blog-rich-content h4 {
            font-size: 1.1rem !important;
            margin-top: 1.25rem !important;
            margin-bottom: 0.5rem !important;
        }

        .blog-rich-content p {
            margin-top: 0 !important;
            margin-bottom: 1.25rem !important;
            line-height: 1.8 !important;
            color: #334155 !important;
        }

        .blog-rich-content a {
            color: #1D63FE !important;
            font-weight: 700 !important;
            text-decoration: underline !important;
            text-underline-offset: 3px;
            transition: color 0.2s ease;
        }

        .blog-rich-content a:hover {
            color: #154ec8 !important;
        }

        .blog-rich-content ul {
            list-style-type: disc !important;
            padding-left: 1.5rem !important;
            margin-top: 0.5rem !important;
            margin-bottom: 1.5rem !important;
        }

        .blog-rich-content ol {
            list-style-type: decimal !important;
            padding-left: 1.5rem !important;
            margin-top: 0.5rem !important;
            margin-bottom: 1.5rem !important;
        }

        .blog-rich-content li {
            margin-bottom: 0.5rem !important;
            color: #334155 !important;
            line-height: 1.7 !important;
        }

        .blog-rich-content li p {
            margin-bottom: 0 !important;
            display: inline !important;
        }

        /* Responsive Table Container */
        .blog-rich-content table {
            width: 100% !important;
            display: table !important;
            border-collapse: collapse !important;
            margin-top: 1.75rem !important;
            margin-bottom: 1.75rem !important;
            font-size: 0.875rem !important;
            border-radius: 0.75rem !important;
            overflow: hidden !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05) !important;
        }

        .blog-rich-content table col, 
        .blog-rich-content table colgroup {
            width: auto !important;
        }

        .blog-rich-content th,
        .blog-rich-content td {
            padding: 0.875rem 1.25rem !important;
            border: 1px solid #e2e8f0 !important;
            text-align: left !important;
        }

        .blog-rich-content th,
        .blog-rich-content tr:first-child td {
            background-color: #f8fafc !important;
            font-weight: 800 !important;
            color: #0f172a !important;
        }

        .blog-rich-content tr:nth-child(even) td {
            background-color: #f8fafc/50 !important;
        }

        .blog-rich-content img {
            max-width: 100% !important;
            height: auto !important;
            border-radius: 1rem !important;
            margin: 1.5rem auto !important;
            display: block !important;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08) !important;
        }
    </style>

    <!-- FAQ Accordion, Sidebar Form & TOC Generator JS -->
    <script>
        // Sidebar Quick Enquiry Form Handler
        function handleSidebarEnquiry(e) {
            e.preventDefault();
            const nameInput = document.getElementById('enquiry-name');
            const mobileInput = document.getElementById('enquiry-mobile');
            const errorMsg = document.getElementById('enquiry-mobile-error');
            const successMsg = document.getElementById('enquiry-success-msg');
            const submitBtn = document.getElementById('enquiry-submit-btn');

            if (!nameInput || !mobileInput) return false;

            const name = nameInput.value.trim();
            const mobile = mobileInput.value.trim();
            errorMsg.classList.add('hidden');

            if (!name) {
                alert('Please enter your name.');
                nameInput.focus();
                return false;
            }

            // Mobile validation: 10 digits starting with 6, 7, 8, or 9
            const mobilePattern = /^[6-9]\d{9}$/;
            if (!mobilePattern.test(mobile)) {
                errorMsg.classList.remove('hidden');
                mobileInput.focus();
                return false;
            }

            const originalBtnHtml = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span>Submitting...</span> <i class="bi bi-arrow-repeat animate-spin text-xs"></i>';

            const blogTitle = "{{ addslashes($blog['title'] ?? 'Blog Page Callback') }}";

            fetch('/submit-consultation', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    name: name,
                    phone: mobile,
                    source: 'Blog Sidebar Quick Callback (' + blogTitle + ')'
                })
            })
            .then(async res => {
                const data = await res.json().catch(() => ({}));
                if (!res.ok || !data.success) {
                    throw new Error(data.message || 'Failed to submit callback request. Please try again.');
                }
                return data;
            })
            .then(data => {
                submitBtn.classList.add('hidden');
                successMsg.classList.remove('hidden');
                nameInput.value = '';
                mobileInput.value = '';
            })
            .catch(err => {
                console.error('Sidebar enquiry error:', err);
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnHtml;
                alert(err.message || 'Unable to submit request. Please try again.');
            });

            return false;
        }

        document.addEventListener('DOMContentLoaded', function () {
            // 1. Generate Table of Contents from Article Headings
            const articleContent = document.querySelector('.blog-rich-content');
            const tocContainer = document.getElementById('toc-container');
            const tocList = document.getElementById('toc-list');
            const tocCount = document.getElementById('toc-count');

            if (articleContent && tocContainer && tocList) {
                const headings = articleContent.querySelectorAll('h1, h2, h3, h4');

                if (headings.length > 0) {
                    tocList.innerHTML = '';
                    tocCount.textContent = headings.length + ' Topics';

                    headings.forEach((heading, index) => {
                        // Generate slug / ID if missing
                        if (!heading.id) {
                            heading.id = 'heading-toc-' + index;
                        }

                        const li = document.createElement('li');
                        li.className = 'list-disc list-inside marker:text-[#1D63FE] leading-relaxed';

                        const tagName = heading.tagName.toLowerCase();
                        if (tagName === 'h3') {
                            li.classList.add('ml-3');
                        } else if (tagName === 'h4') {
                            li.classList.add('ml-6');
                        }

                        const a = document.createElement('a');
                        a.href = '#' + heading.id;
                        a.textContent = heading.textContent.trim();
                        a.className = 'hover:text-[#1D63FE] transition-colors hover:underline text-slate-700 font-semibold inline';

                        // Smooth scroll link
                        a.addEventListener('click', function (e) {
                            e.preventDefault();
                            const target = document.getElementById(heading.id);
                            if (target) {
                                const yOffset = -120;
                                const y = target.getBoundingClientRect().top + window.pageYOffset + yOffset;
                                window.scrollTo({ top: y, behavior: 'smooth' });
                            }
                        });

                        li.appendChild(a);
                        tocList.appendChild(li);
                    });

                    tocContainer.classList.remove('hidden');
                }
            }

            // 2. FAQ Accordion Logic
            const accordionItems = document.querySelectorAll('.faq-accordion-item');

            accordionItems.forEach(item => {
                const btn = item.querySelector('.faq-toggle-btn');
                const content = item.querySelector('.faq-content-body');
                const arrow = item.querySelector('.faq-icon-arrow');

                if (btn && content) {
                    btn.addEventListener('click', function () {
                        const isOpen = !content.classList.contains('hidden');

                        // Close all open FAQs
                        accordionItems.forEach(otherItem => {
                            const otherContent = otherItem.querySelector('.faq-content-body');
                            const otherArrow = otherItem.querySelector('.faq-icon-arrow');
                            const otherBtn = otherItem.querySelector('.faq-toggle-btn');
                            if (otherContent) otherContent.classList.add('hidden');
                            if (otherArrow) otherArrow.style.transform = 'rotate(0deg)';
                            if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
                        });

                        // Toggle clicked item
                        if (!isOpen) {
                            content.classList.remove('hidden');
                            if (arrow) arrow.style.transform = 'rotate(180deg)';
                            btn.setAttribute('aria-expanded', 'true');
                        }
                    });
                }
            });

            // 3. Article Expand / Collapse (Show More & Show Less) Logic
            const articleCard = document.getElementById('blog-article-card');
            const articleWrapper = document.getElementById('article-content-wrapper');
            const fadeOverlay = document.getElementById('article-fade-overlay');
            const toggleBtn = document.getElementById('article-toggle-btn');
            const toggleText = document.getElementById('article-toggle-text');
            const toggleIcon = document.getElementById('article-toggle-icon');
            const toggleContainer = document.getElementById('article-toggle-container');

            if (articleWrapper && toggleBtn && fadeOverlay) {
                const initialMaxHeight = 550; // Truncation threshold

                // Auto-hide button & overlay if article is short
                if (articleWrapper.scrollHeight <= initialMaxHeight + 60) {
                    articleWrapper.classList.remove('max-h-[550px]', 'overflow-hidden');
                    fadeOverlay.classList.add('hidden');
                    if (toggleContainer) toggleContainer.classList.add('hidden');
                } else {
                    let isExpanded = false;

                    toggleBtn.addEventListener('click', function () {
                        isExpanded = !isExpanded;

                        if (isExpanded) {
                            articleWrapper.classList.remove('max-h-[550px]', 'overflow-hidden');
                            fadeOverlay.classList.add('hidden');
                            if (toggleText) toggleText.textContent = 'Read Less';
                            if (toggleIcon) toggleIcon.style.transform = 'rotate(180deg)';
                        } else {
                            articleWrapper.classList.add('max-h-[550px]', 'overflow-hidden');
                            fadeOverlay.classList.remove('hidden');
                            if (toggleText) toggleText.textContent = 'Show More Article';
                            if (toggleIcon) toggleIcon.style.transform = 'rotate(0deg)';

                            // Smooth scroll back to article top
                            if (articleCard) {
                                const yOffset = -120;
                                const y = articleCard.getBoundingClientRect().top + window.pageYOffset + yOffset;
                                window.scrollTo({ top: y, behavior: 'smooth' });
                            }
                        }
                    });
                }
            }
        });
    </script>

    <!-- Unique IP Track Blog View API Integration (Option A Documentation Match) -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var blogId = "{{ $blog['id'] ?? '' }}";
            if (!blogId) return;

            var storageKey = 'dc_viewed_blog_' + blogId;
            var alreadyViewed = localStorage.getItem(storageKey);

            if (!alreadyViewed) {
                fetch('https://thedigicoders.com/api/blogs/track-view', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: new URLSearchParams({
                        'blog_id': blogId
                    })
                })
                .then(function(response) {
                    return response.json();
                })
                .then(function(data) {
                    if (data && data.status) {
                        console.log('✅ Unique View Tracked! Total Live Views:', data.views_count);
                        
                        var viewElement = document.getElementById('live-views-count');
                        if (viewElement) {
                            viewElement.innerText = Number(data.views_count).toLocaleString() + ' Views';
                        }
                        
                        localStorage.setItem(storageKey, '1');
                    }
                })
                .catch(function(error) {
                    console.error('❌ View Tracking Error:', error);
                });
            } else {
                console.log('ℹ️ Blog #' + blogId + ' already tracked for this browser IP. View count unchanged.');
            }
        });

        function trackClickView(blogId) {
            if (!blogId) return;
            var storageKey = 'dc_viewed_blog_' + blogId;
            if (localStorage.getItem(storageKey)) return;
            try {
                var formData = new FormData();
                formData.append('blog_id', blogId);
                navigator.sendBeacon('https://thedigicoders.com/api/blogs/track-view', formData);
                localStorage.setItem(storageKey, '1');
            } catch(e) {
                console.error('Error tracking click view:', e);
            }
        }
    </script>
</x-layouts.app>

