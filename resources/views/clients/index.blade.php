<x-layouts.app
    title="Our Clients | Businesses Trust DigitalCoders"
    description="Explore our 400+ valued clients across India and globally who trust DigitalCoders for custom software, web applications, mobile apps, and enterprise IT solutions."
    keywords="digitalcoders clients, software development clients, web development portfolio, enterprise clients lucknow"
    canonical="{{ route('clients.index') }}"
    ogType="website"
    :ogImage="asset('images/logo.png')"
>
    <!-- Hero Header -->
    <section class="relative bg-gradient-to-br from-[#F5E6D3] via-[#BAF0E3] to-[#D9EDFF] -mt-[90px] pt-[130px] pb-14 font-['Manrope']">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/80 border border-slate-200 text-xs font-extrabold tracking-wider text-[#1D63FE] uppercase shadow-2xs mb-4">
                <i class="bi bi-building-check"></i>
                Our Valued Clients
            </span>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight">
                Trusted by <span class="text-[#1D63FE]">Leading</span> Businesses
            </h1>
            <p class="mt-4 max-w-2xl mx-auto text-sm sm:text-base text-slate-600 font-medium">
                Organizations, startups, and enterprises that rely on DigitalCoders for scalable software, web, and mobile solutions.
            </p>

            <!-- Search Bar -->
            <div class="mt-8 max-w-md mx-auto">
                <div class="relative">
                    <i class="bi bi-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input
                        id="client-search-input"
                        type="text"
                        placeholder="Search client by name..."
                        class="w-full pl-11 pr-4 py-3 rounded-full bg-white border border-slate-200 text-sm font-medium text-slate-800 placeholder:text-slate-400 shadow-sm focus:outline-none focus:ring-2 focus:ring-[#1D63FE] focus:border-transparent"
                    >
                </div>
            </div>
        </div>
    </section>

    <!-- All Clients Grid -->
    <section class="py-14 bg-slate-50 font-['Manrope']">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (count($clients) > 0)
                <div id="clients-grid" class="grid grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-5">
                    @foreach ($clients as $client)
                        <div
                            class="client-card group bg-white rounded-2xl border border-slate-200/80 p-3 sm:p-4 flex flex-col items-center justify-between text-center shadow-2xs hover:shadow-md hover:border-[#1D63FE]/30 transition-all duration-300 hover:-translate-y-1"
                            data-name="{{ strtolower($client['title'] ?? '') }}"
                        >
                            <div class="w-full h-20 sm:h-24 overflow-hidden flex items-center justify-center p-2 mb-2.5 rounded-xl bg-slate-50/70">
                                <img
                                    src="{{ $client['image_url'] ?? '' }}"
                                    alt="{{ $client['title'] ?? 'Client Logo' }}"
                                    loading="lazy"
                                    class="max-h-full max-w-full object-contain transition-transform duration-300 group-hover:scale-105"
                                >
                            </div>
                            <h2 class="text-xs sm:text-sm font-bold text-slate-800 line-clamp-2 leading-snug">
                                {{ $client['title'] ?? 'Client' }}
                            </h2>
                        </div>
                    @endforeach
                </div>

                <div id="no-clients-found" class="hidden text-center py-12">
                    <p class="text-slate-500 font-semibold">No clients matched your search.</p>
                </div>
            @else
                <div class="text-center py-16 bg-white rounded-3xl border border-slate-200">
                    <p class="text-slate-600 font-semibold">Unable to load clients right now. Please try again shortly.</p>
                </div>
            @endif
        </div>
    </section>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('client-search-input');
            const cards = document.querySelectorAll('.client-card');
            const emptyState = document.getElementById('no-clients-found');

            if (!searchInput || !cards.length) {
                return;
            }

            searchInput.addEventListener('input', function () {
                const query = this.value.trim().toLowerCase();
                let visibleCount = 0;

                cards.forEach(function (card) {
                    const name = card.getAttribute('data-name') || '';
                    const matches = name.includes(query);
                    card.classList.toggle('hidden', !matches);
                    if (matches) {
                        visibleCount++;
                    }
                });

                if (emptyState) {
                    emptyState.classList.toggle('hidden', visibleCount > 0);
                }
            });
        });
    </script>
    @endpush
</x-layouts.app>
