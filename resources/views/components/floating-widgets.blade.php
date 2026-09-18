<!-- Floating Action Buttons: WhatsApp & Back to Top (Bottom-Right Fixed) -->
<div class="fixed bottom-5 right-5 sm:bottom-6 sm:right-6 z-50 flex flex-col items-center gap-3">

    <!-- 1. Vibrate & Blink WhatsApp Floating Button (+91 9198483820) -->
    <a href="https://api.whatsapp.com/send?phone=919198483820&text=Hello%20DigitalCoders%2C%20I%20have%20a%20query%20regarding%20your%20services."
        target="_blank" rel="noopener noreferrer"
        class="whatsapp-vibrate-btn group relative w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-[#25D366] text-white flex items-center justify-center shadow-xl transition-all duration-300 hover:scale-110 active:scale-95 cursor-pointer"
        title="Chat with us on WhatsApp (+91 9198483820)" aria-label="Chat on WhatsApp">
        
        <!-- Blinking / Pulsing Outer Radar Ring -->
        <span class="whatsapp-radar-ring absolute inset-0 rounded-full bg-[#25D366] opacity-75 pointer-events-none"></span>

        <!-- WhatsApp Icon with Vibrating Ring Animation -->
        <i class="bi bi-whatsapp text-2xl sm:text-3xl relative z-10 whatsapp-icon-shake"></i>

        <!-- Tooltip Label on Hover (Left Side) -->
        <span class="absolute right-full mr-3 top-1/2 -translate-y-1/2 px-3 py-1.5 rounded-xl bg-slate-900 text-white font-extrabold text-xs whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none shadow-md border border-slate-700">
            Chat on WhatsApp (+91 9198483820)
        </span>
    </a>

    <!-- 2. Back to Top Smooth Scroll Button -->
    <button type="button" id="back-to-top-btn" onclick="window.scrollTo({ top: 0, behavior: 'smooth' });"
        class="w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-[#1D63FE] hover:bg-blue-700 text-white flex items-center justify-center shadow-md hover:shadow-lg transition-all duration-300 transform scale-0 opacity-0 pointer-events-none hover:scale-110 active:scale-95 cursor-pointer"
        title="Back to Top" aria-label="Back to Top">
        <i class="bi bi-chevron-up text-lg sm:text-xl"></i>
    </button>
</div>

<!-- Custom CSS Animations for WhatsApp Vibration & Blinking -->
<style>
    /* Continuous Blinking Radar Wave Pulsing */
    @keyframes whatsappRadarPulse {
        0% {
            transform: scale(1);
            opacity: 0.85;
        }
        70% {
            transform: scale(1.65);
            opacity: 0;
        }
        100% {
            transform: scale(1.65);
            opacity: 0;
        }
    }

    .whatsapp-radar-ring {
        animation: whatsappRadarPulse 2s cubic-bezier(0.4, 0, 0.2, 1) infinite;
    }

    /* Periodic Phone Shake / Vibrate Effect */
    @keyframes whatsappIconShake {
        0%, 100% {
            transform: rotate(0deg) scale(1);
        }
        8%, 24%, 40%, 56% {
            transform: rotate(-14deg) scale(1.12);
        }
        16%, 32%, 48%, 64% {
            transform: rotate(14deg) scale(1.12);
        }
        72% {
            transform: rotate(0deg) scale(1);
        }
    }

    .whatsapp-icon-shake {
        display: inline-block;
        animation: whatsappIconShake 2.6s ease-in-out infinite;
    }
</style>

<!-- JS for Back to Top Button Visibility -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const backToTopBtn = document.getElementById('back-to-top-btn');
        if (!backToTopBtn) return;

        function toggleBackToTop() {
            if (window.scrollY > 300) {
                backToTopBtn.classList.remove('scale-0', 'opacity-0', 'pointer-events-none');
                backToTopBtn.classList.add('scale-100', 'opacity-100');
            } else {
                backToTopBtn.classList.add('scale-0', 'opacity-0', 'pointer-events-none');
                backToTopBtn.classList.remove('scale-100', 'opacity-100');
            }
        }

        window.addEventListener('scroll', toggleBackToTop, { passive: true });
        toggleBackToTop();
    });
</script>
