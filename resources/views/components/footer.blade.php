<footer class="bg-[#0B132B] text-slate-300 pt-16 pb-12 border-t border-slate-800/80 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- 4 Column Main Footer Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 pb-12 border-b border-slate-800/80">
            <!-- Brand Column -->
            <div class="lg:col-span-2 space-y-4">
                <a href="/" class="inline-flex items-center bg-white/95 px-3.5 py-2 rounded-2xl shadow-lg border border-slate-700/50 group" aria-label="DigitalCoders Homepage">
                    <img src="{{ asset('images/logo.png') }}" alt="DigitalCoders Logo"
                        class="h-9 sm:h-10 w-auto object-contain transition-transform group-hover:scale-105" />
                </a>
                <p class="text-sm text-slate-400 leading-relaxed max-w-sm">
                    DigitalCoders is a premier software development company in India delivering custom software, web development, mobile apps, e-commerce, and enterprise business solutions.
                </p>
                <div class="pt-2 text-xs text-slate-500 font-medium">
                    <span>Website: digitalcoders.in</span>
                </div>
            </div>

            <!-- Column 1: Company -->
            <div>
                <h4 class="text-sm font-bold text-white tracking-wider uppercase mb-4">Company</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="/" class="hover:text-blue-400 transition-colors">Home</a></li>
                    <li><a href="/#about" class="hover:text-blue-400 transition-colors">About Us</a></li>
                    <li><a href="/#services" class="hover:text-blue-400 transition-colors">Our Services</a></li>
                    <li><a href="/#portfolio" class="hover:text-blue-400 transition-colors">Portfolio</a></li>
                    <li><a href="{{ route('blogs.index') }}" class="hover:text-blue-400 transition-colors">Blogs</a></li>
                    <li><a href="/#contact" class="hover:text-blue-400 transition-colors">Contact Us</a></li>
                </ul>
            </div>

            <!-- Column 2: Latest Blogs -->
            <div class="space-y-3">
                <h4 class="text-sm font-bold text-white tracking-wider uppercase mb-4">Latest Blogs</h4>
                @php
                    $latestBlogs = $latestBlogs ?? \App\Http\Controllers\BlogController::getLatestBlogs(3);
                @endphp
                <div class="space-y-3">
                    @forelse($latestBlogs as $blog)
                        @php
                            $blogUrl = !empty($blog['url']) ? $blog['url'] : ($blog['id'] ?? '');
                            $blogImg = !empty($blog['img']) ? $blog['img'] : null;
                            $blogDate = !empty($blog['date']) 
                                ? $blog['date'] 
                                : (!empty($blog['created_at']) 
                                    ? $blog['created_at'] 
                                    : (!empty($blog['added_on']) ? $blog['added_on'] : null));
                        @endphp
                        <a href="{{ route('blogs.show', $blogUrl) }}" class="flex items-start gap-3 group">
                            @if($blogImg)
                                <div class="w-14 aspect-[16/9] rounded-sm overflow-hidden shrink-0 border border-slate-800 mt-0.5 bg-slate-900 flex items-center justify-center">
                                    <img src="{{ $blogImg }}" alt="{{ $blog['title'] ?? '' }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                                </div>
                            @endif
                            <div class="space-y-1">
                                <h5 class="text-xs font-bold text-slate-300 group-hover:text-blue-400 transition line-clamp-2 leading-snug">
                                    {{ $blog['title'] ?? '' }}
                                </h5>
                                @if($blogDate)
                                    <span class="text-[10px] text-slate-500 block">
                                        <i class="bi bi-calendar3 me-1 text-blue-500"></i>
                                        {{ \Carbon\Carbon::parse($blogDate)->format('d M, Y') }}
                                    </span>
                                @endif
                            </div>
                        </a>
                    @empty
                        <ul class="space-y-2 text-xs text-slate-400">
                            <li><a href="{{ route('blogs.index') }}" class="hover:text-blue-400 transition">Web Development Guide</a></li>
                            <li><a href="{{ route('blogs.index') }}" class="hover:text-blue-400 transition">Software Engineering Insights</a></li>
                        </ul>
                    @endforelse
                </div>
            </div>

            <!-- Column 3: Contact Info -->
            <div>
                <h4 class="text-sm font-bold text-white tracking-wider uppercase mb-4">Contact Us</h4>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-center gap-3">
                        <i class="bi bi-telephone-fill text-blue-500 text-base"></i>
                        <a href="tel:9198483820" class="hover:text-blue-400 transition-colors">+91 91984 83820</a>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="bi bi-phone-vibrate-fill text-emerald-400 text-base"></i>
                        <a href="tel:6394296293" class="hover:text-blue-400 transition-colors">+91 63942 96293</a>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-blue-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" /></svg>
                        <span>contact@digitalcoders.in</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" /></svg>
                        <span>Lucknow / India</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Bottom Copyright -->
        <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
            <p>&copy; {{ date('Y') }} DigitalCoders. All rights reserved.</p>
            <div class="flex items-center gap-4">
                <a href="{{ route('terms') }}" class="hover:text-slate-300 transition-colors">Terms &amp; Conditions</a>
                <span>•</span>
                <a href="{{ route('privacy') }}" class="hover:text-slate-300 transition-colors">Privacy Policy</a>
                <span>•</span>
                <span>Software Development Company in India</span>
            </div>
        </div>
    </div>
</footer>
