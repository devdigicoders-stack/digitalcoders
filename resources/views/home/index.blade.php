<x-layouts.app title="Software Development Company in India | Web, Mobile Apps & Enterprise IT - DigitalCoders"
    description="DigitalCoders is a top software development company in India offering custom web applications, mobile app development (Flutter/Android/iOS), e-commerce platforms, ERP, CRM, and summer training in Lucknow."
    keywords="software development company in india, web development company lucknow, custom software development, mobile app development company, laravel development services, flutter app development, ecommerce website development, erp software company, crm software solutions, summer training in lucknow, digitalcoders"
    canonical="{{ url('/') }}" ogType="website" :ogImage="asset('images/hero_visual.jpg')">
    @push('head')
            <script type="application/ld+json">
                    {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'ProfessionalService',
            'name' => 'DigitalCoders',
            'url' => 'https://digitalcoders.in/',
            'logo' => asset('images/hero_visual.jpg'),
            'image' => asset('images/hero_visual.jpg'),
            'description' => 'DigitalCoders is a premier software development company in India specializing in custom web applications, mobile apps, e-commerce solutions, CRM/ERP software, and technical training.',
            'telephone' => '+91-9198483820',
            'priceRange' => '$$',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Lucknow',
                'addressLocality' => 'Lucknow',
                'addressRegion' => 'Uttar Pradesh',
                'postalCode' => '226001',
                'addressCountry' => 'IN',
            ],
            'openingHoursSpecification' => [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
                'opens' => '09:00',
                'closes' => '19:00',
            ]
        ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
                    </script>
    @endpush

    <!-- ==========================================
         SECTION 1: HERO SECTION (Exact 100% Tecnefy Blueprint Match)
         ========================================== -->
    <section
        class="relative bg-gradient-to-br from-[#F5E6D3] via-[#BAF0E3] to-[#D9EDFF] -mt-[90px] pt-[90px] pb-6 lg:pb-8 overflow-hidden font-['Manrope'] min-h-screen flex flex-col justify-center">

        <!-- Giant Soft Blue Curved Canvas Background (Right Side - Exact Match) -->
        <div
            class="absolute top-0 bottom-0 right-0 w-[55vw] lg:w-[48vw] bg-[#80A4FF] rounded-l-[350px] lg:rounded-l-[500px] pointer-events-none overflow-hidden shadow-2xl hidden lg:block z-0">
            <!-- White Sunburst Radiating Rays Lines Overlay -->
            <svg class="absolute inset-0 w-full h-full opacity-25 pointer-events-none" viewBox="0 0 800 800" fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <circle cx="400" cy="400" r="380" stroke="white" stroke-width="1.5" stroke-dasharray="10 10" />
                <line x1="400" y1="0" x2="400" y2="800" stroke="white" stroke-width="1.5" />
                <line x1="0" y1="400" x2="800" y2="400" stroke="white" stroke-width="1.5" />
                <line x1="117" y1="117" x2="683" y2="683" stroke="white" stroke-width="1.5" />
                <line x1="683" y1="117" x2="117" y2="683" stroke="white" stroke-width="1.5" />
                <line x1="200" y1="50" x2="600" y2="750" stroke="white" stroke-width="1.5" />
                <line x1="600" y1="50" x2="200" y2="750" stroke="white" stroke-width="1.5" />
            </svg>
        </div>

        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 pt-10 sm:pt-12 lg:pt-14 pb-4 sm:pb-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-6 items-center">

                <!-- Hero Left Column -->
                <div class="lg:col-span-6 space-y-4.5 sm:space-y-5 reveal-on-scroll relative">

                    <!-- Eyebrow Pill Badge with Exact L-shaped Corner Brackets -->
                    <div
                        class="relative inline-flex items-center px-3.5 py-1 rounded-xs bg-white/90 backdrop-blur-sm shadow-2xs border border-slate-300/80 text-[11px] font-extrabold text-slate-800 tracking-wide uppercase">
                        <!-- Top-Left Corner Bracket -->
                        <span class="absolute -top-1 -left-1 w-2.5 h-2.5 border-t-2 border-l-2 border-[#1D63FE]"></span>
                        <!-- Bottom-Right Corner Bracket -->
                        <span
                            class="absolute -bottom-1 -right-1 w-2.5 h-2.5 border-b-2 border-r-2 border-[#1D63FE]"></span>
                        Driven by Innovation
                    </div>

                    <!-- Main H1 Title with Sleek Animated Hand-Drawn Curly Swirl Underline Arrow Around 'Software' -->
                    <h1
                        class="text-4xl sm:text-5xl lg:text-[58px] xl:text-[64px] font-black text-slate-900 tracking-tight leading-[1.08]">
                        Innovating Ideas <br />into
                        <span class="relative inline-block text-[#1D63FE] px-1 py-0.5">
                            Software
                            <!-- Hand-Drawn Curly Swirl Underline Arrow SVG Pattern -->
                            <svg class="absolute -inset-x-4 -bottom-3.5 w-[132%] h-[65%] pointer-events-none overflow-visible z-10"
                                viewBox="0 0 240 45" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <style>
                                    @keyframes curlySwirlDraw {
                                        0% {
                                            stroke-dashoffset: 600;
                                            opacity: 0.2;
                                        }

                                        25% {
                                            opacity: 1;
                                        }

                                        75% {
                                            stroke-dashoffset: 0;
                                            opacity: 1;
                                        }

                                        88% {
                                            opacity: 1;
                                        }

                                        96%,
                                        100% {
                                            stroke-dashoffset: -100;
                                            opacity: 0;
                                        }
                                    }

                                    .animate-curly-swirl-stroke {
                                        stroke-dasharray: 600;
                                        stroke-dashoffset: 600;
                                        animation: curlySwirlDraw 3s ease-in-out infinite;
                                    }
                                </style>

                                <!-- Base Soft Guide Underline (Static Accent) -->
                                <path
                                    d="M 8,26 C 0,12 16,4 26,16 C 32,24 18,36 8,28 C 0,20 16,8 40,20 C 85,34 165,36 212,22 C 220,19 224,15 228,11"
                                    stroke="#1D63FE" stroke-opacity="0.3" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                                <path d="M 215,14 L 228,11 L 221,22" stroke="#1D63FE" stroke-opacity="0.3"
                                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />

                                <!-- Main Animated Curly Swirl Underline Arrow (Left Swirl Loop ➔ Right Arrowhead) -->
                                <path class="animate-curly-swirl-stroke"
                                    d="M 8,26 C 0,12 16,4 26,16 C 32,24 18,36 8,28 C 0,20 16,8 40,20 C 85,34 165,36 212,22 C 220,19 224,15 228,11"
                                    stroke="#1D63FE" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                                <path class="animate-curly-swirl-stroke" d="M 215,14 L 228,11 L 221,22" stroke="#1D63FE"
                                    stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <br />Solutions
                    </h1>

                    <!-- Paragraph Text -->
                    <p class="text-xs sm:text-sm text-slate-700 font-medium leading-relaxed max-w-xl pt-1">
                        We help businesses and startups take control of their digital future by developing smart,
                        scalable and impactful software solutions.
                    </p>

                    <!-- Side-by-Side Grid: Left = Trustpilot Card | Right = Button & Call Support -->
                    <div class="grid grid-cols-2 gap-3 sm:gap-4 items-center pt-2 max-w-xl">

                        <!-- Left Side: Trustpilot Card Section -->
                        <div
                            class="bg-white p-3 sm:p-3.5 rounded-2xl shadow-xl border border-slate-100/90 text-center space-y-1.5 transform hover:scale-[1.02] transition-transform">
                            <div class="flex items-center justify-center gap-1 text-emerald-700 font-black text-xs">
                                <i class="bi bi-star-fill text-emerald-600 text-xs"></i> Trustpilot
                            </div>
                            <div
                                class="flex justify-center text-amber-500 text-[11px] sm:text-[12px] tracking-widest gap-0.5">
                                <i class="bi bi-star-fill text-amber-400"></i>
                                <i class="bi bi-star-fill text-amber-400"></i>
                                <i class="bi bi-star-fill text-amber-400"></i>
                                <i class="bi bi-star-fill text-amber-400"></i>
                                <i class="bi bi-star-fill text-amber-400"></i>
                            </div>
                            <p class="text-[9px] sm:text-[10px] text-slate-500 font-semibold leading-tight">
                                Partnered with growing companies around the world
                            </p>
                            <div class="pt-0.5 flex items-center justify-center">
                                <span
                                    class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 text-[9px] sm:text-[10px] font-black py-0.5 px-2.5 rounded-full border border-emerald-200/70 shadow-2xs">
                                    <i class="bi bi-patch-check-fill text-emerald-600 text-[10px] sm:text-xs"></i> 4.9/5
                                    (500+ Reviews)
                                </span>
                            </div>
                        </div>

                        <!-- Right Side: Button & Call Support Section -->
                        <div class="flex flex-col gap-3 justify-center">
                            <!-- View all Projects Button -->
                            <button type="button" data-consultation-trigger="true"
                                data-consultation-title="View all Projects"
                                onclick="window.openConsultationModal('Project Consultation'); return false;"
                                class="btn-open-consultation-modal inline-flex items-center justify-center gap-1.5 sm:gap-2 bg-[#1D63FE] hover:bg-blue-700 text-white font-extrabold text-xs sm:text-sm py-3 sm:py-3.5 px-4 sm:px-6 rounded-full shadow-lg shadow-blue-500/30 transition-all transform hover:-translate-y-0.5 text-center w-full cursor-pointer">
                                <span>View all Projects</span>
                                <i class="bi bi-arrow-up-right text-white text-xs"></i>
                            </button>

                            <!-- For Client Support -->
                            <div class="flex items-center gap-2.5">
                                <div
                                    class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-[#FF6B00] text-white flex items-center justify-center font-black text-sm sm:text-base shadow-md shadow-orange-500/30 flex-shrink-0">
                                    <i class="bi bi-telephone-fill text-white"></i>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-[10px] sm:text-[11px] font-bold text-slate-600 leading-tight">For
                                        Client Support</div>
                                    <div
                                        class="text-xs sm:text-sm font-extrabold text-slate-900 tracking-tight truncate">
                                        +91 9198483820</div>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

                <!-- Hero Right Column: 4 Image Cards + 2 Floating Pills Composition -->
                <div class="lg:col-span-6 reveal-on-scroll relative z-10 lg:pl-4">
                    <div class="grid grid-cols-2 gap-3.5 sm:gap-4 items-center">

                        <!-- Left Sub-Column -->
                        <div class="space-y-3.5 sm:space-y-4">
                            <!-- 10K+ Happy Customers Floating Pill -->
                            <div
                                class="bg-white rounded-full px-4 py-2.5 shadow-xl flex items-center gap-3 border border-slate-100 transform hover:scale-[1.03] transition-transform">
                                <div
                                    class="w-8.5 h-8.5 rounded-full bg-[#FF6B00] text-white flex items-center justify-center font-black text-xs shadow-md shadow-orange-500/30">
                                    <i class="bi bi-people-fill text-white text-xs"></i>
                                </div>
                                <div>
                                    <div class="text-xs sm:text-sm font-black text-slate-900 leading-none">10K+</div>
                                    <div class="text-[9px] sm:text-[10px] font-bold text-slate-500">Happy Customers
                                    </div>
                                </div>
                            </div>

                            <!-- Indian Female Developer Photo Card -->
                            <div
                                class="rounded-3xl shadow-xl overflow-hidden transform hover:scale-[1.02] transition-transform">
                                <img src="{{ asset('images/indian_dev.jpg') }}" alt="Indian Female Software Engineer"
                                    class="w-full h-48 sm:h-52 lg:h-[210px] object-cover rounded-3xl" />
                            </div>

                            <!-- Developer Workstation Image Card -->
                            <div
                                class="rounded-3xl shadow-xl overflow-hidden transform hover:scale-[1.02] transition-transform">
                                <img src="{{ asset('images/about_visual.jpg') }}" alt="Tech Workstation Desk"
                                    class="w-full h-40 sm:h-44 lg:h-[170px] object-cover rounded-3xl" />
                            </div>
                        </div>

                        <!-- Right Sub-Column -->
                        <div class="space-y-3.5 sm:space-y-4">
                            <!-- Tech Architecture Illustration Card -->
                            <div
                                class="rounded-3xl shadow-xl overflow-hidden transform hover:scale-[1.02] transition-transform">
                                <img src="{{ asset('images/tech_illustration.jpg') }}"
                                    alt="Software Architecture Diagram"
                                    class="w-full h-36 sm:h-40 lg:h-[160px] object-cover rounded-3xl" />
                            </div>

                            <!-- Indian Developers Collaborating Card -->
                            <div
                                class="rounded-3xl shadow-xl overflow-hidden transform hover:scale-[1.02] transition-transform">
                                <img src="{{ asset('images/hero_visual.jpg') }}" alt="Indian Tech Team Collaborating"
                                    class="w-full h-48 sm:h-52 lg:h-[210px] object-cover rounded-3xl" />
                            </div>

                            <!-- 99% Success Ratio Floating Pill -->
                            <div
                                class="bg-white rounded-full px-4 py-2.5 shadow-xl flex items-center gap-3 border border-slate-100 transform hover:scale-[1.03] transition-transform">
                                <div
                                    class="w-8.5 h-8.5 rounded-full bg-[#1D63FE] text-white flex items-center justify-center font-black text-xs shadow-md shadow-blue-500/30">
                                    <i class="bi bi-trophy-fill text-white text-xs"></i>
                                </div>
                                <div>
                                    <div class="text-xs sm:text-sm font-black text-slate-900 leading-none">100%</div>
                                    <div class="text-[9px] sm:text-[10px] font-bold text-slate-500">Success Ratio</div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
    </section>

    <!-- ==========================================
         SECTION 2: ABOUT US / "Your Partners in Digital Innovation" (100% Reference Match)
         ========================================== -->
    <section id="about" class="py-20 md:py-28 relative bg-white border-b border-slate-200 font-['Manrope']">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-14 items-center">

                <!-- Left Visual Image Composition with Blue Experience Badge -->
                <div class="lg:col-span-6 reveal-on-scroll relative">
                    <div class="relative max-w-md lg:max-w-none mx-auto lg:mr-4">

                        <!-- Main Developer Team Illustration Image Card -->
                        <div
                            class="rounded-3xl overflow-hidden shadow-2xl border border-slate-100 bg-slate-100 transform hover:scale-[1.01] transition-transform duration-500">
                            <img src="{{ asset('images/about_team_illustration.jpg') }}"
                                alt="Build Something Great - DigitalCoders Team"
                                class="w-full h-auto max-h-[460px] object-cover rounded-3xl" />
                        </div>

                        <!-- Floating Solid Blue Experience Badge at Bottom Left -->
                        <div
                            class="absolute -bottom-5 -left-3 sm:-left-5 bg-[#0052FE] text-white py-3.5 px-5 rounded-2xl shadow-2xl flex items-center gap-4 z-30 border border-blue-400/30">
                            <div class="flex flex-col items-center space-y-0.5">
                                <div class="flex text-amber-300 text-[10px] gap-0.5">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                </div>
                                <div class="text-white text-xl sm:text-2xl font-black leading-none pt-0.5">
                                    <i class="bi bi-hand-thumbs-up-fill"></i>
                                </div>
                            </div>
                            <div>
                                <div class="text-2xl sm:text-3xl font-black text-white leading-none">10+</div>
                                <div
                                    class="text-[10px] sm:text-[11px] font-bold text-blue-100 uppercase tracking-wide leading-tight mt-1">
                                    Years Of<br />Experience
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Right Content Column (Exact Match to Reference Screenshot) -->
                <div class="lg:col-span-6 space-y-6 reveal-on-scroll lg:pl-2">

                    <!-- Eyebrow Badge with Bell Icons -->
                    <div>
                        <div
                            class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-blue-200/90 bg-white text-slate-900 font-extrabold text-xs tracking-wide shadow-2xs">
                            <i class="bi bi-bell text-[#0052FE] text-xs"></i>
                            <span>About Us</span>
                            <i class="bi bi-bell text-[#0052FE] text-xs"></i>
                        </div>
                    </div>

                    <!-- Main H2 Title -->
                    <h2
                        class="text-3xl sm:text-4xl lg:text-[46px] font-black text-slate-900 tracking-tight leading-[1.12]">
                        Your Partners in <br />Digital Innovation
                    </h2>

                    <!-- Paragraph Subtext -->
                    <p class="text-sm sm:text-base text-slate-600 font-medium leading-relaxed max-w-xl">
                        We're a forward-thinking software agency turning ideas into powerful digital solutions. From
                        development to branding and IT strategy, we help businesses grow, scale, and innovate.
                    </p>

                    <!-- Checklist (Exact Match to Reference Screenshot) -->
                    <div class="space-y-3.5 pt-1">
                        <div class="flex items-center gap-3 text-slate-900 font-extrabold text-sm sm:text-base">
                            <span
                                class="w-5.5 h-5.5 rounded-full bg-[#EBF3FF] border border-[#C6DCFF] flex items-center justify-center flex-shrink-0 shadow-2xs">
                                <svg class="w-3.5 h-3.5 text-[#0052FE]" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                            </span>
                            <span>Grow your business the right way.</span>
                        </div>
                        <div class="flex items-center gap-3 text-slate-900 font-extrabold text-sm sm:text-base">
                            <span
                                class="w-5.5 h-5.5 rounded-full bg-[#EBF3FF] border border-[#C6DCFF] flex items-center justify-center flex-shrink-0 shadow-2xs">
                                <svg class="w-3.5 h-3.5 text-[#0052FE]" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                            </span>
                            <span>Let business growth help your business grow.</span>
                        </div>
                        <div class="flex items-center gap-3 text-slate-900 font-extrabold text-sm sm:text-base">
                            <span
                                class="w-5.5 h-5.5 rounded-full bg-[#EBF3FF] border border-[#C6DCFF] flex items-center justify-center flex-shrink-0 shadow-2xs">
                                <svg class="w-3.5 h-3.5 text-[#0052FE]" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                            </span>
                            <span>Helping you to get better.</span>
                        </div>
                    </div>

                    <!-- CTA Row: Single "More About Us" Pill Button -->
                    <div class="pt-3">
                        <button type="button" data-consultation-trigger="true" data-consultation-title="More About Us"
                            onclick="window.openConsultationModal('About Us Consultation'); return false;"
                            class="btn-open-consultation-modal inline-flex items-center gap-2 bg-[#0052FE] hover:bg-blue-700 text-white font-extrabold text-xs sm:text-sm py-3.5 px-8 rounded-full shadow-lg shadow-blue-500/25 transition-all transform hover:-translate-y-0.5 cursor-pointer">
                            <span>More About Us</span>
                            <i class="bi bi-arrow-up-right text-white text-xs"></i>
                        </button>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- ==========================================
         SECTION 2.5: OUR PRODUCTS (Ready-to-Launch Solutions)
         ========================================== -->
    <section id="products" class="py-20 md:py-24 bg-slate-50 border-b border-slate-200 font-['Manrope']">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14 reveal-on-scroll">
                <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-blue-50 border border-blue-100 text-xs font-extrabold tracking-wider text-[#0052FE] uppercase mb-3">
                    <i class="bi bi-box-seam-fill"></i>
                    Our Ready Products
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-[42px] font-black text-slate-900 tracking-tight leading-tight">
                    Smart Software Products for <span class="text-[#0052FE]">Your Business</span>
                </h2>
                <p class="mt-3 text-sm sm:text-base text-slate-600 font-medium">
                    Launch faster with our battle-tested, enterprise-ready software solutions — tailored to your exact workflow.
                </p>
            </div>

            @php
                $products = [
                    [
                        'title' => 'School & College ERP',
                        'offer' => '20% OFF',
                        'image' => asset('images/products/school-erp.svg'),
                        'description' => 'Complete campus automation with online admissions, fee management, attendance, exams, and parent-teacher app.',
                    ],
                    [
                        'title' => 'Hospital & Clinic Management',
                        'offer' => '15% OFF',
                        'image' => asset('images/products/hospital-hms.svg'),
                        'description' => 'OPD/IPD billing, patient records, pharmacy stock, lab reports, and doctor appointment scheduling.',
                    ],
                    [
                        'title' => 'Multi-Vendor E-Commerce',
                        'offer' => '18% OFF',
                        'image' => asset('images/products/ecommerce.svg'),
                        'description' => 'High-conversion online store with vendor panel, payment gateway, order tracking, and mobile-ready checkout.',
                    ],
                    [
                        'title' => 'Billing, GST & Inventory POS',
                        'offer' => '10% OFF',
                        'image' => asset('images/products/pos-billing.svg'),
                        'description' => 'Fast GST invoicing, barcode scanning, stock alerts, supplier ledger, and real-time profit/loss reports.',
                    ],
                    [
                        'title' => 'CRM & Lead Management',
                        'offer' => '15% OFF',
                        'image' => asset('images/products/crm-leads.svg'),
                        'description' => 'Capture leads, automate follow-ups, track sales pipelines, and boost team productivity from one dashboard.',
                    ],
                    [
                        'title' => 'Real Estate & Property Portal',
                        'offer' => '12% OFF',
                        'image' => asset('images/products/real-estate.svg'),
                        'description' => 'Property listings, agent CRM, map search, EMI calculator, and instant buyer-seller enquiry routing.',
                    ],
                ];
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7 reveal-on-scroll">
                @foreach ($products as $product)
                    <div class="group bg-white rounded-3xl border border-slate-200/90 overflow-hidden shadow-2xs hover:shadow-xl hover:border-[#0052FE]/30 transition-all duration-300 hover:-translate-y-1 flex flex-col justify-between">
                        <div>
                            <div class="relative aspect-[16/10] w-full bg-slate-100 overflow-hidden">
                                <img
                                    src="{{ $product['image'] }}"
                                    alt="{{ $product['title'] }}"
                                    loading="lazy"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                >
                                <span class="absolute top-3.5 right-3.5 px-3 py-1 rounded-full bg-gradient-to-r from-orange-500 to-rose-500 text-white text-[11px] font-extrabold tracking-wide shadow-md">
                                    {{ $product['offer'] }}
                                </span>
                            </div>

                            <div class="p-6 pb-4">
                                <h3 class="text-lg font-extrabold text-slate-900 group-hover:text-[#0052FE] transition-colors">
                                    {{ $product['title'] }}
                                </h3>
                                <p class="mt-2 text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    {{ $product['description'] }}
                                </p>
                            </div>
                        </div>

                        <div class="px-6 pb-6 pt-3 border-t border-slate-100">
                            <div class="grid grid-cols-2 gap-2.5">
                                <a href="tel:9198483820"
                                    class="inline-flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl bg-[#0052FE] hover:bg-blue-700 text-white text-xs font-extrabold transition-colors shadow-xs">
                                    <i class="bi bi-telephone-fill"></i>
                                    <span>Call Now</span>
                                </a>
                                <a href="https://wa.me/919198483820?text={{ urlencode('Hi DigitalCoders, I am interested in ' . $product['title'] . ' (' . $product['offer'] . ').') }}"
                                    target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold transition-colors shadow-xs">
                                    <i class="bi bi-whatsapp"></i>
                                    <span>WhatsApp</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-10 flex justify-center">
                <div class="inline-flex items-center gap-2.5 px-5 py-3 rounded-2xl bg-emerald-50 border border-emerald-200/90 text-xs sm:text-sm font-extrabold text-emerald-800 shadow-2xs">
                    <i class="bi bi-patch-check-fill text-emerald-600 text-base"></i>
                    <span>Note: All products are 100% Fully Customizable to match your business workflow.</span>
                </div>
            </div>
        </div>
    </section>

    <!-- ==========================================
         SECTION 3: WHY CHOOSE US / "Driven by Results and Powered by Innovation" (100% Reference Match)
         ========================================== -->
    <section
        class="py-20 md:py-28 relative bg-gradient-to-r from-[#F0F5FF] via-[#F8FAFF] to-[#FAF6F0] border-b border-slate-200/80 font-['Manrope']">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-14 items-center">

                <!-- Left Visual Image: Indian Developer with Futuristic Blue Holographic HUD Overlay -->
                <div class="lg:col-span-6 reveal-on-scroll">
                    <div class="rounded-3xl overflow-hidden shadow-2xl border border-slate-100 bg-slate-900 group">
                        <img src="{{ asset('images/why_choose_us_developer.jpg') }}"
                            alt="Driven by Results and Powered by Innovation"
                            class="w-full h-auto max-h-[520px] object-cover rounded-3xl group-hover:scale-102 transition-transform duration-500" />
                    </div>
                </div>

                <!-- Right Feature Column (100% Match to Reference Screenshot) -->
                <div class="lg:col-span-6 space-y-6 reveal-on-scroll lg:pl-2">

                    <!-- Eyebrow Badge with Bell Icons -->
                    <div>
                        <div
                            class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-blue-200/90 bg-white text-slate-900 font-extrabold text-xs tracking-wide shadow-2xs">
                            <i class="bi bi-bell text-[#0052FE] text-xs"></i>
                            <span>Why Choose Us</span>
                            <i class="bi bi-bell text-[#0052FE] text-xs"></i>
                        </div>
                    </div>

                    <!-- Main H2 Title -->
                    <h2
                        class="text-3xl sm:text-4xl lg:text-[44px] font-black text-slate-900 tracking-tight leading-[1.12]">
                        Driven by Results and <br />Powered by Innovation
                    </h2>

                    <!-- 3 Feature Rows (Without Outer White Cards - 100% Match to Reference) -->
                    <div class="space-y-6 pt-2">

                        <!-- Feature 1: Expert Team Members (Soft Blue Icon Box) -->
                        <div class="flex items-start gap-5">
                            <div
                                class="w-14 h-14  bg-[#E8F1FF] text-[#2563EB] flex items-center justify-center flex-shrink-0 text-2xl font-bold shadow-2xs">
                                <i class="bi bi-people-fill text-[#2563EB]"></i>
                            </div>
                            <div class="space-y-1">
                                <h3 class="font-extrabold text-slate-900 text-base sm:text-lg">Expert Team Members</h3>
                                <p class="text-xs sm:text-sm text-slate-500 font-medium leading-relaxed max-w-md">
                                    We take pride in building a passionate, innovative team committed to delivering
                                    smart and effective solutions.
                                </p>
                            </div>
                        </div>

                        <!-- Feature 2: Fastest Customer Service (Soft Peach Icon Box) -->
                        <div class="flex items-start gap-5">
                            <div
                                class="w-14 h-14  bg-[#FDF0E6] text-[#F97316] flex items-center justify-center flex-shrink-0 text-2xl font-bold shadow-2xs">
                                <i class="bi bi-headset text-[#F97316]"></i>
                            </div>
                            <div class="space-y-1">
                                <h3 class="font-extrabold text-slate-900 text-base sm:text-lg">Fastest Customer Service
                                </h3>
                                <p class="text-xs sm:text-sm text-slate-500 font-medium leading-relaxed max-w-md">
                                    Fast and reliable support is at the core of our service ensuring you're never left
                                    without help when you need it most.
                                </p>
                            </div>
                        </div>

                        <!-- Feature 3: Reasonable Pricing (Soft Pink Icon Box) -->
                        <div class="flex items-start gap-5">
                            <div
                                class="w-14 h-14 bg-[#FCE8EF] text-[#E11D48] flex items-center justify-center flex-shrink-0 text-2xl font-bold shadow-2xs">
                                <i class="bi bi-cash-stack text-[#E11D48]"></i>
                            </div>
                            <div class="space-y-1">
                                <h3 class="font-extrabold text-slate-900 text-base sm:text-lg">Reasonable Pricing</h3>
                                <p class="text-xs sm:text-sm text-slate-500 font-medium leading-relaxed max-w-md">
                                    We believe in fair and transparent pricing that reflects the true value of our work
                                    and the results we deliver.
                                </p>
                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- ==========================================
         SECTION 4: SERVICES GRID / "Expert Services, Real Results" (100% Reference Match)
         ========================================== -->
    <section id="services" class="py-20 md:py-28 bg-white border-b border-slate-200/80 font-['Manrope']">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Section Header (Eyebrow with Bell Icons + Title) -->
            <div class="text-center max-w-2xl mx-auto mb-16 space-y-3.5 reveal-on-scroll">
                <div
                    class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-blue-200/90 bg-white text-slate-900 font-extrabold text-xs tracking-wide shadow-2xs">
                    <i class="bi bi-bell text-[#0052FE] text-xs"></i>
                    <span>Our Services</span>
                    <i class="bi bi-bell text-[#0052FE] text-xs"></i>
                </div>
                <h2 class="text-3xl sm:text-4xl lg:text-[44px] font-black text-slate-900 tracking-tight leading-[1.12]">
                    Expert Services, Real Results
                </h2>
            </div>

            <!-- 8 Services Cards Grid (4 Cols x 2 Rows with Soft Facet Gradients & Centered Line SVGs) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-7 reveal-on-scroll">

                <!-- Service 1: Web Development -->
                <div
                    class="relative bg-gradient-to-br from-[#F4F8FE] via-white to-[#EDF4FF] border border-blue-100/90 rounded-none p-8 text-center flex flex-col items-center justify-center space-y-4 hover:shadow-2xl hover:-translate-y-1.5 hover:from-[#FFF5EE] hover:via-[#EFF6FF] hover:to-[#ECFDF5] transition-all duration-500 group overflow-hidden">
                    <div
                        class="absolute top-0 right-0 w-28 h-28 bg-gradient-to-bl from-blue-100/50 to-transparent pointer-events-none">
                    </div>
                    <div
                        class="w-16 h-16 flex items-center justify-center text-[#0052FE] group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-14 h-14" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8.25 3v1.5m7.5-1.5v1.5m-12 6h1.5m15 0h1.5m-18 6h1.5m15 0h1.5m-12 3v1.5m7.5-1.5v1.5M6.75 6.75h10.5a2.25 2.25 0 012.25 2.25v10.5a2.25 2.25 0 01-2.25 2.25H6.75a2.25 2.25 0 01-2.25-2.25V9a2.25 2.25 0 012.25-2.25zm3 3h4.5a.75.75 0 01.75.75v4.5a.75.75 0 01-.75.75h-4.5a.75.75 0 01-.75-.75v-4.5a.75.75 0 01.75-.75z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-black text-slate-900">Web Development</h3>
                    <p class="text-xs sm:text-sm text-slate-500 font-medium leading-relaxed">
                        We build fast, secure, and scalable websites tailored to your business every needs.
                    </p>
                </div>

                <!-- Service 2: Mobile App Development -->
                <div
                    class="relative bg-gradient-to-br from-[#F4F8FE] via-white to-[#EDF4FF] border border-blue-100/90 rounded-none p-8 text-center flex flex-col items-center justify-center space-y-4 hover:shadow-2xl hover:-translate-y-1.5 hover:from-[#FFF5EE] hover:via-[#EFF6FF] hover:to-[#ECFDF5] transition-all duration-500 group overflow-hidden">
                    <div
                        class="absolute top-0 right-0 w-28 h-28 bg-gradient-to-bl from-blue-100/50 to-transparent pointer-events-none">
                    </div>
                    <div
                        class="w-16 h-16 flex items-center justify-center text-[#0052FE] group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-14 h-14" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-black text-slate-900">Mobile App Development</h3>
                    <p class="text-xs sm:text-sm text-slate-500 font-medium leading-relaxed">
                        From iOS to Android, we develop intuitive, high-performance mobile apps that connect your brand.
                    </p>
                </div>

                <!-- Service 3: UI/UX Design -->
                <div
                    class="relative bg-gradient-to-br from-[#F4F8FE] via-white to-[#EDF4FF] border border-blue-100/90 rounded-none p-8 text-center flex flex-col items-center justify-center space-y-4 hover:shadow-2xl hover:-translate-y-1.5 hover:from-[#FFF5EE] hover:via-[#EFF6FF] hover:to-[#ECFDF5] transition-all duration-500 group overflow-hidden">
                    <div
                        class="absolute top-0 right-0 w-28 h-28 bg-gradient-to-bl from-blue-100/50 to-transparent pointer-events-none">
                    </div>
                    <div
                        class="w-16 h-16 flex items-center justify-center text-[#0052FE] group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-14 h-14" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9.53 16.122a3 3 0 00-5.78 1.128 2.25 2.25 0 01-2.4 2.245 4.5 4.5 0 008.4-2.245c0-.399-.078-.78-.22-1.128zm0 0a15.998 15.998 0 003.388-1.62m-5.006-.61l3.087-3.086m-1.544-1.543l3.086-3.086m-1.543-1.543l3.086-3.086m-1.543-1.543L19.5 2.25m-6.75 6.75l6.75 6.75" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-black text-slate-900">UI/UX Design</h3>
                    <p class="text-xs sm:text-sm text-slate-500 font-medium leading-relaxed">
                        Our design team crafts user experiences that are not only visually appealing but conversion
                        focused.
                    </p>
                </div>

                <!-- Service 4: Cybersecurity Solutions -->
                <div
                    class="relative bg-gradient-to-br from-[#F4F8FE] via-white to-[#EDF4FF] border border-blue-100/90 rounded-none p-8 text-center flex flex-col items-center justify-center space-y-4 hover:shadow-2xl hover:-translate-y-1.5 hover:from-[#FFF5EE] hover:via-[#EFF6FF] hover:to-[#ECFDF5] transition-all duration-500 group overflow-hidden">
                    <div
                        class="absolute top-0 right-0 w-28 h-28 bg-gradient-to-bl from-blue-100/50 to-transparent pointer-events-none">
                    </div>
                    <div
                        class="w-16 h-16 flex items-center justify-center text-[#0052FE] group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-14 h-14" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751A11.959 11.959 0 0112 2.714z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-black text-slate-900">Cybersecurity Solutions</h3>
                    <p class="text-xs sm:text-sm text-slate-500 font-medium leading-relaxed">
                        Protect your business with our advanced cybersecurity services, including risk assessment and
                        protection.
                    </p>
                </div>

                <!-- Service 5: Data Analytics -->
                <div
                    class="relative bg-gradient-to-br from-[#F4F8FE] via-white to-[#EDF4FF] border border-blue-100/90 rounded-none p-8 text-center flex flex-col items-center justify-center space-y-4 hover:shadow-2xl hover:-translate-y-1.5 hover:from-[#FFF5EE] hover:via-[#EFF6FF] hover:to-[#ECFDF5] transition-all duration-500 group overflow-hidden">
                    <div
                        class="absolute top-0 right-0 w-28 h-28 bg-gradient-to-bl from-blue-100/50 to-transparent pointer-events-none">
                    </div>
                    <div
                        class="w-16 h-16 flex items-center justify-center text-[#0052FE] group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-14 h-14" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-black text-slate-900">Data Analytics</h3>
                    <p class="text-xs sm:text-sm text-slate-500 font-medium leading-relaxed">
                        Turn raw data into actionable insights. We help you analyze, visualize, and leverage your data.
                    </p>
                </div>

                <!-- Service 6: Cloud Services -->
                <div
                    class="relative bg-gradient-to-br from-[#F4F8FE] via-white to-[#EDF4FF] border border-blue-100/90 rounded-none p-8 text-center flex flex-col items-center justify-center space-y-4 hover:shadow-2xl hover:-translate-y-1.5 hover:from-[#FFF5EE] hover:via-[#EFF6FF] hover:to-[#ECFDF5] transition-all duration-500 group overflow-hidden">
                    <div
                        class="absolute top-0 right-0 w-28 h-28 bg-gradient-to-bl from-blue-100/50 to-transparent pointer-events-none">
                    </div>
                    <div
                        class="w-16 h-16 flex items-center justify-center text-[#0052FE] group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-14 h-14" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 16.5V9.75m0 0l3 3m-3-3l-3 3M6.75 19.5a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.233-2.33 3 3 0 013.758 3.848A3.752 3.752 0 0118 19.5H6.75z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-black text-slate-900">Cloud Services</h3>
                    <p class="text-xs sm:text-sm text-slate-500 font-medium leading-relaxed">
                        Scale with confidence using our cloud solutions—migration, DevOps integration, and management.
                    </p>
                </div>

                <!-- Service 7: Software Maintenance -->
                <div
                    class="relative bg-gradient-to-br from-[#F4F8FE] via-white to-[#EDF4FF] border border-blue-100/90 rounded-none p-8 text-center flex flex-col items-center justify-center space-y-4 hover:shadow-2xl hover:-translate-y-1.5 hover:from-[#FFF5EE] hover:via-[#EFF6FF] hover:to-[#ECFDF5] transition-all duration-500 group overflow-hidden">
                    <div
                        class="absolute top-0 right-0 w-28 h-28 bg-gradient-to-bl from-blue-100/50 to-transparent pointer-events-none">
                    </div>
                    <div
                        class="w-16 h-16 flex items-center justify-center text-[#0052FE] group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-14 h-14" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-black text-slate-900">Software Maintenance</h3>
                    <p class="text-xs sm:text-sm text-slate-500 font-medium leading-relaxed">
                        We keep your systems running smoothly with regular updates, security patches, and bug fixes.
                    </p>
                </div>

                <!-- Service 8: IT Consulting -->
                <div
                    class="relative bg-gradient-to-br from-[#F4F8FE] via-white to-[#EDF4FF] border border-blue-100/90 rounded-none p-8 text-center flex flex-col items-center justify-center space-y-4 hover:shadow-2xl hover:-translate-y-1.5 hover:from-[#FFF5EE] hover:via-[#EFF6FF] hover:to-[#ECFDF5] transition-all duration-500 group overflow-hidden">
                    <div
                        class="absolute top-0 right-0 w-28 h-28 bg-gradient-to-bl from-blue-100/50 to-transparent pointer-events-none">
                    </div>
                    <div
                        class="w-16 h-16 flex items-center justify-center text-[#0052FE] group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-14 h-14" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-black text-slate-900">IT Consulting</h3>
                    <p class="text-xs sm:text-sm text-slate-500 font-medium leading-relaxed">
                        Get expert guidance on your digital journey. We offer strategic consulting to help you innovate.
                    </p>
                </div>

            </div>
        </div>
    </section>


    <!-- ==========================================
         SECTION 5: PORTFOLIO SHOWCASE / "Our Recent Best Works" (100% Reference Match)
         ========================================== -->
    <section id="portfolio"
        class="py-20 md:py-28 border-b border-slate-200/80 font-['Manrope'] relative overflow-hidden"
        style="background: radial-gradient(circle at 0% 80%, #C1E1FE 0%, transparent 45%), radial-gradient(circle at 10% 20%, #D4F4E2 0%, transparent 45%), radial-gradient(circle at 95% 15%, #FFEADB 0%, transparent 45%), radial-gradient(circle at 90% 85%, #E1F5EC 0%, transparent 40%), #EAF7F1;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Section Header (Eyebrow + H2 + Top Right View All Button) -->
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 mb-12 reveal-on-scroll">
                <div class="space-y-3.5 max-w-xl">
                    <div
                        class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-blue-200/90 bg-white text-slate-900 font-extrabold text-xs tracking-wide shadow-2xs">
                        <i class="bi bi-bell text-[#0052FE] text-xs"></i>
                        <span>Our Projects</span>
                        <i class="bi bi-bell text-[#0052FE] text-xs"></i>
                    </div>
                    <h2
                        class="text-3xl sm:text-4xl lg:text-[44px] font-black text-slate-900 tracking-tight leading-[1.12]">
                        Our Recent Best Works
                    </h2>
                </div>

                <a href="{{ route('projects.index') }}"
                    class="inline-flex items-center gap-2 bg-[#0052FE] hover:bg-blue-700 text-white font-extrabold text-xs sm:text-sm py-3 px-6 rounded-full shadow-md shadow-blue-500/20 transition-all transform hover:-translate-y-0.5 self-start sm:self-auto">
                    <span>View all Projects</span>
                    <i class="bi bi-arrow-up-right text-white text-xs"></i>
                </a>
            </div>

            <!-- 6 Project Cards Grid (Dynamic from DigiCoders API) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 sm:gap-9 reveal-on-scroll">
                @forelse ($projects ?? [] as $project)
                    <div class="group flex flex-col justify-between">
                        <div class="rounded-2xl overflow-hidden shadow-md border border-slate-200/60 bg-slate-50 aspect-[19/9] w-full">
                            <img src="{{ $project['image_url'] ?? asset('images/portfolio_project1.jpg') }}"
                                alt="{{ $project['title'] ?? 'Project' }}"
                                loading="lazy"
                                class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500 rounded-2xl" />
                        </div>
                        <div class="mt-4 flex items-center justify-between gap-3 px-1">
                            <div>
                                <h3 class="text-base font-extrabold text-slate-900 group-hover:text-[#0052FE] transition-colors leading-snug">
                                    {{ $project['title'] ?? 'Project' }}
                                </h3>
                                <p class="text-xs font-semibold text-slate-500 mt-0.5">{{ $project['type'] ?? 'Software Development' }}</p>
                            </div>
                            <button type="button" data-consultation-trigger="true"
                                data-consultation-title="{{ $project['title'] ?? 'Project Enquiry' }}"
                                onclick="window.openConsultationModal('{{ addslashes($project['title'] ?? 'Project Enquiry') }}'); return false;"
                                class="btn-open-consultation-modal w-9 h-9 rounded-full bg-[#0052FE] text-white flex items-center justify-center shadow-md group-hover:scale-110 group-hover:bg-slate-900 transition-all flex-shrink-0 cursor-pointer">
                                <i class="bi bi-arrow-up-right text-xs"></i>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-10 text-slate-500 font-semibold">
                        Projects are currently loading. Please check back shortly.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- ==========================================
         SECTION 6: PROCESS / "Built with a Proven Process" (100% Reference Match)
         ========================================== -->
    <section id="process" class="py-12 md:py-16 bg-white border-b border-slate-200/80 font-['Manrope']">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Section Header (Eyebrow + Centered H2 Title) -->
            <div class="text-center max-w-2xl mx-auto mb-10 md:mb-12 space-y-3.5 reveal-on-scroll">
                <div
                    class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-blue-200/90 bg-white text-slate-900 font-extrabold text-xs tracking-wide shadow-2xs">
                    <i class="bi bi-bell text-[#0052FE] text-xs"></i>
                    <span>Simple Process</span>
                    <i class="bi bi-bell text-[#0052FE] text-xs"></i>
                </div>
                <h2 class="text-3xl sm:text-4xl lg:text-[44px] font-black text-slate-900 tracking-tight leading-[1.12]">
                    Built with a Proven Process
                </h2>
            </div>

            <!-- 4 Process Cards Grid (4 Cols) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-7 lg:gap-8 reveal-on-scroll pb-2">

                <!-- Step 1 Card -->
                <div class="group relative flex flex-col items-center">
                    <!-- Gradient Border Wrapper (Hover Active) -->
                    <div
                        class="w-full rounded-2xl p-[2px] bg-transparent group-hover:bg-gradient-to-r group-hover:from-amber-400 group-hover:via-[#0052FE] group-hover:to-cyan-400 shadow-sm group-hover:shadow-2xl group-hover:-translate-y-1.5 transition-all duration-300">
                        <div
                            class="bg-gradient-to-b from-[#F2F6FE] via-[#EDF4FF] to-[#E5EFFE] rounded-[14px] p-7 pt-8 pb-12 relative h-full flex flex-col justify-between min-h-[220px] border border-blue-100/80 group-hover:border-transparent transition-all">

                            <!-- Icon + Title Header Row -->
                            <div class="flex items-center gap-4 mb-4">
                                <div
                                    class="w-12 h-12 rounded-xl bg-amber-100/90 text-amber-500 flex items-center justify-center text-2xl flex-shrink-0 shadow-2xs border border-amber-200/60">
                                    <i class="bi bi-lightbulb-fill text-amber-500"></i>
                                </div>
                                <h3 class="text-base font-extrabold text-slate-900 leading-snug">
                                    Discovery & Deep Research
                                </h3>
                            </div>

                            <!-- Description Text -->
                            <p class="text-xs sm:text-sm text-slate-500 font-medium leading-relaxed">
                                We start by understanding your business, goals, and audience to ensure a strong
                                foundation for success.
                            </p>

                            <!-- Bottom Arch Semi-Circle Cutout Notch -->
                            <div
                                class="absolute -bottom-0.5 left-1/2 -translate-x-1/2 w-14 h-7 bg-white rounded-t-full border-t border-x border-blue-200/70 flex items-center justify-center pt-0.5 transition-all">
                                <span class="text-xs font-black text-slate-900 group-hover:hidden">01</span>
                                <span
                                    class="w-2.5 h-2.5 rounded-full bg-[#0052FE] hidden group-hover:block transition-all shadow-sm shadow-blue-500/50"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Dashed Connector Line & Step Number (Revealed in Color on Hover) -->
                    <div
                        class="flex flex-col items-center space-y-0.5 transition-all duration-300 opacity-0 group-hover:opacity-100">
                        <div class="h-5 border-r-2 border-dashed border-[#0052FE]"></div>
                        <span class="text-base font-black text-[#0052FE] tracking-tight">01</span>
                    </div>
                </div>

                <!-- Step 2 Card -->
                <div class="group relative flex flex-col items-center">
                    <!-- Gradient Border Wrapper (Hover Active) -->
                    <div
                        class="w-full rounded-2xl p-[2px] bg-transparent group-hover:bg-gradient-to-r group-hover:from-amber-400 group-hover:via-[#0052FE] group-hover:to-cyan-400 shadow-sm group-hover:shadow-2xl group-hover:-translate-y-1.5 transition-all duration-300">
                        <div
                            class="bg-gradient-to-b from-[#F2F6FE] via-[#EDF4FF] to-[#E5EFFE] rounded-[14px] p-7 pt-8 pb-12 relative h-full flex flex-col justify-between min-h-[220px] border border-blue-100/80 group-hover:border-transparent transition-all">

                            <!-- Icon + Title Header Row -->
                            <div class="flex items-center gap-4 mb-4">
                                <div
                                    class="w-12 h-12 rounded-xl bg-blue-100/90 text-[#0052FE] flex items-center justify-center text-2xl flex-shrink-0 shadow-2xs border border-blue-200/60">
                                    <i class="bi bi-puzzle-fill text-[#0052FE]"></i>
                                </div>
                                <h3 class="text-base font-extrabold text-slate-900 leading-snug">
                                    Strategy & Detailed Planning
                                </h3>
                            </div>

                            <!-- Description Text -->
                            <p class="text-xs sm:text-sm text-slate-500 font-medium leading-relaxed">
                                Our team creates a clear strategy and step-by-step plan to guide the project toward your
                                objectives.
                            </p>

                            <!-- Bottom Arch Semi-Circle Cutout Notch -->
                            <div
                                class="absolute -bottom-0.5 left-1/2 -translate-x-1/2 w-14 h-7 bg-white rounded-t-full border-t border-x border-blue-200/70 flex items-center justify-center pt-0.5 transition-all">
                                <span class="text-xs font-black text-slate-900 group-hover:hidden">02</span>
                                <span
                                    class="w-2.5 h-2.5 rounded-full bg-[#0052FE] hidden group-hover:block transition-all shadow-sm shadow-blue-500/50"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Dashed Connector Line & Step Number (Revealed in Color on Hover) -->
                    <div
                        class="flex flex-col items-center space-y-0.5 transition-all duration-300 opacity-0 group-hover:opacity-100">
                        <div class="h-5 border-r-2 border-dashed border-[#0052FE]"></div>
                        <span class="text-base font-black text-[#0052FE] tracking-tight">02</span>
                    </div>
                </div>

                <!-- Step 3 Card -->
                <div class="group relative flex flex-col items-center">
                    <!-- Gradient Border Wrapper (Hover Active) -->
                    <div
                        class="w-full rounded-2xl p-[2px] bg-transparent group-hover:bg-gradient-to-r group-hover:from-amber-400 group-hover:via-[#0052FE] group-hover:to-cyan-400 shadow-sm group-hover:shadow-2xl group-hover:-translate-y-1.5 transition-all duration-300">
                        <div
                            class="bg-gradient-to-b from-[#F2F6FE] via-[#EDF4FF] to-[#E5EFFE] rounded-[14px] p-7 pt-8 pb-12 relative h-full flex flex-col justify-between min-h-[220px] border border-blue-100/80 group-hover:border-transparent transition-all">

                            <!-- Icon + Title Header Row -->
                            <div class="flex items-center gap-4 mb-4">
                                <div
                                    class="w-12 h-12 rounded-xl bg-purple-100/90 text-purple-600 flex items-center justify-center text-2xl flex-shrink-0 shadow-2xs border border-purple-200/60">
                                    <i class="bi bi-palette-fill text-purple-600"></i>
                                </div>
                                <h3 class="text-base font-extrabold text-slate-900 leading-snug">
                                    Design & Development
                                </h3>
                            </div>

                            <!-- Description Text -->
                            <p class="text-xs sm:text-sm text-slate-500 font-medium leading-relaxed">
                                We bring ideas to life with innovative designs and powerful development that ensure
                                functionality and beauty.
                            </p>

                            <!-- Bottom Arch Semi-Circle Cutout Notch -->
                            <div
                                class="absolute -bottom-0.5 left-1/2 -translate-x-1/2 w-14 h-7 bg-white rounded-t-full border-t border-x border-blue-200/70 flex items-center justify-center pt-0.5 transition-all">
                                <span class="text-xs font-black text-slate-900 group-hover:hidden">03</span>
                                <span
                                    class="w-2.5 h-2.5 rounded-full bg-[#0052FE] hidden group-hover:block transition-all shadow-sm shadow-blue-500/50"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Dashed Connector Line & Step Number (Revealed in Color on Hover) -->
                    <div
                        class="flex flex-col items-center space-y-0.5 transition-all duration-300 opacity-0 group-hover:opacity-100">
                        <div class="h-5 border-r-2 border-dashed border-[#0052FE]"></div>
                        <span class="text-base font-black text-[#0052FE] tracking-tight">03</span>
                    </div>
                </div>

                <!-- Step 4 Card -->
                <div class="group relative flex flex-col items-center">
                    <!-- Gradient Border Wrapper (Hover Active) -->
                    <div
                        class="w-full rounded-2xl p-[2px] bg-transparent group-hover:bg-gradient-to-r group-hover:from-amber-400 group-hover:via-[#0052FE] group-hover:to-cyan-400 shadow-sm group-hover:shadow-2xl group-hover:-translate-y-1.5 transition-all duration-300">
                        <div
                            class="bg-gradient-to-b from-[#F2F6FE] via-[#EDF4FF] to-[#E5EFFE] rounded-[14px] p-7 pt-8 pb-12 relative h-full flex flex-col justify-between min-h-[220px] border border-blue-100/80 group-hover:border-transparent transition-all">

                            <!-- Icon + Title Header Row -->
                            <div class="flex items-center gap-4 mb-4">
                                <div
                                    class="w-12 h-12 rounded-xl bg-rose-100/90 text-rose-500 flex items-center justify-center text-2xl flex-shrink-0 shadow-2xs border border-rose-200/60">
                                    <i class="bi bi-rocket-takeoff-fill text-rose-500"></i>
                                </div>
                                <h3 class="text-base font-extrabold text-slate-900 leading-snug">
                                    Testing & Continuous Support
                                </h3>
                            </div>

                            <!-- Description Text -->
                            <p class="text-xs sm:text-sm text-slate-500 font-medium leading-relaxed">
                                After launch, we continuously monitor, refine, and enhance to keep your solution running
                                at its best.
                            </p>

                            <!-- Bottom Arch Semi-Circle Cutout Notch -->
                            <div
                                class="absolute -bottom-0.5 left-1/2 -translate-x-1/2 w-14 h-7 bg-white rounded-t-full border-t border-x border-blue-200/70 flex items-center justify-center pt-0.5 transition-all">
                                <span class="text-xs font-black text-slate-900 group-hover:hidden">04</span>
                                <span
                                    class="w-2.5 h-2.5 rounded-full bg-[#0052FE] hidden group-hover:block transition-all shadow-sm shadow-blue-500/50"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Dashed Connector Line & Step Number (Revealed in Color on Hover) -->
                    <div
                        class="flex flex-col items-center space-y-0.5 transition-all duration-300 opacity-0 group-hover:opacity-100">
                        <div class="h-5 border-r-2 border-dashed border-[#0052FE]"></div>
                        <span class="text-base font-black text-[#0052FE] tracking-tight">04</span>
                    </div>
                </div>

            </div>
        </div>
    </section>



    {{--
    <!-- ==========================================
         SECTION 8: PRICING PLAN / "Smart Pricing for Smart Businesses"
         ========================================== -->
    <section id="pricing"
        class="py-16 md:py-24 bg-gradient-to-br from-[#F4F8FE] via-[#F8FAFC] to-[#EDF4FF] border-b border-slate-200/80 font-['Manrope'] overflow-hidden relative">
        <!-- Soft Ambient Background Glows -->
        <div
            class="absolute top-0 left-0 w-96 h-96 bg-blue-400/10 rounded-full blur-3xl pointer-events-none -translate-x-1/3 -translate-y-1/3">
        </div>
        <div
            class="absolute bottom-0 right-0 w-96 h-96 bg-indigo-400/10 rounded-full blur-3xl pointer-events-none translate-x-1/3 translate-y-1/3">
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

                <!-- Left Column: Header, Information & Toggle Switch (5 cols) -->
                <div class="lg:col-span-5 space-y-7 reveal-on-scroll">
                    <!-- Eyebrow Badge -->
                    <div>
                        <span
                            class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-bold bg-white text-slate-800 border border-slate-200/90 shadow-sm">
                            <i class="bi bi-megaphone-fill text-[#1E70EB] text-xs"></i>
                            Pricing Plan
                            <i class="bi bi-megaphone-fill text-[#1E70EB] text-xs transform -scale-x-100"></i>
                        </span>
                    </div>

                    <!-- Main Heading -->
                    <h2
                        class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 leading-[1.15] tracking-tight">
                        Smart Pricing<br />for Smart<br />Businesses
                    </h2>

                    <!-- Information Features List -->
                    <div class="space-y-6 pt-2">
                        <!-- Feature 1 -->
                        <div class="flex items-start gap-4">
                            <div
                                class="w-9 h-9 rounded-full bg-[#1E70EB] text-white flex items-center justify-center shrink-0 shadow-md shadow-blue-500/20 mt-0.5">
                                <i class="bi bi-patch-check-fill text-lg"></i>
                            </div>
                            <div class="space-y-1">
                                <h4 class="text-base font-bold text-slate-900">Premium Services</h4>
                                <p class="text-xs sm:text-sm text-slate-500 leading-relaxed max-w-sm">
                                    Many versions exist, but we deliver quality solutions that stand out.
                                </p>
                            </div>
                        </div>

                        <!-- Feature 2 -->
                        <div class="flex items-start gap-4">
                            <div
                                class="w-9 h-9 rounded-full bg-[#1E70EB] text-white flex items-center justify-center shrink-0 shadow-md shadow-blue-500/20 mt-0.5">
                                <i class="bi bi-patch-check-fill text-lg"></i>
                            </div>
                            <div class="space-y-1">
                                <h4 class="text-base font-bold text-slate-900">Business Management</h4>
                                <p class="text-xs sm:text-sm text-slate-500 leading-relaxed max-w-sm">
                                    We empower businesses with smart strategies and streamlined solutions for lasting
                                    growth.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Monthly / Yearly Toggle Pill -->
                    <div class="pt-2">
                        <div
                            class="inline-flex items-center bg-white p-1 rounded-full border border-slate-200 shadow-sm gap-1">
                            <button id="btn-monthly" onclick="switchBilling('monthly')"
                                class="px-6 py-2.5 rounded-full text-xs sm:text-sm font-bold transition-all duration-200 bg-[#1E70EB] text-white shadow-md">
                                Monthly
                            </button>
                            <button id="btn-yearly" onclick="switchBilling('yearly')"
                                class="px-6 py-2.5 rounded-full text-xs sm:text-sm font-bold transition-all duration-200 text-slate-600 hover:text-slate-900">
                                Yearly
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Right Column: 2 Cards Carousel (7 cols) -->
                <div class="lg:col-span-7 relative">

                    <!-- Left Floating Arrow Button -->
                    <button id="pricing-prev-btn" onclick="slidePricing(-1)"
                        class="absolute -left-3 sm:-left-5 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-white text-slate-700 shadow-xl border border-slate-200 flex items-center justify-center transition-all duration-200 hover:bg-slate-50 hover:scale-105 active:scale-95 disabled:opacity-30 disabled:cursor-not-allowed">
                        <i class="bi bi-arrow-left text-lg"></i>
                    </button>

                    <!-- Right Floating Arrow Button -->
                    <button id="pricing-next-btn" onclick="slidePricing(1)"
                        class="absolute -right-3 sm:-right-5 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-[#1E70EB] text-white shadow-xl shadow-blue-500/30 flex items-center justify-center transition-all duration-200 hover:bg-blue-700 hover:scale-105 active:scale-95 disabled:opacity-30 disabled:cursor-not-allowed">
                        <i class="bi bi-arrow-right text-lg"></i>
                    </button>

                    <!-- Carousel Window -->
                    <div class="overflow-hidden py-4 px-1">
                        <div id="pricing-track" class="flex transition-transform duration-500 ease-out gap-5">

                            <!-- Card 1: Basic Plan -->
                            <div
                                class="w-full sm:w-[calc(50%-10px)] shrink-0 bg-white rounded-2xl p-6 sm:p-7 border border-slate-200/90 shadow-lg shadow-slate-200/40 flex flex-col justify-between relative group hover:border-blue-300 transition-all duration-300">
                                <div class="space-y-5">
                                    <div class="flex items-start justify-between">
                                        <h3 class="text-xl font-extrabold text-slate-900">Basic Plan</h3>
                                        <!-- Doodle vector -->
                                        <svg class="w-10 h-10 text-blue-200 opacity-80" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>

                                    <div class="space-y-1">
                                        <div class="flex items-baseline gap-1">
                                            <span
                                                class="text-3xl sm:text-4xl font-extrabold text-[#1E70EB] pricing-price"
                                                data-monthly="₹14,999" data-yearly="₹11,999">₹14,999</span>
                                            <span
                                                class="text-xs sm:text-sm text-slate-500 font-semibold pricing-period">/
                                                Monthly</span>
                                        </div>
                                    </div>

                                    <p
                                        class="text-xs sm:text-sm text-slate-500 leading-relaxed border-b border-slate-100 pb-5">
                                        Choose the perfect plan for your needs. Flexible, transparent, and designed to
                                        grow with your business.
                                    </p>

                                    <!-- Features List -->
                                    <ul class="space-y-3.5 text-xs sm:text-sm text-slate-700 font-semibold">
                                        <li class="flex items-center gap-3">
                                            <i class="bi bi-patch-check-fill text-[#1E70EB] text-base shrink-0"></i>
                                            <span>24/7 Customer Support</span>
                                        </li>
                                        <li class="flex items-center gap-3">
                                            <i class="bi bi-patch-check-fill text-[#1E70EB] text-base shrink-0"></i>
                                            <span>Unlimited Access To Features</span>
                                        </li>
                                        <li class="flex items-center gap-3">
                                            <i class="bi bi-patch-check-fill text-[#1E70EB] text-base shrink-0"></i>
                                            <span>Scalable Solutions For Growth</span>
                                        </li>
                                        <li class="flex items-center gap-3">
                                            <i class="bi bi-patch-check-fill text-[#1E70EB] text-base shrink-0"></i>
                                            <span>Secure Data Protection</span>
                                        </li>
                                    </ul>
                                </div>

                                <div class="pt-7">
                                    <button type="button" data-consultation-trigger="true"
                                        data-consultation-title="Get Started Now"
                                        onclick="window.openConsultationModal('Starter Plan'); return false;"
                                        class="btn-open-consultation-modal w-full bg-[#1E70EB] hover:bg-blue-700 text-white font-bold text-sm py-3.5 rounded-xl shadow-md shadow-blue-500/20 text-center flex items-center justify-center gap-2 transition-all cursor-pointer">
                                        Get Started Now <i class="bi bi-arrow-right"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Card 2: Professional Plan (Featured Star Badge) -->
                            <div
                                class="w-full sm:w-[calc(50%-10px)] shrink-0 bg-white rounded-2xl p-6 sm:p-7 border border-slate-200/90 shadow-lg shadow-slate-200/40 flex flex-col justify-between relative group hover:border-blue-300 transition-all duration-300">

                                <!-- Scalloped Star Badge -->
                                <div class="absolute -top-3 right-5 w-14 h-14 bg-[#1E70EB] text-white flex flex-col items-center justify-center text-center p-1 font-extrabold text-[11px] shadow-lg shadow-blue-500/30"
                                    style="clip-path: polygon(50% 0%, 63% 10%, 79% 5%, 83% 21%, 98% 25%, 93% 40%, 100% 55%, 90% 68%, 93% 85%, 77% 86%, 67% 98%, 50% 91%, 33% 98%, 23% 86%, 7% 85%, 10% 68%, 0% 55%, 7% 40%, 2% 25%, 17% 21%, 21% 5%, 37% 10%);">
                                    <span>40%</span>
                                    <span class="text-[9px] font-medium leading-none">Off</span>
                                </div>

                                <div class="space-y-5">
                                    <div class="flex items-start justify-between">
                                        <h3 class="text-xl font-extrabold text-slate-900">Professional Plan</h3>
                                    </div>

                                    <div class="space-y-1">
                                        <div class="flex items-baseline gap-2 flex-wrap">
                                            <span
                                                class="text-3xl sm:text-4xl font-extrabold text-[#1E70EB] pricing-price"
                                                data-monthly="₹29,999" data-yearly="₹23,999">₹29,999</span>
                                            <span
                                                class="text-xs text-slate-400 line-through font-semibold pricing-original"
                                                data-monthly="₹49,999 / Monthly" data-yearly="₹39,999 / Monthly">₹49,999
                                                / Monthly</span>
                                        </div>
                                    </div>

                                    <p
                                        class="text-xs sm:text-sm text-slate-500 leading-relaxed border-b border-slate-100 pb-5">
                                        Choose the perfect plan for your needs. Flexible, transparent, and designed to
                                        grow with your business.
                                    </p>

                                    <!-- Features List -->
                                    <ul class="space-y-3.5 text-xs sm:text-sm text-slate-700 font-semibold">
                                        <li class="flex items-center gap-3">
                                            <i class="bi bi-patch-check-fill text-[#1E70EB] text-base shrink-0"></i>
                                            <span>24/7 Customer Support</span>
                                        </li>
                                        <li class="flex items-center gap-3">
                                            <i class="bi bi-patch-check-fill text-[#1E70EB] text-base shrink-0"></i>
                                            <span>Unlimited Access To Features</span>
                                        </li>
                                        <li class="flex items-center gap-3">
                                            <i class="bi bi-patch-check-fill text-[#1E70EB] text-base shrink-0"></i>
                                            <span>Scalable Solutions For Growth</span>
                                        </li>
                                        <li class="flex items-center gap-3">
                                            <i class="bi bi-patch-check-fill text-[#1E70EB] text-base shrink-0"></i>
                                            <span>Secure Data Protection</span>
                                        </li>
                                    </ul>
                                </div>

                                <div class="pt-7">
                                    <button type="button" data-consultation-trigger="true"
                                        data-consultation-title="Get Started Now"
                                        onclick="window.openConsultationModal('Professional Plan'); return false;"
                                        class="btn-open-consultation-modal w-full border-2 border-[#1E70EB] text-[#1E70EB] hover:bg-blue-50 font-bold text-sm py-3.5 rounded-xl text-center flex items-center justify-center gap-2 transition-all cursor-pointer">
                                        Get Started Now <i class="bi bi-arrow-right"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Card 3: Business Growth Plan -->
                            <div
                                class="w-full sm:w-[calc(50%-10px)] shrink-0 bg-white rounded-2xl p-6 sm:p-7 border border-slate-200/90 shadow-lg shadow-slate-200/40 flex flex-col justify-between relative group hover:border-blue-300 transition-all duration-300">

                                <!-- Scalloped Star Badge -->
                                <div class="absolute -top-3 right-5 w-14 h-14 bg-[#1E70EB] text-white flex flex-col items-center justify-center text-center p-1 font-extrabold text-[11px] shadow-lg shadow-blue-500/30"
                                    style="clip-path: polygon(50% 0%, 63% 10%, 79% 5%, 83% 21%, 98% 25%, 93% 40%, 100% 55%, 90% 68%, 93% 85%, 77% 86%, 67% 98%, 50% 91%, 33% 98%, 23% 86%, 7% 85%, 10% 68%, 0% 55%, 7% 40%, 2% 25%, 17% 21%, 21% 5%, 37% 10%);">
                                    <span>30%</span>
                                    <span class="text-[9px] font-medium leading-none">Off</span>
                                </div>

                                <div class="space-y-5">
                                    <div class="flex items-start justify-between">
                                        <h3 class="text-xl font-extrabold text-slate-900">Business Growth</h3>
                                    </div>

                                    <div class="space-y-1">
                                        <div class="flex items-baseline gap-2 flex-wrap">
                                            <span
                                                class="text-3xl sm:text-4xl font-extrabold text-[#1E70EB] pricing-price"
                                                data-monthly="₹49,999" data-yearly="₹39,999">₹49,999</span>
                                            <span
                                                class="text-xs text-slate-400 line-through font-semibold pricing-original"
                                                data-monthly="₹79,999 / Monthly" data-yearly="₹59,999 / Monthly">₹79,999
                                                / Monthly</span>
                                        </div>
                                    </div>

                                    <p
                                        class="text-xs sm:text-sm text-slate-500 leading-relaxed border-b border-slate-100 pb-5">
                                        Ideal for growing startups and established businesses requiring customized
                                        features.
                                    </p>

                                    <!-- Features List -->
                                    <ul class="space-y-3.5 text-xs sm:text-sm text-slate-700 font-semibold">
                                        <li class="flex items-center gap-3">
                                            <i class="bi bi-patch-check-fill text-[#1E70EB] text-base shrink-0"></i>
                                            <span>24/7 Priority Support</span>
                                        </li>
                                        <li class="flex items-center gap-3">
                                            <i class="bi bi-patch-check-fill text-[#1E70EB] text-base shrink-0"></i>
                                            <span>Full Custom API Integration</span>
                                        </li>
                                        <li class="flex items-center gap-3">
                                            <i class="bi bi-patch-check-fill text-[#1E70EB] text-base shrink-0"></i>
                                            <span>Scalable Cloud Architecture</span>
                                        </li>
                                        <li class="flex items-center gap-3">
                                            <i class="bi bi-patch-check-fill text-[#1E70EB] text-base shrink-0"></i>
                                            <span>Dedicated Account Manager</span>
                                        </li>
                                    </ul>
                                </div>

                                <div class="pt-7">
                                    <button type="button" data-consultation-trigger="true"
                                        data-consultation-title="Get Started Now"
                                        onclick="window.openConsultationModal('Business Growth Plan'); return false;"
                                        class="btn-open-consultation-modal w-full bg-[#1E70EB] hover:bg-blue-700 text-white font-bold text-sm py-3.5 rounded-xl shadow-md shadow-blue-500/20 text-center flex items-center justify-center gap-2 transition-all cursor-pointer">
                                        Get Started Now <i class="bi bi-arrow-right"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Card 4: Enterprise ERP Plan -->
                            <div
                                class="w-full sm:w-[calc(50%-10px)] shrink-0 bg-white rounded-2xl p-6 sm:p-7 border border-slate-200/90 shadow-lg shadow-slate-200/40 flex flex-col justify-between relative group hover:border-blue-300 transition-all duration-300">

                                <!-- Scalloped Star Badge -->
                                <div class="absolute -top-3 right-5 w-14 h-14 bg-[#1E70EB] text-white flex flex-col items-center justify-center text-center p-1 font-extrabold text-[11px] shadow-lg shadow-blue-500/30"
                                    style="clip-path: polygon(50% 0%, 63% 10%, 79% 5%, 83% 21%, 98% 25%, 93% 40%, 100% 55%, 90% 68%, 93% 85%, 77% 86%, 67% 98%, 50% 91%, 33% 98%, 23% 86%, 7% 85%, 10% 68%, 0% 55%, 7% 40%, 2% 25%, 17% 21%, 21% 5%, 37% 10%);">
                                    <span>50%</span>
                                    <span class="text-[9px] font-medium leading-none">Off</span>
                                </div>

                                <div class="space-y-5">
                                    <div class="flex items-start justify-between">
                                        <h3 class="text-xl font-extrabold text-slate-900">Enterprise ERP</h3>
                                    </div>

                                    <div class="space-y-1">
                                        <div class="flex items-baseline gap-2 flex-wrap">
                                            <span
                                                class="text-3xl sm:text-4xl font-extrabold text-[#1E70EB] pricing-price"
                                                data-monthly="₹99,999" data-yearly="₹79,999">₹99,999</span>
                                            <span
                                                class="text-xs text-slate-400 line-through font-semibold pricing-original"
                                                data-monthly="₹1,99,999 / Monthly"
                                                data-yearly="₹1,59,999 / Monthly">₹1,99,999 / Monthly</span>
                                        </div>
                                    </div>

                                    <p
                                        class="text-xs sm:text-sm text-slate-500 leading-relaxed border-b border-slate-100 pb-5">
                                        High-performance solution tailored for enterprise applications, ERPs, and
                                        portals.
                                    </p>

                                    <!-- Features List -->
                                    <ul class="space-y-3.5 text-xs sm:text-sm text-slate-700 font-semibold">
                                        <li class="flex items-center gap-3">
                                            <i class="bi bi-patch-check-fill text-[#1E70EB] text-base shrink-0"></i>
                                            <span>24/7 VIP Support & SLA</span>
                                        </li>
                                        <li class="flex items-center gap-3">
                                            <i class="bi bi-patch-check-fill text-[#1E70EB] text-base shrink-0"></i>
                                            <span>Multi-tenant Architecture</span>
                                        </li>
                                        <li class="flex items-center gap-3">
                                            <i class="bi bi-patch-check-fill text-[#1E70EB] text-base shrink-0"></i>
                                            <span>Enterprise Security & Audit</span>
                                        </li>
                                        <li class="flex items-center gap-3">
                                            <i class="bi bi-patch-check-fill text-[#1E70EB] text-base shrink-0"></i>
                                            <span>1 Year Free Maintenance</span>
                                        </li>
                                    </ul>
                                </div>

                                <div class="pt-7">
                                    <button type="button" data-consultation-trigger="true"
                                        data-consultation-title="Get Started Now"
                                        onclick="window.openConsultationModal('Enterprise ERP Plan'); return false;"
                                        class="btn-open-consultation-modal w-full border-2 border-[#1E70EB] text-[#1E70EB] hover:bg-blue-50 font-bold text-sm py-3.5 rounded-xl text-center flex items-center justify-center gap-2 transition-all cursor-pointer">
                                        Get Started Now <i class="bi bi-arrow-right"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Card 5: Custom Solution Plan -->
                            <div
                                class="w-full sm:w-[calc(50%-10px)] shrink-0 bg-white rounded-2xl p-6 sm:p-7 border border-slate-200/90 shadow-lg shadow-slate-200/40 flex flex-col justify-between relative group hover:border-blue-300 transition-all duration-300">

                                <div class="space-y-5">
                                    <div class="flex items-start justify-between">
                                        <h3 class="text-xl font-extrabold text-slate-900">Custom Solution</h3>
                                    </div>

                                    <div class="space-y-1">
                                        <div class="flex items-baseline gap-1">
                                            <span
                                                class="text-3xl sm:text-4xl font-extrabold text-[#1E70EB] pricing-price"
                                                data-monthly="₹1,49,999" data-yearly="₹1,19,999">₹1,49,999</span>
                                            <span
                                                class="text-xs sm:text-sm text-slate-500 font-semibold pricing-period">/
                                                Monthly</span>
                                        </div>
                                    </div>

                                    <p
                                        class="text-xs sm:text-sm text-slate-500 leading-relaxed border-b border-slate-100 pb-5">
                                        Dedicated engineering team and tailored architecture for large-scale digital
                                        transformation.
                                    </p>

                                    <!-- Features List -->
                                    <ul class="space-y-3.5 text-xs sm:text-sm text-slate-700 font-semibold">
                                        <li class="flex items-center gap-3">
                                            <i class="bi bi-patch-check-fill text-[#1E70EB] text-base shrink-0"></i>
                                            <span>Custom AI & SaaS Workflows</span>
                                        </li>
                                        <li class="flex items-center gap-3">
                                            <i class="bi bi-patch-check-fill text-[#1E70EB] text-base shrink-0"></i>
                                            <span>Unlimited Users & Data</span>
                                        </li>
                                        <li class="flex items-center gap-3">
                                            <i class="bi bi-patch-check-fill text-[#1E70EB] text-base shrink-0"></i>
                                            <span>On-Premise / Hybrid Cloud</span>
                                        </li>
                                        <li class="flex items-center gap-3">
                                            <i class="bi bi-patch-check-fill text-[#1E70EB] text-base shrink-0"></i>
                                            <span>Continuous Integration & DevOps</span>
                                        </li>
                                    </ul>
                                </div>

                                <div class="pt-7">
                                    <button type="button" data-consultation-trigger="true"
                                        data-consultation-title="Get Started Now"
                                        onclick="window.openConsultationModal('Custom Solution Plan'); return false;"
                                        class="btn-open-consultation-modal w-full bg-[#1E70EB] hover:bg-blue-700 text-white font-bold text-sm py-3.5 rounded-xl shadow-md shadow-blue-500/20 text-center flex items-center justify-center gap-2 transition-all cursor-pointer">
                                        Get Started Now <i class="bi bi-arrow-right"></i>
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- Pricing Script -->
    <script>
        let currentPricingIndex = 0;
        const totalPricingCards = 5;

        function getVisibleCards() {
            return window.innerWidth >= 640 ? 2 : 1;
        }

        function updatePricingCarousel() {
            const track = document.getElementById('pricing-track');
            const prevBtn = document.getElementById('pricing-prev-btn');
            const nextBtn = document.getElementById('pricing-next-btn');
            if (!track) return;

            const visible = getVisibleCards();
            const maxIndex = totalPricingCards - visible;

            if (currentPricingIndex < 0) currentPricingIndex = 0;
            if (currentPricingIndex > maxIndex) currentPricingIndex = maxIndex;

            const step = visible === 2 ? 50 : 100;
            const gapOffset = visible === 2 ? currentPricingIndex * 10 : 0;

            track.style.transform = `translateX(calc(-${currentPricingIndex * step}% - ${gapOffset}px))`;

            if (prevBtn) prevBtn.disabled = currentPricingIndex === 0;
            if (nextBtn) nextBtn.disabled = currentPricingIndex >= maxIndex;
        }

        function slidePricing(direction) {
            const visible = getVisibleCards();
            const maxIndex = totalPricingCards - visible;
            currentPricingIndex += direction;
            if (currentPricingIndex < 0) currentPricingIndex = 0;
            if (currentPricingIndex > maxIndex) currentPricingIndex = maxIndex;
            updatePricingCarousel();
        }

        function switchBilling(type) {
            const btnMonthly = document.getElementById('btn-monthly');
            const btnYearly = document.getElementById('btn-yearly');

            if (type === 'monthly') {
                btnMonthly.className = "px-6 py-2.5 rounded-full text-xs sm:text-sm font-bold transition-all duration-200 bg-[#1E70EB] text-white shadow-md";
                btnYearly.className = "px-6 py-2.5 rounded-full text-xs sm:text-sm font-bold transition-all duration-200 text-slate-600 hover:text-slate-900";
            } else {
                btnYearly.className = "px-6 py-2.5 rounded-full text-xs sm:text-sm font-bold transition-all duration-200 bg-[#1E70EB] text-white shadow-md";
                btnMonthly.className = "px-6 py-2.5 rounded-full text-xs sm:text-sm font-bold transition-all duration-200 text-slate-600 hover:text-slate-900";
            }

            document.querySelectorAll('.pricing-price').forEach(el => {
                el.textContent = el.getAttribute(`data-${type}`);
            });

            document.querySelectorAll('.pricing-period').forEach(el => {
                el.textContent = type === 'monthly' ? '/ Monthly' : '/ Yearly';
            });

            document.querySelectorAll('.pricing-original').forEach(el => {
                el.textContent = el.getAttribute(`data-${type}`);
            });
        }

        window.addEventListener('resize', updatePricingCarousel);
        document.addEventListener('DOMContentLoaded', updatePricingCarousel);
    </script>

    --}}

    <!-- ==========================================
         SECTION 7: ACHIEVEMENTS / "Built with a Proven Success" (With Scroll Counter Animation)
         ========================================== -->
    <section id="achievements" class="py-16 md:py-24 bg-white border-b border-slate-200/80 font-['Manrope']">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Section Header (Eyebrow + H2 Title) -->
            <div class="text-center max-w-2xl mx-auto mb-14 space-y-3.5 reveal-on-scroll">
                <div
                    class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-blue-200/90 bg-white text-slate-900 font-extrabold text-xs tracking-wide shadow-2xs">
                    <i class="bi bi-bell text-[#0052FE] text-xs"></i>
                    <span>Our Achievements</span>
                    <i class="bi bi-bell text-[#0052FE] text-xs"></i>
                </div>
                <h2 class="text-3xl sm:text-4xl lg:text-[44px] font-black text-slate-900 tracking-tight leading-[1.12]">
                    Built with a Proven Success
                </h2>
            </div>

            <!-- 4 Counter Cards Grid (4 Cols) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-7 reveal-on-scroll">

                <!-- Card 1: Completed Projects -->
                <div
                    class="bg-[#F0F5FE] p-8 rounded-2xl border border-blue-100/90 text-center space-y-3 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                    <div
                        class="w-14 h-14 mx-auto mb-2 rounded-2xl bg-[#0052FE] text-white flex items-center justify-center text-2xl shadow-md shadow-blue-500/20 group-hover:scale-110 transition-transform">
                        <i class="bi bi-rocket-takeoff-fill text-white"></i>
                    </div>
                    <div class="text-4xl font-black text-[#0052FE] tracking-tight">
                        <span class="counter-number" data-target="1300" data-suffix="+">1+</span>
                    </div>
                    <div class="text-xs font-extrabold text-slate-600 uppercase tracking-wider">Completed Projects</div>
                </div>

                <!-- Card 2: Satisfied Clients -->
                <div
                    class="bg-[#FFF6ED] p-8 rounded-2xl border border-amber-100/90 text-center space-y-3 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                    <div
                        class="w-14 h-14 mx-auto mb-2 rounded-2xl bg-[#FF6B00] text-white flex items-center justify-center text-2xl shadow-md shadow-orange-500/20 group-hover:scale-110 transition-transform">
                        <i class="bi bi-star-fill text-white"></i>
                    </div>
                    <div class="text-4xl font-black text-amber-600 tracking-tight">
                        <span class="counter-number" data-target="100" data-suffix="%">1%</span>
                    </div>
                    <div class="text-xs font-extrabold text-slate-600 uppercase tracking-wider">Satisfied Clients</div>
                </div>

                <!-- Card 3: Years Experience -->
                <div
                    class="bg-[#F8F0FF] p-8 rounded-2xl border border-purple-100/90 text-center space-y-3 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                    <div
                        class="w-14 h-14 mx-auto mb-2 rounded-2xl bg-purple-600 text-white flex items-center justify-center text-2xl shadow-md shadow-purple-500/20 group-hover:scale-110 transition-transform">
                        <i class="bi bi-trophy-fill text-white"></i>
                    </div>
                    <div class="text-4xl font-black text-purple-600 tracking-tight">
                        <span class="counter-number" data-target="11" data-suffix="+">1+</span>
                    </div>
                    <div class="text-xs font-extrabold text-slate-600 uppercase tracking-wider">Team Experience</div>
                </div>

                <!-- Card 4: Awards Winning -->
                <div
                    class="bg-[#ECFDF5] p-8 rounded-2xl border border-emerald-100/90 text-center space-y-3 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                    <div
                        class="w-14 h-14 mx-auto mb-2 rounded-2xl bg-emerald-600 text-white flex items-center justify-center text-2xl shadow-md shadow-emerald-500/20 group-hover:scale-110 transition-transform">
                        <i class="bi bi-award-fill text-white"></i>
                    </div>
                    <div class="text-4xl font-black text-emerald-600 tracking-tight">
                        <span class="counter-number" data-target="8" data-suffix="+">1+</span>
                    </div>
                    <div class="text-xs font-extrabold text-slate-600 uppercase tracking-wider">Years Company Experience</div>
                </div>

            </div>
        </div>
    </section>

    <!-- ==========================================
         SECTION 9: OUR TRUSTED CLIENTS
         ========================================== -->
    <section id="clients" class="py-16 md:py-24 bg-slate-50 border-b border-slate-200 font-['Manrope']">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mb-10 reveal-on-scroll">
                <div class="space-y-2 text-center sm:text-left">
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-blue-50 border border-blue-100 text-[11px] font-extrabold tracking-wider text-[#1D63FE] uppercase">
                        <i class="bi bi-building-check"></i>
                        Our Trusted Clients
                    </span>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight">
                        Trusted by Leading Businesses
                    </h2>
                </div>
                <a href="{{ route('clients.index') }}"
                    class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#1D63FE] hover:bg-blue-700 text-white text-xs sm:text-sm font-bold shadow-sm transition-all hover:-translate-y-0.5">
                    <span>View All Clients</span>
                    <span>↗</span>
                </a>
            </div>

            @if (! empty($clients))
                <div class="grid grid-cols-3 lg:grid-cols-8 gap-3 sm:gap-4">
                    @foreach ($clients as $client)
                        <div class="group bg-white rounded-2xl border border-slate-200/80 p-3 h-20 sm:h-24 overflow-hidden flex items-center justify-center shadow-2xs hover:shadow-md hover:border-[#1D63FE]/30 transition-all duration-300 hover:-translate-y-1">
                            <img
                                src="{{ $client['image_url'] ?? '' }}"
                                alt="{{ $client['title'] ?? 'Client Logo' }}"
                                title="{{ $client['title'] ?? 'Client' }}"
                                loading="lazy"
                                class="max-h-full max-w-full object-contain transition-transform duration-300 group-hover:scale-105"
                            >
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- ==========================================
         SECTION 10: BLOG / "Our Thoughts & Updates"
         ========================================== -->
    <section id="blog" class="py-20 md:py-28 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div
                class="flex flex-col sm:flex-row items-center justify-between gap-4 max-w-7xl mx-auto mb-12 reveal-on-scroll">
                <div class="space-y-2 text-center sm:text-left">
                    <span
                        class="inline-block px-4 py-1.5 rounded-full text-xs font-extrabold bg-blue-50 text-[#1E70EB] uppercase tracking-wider">
                        BLOG & NEWS
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                        Our Thoughts & Updates
                    </h2>
                </div>
                <a href="{{ route('blogs.index') }}"
                    class="px-6 py-2.5 rounded-full bg-[#1D63FE] text-white font-extrabold text-xs hover:bg-blue-700 transition-all shadow-md flex items-center gap-1.5">
                    <span>View All Articles</span> ↗
                </a>
            </div>

            <!-- 3 Blog Cards: Mobile (1), Tablet (2), Laptop/Desktop (3) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 gap-6 sm:gap-8 reveal-on-scroll">
                @forelse($latestBlogs as $blog)
                    <div
                        class="bg-white rounded-3xl overflow-hidden border border-slate-200 shadow-md hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
                        <div>
                            <div class="aspect-video w-full overflow-hidden bg-slate-100 flex items-center justify-center">
                                <img src="{{ $blog['img'] ?? asset('images/portfolio_project1.jpg') }}"
                                    alt="{{ $blog['title'] ?? '' }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                    loading="lazy" />
                            </div>
                            <div class="p-6 space-y-3">
                                <div class="text-xs font-bold text-[#1E70EB] flex items-center gap-1.5">
                                    <i class="bi bi-calendar-event text-[#1E70EB]"></i>
                                    {{ !empty($blog['date']) ? \Carbon\Carbon::parse($blog['date'])->format('M d, Y') : 'Recent' }}
                                    • By {{ $blog['author_name'] ?? 'Tech Team' }}
                                </div>
                                <h3
                                    class="text-lg font-bold text-slate-900 group-hover:text-[#1E70EB] transition-colors leading-snug line-clamp-2">
                                    <a href="{{ route('blogs.show', $blog['url'] ?? $blog['id']) }}">
                                        {{ $blog['title'] ?? '' }}
                                    </a>
                                </h3>
                                <p class="text-xs text-slate-500 leading-relaxed line-clamp-3">
                                    {{ $blog['meta_description'] ?? \Illuminate\Support\Str::limit(strip_tags($blog['content'] ?? ''), 110) }}
                                </p>
                            </div>
                        </div>
                        <div class="p-6 pt-0">
                            <a href="{{ route('blogs.show', $blog['url'] ?? $blog['id']) }}"
                                class="inline-flex items-center gap-1.5 text-xs font-bold text-[#1E70EB] group-hover:translate-x-1 transition-transform">
                                <span>Read Article</span> <i class="bi bi-arrow-right text-[#1E70EB]"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-8 text-slate-500 text-sm font-medium">
                        No articles available at the moment.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- ==========================================
         SECTION 11: PREMIUM CONTACT & CALL TO ACTION (CTA)
         ========================================== -->
    <section id="contact" class="py-10 md:py-14 border-b border-slate-200/80 font-['Manrope'] relative overflow-hidden"
        style="background: radial-gradient(circle at 0% 80%, #C1E1FE 0%, transparent 45%), radial-gradient(circle at 10% 20%, #D4F4E2 0%, transparent 45%), radial-gradient(circle at 95% 15%, #FFEADB 0%, transparent 45%), radial-gradient(circle at 90% 85%, #E1F5EC 0%, transparent 40%), #EAF7F1;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">

                <!-- Left Column: CTA Headline & Info -->
                <div class="lg:col-span-6 space-y-4 reveal-on-scroll text-center lg:text-left">
                    <div>
                        <span
                            class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full border border-blue-200/90 bg-white text-slate-900 font-extrabold text-[11px] tracking-wide shadow-2xs">
                            <i class="bi bi-telephone-outbound-fill text-[#1E70EB] text-[10px]"></i>
                            <span>Get In Touch With Our Experts</span>
                            <i class="bi bi-telephone-outbound-fill text-[#1E70EB] text-[10px]"></i>
                        </span>
                    </div>

                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-slate-900 tracking-tight leading-snug">
                        Have a Project in Mind?<br class="hidden sm:inline" /> Let's Build Something Great Together!
                    </h2>

                    <p class="text-slate-600 text-xs sm:text-sm leading-relaxed max-w-xl mx-auto lg:mx-0 font-medium">
                        Get instant consultation, project estimation, and expert guidance. Connect directly with our
                        lead software engineers and project managers.
                    </p>

                    <!-- Trust Highlights Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2 text-left">
                        <div
                            class="bg-white/80 backdrop-blur-md p-3 rounded-xl border border-white/90 shadow-md shadow-slate-200/40">
                            <div class="text-[#1E70EB] text-base mb-0.5"><i class="bi bi-lightning-charge-fill"></i>
                            </div>
                            <div class="text-xs font-extrabold text-slate-900">Instant Response</div>
                            <div class="text-[10px] text-slate-500 font-medium mt-0.5">Quick callbacks within mins</div>
                        </div>

                        <div
                            class="bg-white/80 backdrop-blur-md p-3 rounded-xl border border-white/90 shadow-md shadow-slate-200/40">
                            <div class="text-emerald-600 text-base mb-0.5"><i class="bi bi-shield-check"></i></div>
                            <div class="text-xs font-extrabold text-slate-900">Free Tech Advice</div>
                            <div class="text-[10px] text-slate-500 font-medium mt-0.5">No-obligation estimation</div>
                        </div>

                        <div
                            class="bg-white/80 backdrop-blur-md p-3 rounded-xl border border-white/90 shadow-md shadow-slate-200/40">
                            <div class="text-indigo-600 text-base mb-0.5"><i class="bi bi-chat-dots-fill"></i></div>
                            <div class="text-xs font-extrabold text-slate-900">Direct Access</div>
                            <div class="text-[10px] text-slate-500 font-medium mt-0.5">Call or WhatsApp anytime</div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Split into 2 Parts (Part 1: Numbers | Part 2: Quick Callback Form) -->
                <div class="lg:col-span-6 reveal-on-scroll">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <!-- Part 1: Direct Helplines -->
                        <div class="space-y-3 flex flex-col justify-between">
                            <!-- Card 1: Primary Contact (9198483820) -->
                            <div
                                class="bg-white/90 backdrop-blur-md text-slate-900 p-4 rounded-2xl shadow-lg shadow-slate-300/20 border border-white relative overflow-hidden transition-all duration-300 hover:-translate-y-0.5 hover:shadow-xl group">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 rounded-xl bg-blue-50 text-[#1E70EB] flex items-center justify-center shrink-0 shadow-inner group-hover:bg-[#1E70EB] group-hover:text-white transition-colors duration-300">
                                        <i class="bi bi-telephone-fill text-lg"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <span
                                            class="text-[10px] font-extrabold text-[#1E70EB] uppercase tracking-wider block">Primary
                                            Helpline</span>
                                        <a href="tel:9198483820"
                                            class="text-base sm:text-lg font-black text-slate-900 hover:text-[#1E70EB] transition-colors block mt-0.5 tracking-tight truncate">
                                            +91 91984 83820
                                        </a>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-2 mt-3 pt-2.5 border-t border-slate-100">
                                    <a href="tel:9198483820"
                                        class="bg-[#1E70EB] hover:bg-blue-700 text-white font-bold py-2 px-2.5 rounded-lg text-[11px] flex items-center justify-center gap-1 shadow-sm transition-all">
                                        <i class="bi bi-telephone-outbound-fill text-[10px]"></i>
                                        <span>Call</span>
                                    </a>
                                    <a href="https://wa.me/919198483820?text=Hello%20DigitalCoders,%20I%20want%20to%20discuss%20a%20project."
                                        target="_blank" rel="noopener noreferrer"
                                        class="bg-[#25D366] hover:bg-emerald-600 text-white font-bold py-2 px-2.5 rounded-lg text-[11px] flex items-center justify-center gap-1 shadow-sm transition-all">
                                        <i class="bi bi-whatsapp text-[10px]"></i>
                                        <span>WhatsApp</span>
                                    </a>
                                </div>
                            </div>

                            <!-- Card 2: Support & Sales (6394296293) -->
                            <div
                                class="bg-white/90 backdrop-blur-md text-slate-900 p-4 rounded-2xl shadow-lg shadow-slate-300/20 border border-white relative overflow-hidden transition-all duration-300 hover:-translate-y-0.5 hover:shadow-xl group">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 shadow-inner group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                                        <i class="bi bi-phone-vibrate-fill text-lg"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <span
                                            class="text-[10px] font-extrabold text-emerald-600 uppercase tracking-wider block">Support
                                            & Sales</span>
                                        <a href="tel:6394296293"
                                            class="text-base sm:text-lg font-black text-slate-900 hover:text-emerald-600 transition-colors block mt-0.5 tracking-tight truncate">
                                            +91 63942 96293
                                        </a>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-2 mt-3 pt-2.5 border-t border-slate-100">
                                    <a href="tel:6394296293"
                                        class="bg-[#1E70EB] hover:bg-blue-700 text-white font-bold py-2 px-2.5 rounded-lg text-[11px] flex items-center justify-center gap-1 shadow-sm transition-all">
                                        <i class="bi bi-telephone-outbound-fill text-[10px]"></i>
                                        <span>Call</span>
                                    </a>
                                    <a href="https://wa.me/916394296293?text=Hello%20DigitalCoders,%20I%20want%20to%20discuss%20a%20project."
                                        target="_blank" rel="noopener noreferrer"
                                        class="bg-[#25D366] hover:bg-emerald-600 text-white font-bold py-2 px-2.5 rounded-lg text-[11px] flex items-center justify-center gap-1 shadow-sm transition-all">
                                        <i class="bi bi-whatsapp text-[10px]"></i>
                                        <span>WhatsApp</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Part 2: Quick Callback Form -->
                        <div
                            class="bg-white/95 backdrop-blur-md text-slate-900 p-5 rounded-2xl shadow-lg shadow-slate-300/20 border border-white flex flex-col justify-between">
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="w-2 h-2 rounded-full bg-[#1E70EB] animate-ping"></span>
                                    <h3 class="text-sm font-black text-slate-900 uppercase tracking-wide">Quick Callback
                                    </h3>
                                </div>
                                <p class="text-[11px] text-slate-500 font-medium mb-3">
                                    Get callback in 10 mins. Enter your name & mobile number:
                                </p>

                                <!-- Success Alert -->
                                <div id="contact-success-alert"
                                    class="hidden bg-emerald-50 border border-emerald-200 rounded-xl p-3 mb-3 text-emerald-800 text-xs">
                                    <div class="font-extrabold text-emerald-900 flex items-center gap-1.5">
                                        <i class="bi bi-check-circle-fill text-emerald-600"></i> Callback Requested!
                                    </div>
                                    <p class="text-[11px] text-emerald-700 mt-1">
                                        Thank you <span id="contact-success-name" class="font-bold"></span>! We'll call
                                        you shortly.
                                    </p>
                                </div>

                                <form id="contact-quick-form" onsubmit="handleContactFormSubmit(event)" novalidate
                                    class="space-y-3">
                                    <div>
                                        <label for="contact-input-name"
                                            class="block text-[10px] font-extrabold text-slate-700 uppercase tracking-wider mb-1">
                                            Name <span class="text-rose-500">*</span>
                                        </label>
                                        <input type="text" id="contact-input-name" name="name" required
                                            placeholder="Enter your name"
                                            class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-[#1E70EB] focus:ring-2 focus:ring-blue-100 text-slate-900 text-xs font-semibold outline-none transition-all placeholder:text-slate-400" />
                                        <p id="contact-name-error"
                                            class="hidden text-[10px] text-rose-600 font-bold mt-1">
                                            Please enter your name.
                                        </p>
                                    </div>

                                    <div>
                                        <label for="contact-input-phone"
                                            class="block text-[10px] font-extrabold text-slate-700 uppercase tracking-wider mb-1">
                                            Mobile Number <span class="text-rose-500">*</span>
                                        </label>
                                        <div class="relative flex items-center">
                                            <span
                                                class="absolute left-2.5 text-slate-600 font-bold text-xs border-r border-slate-200 pr-1.5 select-none">
                                                +91
                                            </span>
                                            <input type="tel" id="contact-input-phone" name="phone" required
                                                maxlength="10" inputmode="numeric" placeholder="10 digit mobile"
                                                oninput="validatePhoneInput(this, 'contact-phone-error')"
                                                class="w-full pl-12 pr-3 py-2 rounded-lg border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-[#1E70EB] focus:ring-2 focus:ring-blue-100 text-slate-900 text-xs font-semibold outline-none transition-all placeholder:text-slate-400" />
                                        </div>
                                        <p id="contact-phone-error"
                                            class="hidden text-[10px] text-rose-600 font-bold mt-1">
                                            Must be 10 digits starting with 6, 7, 8, or 9.
                                        </p>
                                    </div>

                                    <button type="submit"
                                        class="w-full mt-2 bg-[#1E70EB] hover:bg-blue-700 text-white font-extrabold text-xs py-2.5 rounded-lg shadow-md shadow-blue-500/20 flex items-center justify-center gap-1.5 transition-all transform hover:-translate-y-0.5">
                                        <span>Request Callback</span>
                                        <i class="bi bi-send-fill text-[10px]"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>

                <script>
                    function handleContactFormSubmit(e) {
                        e.preventDefault();
                        const nameInput = document.getElementById('contact-input-name');
                        const phoneInput = document.getElementById('contact-input-phone');
                        const nameError = document.getElementById('contact-name-error');
                        const phoneError = document.getElementById('contact-phone-error');
                        const submitBtn = e.target.querySelector('button[type="submit"]');

                        let valid = true;

                        if (!nameInput.value.trim()) {
                            if (nameError) nameError.classList.remove('hidden');
                            nameInput.classList.add('border-rose-500', 'bg-rose-50/30');
                            valid = false;
                        } else {
                            if (nameError) nameError.classList.add('hidden');
                            nameInput.classList.remove('border-rose-500', 'bg-rose-50/30');
                        }

                        const phoneValidation = cleanAndValidatePhone(phoneInput.value);
                        if (!phoneValidation.isValid) {
                            if (phoneError) {
                                phoneError.innerText = "Must be 10 digits starting with 6, 7, 8, or 9.";
                                phoneError.classList.remove('hidden');
                            }
                            phoneInput.classList.add('border-rose-500', 'bg-rose-50/30');
                            valid = false;
                        } else {
                            if (phoneError) phoneError.classList.add('hidden');
                            phoneInput.classList.remove('border-rose-500', 'bg-rose-50/30');
                        }

                        if (!valid) return;

                        const originalBtnHtml = submitBtn ? submitBtn.innerHTML : '';
                        if (submitBtn) {
                            submitBtn.disabled = true;
                            submitBtn.innerHTML = '<span>Submitting...</span> <i class="bi bi-arrow-repeat animate-spin text-[10px]"></i>';
                        }

                        fetch('/submit-consultation', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                name: nameInput.value.trim(),
                                phone: phoneValidation.digits,
                                source: 'Contact Section Quick Callback'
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
                                if (submitBtn) {
                                    submitBtn.disabled = false;
                                    submitBtn.innerHTML = originalBtnHtml;
                                }

                                document.getElementById('contact-success-name').innerText = nameInput.value.trim();
                                document.getElementById('contact-quick-form').classList.add('hidden');
                                document.getElementById('contact-success-alert').classList.remove('hidden');
                            })
                            .catch(err => {
                                console.error('Callback error:', err);
                                if (submitBtn) {
                                    submitBtn.disabled = false;
                                    submitBtn.innerHTML = originalBtnHtml;
                                }
                                alert(err.message || 'Unable to submit request. Please try again.');
                            });
                    }
                </script>

            </div>
        </div>
    </section>

    <!-- IntersectionObserver Scroll Counter Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const achievementsSection = document.getElementById('achievements');
            if (!achievementsSection) return;

            let animated = false;

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting && !animated) {
                        animated = true;
                        const counters = achievementsSection.querySelectorAll('.counter-number');

                        counters.forEach(counter => {
                            const target = parseInt(counter.getAttribute('data-target'), 10);
                            const suffix = counter.getAttribute('data-suffix') || '';
                            const duration = 2000;
                            const startTime = performance.now();

                            function updateCount(currentTime) {
                                const elapsedTime = currentTime - startTime;
                                const progress = Math.min(elapsedTime / duration, 1);
                                const easeProgress = 1 - Math.pow(1 - progress, 3);
                                const currentCount = Math.floor(1 + (target - 1) * easeProgress);

                                counter.innerText = currentCount + suffix;

                                if (progress < 1) {
                                    requestAnimationFrame(updateCount);
                                } else {
                                    counter.innerText = target + suffix;
                                }
                            }

                            requestAnimationFrame(updateCount);
                        });

                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.2 });

            observer.observe(achievementsSection);
        });
    </script>
</x-layouts.app>