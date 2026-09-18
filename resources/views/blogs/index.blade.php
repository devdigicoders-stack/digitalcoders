<x-layouts.app 
    title="Latest Tech & Software Development Blogs | DigitalCoders Insights"
    description="Explore expert articles, technical guides, and tutorials on Laravel, mobile app architecture, CRM/ERP solutions, web development, and summer training by DigitalCoders experts."
    keywords="software development blog, laravel tutorials 2026, mobile app architecture blog, crm erp software guide, web development insights, summer training lucknow blog, digitalcoders insights"
    canonical="{{ route('blogs.index') }}"
    ogType="website"
    :ogImage="asset('images/logo.png')"
>
    @push('head')
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Blog',
        'name' => 'DigitalCoders Engineering & Tech Blog',
        'description' => 'Insightful articles, guides, and practical tutorials written by DigitalCoders software engineers and technology experts.',
        'url' => route('blogs.index'),
        'publisher' => [
            '@type' => 'Organization',
            'name' => 'DigitalCoders',
            'url' => 'https://digitalcoders.in/',
            'logo' => asset('images/hero_visual.jpg'),
        ],
        'blogPost' => array_map(function ($b) {
            return [
                '@type' => 'BlogPosting',
                'headline' => $b['title'] ?? '',
                'url' => route('blogs.show', $b['url'] ?? $b['id']),
                'datePublished' => !empty($b['date']) ? \Carbon\Carbon::parse($b['date'])->toIso8601String() : '',
                'author' => [
                    '@type' => 'Person',
                    'name' => $b['author_name'] ?? 'DigitalCoders Team',
                ],
            ];
        }, $blogs),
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
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>
    @endpush
    <!-- Page Hero Banner (Tecnefy Theme Gradient + Floating Bubbles + Multi-Layer Wave Divider) -->
    <section
        class="relative bg-gradient-to-br from-[#F5E6D3] via-[#BAF0E3] to-[#D9EDFF] -mt-[90px] pt-[130px] pb-16 lg:pb-24 overflow-hidden font-['Manrope']">


        <!-- Theme-Colored Floating SVG Bubbles Backdrop Overlay -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
            <svg class="w-full h-full" viewBox="0 0 1440 500" fill="none" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <!-- Mint Teal Theme Bubble -->
                    <radialGradient id="theme-bubble-mint" cx="35%" cy="35%" r="65%">
                        <stop offset="0%" stop-color="#BAF0E3" stop-opacity="0.95" />
                        <stop offset="45%" stop-color="#2DD4BF" stop-opacity="0.55" />
                        <stop offset="100%" stop-color="#0D9488" stop-opacity="0.1" />
                    </radialGradient>
                    <!-- Royal Electric Blue Theme Bubble -->
                    <radialGradient id="theme-bubble-blue" cx="30%" cy="30%" r="70%">
                        <stop offset="0%" stop-color="#80A4FF" stop-opacity="0.95" />
                        <stop offset="45%" stop-color="#1D63FE" stop-opacity="0.55" />
                        <stop offset="100%" stop-color="#1E40AF" stop-opacity="0.1" />
                    </radialGradient>
                    <!-- Peach Coral Theme Bubble -->
                    <radialGradient id="theme-bubble-peach" cx="35%" cy="35%" r="65%">
                        <stop offset="0%" stop-color="#F5E6D3" stop-opacity="0.95" />
                        <stop offset="50%" stop-color="#FB923C" stop-opacity="0.55" />
                        <stop offset="100%" stop-color="#EA580C" stop-opacity="0.1" />
                    </radialGradient>
                    <!-- Soft Sky Blue Theme Bubble -->
                    <radialGradient id="theme-bubble-sky" cx="35%" cy="35%" r="65%">
                        <stop offset="0%" stop-color="#D9EDFF" stop-opacity="0.95" />
                        <stop offset="50%" stop-color="#60A5FA" stop-opacity="0.5" />
                        <stop offset="100%" stop-color="#2563EB" stop-opacity="0.1" />
                    </radialGradient>
                </defs>

                <!-- Floating Theme Colored Bubbles (Refined Smaller Sizes) -->
                <g class="animate-pulse" style="animation-duration: 6s;">
                    <circle cx="110" cy="140" r="42" fill="url(#theme-bubble-mint)" stroke="#2DD4BF" stroke-opacity="0.6" stroke-width="1.5" />
                    <circle cx="98" cy="128" r="9" fill="white" fill-opacity="0.7" />
                </g>

                <g class="animate-bounce" style="animation-duration: 8s;">
                    <circle cx="220" cy="350" r="48" fill="url(#theme-bubble-peach)" stroke="#FB923C" stroke-opacity="0.6" stroke-width="1.5" />
                    <circle cx="208" cy="338" r="10" fill="white" fill-opacity="0.7" />
                </g>

                <g class="animate-pulse" style="animation-duration: 5s;">
                    <circle cx="560" cy="95" r="30" fill="url(#theme-bubble-blue)" stroke="#1D63FE" stroke-opacity="0.5" stroke-width="1.5" />
                    <circle cx="552" cy="87" r="6" fill="white" fill-opacity="0.7" />
                </g>

                <circle cx="730" cy="410" r="22" fill="url(#theme-bubble-mint)" stroke="#2DD4BF" stroke-opacity="0.5" stroke-width="1.5" />
                <circle cx="724" cy="404" r="5" fill="white" fill-opacity="0.6" />

                <g class="animate-bounce" style="animation-duration: 7s;">
                    <circle cx="1200" cy="130" r="52" fill="url(#theme-bubble-sky)" stroke="#80A4FF" stroke-opacity="0.7" stroke-width="1.5" />
                    <circle cx="1186" cy="116" r="11" fill="white" fill-opacity="0.8" />
                </g>

                <g class="animate-pulse" style="animation-duration: 6s;">
                    <circle cx="1320" cy="360" r="40" fill="url(#theme-bubble-peach)" stroke="#FB923C" stroke-opacity="0.6" stroke-width="1.5" />
                    <circle cx="1308" cy="348" r="8" fill="white" fill-opacity="0.7" />
                </g>

                <!-- Accent Mini Floating Bubbles -->
                <circle cx="390" cy="210" r="12" fill="url(#theme-bubble-blue)" stroke="#1D63FE" stroke-opacity="0.4" stroke-width="1" />
                <circle cx="940" cy="290" r="14" fill="url(#theme-bubble-mint)" stroke="#2DD4BF" stroke-opacity="0.5" stroke-width="1" />
                <circle cx="1070" cy="420" r="10" fill="url(#theme-bubble-peach)" stroke="#FB923C" stroke-opacity="0.4" stroke-width="1" />
            </svg>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto space-y-5">

                <!-- Eyebrow Pill Badge with L-shaped Corner Brackets -->
                <div
                    class="relative inline-flex items-center px-4 py-1.5 rounded-xs bg-white/90 backdrop-blur-sm shadow-xs border border-slate-300/80 text-[11px] font-extrabold text-slate-800 tracking-wide uppercase">
                    <!-- Top-Left Corner Bracket -->
                    <span class="absolute -top-1 -left-1 w-2.5 h-2.5 border-t-2 border-l-2 border-[#1D63FE]"></span>
                    <!-- Bottom-Right Corner Bracket -->
                    <span class="absolute -bottom-1 -right-1 w-2.5 h-2.5 border-b-2 border-r-2 border-[#1D63FE]"></span>
                    Our Insights & Stories
                </div>

                <!-- Main H1 Title (Clean Title without blue oval circle) -->
                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black tracking-tight text-slate-900 font-['Manrope'] leading-[1.15]">
                    Stay Ahead with <span class="text-[#1D63FE]">Tech Insights</span> & Trends
                </h1>

                <p class="text-slate-700 text-base sm:text-lg font-medium max-w-2xl mx-auto leading-relaxed">
                    Explore high-impact articles, guides, and practical insights written by our engineering team and
                    tech leaders.
                </p>

                <!-- Premium Floating Light Search Bar -->
                <div class="pt-4 max-w-xl mx-auto">
                    <form id="blog-search-form" class="relative group" onsubmit="return false;">
                        <div
                            class="absolute -inset-0.5 bg-[#1D63FE] rounded-full blur opacity-30 group-hover:opacity-60 transition duration-300">
                        </div>
                        <div
                            class="relative flex items-center bg-white border border-slate-200/90 rounded-full px-5 py-3.5 shadow-xl">
                            <svg class="w-5 h-5 text-[#1D63FE] mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <input type="text" id="blog-search"
                                placeholder="Search articles by title, topic, or keyword..."
                                class="w-full bg-transparent text-slate-900 placeholder-slate-400 text-sm font-medium focus:outline-none pr-8">
                            <button type="button" id="clear-search-btn"
                                class="absolute right-4 text-slate-400 hover:text-slate-700 hidden cursor-pointer text-sm font-bold p-1"
                                title="Clear Search">
                                ✕
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>

        <!-- Attractive Multi-Layer Bottom SVG Wave Shape Divider -->
        <div class="absolute bottom-0 left-0 right-0 pointer-events-none overflow-hidden leading-none z-10">
            <svg class="relative block w-full h-12 sm:h-16 lg:h-20 text-slate-50" viewBox="0 0 1200 120"
                preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Layer 1: Semi-transparent Blue Glow Wave Accent -->
                <path d="M0,0 C150,90 350,-40 500,65 C650,165 900,10 1200,45 L1200,120 L0,120 Z"
                    fill="rgba(29, 99, 254, 0.25)"></path>
                <!-- Layer 2: Main Solid Color Transition Matching Slate-50 Background -->
                <path d="M0,30 C200,110 450,10 700,75 C950,140 1100,30 1200,60 L1200,120 L0,120 Z" fill="currentColor">
                </path>
            </svg>
        </div>
    </section>

    <!-- Main Blogs Section -->
    <section class="py-16 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if(count($blogs) > 0)
                <!-- Featured Article Hero Card -->
                @php $featured = $blogs[0]; @endphp
                <div id="featured-blog-card" class="mb-14 group relative z-20" style="margin-top: -45px;">
                    <div
                        class="bg-white rounded-3xl border border-slate-200/80 shadow-xl overflow-hidden grid grid-cols-1 lg:grid-cols-12 hover:shadow-2xl transition-all duration-300">
                        <div
                            class="lg:col-span-7 relative overflow-hidden bg-slate-100 aspect-[16/9] flex items-center justify-center min-h-[260px]">
                            <img src="{{ $featured['img'] }}" alt="{{ $featured['img_alt'] ?: $featured['title'] }}"
                                class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500"
                                loading="eager">
                            <div
                                class="absolute top-4 left-4 bg-[#1D63FE] text-white text-xs font-black uppercase tracking-wider px-3.5 py-1.5 rounded-full shadow-md">
                                Featured Article
                            </div>
                        </div>

                        <div class="lg:col-span-5 p-6 sm:p-10 flex flex-col justify-between space-y-6">
                            <div class="space-y-4">
                                <div class="flex items-center gap-3 text-xs font-bold text-slate-500">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 text-[#1D63FE] font-bold">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        {{ \Carbon\Carbon::parse($featured['date'])->format('M d, Y') }}
                                    </span>
                                    <span>•</span>
                                    <span>{{ $featured['author_name'] ?: 'Technical Team' }}</span>
                                    @if(isset($featured['views_count']))
                                        <span>•</span>
                                        <span class="text-emerald-700 font-extrabold inline-flex items-center gap-1">
                                            <i class="bi bi-eye-fill text-xs text-emerald-600"></i> {{ number_format($featured['views_count']) }} Views
                                        </span>
                                    @endif
                                </div>

                                <h2
                                    class="text-2xl sm:text-3xl font-black text-slate-900 leading-snug font-['Manrope'] group-hover:text-[#1D63FE] transition-colors">
                                    <a href="{{ route('blogs.show', $featured['url']) }}" onclick="trackClickView({{ $featured['id'] ?? 0 }})">
                                        {{ $featured['title'] }}
                                    </a>
                                </h2>

                                <p class="text-slate-600 text-sm leading-relaxed line-clamp-3">
                                    {{ $featured['meta_description'] ?: strip_tags($featured['content']) }}
                                </p>
                            </div>

                            <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div
                                        class="w-8 h-8 rounded-full bg-blue-600 text-white font-black text-xs flex items-center justify-center">
                                        {{ strtoupper(substr($featured['author_name'] ?: 'T', 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-slate-900">{{ $featured['author_name'] }}</p>
                                        <p class="text-[10px] text-slate-500">{{ $featured['author_designation'] }}</p>
                                    </div>
                                </div>

                                <a href="{{ route('blogs.show', $featured['url']) }}"
                                    class="inline-flex items-center gap-2 text-xs font-extrabold text-[#1D63FE] hover:text-blue-700 group/btn">
                                    Read Article
                                    <span class="group-hover/btn:translate-x-1 transition-transform">→</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Articles Header -->
                <div class="flex items-center justify-between mb-8 pb-4 border-b border-slate-200">
                    <div>
                        <h3 class="text-2xl font-black text-slate-900 font-['Manrope']">All Articles</h3>
                        <p id="articles-count-text" class="text-xs text-slate-500 mt-1">Showing {{ count($blogs) }}
                            published posts</p>
                    </div>
                </div>

                <!-- Blog Grid: Mobile (1), Tablet (2), Laptop/Desktop (3) -->
                <div id="blog-grid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 gap-6 sm:gap-8">
                    @foreach($blogs as $index => $blog)
                        <article
                            class="blog-card bg-white rounded-3xl border border-slate-200/80 shadow-md hover:shadow-2xl transition-all duration-300 hover:-translate-y-1.5 flex flex-col overflow-hidden group">
                            <!-- Image Header (16:9 Aspect Ratio, Uncropped Fit) -->
                            <div
                                class="relative aspect-[16/9] w-full overflow-hidden bg-slate-100 flex items-center justify-center border-b border-slate-100">
                                <img src="{{ $blog['img'] }}" alt="{{ $blog['img_alt'] ?: $blog['title'] }}"
                                    class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500"
                                    loading="lazy">
                            </div>

                            <!-- Body Content -->
                            <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                                <div class="space-y-2">
                                    <div class="flex flex-wrap items-center gap-2 text-[11px] font-bold text-slate-500">
                                        <span class="text-[#1D63FE] font-bold">{{ $blog['author_name'] }}</span>
                                        <span>•</span>
                                        <span
                                            class="text-slate-600">{{ \Carbon\Carbon::parse($blog['date'])->format('M d, Y') }}</span>
                                        @if(isset($blog['views_count']))
                                            <span>•</span>
                                            <span class="text-emerald-700 font-extrabold flex items-center gap-1">
                                                <i class="bi bi-eye-fill text-[10px] text-emerald-600"></i> {{ number_format($blog['views_count']) }}
                                            </span>
                                        @endif
                                    </div>

                                    <h3
                                        class="text-lg font-bold text-slate-900 font-['Manrope'] leading-snug line-clamp-2 group-hover:text-[#1D63FE] transition-colors">
                                        <a href="{{ route('blogs.show', $blog['url']) }}" onclick="trackClickView({{ $blog['id'] ?? 0 }})" class="focus:outline-none">
                                            {{ $blog['title'] }}
                                        </a>
                                    </h3>

                                    <p class="text-slate-600 text-xs leading-relaxed line-clamp-3">
                                        {{ $blog['meta_description'] ?: strip_tags($blog['content']) }}
                                    </p>
                                </div>

                                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                                    <span class="text-[11px] font-medium text-slate-500">
                                        {{ $blog['author_designation'] }}
                                    </span>

                                    <a href="{{ route('blogs.show', $blog['url']) }}"
                                        class="text-xs font-extrabold text-[#1D63FE] group-hover:text-blue-700 flex items-center gap-1">
                                        Read <span>↗</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach

                    <!-- Dynamic No Search Results Box -->
                    <div id="no-search-results"
                        class="hidden text-center py-16 px-4 bg-white rounded-3xl border border-slate-200 shadow-sm col-span-full">
                        <div
                            class="w-16 h-16 bg-blue-50 text-[#1D63FE] rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 font-['Manrope']">No Articles Found</h3>
                        <p id="no-search-msg" class="text-slate-500 text-sm mt-1">No articles match your search query.</p>
                        <button type="button" id="reset-search-btn"
                            class="mt-4 px-6 py-2.5 rounded-full bg-[#1D63FE] text-white font-extrabold text-xs shadow-md hover:bg-blue-700 transition-all cursor-pointer">
                            View All Articles ↗
                        </button>
                    </div>
                </div>
            @else
                <div class="text-center py-20 bg-white rounded-3xl border border-slate-200 shadow-sm">
                    <div
                        class="w-16 h-16 bg-blue-50 text-[#1D63FE] rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 font-['Manrope']">No Blogs Found</h3>
                    <p class="text-slate-500 text-sm mt-1">Check back later for exciting technical insights!</p>
                </div>
            @endif

        </div>
    </section>

    <!-- Client-side Instant Real-Time Search & Filter JS -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('blog-search');
            const clearSearchBtn = document.getElementById('clear-search-btn');
            const resetSearchBtn = document.getElementById('reset-search-btn');
            const blogCards = document.querySelectorAll('.blog-card');
            const featuredCard = document.getElementById('featured-blog-card');
            const countText = document.getElementById('articles-count-text');
            const noResultsBox = document.getElementById('no-search-results');
            const noSearchMsg = document.getElementById('no-search-msg');

            const totalBlogs = blogCards.length + (featuredCard ? 1 : 0);

            function performSearch(query) {
                query = query.toLowerCase().trim();
                let visibleCount = 0;

                // Toggle Clear Search Button
                if (clearSearchBtn) {
                    if (query.length > 0) {
                        clearSearchBtn.classList.remove('hidden');
                    } else {
                        clearSearchBtn.classList.add('hidden');
                    }
                }

                // Filter Featured Card
                if (featuredCard) {
                    const text = featuredCard.textContent.toLowerCase();
                    if (!query || text.includes(query)) {
                        featuredCard.style.display = 'block';
                        visibleCount++;
                    } else {
                        featuredCard.style.display = 'none';
                    }
                }

                // Filter Grid Cards
                blogCards.forEach(card => {
                    const text = card.textContent.toLowerCase();
                    if (!query || text.includes(query)) {
                        card.style.display = 'flex';
                        visibleCount++;
                    } else {
                        card.style.display = 'none';
                    }
                });

                // Update Result Counter Heading
                if (countText) {
                    if (query.length > 0) {
                        countText.textContent = `Found ${visibleCount} article${visibleCount !== 1 ? 's' : ''} matching "${query}"`;
                    } else {
                        countText.textContent = `Showing all ${totalBlogs} published post${totalBlogs !== 1 ? 's' : ''}`;
                    }
                }

                // Show/Hide Empty Results Box
                if (noResultsBox) {
                    if (visibleCount === 0 && query.length > 0) {
                        noResultsBox.classList.remove('hidden');
                        if (noSearchMsg) {
                            noSearchMsg.textContent = `No articles matched "${query}". Try searching another keyword or course name.`;
                        }
                    } else {
                        noResultsBox.classList.add('hidden');
                    }
                }
            }

            if (searchInput) {
                // Real-time input filtering
                searchInput.addEventListener('input', function (e) {
                    performSearch(e.target.value);
                });

                // Clear button handler
                if (clearSearchBtn) {
                    clearSearchBtn.addEventListener('click', function () {
                        searchInput.value = '';
                        performSearch('');
                        searchInput.focus();
                    });
                }

                // Reset button in empty state
                if (resetSearchBtn) {
                    resetSearchBtn.addEventListener('click', function () {
                        searchInput.value = '';
                        performSearch('');
                        searchInput.focus();
                    });
                }

                // Auto filter from URL query params (e.g. ?search=python)
                const urlParams = new URLSearchParams(window.location.search);
                const initialQuery = urlParams.get('search') || urlParams.get('q') || '';
                if (initialQuery) {
                    searchInput.value = initialQuery;
                    performSearch(initialQuery);
                }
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