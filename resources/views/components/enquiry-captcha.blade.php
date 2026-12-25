@php($recaptchaSiteKey = \App\Support\EnquiryCaptcha::siteKey(request()))
<div class="w-full text-left">
    @if ($recaptchaSiteKey)
        <div data-enquiry-recaptcha data-sitekey="{{ $recaptchaSiteKey }}"></div>
        <noscript><p class="text-sm text-red-600">Enable JavaScript to complete reCAPTCHA.</p></noscript>
        @once
            <script>
                window.renderEnquiryRecaptchaWidgets = (container = document) => {
                    if (typeof window.grecaptcha?.render !== 'function') return;

                    container.querySelectorAll('[data-enquiry-recaptcha]').forEach((widget) => {
                        if (widget.dataset.rendered || !widget.clientWidth) return;

                        grecaptcha.render(widget, {
                            sitekey: widget.dataset.sitekey,
                            size: widget.clientWidth < 304 ? 'compact' : 'normal'
                        });
                        widget.dataset.rendered = 'true';
                    });
                };
                window.renderEnquiryRecaptcha = () => window.renderEnquiryRecaptchaWidgets();
            </script>
            <script src="https://www.google.com/recaptcha/api.js?onload=renderEnquiryRecaptcha&render=explicit" defer></script>
        @endonce
    @else
        <p class="text-sm text-red-600">reCAPTCHA is unavailable. Please try again later.</p>
    @endif
    @error('g-recaptcha-response', $captchaErrorBag ?? 'default')
        <p role="alert" class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
