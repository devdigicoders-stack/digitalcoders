<x-layouts.app title="404 - Page Not Found | DigitalCoders"
    description="The page you are looking for does not exist or has been moved. Explore DigitalCoders services, blogs, and software solutions."
    canonical="{{ url()->current() }}">

    <!-- 404 Hero Section with Tecnefy Pastel Theme & Floating Bubbles -->
    <section class="relative bg-gradient-to-br from-[#F5E6D3] via-[#BAF0E3] to-[#D9EDFF] -mt-[90px] pt-[150px] pb-24 lg:pb-32 overflow-hidden font-['Manrope'] min-h-[85vh] flex items-center justify-center">

        <!-- Animated Floating SVG Bubbles Overlay -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
            <svg class="w-full h-full opacity-70" viewBox="0 0 1440 800" fill="none" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <radialGradient id="err-bubble-blue" cx="30%" cy="30%" r="70%">
                        <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.9" />
                        <stop offset="40%" stop-color="#93C5FD" stop-opacity="0.6" />
                        <stop offset="100%" stop-color="#1D63FE" stop-opacity="0.25" />
                    </radialGradient>
                    <radialGradient id="err-bubble-mint" cx="30%" cy="30%" r="70%">
                        <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.9" />
                        <stop offset="50%" stop-color="#5EEAD4" stop-opacity="0.5" />
                        <stop offset="100%" stop-color="#0D9488" stop-opacity="0.2" />
                    </radialGradient>
                    <radialGradient id="err-bubble-peach" cx="30%" cy="30%" r="70%">
                        <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.9" />
                        <stop offset="50%" stop-color="#FDBA74" stop-opacity="0.5" />
                        <stop offset="100%" stop-color="#EA580C" stop-opacity="0.2" />
                    </radialGradient>
                </defs>

                <!-- Floating Bubbles with CSS Animations -->
                <g class="animate-bounce" style="animation-duration: 8s;">
                    <circle cx="160" cy="180" r="32" fill="url(#err-bubble-blue)" stroke="#1D63FE" stroke-opacity="0.4" stroke-width="1.5" />
                    <circle cx="152" cy="172" r="7" fill="white" fill-opacity="0.7" />
                </g>

                <g class="animate-pulse" style="animation-duration: 5s;">
                    <circle cx="1280" cy="140" r="45" fill="url(#err-bubble-peach)" stroke="#EA580C" stroke-opacity="0.4" stroke-width="1.5" />
                    <circle cx="1268" cy="128" r="9" fill="white" fill-opacity="0.7" />
                </g>

                <g class="animate-bounce" style="animation-duration: 10s;">
                    <circle cx="1120" cy="520" r="36" fill="url(#err-bubble-mint)" stroke="#0D9488" stroke-opacity="0.4" stroke-width="1.5" />
                    <circle cx="1112" cy="512" r="8" fill="white" fill-opacity="0.7" />
                </g>

                <circle cx="280" cy="620" r="24" fill="url(#err-bubble-blue)" stroke="#1D63FE" stroke-opacity="0.3" stroke-width="1" />
                <circle cx="850" cy="100" r="18" fill="url(#err-bubble-mint)" stroke="#0D9488" stroke-opacity="0.3" stroke-width="1" />
            </svg>
        </div>

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            
            <!-- Animated 404 Hero Illustration Box -->
            <div class="relative inline-block mb-8">
                <!-- Soft Glow Effect Behind 404 -->
                <div class="absolute -inset-4 bg-gradient-to-r from-blue-500/20 via-teal-400/20 to-orange-400/20 rounded-full blur-2xl opacity-70 animate-pulse"></div>

                <!-- 404 Big Display -->
                <div class="relative flex items-center justify-center gap-2 sm:gap-4 font-black tracking-tighter select-none">
                    <span class="text-7xl sm:text-9xl lg:text-[140px] text-slate-900 drop-shadow-sm font-['Manrope']">4</span>
                    
                    <!-- Pulsing Animated Zero with Code / Search Graphic -->
                    <div class="relative w-20 h-20 sm:w-28 sm:h-28 lg:w-36 lg:h-36 rounded-3xl bg-white/90 backdrop-blur-md border border-slate-200/90 shadow-2xl flex items-center justify-center group hover:scale-105 transition-transform duration-300">
                        <div class="absolute inset-0 rounded-3xl bg-gradient-to-br from-[#1D63FE]/10 via-[#2DD4BF]/10 to-[#FB923C]/10 animate-spin" style="animation-duration: 15s;"></div>
                        <svg class="w-10 h-10 sm:w-14 sm:h-14 lg:w-16 lg:h-16 text-[#1D63FE] animate-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>

                    <span class="text-7xl sm:text-9xl lg:text-[140px] text-slate-900 drop-shadow-sm font-['Manrope']">4</span>
                </div>

                <!-- Eyebrow Pill Tag with L-shaped brackets -->
                <div class="relative inline-flex items-center gap-2 px-4 py-1.5 rounded-xs bg-white/90 backdrop-blur-sm shadow-xs border border-slate-300/80 text-[11px] font-extrabold text-slate-800 tracking-wide uppercase mt-4">
                    <span class="absolute -top-1 -left-1 w-2.5 h-2.5 border-t-2 border-l-2 border-[#1D63FE]"></span>
                    <span class="absolute -bottom-1 -right-1 w-2.5 h-2.5 border-b-2 border-r-2 border-[#1D63FE]"></span>
                    <span class="w-2 h-2 rounded-full bg-rose-500 animate-ping"></span>
                    Page Not Found • Error 404
                </div>
            </div>

            <!-- Page Title & Message -->
            <div class="max-w-2xl mx-auto space-y-4">
                <h1 class="text-3xl sm:text-5xl font-black text-slate-900 tracking-tight leading-tight">
                    Oops! Looks Like You've <span class="text-[#1D63FE]">Lost Your Way</span>
                </h1>
                <p class="text-slate-700 text-base sm:text-lg font-medium leading-relaxed">
                    The page you are looking for might have been removed, had its name changed, or is temporarily unavailable. Let's get you back on track!
                </p>
            </div>

            <!-- Back to Homepage Button -->
            <div class="mt-8 flex justify-center">
                <a href="{{ url('/') }}"
                    class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-[#1D63FE] hover:bg-blue-700 text-white font-extrabold text-sm sm:text-base transition-all duration-300 shadow-xl shadow-blue-500/25 hover:-translate-y-0.5 group">
                    <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                    Back to Homepage
                </a>
            </div>

        </div>
    </section>
</x-layouts.app>
