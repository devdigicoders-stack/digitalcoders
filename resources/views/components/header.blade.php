<!-- Main Floating Pill Header Bar (Exact Tecnefy Blueprint Match) -->
<header id="site-header" class="sticky top-0 z-50 w-full pt-2 pb-1 px-4 sm:px-6 lg:px-8 transition-all duration-300">
    <div
        class="max-w-7xl mx-auto bg-white/95 backdrop-blur-md border border-slate-200/90 rounded-full shadow-lg shadow-slate-300/30 px-6 sm:px-10 py-3.5 flex items-center justify-between">

        <!-- Brand Logo -->
        <div class="flex-shrink-0">
            <a href="/" class="flex items-center group focus:outline-none" aria-label="DigitalCoders Homepage">
                <img src="{{ asset('images/logo.png') }}" alt="DigitalCoders Logo"
                    class="h-10 sm:h-11 w-auto object-contain transition-transform group-hover:scale-105" />
            </a>
        </div>

        <!-- Desktop Navigation Links (Clean links without chevrons) -->
        <nav class="hidden lg:flex items-center gap-2.5 font-['Manrope']" aria-label="Main Navigation">
            <a href="/"
                class="px-4 py-1.5 rounded-full text-xs font-extrabold text-[#1D63FE] border border-blue-200/80 bg-blue-50/50 shadow-2xs transition-all">
                Home
            </a>
            <a href="#about"
                class="px-3.5 py-1.5 rounded-full text-xs font-bold text-slate-700 hover:text-[#1D63FE] hover:bg-slate-100/70 transition-all">
                About
            </a>
            <a href="#services"
                class="px-3.5 py-1.5 rounded-full text-xs font-bold text-slate-700 hover:text-[#1D63FE] hover:bg-slate-100/70 transition-all">
                Services
            </a>
            <a href="{{ route('projects.index') }}"
                class="px-3.5 py-1.5 rounded-full text-xs font-bold text-slate-700 hover:text-[#1D63FE] hover:bg-slate-100/70 transition-all">
                Portfolio
            </a>
            <a href="{{ route('blogs.index') }}"
                class="px-3.5 py-1.5 rounded-full text-xs font-bold text-slate-700 hover:text-[#1D63FE] hover:bg-slate-100/70 transition-all">
                Blogs
            </a>
            <a href="#contact"
                class="px-3.5 py-1.5 rounded-full text-xs font-bold text-slate-700 hover:text-[#1D63FE] hover:bg-slate-100/70 transition-all">
                Contact
            </a>
        </nav>

        <!-- Desktop Right CTA Pill Button (Exact Gradient Border Match) -->
        <div class="hidden lg:flex items-center gap-4">
            <a href="tel:9198483820"
                class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-700 hover:text-[#1D63FE] transition-colors">
                <i class="bi bi-telephone-fill text-[#1D63FE]"></i>
                <span>9198483820</span>
            </a>
            <button type="button" data-consultation-trigger="true" data-consultation-title="Free Consultation" onclick="window.openConsultationModal('Free Consultation'); return false;"
                class="btn-open-consultation-modal relative inline-flex items-center gap-1.5 py-2.5 px-6 rounded-full text-slate-900 font-extrabold text-xs transition-all transform hover:-translate-y-0.5 bg-white shadow-2xs group border border-transparent [background:linear-gradient(white,white)_padding-box,linear-gradient(to_right,#f97316,#10b981,#2563eb)_border-box] cursor-pointer">
                <span>Free Consultation</span>
                <span class="text-xs font-bold leading-none">↗</span>
            </button>
        </div>

        <!-- Mobile Menu Toggle Button -->
        <div class="flex lg:hidden items-center">
            <button id="mobile-menu-btn" type="button"
                class="p-2 rounded-full text-slate-700 hover:text-slate-900 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-600 transition-all"
                aria-expanded="false" aria-controls="mobile-nav" aria-label="Toggle Navigation Menu">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div id="mobile-nav"
        class="hidden lg:hidden max-w-7xl mx-auto mt-2 border border-slate-200 py-3 px-3 space-y-1.5 bg-white rounded-3xl shadow-xl font-['Manrope']">
        <a href="/" class="block px-4 py-2 rounded-full text-sm font-bold text-[#1D63FE] bg-blue-50">Home</a>
        <a href="#about"
            class="block px-4 py-2 rounded-full text-sm font-bold text-slate-700 hover:text-slate-900 hover:bg-slate-50">About</a>
        <a href="#services"
            class="block px-4 py-2 rounded-full text-sm font-bold text-slate-700 hover:text-slate-900 hover:bg-slate-50">Services</a>
        <a href="{{ route('projects.index') }}"
            class="block px-4 py-2 rounded-full text-sm font-bold text-slate-700 hover:text-slate-900 hover:bg-slate-50">Portfolio</a>
        <a href="{{ route('blogs.index') }}"
            class="block px-4 py-2 rounded-full text-sm font-bold text-slate-700 hover:text-slate-900 hover:bg-slate-50">Blog</a>
        <a href="#contact"
            class="block px-4 py-2 rounded-full text-sm font-bold text-slate-700 hover:text-slate-900 hover:bg-slate-50">Contact</a>
        <div class="pt-2 px-2 space-y-2">
            <a href="tel:9198483820"
                class="flex items-center justify-center gap-2 w-full py-2.5 text-sm font-bold text-slate-700 hover:text-[#1D63FE] bg-slate-50 rounded-full transition-colors">
                <i class="bi bi-telephone-fill text-[#1D63FE]"></i>
                <span>9198483820</span>
            </a>
            <button type="button" data-consultation-trigger="true" data-consultation-title="Free Consultation" onclick="window.openConsultationModal('Free Consultation'); return false;"
                class="btn-open-consultation-modal relative w-full text-center justify-center py-2.5 text-sm rounded-full font-bold block shadow-2xs border border-transparent [background:linear-gradient(white,white)_padding-box,linear-gradient(to_right,#f97316,#10b981,#2563eb)_border-box] cursor-pointer">
                Free Consultation ↗
            </button>
        </div>
    </div>
</header>