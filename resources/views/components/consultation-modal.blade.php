<!-- Free Consultation Popup Modal -->
<div id="consultation-modal"
    class="fixed inset-0 z-[99999] hidden opacity-0 pointer-events-none transition-opacity duration-300 bg-slate-900/70 backdrop-blur-md flex items-center justify-center p-4 sm:p-6 font-['Manrope']"
    style="display: none; opacity: 0; pointer-events: none;"
    role="dialog" aria-modal="true" aria-labelledby="modal-title">

    <!-- Modal Card Container -->
    <div id="consultation-modal-card"
        class="bg-white rounded-3xl shadow-2xl border border-slate-100 max-w-md w-full p-6 sm:p-8 relative transform scale-95 transition-transform duration-300">

        <!-- Close Button -->
        <button type="button" onclick="window.closeConsultationModal()"
            class="absolute top-5 right-5 w-9 h-9 rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 hover:text-slate-900 flex items-center justify-center transition-colors focus:outline-none cursor-pointer"
            aria-label="Close modal">
            <i class="bi bi-x-lg text-sm"></i>
        </button>

        <!-- Header -->
        <div class="space-y-2 mb-6">
            <span
                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 text-[#1D63FE] text-xs font-extrabold border border-blue-100">
                <i class="bi bi-headset text-xs"></i>
                <span id="modal-eyebrow-text">Free Technical Consultation</span>
            </span>
            <h3 id="modal-title" class="text-2xl font-black text-slate-900 tracking-tight leading-snug">
                Have a Project in Mind?
            </h3>
            <p class="text-slate-600 text-xs sm:text-sm font-medium leading-relaxed">
                Fill in your details below to get instant estimation and direct callback from our expert developers.
            </p>
        </div>

        <!-- Inline Success Alert (Initially Hidden) -->
        <div id="modal-success-alert" class="hidden bg-emerald-50 border border-emerald-200 rounded-2xl p-4 mb-5 text-emerald-800">
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0 mt-0.5">
                    <i class="bi bi-check-lg text-lg font-bold"></i>
                </div>
                <div>
                    <h4 class="font-extrabold text-sm text-emerald-900">Request Submitted!</h4>
                    <p class="text-xs text-emerald-700 mt-0.5 leading-relaxed">
                        Thank you <span id="modal-success-name" class="font-bold"></span>. Our project expert will call you shortly on <span id="modal-success-phone" class="font-bold"></span>.
                    </p>
                    <button type="button" onclick="resetModalForm()" class="mt-3 text-xs font-bold text-emerald-700 underline hover:text-emerald-900 cursor-pointer">
                        Submit another request
                    </button>
                </div>
            </div>
        </div>

        <!-- Consultation Form -->
        <form id="modal-consultation-form" onsubmit="handleModalFormSubmit(event)" novalidate class="space-y-4">
            
            <!-- Full Name Field -->
            <div>
                <label for="modal-input-name" class="block text-xs font-extrabold text-slate-800 uppercase tracking-wider mb-1.5">
                    Full Name <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">
                        <i class="bi bi-person-fill text-sm"></i>
                    </span>
                    <input type="text" id="modal-input-name" name="name" required
                        placeholder="Enter your full name"
                        class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-[#1D63FE] focus:ring-2 focus:ring-blue-100 text-slate-900 text-sm font-semibold outline-none transition-all placeholder:text-slate-400" />
                </div>
                <p id="modal-name-error" class="hidden text-xs text-rose-600 font-bold mt-1">
                    Please enter your full name.
                </p>
            </div>

            <!-- Mobile Number Field -->
            <div>
                <label for="modal-input-phone" class="block text-xs font-extrabold text-slate-800 uppercase tracking-wider mb-1.5">
                    Mobile Number <span class="text-rose-500">*</span>
                </label>
                <div class="relative flex items-center">
                    <span class="absolute left-3.5 text-slate-600 font-extrabold text-xs sm:text-sm border-r border-slate-200 pr-2.5 select-none">
                        +91
                    </span>
                    <input type="tel" id="modal-input-phone" name="phone" required maxlength="10" inputmode="numeric"
                        placeholder="10 digit mobile (e.g. 9876543210)"
                        oninput="validatePhoneInput(this, 'modal-phone-error')"
                        class="w-full pl-16 pr-4 py-3 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-[#1D63FE] focus:ring-2 focus:ring-blue-100 text-slate-900 text-sm font-semibold outline-none transition-all placeholder:text-slate-400" />
                </div>
                <p id="modal-phone-error" class="hidden text-xs text-rose-600 font-bold mt-1">
                    Must be 10 digits starting with 6, 7, 8, or 9.
                </p>
            </div>

            <!-- Submit Button -->
            <button type="submit" id="modal-submit-btn"
                class="w-full mt-2 bg-[#1D63FE] hover:bg-blue-700 text-white font-extrabold text-xs sm:text-sm py-3.5 rounded-xl shadow-lg shadow-blue-500/25 flex items-center justify-center gap-2 transition-all transform hover:-translate-y-0.5 cursor-pointer">
                <span>Book Consultation Now</span>
                <i class="bi bi-arrow-right text-xs"></i>
            </button>
        </form>

    </div>
</div>

<script>
    // Utility phone digit cleaner and strict 10-digit regex validator (6, 7, 8, 9)
    function cleanAndValidatePhone(inputVal) {
        let digits = String(inputVal || '').replace(/\D/g, '').slice(0, 10);
        const isValid = /^[6-9]\d{9}$/.test(digits);
        return { digits, isValid };
    }

    function validatePhoneInput(inputElement, errorElementId) {
        const errorEl = document.getElementById(errorElementId);
        const { digits, isValid } = cleanAndValidatePhone(inputElement.value);
        inputElement.value = digits;

        if (digits.length > 0) {
            const firstDigit = digits.charAt(0);
            if (!['6', '7', '8', '9'].includes(firstDigit)) {
                if (errorEl) {
                    errorEl.innerText = "Number must start with 6, 7, 8, or 9.";
                    errorEl.classList.remove('hidden');
                }
                inputElement.classList.add('border-rose-500', 'bg-rose-50/30');
                return false;
            }
        }

        if (digits.length > 0 && digits.length < 10) {
            if (errorEl) {
                errorEl.innerText = `Enter 10 digits (${digits.length}/10 entered, starting with 6, 7, 8, 9).`;
                errorEl.classList.remove('hidden');
            }
            inputElement.classList.add('border-rose-500', 'bg-rose-50/30');
            return false;
        }

        if (digits.length === 10 && isValid) {
            if (errorEl) errorEl.classList.add('hidden');
            inputElement.classList.remove('border-rose-500', 'bg-rose-50/30');
            return true;
        }

        if (digits.length === 0) {
            if (errorEl) errorEl.classList.add('hidden');
            inputElement.classList.remove('border-rose-500', 'bg-rose-50/30');
        }

        return false;
    }

    window.openConsultationModal = function(eyebrowText) {
        const modal = document.getElementById('consultation-modal');
        const card = document.getElementById('consultation-modal-card');
        const eyebrowEl = document.getElementById('modal-eyebrow-text');

        if (eyebrowText && eyebrowEl) {
            eyebrowEl.innerText = eyebrowText;
        } else if (eyebrowEl) {
            eyebrowEl.innerText = "Free Technical Consultation";
        }

        if (modal) {
            modal.classList.remove('hidden', 'opacity-0', 'pointer-events-none');
            modal.style.display = 'flex';
            modal.style.opacity = '1';
            modal.style.pointerEvents = 'auto';

            if (card) {
                card.classList.remove('scale-95');
                card.classList.add('scale-100');
            }
            document.body.style.overflow = 'hidden';
        }
    };

    window.closeConsultationModal = function() {
        const modal = document.getElementById('consultation-modal');
        const card = document.getElementById('consultation-modal-card');

        if (modal) {
            modal.classList.add('opacity-0', 'pointer-events-none');
            modal.style.opacity = '0';
            modal.style.pointerEvents = 'none';

            if (card) {
                card.classList.remove('scale-100');
                card.classList.add('scale-95');
            }

            setTimeout(() => {
                modal.classList.add('hidden');
                modal.style.display = 'none';
                document.body.style.overflow = '';
            }, 200);
        }
    };

    function resetModalForm() {
        const form = document.getElementById('modal-consultation-form');
        const alert = document.getElementById('modal-success-alert');
        if (form) {
            form.reset();
            form.classList.remove('hidden');
        }
        if (alert) alert.classList.add('hidden');
        const phoneError = document.getElementById('modal-phone-error');
        const nameError = document.getElementById('modal-name-error');
        if (phoneError) phoneError.classList.add('hidden');
        if (nameError) nameError.classList.add('hidden');
    }

    function handleModalFormSubmit(e) {
        e.preventDefault();
        const nameInput = document.getElementById('modal-input-name');
        const phoneInput = document.getElementById('modal-input-phone');
        const nameError = document.getElementById('modal-name-error');
        const phoneError = document.getElementById('modal-phone-error');
        const submitBtn = document.getElementById('modal-submit-btn');
        const eyebrowEl = document.getElementById('modal-eyebrow-text');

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
                phoneError.innerText = "Mobile number must be 10 digits starting with 6, 7, 8, or 9.";
                phoneError.classList.remove('hidden');
            }
            phoneInput.classList.add('border-rose-500', 'bg-rose-50/30');
            valid = false;
        } else {
            if (phoneError) phoneError.classList.add('hidden');
            phoneInput.classList.remove('border-rose-500', 'bg-rose-50/30');
        }

        if (!valid) return;

        const originalBtnHtml = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span>Submitting Request...</span> <i class="bi bi-arrow-repeat animate-spin text-xs"></i>';

        const sourceText = eyebrowEl ? eyebrowEl.innerText.trim() : 'Free Technical Consultation';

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
                source: sourceText
            })
        })
        .then(async res => {
            const data = await res.json().catch(() => ({}));
            if (!res.ok || !data.success) {
                throw new Error(data.message || 'Failed to send lead email. Please try again.');
            }
            return data;
        })
        .then(data => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnHtml;

            document.getElementById('modal-success-name').innerText = nameInput.value.trim();
            document.getElementById('modal-success-phone').innerText = '+91 ' + phoneValidation.digits;
            document.getElementById('modal-consultation-form').classList.add('hidden');
            document.getElementById('modal-success-alert').classList.remove('hidden');
        })
        .catch(err => {
            console.error('Submission error:', err);
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnHtml;
            alert(err.message || 'Unable to submit request. Please try again.');
        });
    }

    // Dismiss modal on backdrop click or Escape key + Global Event Delegation Listener
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('consultation-modal');
        if (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal) {
                    window.closeConsultationModal();
                }
            });
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                window.closeConsultationModal();
            }
        });
    });

    // Global Click Delegation Listener (Captures clicks on any button with consultation triggers)
    document.addEventListener('click', function(e) {
        const trigger = e.target.closest('[data-consultation-trigger="true"], .btn-open-consultation-modal, [onclick*="openConsultationModal"]');
        if (trigger) {
            e.preventDefault();
            e.stopPropagation();
            const title = trigger.getAttribute('data-consultation-title') || trigger.innerText.trim() || 'Free Technical Consultation';
            window.openConsultationModal(title);
        }
    }, true);
</script>
