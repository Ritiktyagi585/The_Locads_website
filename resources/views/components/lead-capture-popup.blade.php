@php
    $leadPopupShouldOpen = session('lead_capture_success') || $errors->leadCapture->any();
@endphp

<div
    id="leadCapturePopup"
    class="fixed inset-0 z-[70] hidden items-center justify-center bg-black/50 px-4 py-6"
    data-force-open="{{ $leadPopupShouldOpen ? 'true' : 'false' }}"
>
    <div class="w-full max-w-[420px] rounded-[8px] bg-white shadow-[0_24px_60px_rgba(15,23,42,0.22)]" style="max-height: calc(100dvh - 3rem); overflow-y: auto;">
        <div class="flex items-start justify-between gap-4 border-b border-[#E5E7EB] px-5 py-4">
            <div>
                <h2 class="text-[18px] font-semibold leading-[26px] text-[#101828]">Get a Quick Callback</h2>
                <p class="mt-1 text-[13px] leading-[20px] text-[#4A5565]">Share your details and our team will contact you shortly.</p>
            </div>
            <button
                type="button"
                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-[#E5E7EB] text-[#4A5565] transition hover:bg-[#F9FAFB]"
                data-lead-popup-close
                aria-label="Close lead form"
            >
                <span class="text-[22px] leading-none">&times;</span>
            </button>
        </div>

        @if (session('lead_capture_success'))
            <div class="mx-5 mt-4 rounded-[8px] border border-green-200 bg-green-50 px-4 py-3 text-[13px] font-medium text-green-700">
                Thank you. We will contact you soon.
            </div>
        @endif

        <form method="POST" action="{{ route('lead.capture.store') }}" class="flex flex-col gap-4 p-5">
            @csrf

            <div>
                <label for="leadName" class="mb-1.5 block text-[13px] font-medium text-[#364153]">Customer Name</label>
                <input
                    id="leadName"
                    name="name"
                    value="{{ old('name') }}"
                    class="h-11 w-full rounded-[8px] border border-[#D1D5DC] px-3 text-[14px] outline-none transition focus:border-[#155DFC] focus:ring-2 focus:ring-[#155DFC]/15"
                    required
                >
                @error('name', 'leadCapture')
                    <p class="mt-1 text-[12px] text-[#E7000B]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="leadMobile" class="mb-1.5 block text-[13px] font-medium text-[#364153]">Mobile Number</label>
                <input
                    id="leadMobile"
                    name="mobile"
                    value="{{ old('mobile') }}"
                    inputmode="tel"
                    class="h-11 w-full rounded-[8px] border border-[#D1D5DC] px-3 text-[14px] outline-none transition focus:border-[#155DFC] focus:ring-2 focus:ring-[#155DFC]/15"
                    required
                >
                @error('mobile', 'leadCapture')
                    <p class="mt-1 text-[12px] text-[#E7000B]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="leadLocation" class="mb-1.5 block text-[13px] font-medium text-[#364153]">Location</label>
                <input
                    id="leadLocation"
                    name="location"
                    value="{{ old('location') }}"
                    class="h-11 w-full rounded-[8px] border border-[#D1D5DC] px-3 text-[14px] outline-none transition focus:border-[#155DFC] focus:ring-2 focus:ring-[#155DFC]/15"
                    required
                >
                @error('location', 'leadCapture')
                    <p class="mt-1 text-[12px] text-[#E7000B]">{{ $message }}</p>
                @enderror
            </div>

            @include('components.enquiry-captcha', ['captchaErrorBag' => 'leadCapture'])
            <button type="submit" class="mt-1 h-11 rounded-[8px] bg-[#E7000B] text-[14px] font-semibold text-white transition hover:bg-[#155DFC]">
                Submit
            </button>
        </form>
    </div>
</div>

<script>
    (function () {
        const popup = document.getElementById('leadCapturePopup');
        if (!popup || window.__locadsLeadCaptureReady) {
            return;
        }

        window.__locadsLeadCaptureReady = true;
        const forceOpen = popup.dataset.forceOpen === 'true';
        const storageKey = 'locadsLeadCaptureDismissed';

        function openPopup() {
            popup.classList.remove('hidden');
            popup.classList.add('flex');
            window.renderEnquiryRecaptchaWidgets?.(popup);
        }

        function closePopup() {
            popup.classList.add('hidden');
            popup.classList.remove('flex');
            try {
                window.sessionStorage.setItem(storageKey, '1');
            } catch (error) {}
        }

        popup.querySelectorAll('[data-lead-popup-close]').forEach((button) => {
            button.addEventListener('click', closePopup);
        });

        popup.addEventListener('click', (event) => {
            if (event.target === popup) {
                closePopup();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !popup.classList.contains('hidden')) {
                closePopup();
            }
        });

        let wasDismissed = false;
        try {
            wasDismissed = window.sessionStorage.getItem(storageKey) === '1';
        } catch (error) {}

        if (forceOpen || !wasDismissed) {
            window.setTimeout(openPopup, 700);
        }
    })();
</script>
