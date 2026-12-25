@php
    $products = ($products ?? collect())->values();
    $title = $title ?? null;
    $description = $description ?? null;
    $imageWrapperClass = $imageWrapperClass ?? 'h-[224px]';
    $imageClass = $imageClass ?? 'object-fill';
    $softwareLeadSlugs = ['cloud-cms-license-annual-rent', 'pen-drive-software-licence'];
    $hasSoftwareLeadProducts = $products->contains(fn ($product) => in_array($product['slug'] ?? '', $softwareLeadSlugs, true));
@endphp

@if ($products->isNotEmpty())
    <section class="w-full max-w-[1387px] mx-auto px-4 sm:px-6 lg:px-[101.5px] pb-10 lg:pb-[64px]">
        <div class="w-full max-w-[1184px] mx-auto">
            @if ($title || $description)
                <div class="mb-8 text-center">
                    @if ($title)
                        <h2 class="text-[30px] leading-[36px] font-medium text-[#101828] max-md:text-[28px] max-md:leading-[34px]">
                            {{ $title }}
                        </h2>
                    @endif

                    @if ($description)
                        <p class="mt-3 text-[18px] leading-[28px] text-[#364153] max-md:text-[16px] max-md:leading-[26px]">
                            {{ $description }}
                        </p>
                    @endif
                </div>
            @endif

            <div class="grid grid-cols-1 items-stretch gap-4 md:grid-cols-2 xl:grid-cols-3 lg:gap-[24px]">
                @foreach ($products as $product)
                    @php
                        $productFeatures = collect($product['features'] ?? [])
                            ->filter()
                            ->take(4);
                        $isRentalProduct = ($product['type'] ?? 'product') === 'rent';
                        $billingPeriod = $product['billing_period'] ?? 'month';
                        $billingLabel = $billingPeriod === 'month' ? 'month' : $billingPeriod;
                        $detailUrl = route('products.detail', ['productSlug' => $product['slug']]);
                        $needsSoftwareLeadForm = in_array($product['slug'] ?? '', $softwareLeadSlugs, true);
                        $softwareLeadResponseType = 'redirect';

                        if ($productFeatures->isEmpty()) {
                            $productFeatures = collect($product['specifications'] ?? [])
                                ->filter()
                                ->take(4);
                        }
                    @endphp

                    <div class="flex h-full w-full max-w-[373.33px] flex-col mx-auto bg-white rounded-[16px] border border-[#E5E7EB] overflow-hidden">
                        <div class="w-full {{ $imageWrapperClass }} bg-[#F3F4F6]">
                            @if (!empty($product['image_path']))
                                <img
                                    src="{{ asset($product['image_path']) }}"
                                    alt="{{ $product['name'] }}"
                                    class="w-full h-full {{ $imageClass }}"
                                 loading="lazy" decoding="async">
                            @else
                                <div class="flex h-full items-center justify-center">
                                    <svg width="58" height="58" fill="none" viewBox="0 0 24 24">
                                        <rect x="2" y="4" width="20" height="13" rx="2" stroke="#155DFC" stroke-width="1.5"/>
                                        <path d="M8 21h8M12 17v4" stroke="#155DFC" stroke-width="1.5" stroke-linecap="round"/>
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-1 flex-col px-6 pt-6 pb-5 max-md:px-4">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h3 class="text-[20px] leading-[28px] font-medium text-[#101828]">
                                        {{ $product['name'] }}
                                    </h3>
                                    <p class="mt-1 text-[14px] leading-[20px] text-[#4A5565]">
                                        {{ $product['category'] ?: 'General Product' }}
                                    </p>
                                </div>

                                <span class="shrink-0 rounded-full px-3 py-1 text-[11px] font-semibold {{ ($product['type'] ?? 'product') === 'rent' ? 'bg-[#FFE2E2] text-[#9F0712]' : 'bg-[#DBEAFE] text-[#155DFC]' }}">
                                    {{ ($product['type'] ?? 'product') === 'rent' ? 'Rent' : 'Product' }}
                                </span>
                            </div>

                            <div class="mt-4 flex flex-col gap-2 min-h-[104px]">
                                @forelse ($productFeatures as $feature)
                                    <div class="flex items-start gap-2">
                                        <div class="mt-[7px] h-[6px] w-[6px] shrink-0 rounded-full bg-[#155DFC]" aria-hidden="true"></div>
                                        <span class="text-[14px] leading-[20px] text-[#4A5565]">{{ $feature }}</span>
                                    </div>
                                @empty
                                    <p class="text-[14px] leading-[20px] text-[#4A5565]">
                                        {{ $product['short_description'] ?: 'Product details available on request.' }}
                                    </p>
                                @endforelse
                            </div>

                            <div class="mt-auto pt-4">
                                <div class="border-t border-[#E5E7EB] pt-6">
                                    <div class="grid min-h-[56px] grid-cols-[minmax(0,1fr)_auto] items-start gap-4">
                                        @if ($isRentalProduct)
                                            <div>
                                                <p class="text-[14px] leading-[20px] text-[#4A5565]">Rent Price</p>
                                                <p class="text-[24px] leading-[32px] font-bold text-[#E7000B] max-sm:text-[22px]">
                                                    @if (!empty($product['rent_price']))
                                                        ₹{{ number_format($product['rent_price'], 0) }} per {{ $billingLabel }}
                                                    @else
                                                        On request
                                                    @endif
                                                </p>
                                            </div>

                                            <div class="shrink-0 text-right">
                                                <p class="text-[14px] leading-[20px] text-[#4A5565]">Purchase Price</p>
                                                <p class="flex flex-wrap items-center gap-2 text-[20px] leading-[28px] font-bold text-[#101828]">
                                                    @if (!empty($product['price']))
                                                        <span>₹{{ number_format($product['price'], 0) }}</span> <span class="whitespace-nowrap text-sm font-semibold leading-none">+ GST</span>
                                                    @else
                                                        On request
                                                    @endif
                                                </p>
                                            </div>
                                        @else
                                            <div>
                                                <p class="text-[14px] leading-[20px] text-[#4A5565]">Purchase Price</p>
                                                <p class="flex flex-wrap items-center gap-2 text-[24px] leading-[32px] font-bold text-[#101828]">
                                                    @if (!empty($product['price']))
                                                        <span>₹{{ number_format($product['price'], 0) }}</span> <span class="whitespace-nowrap text-sm font-semibold leading-none">+ GST</span>
                                                    @else
                                                        On request
                                                    @endif
                                                </p>
                                            </div>

                                            @if (!empty($product['rent_price']))
                                                <div class="shrink-0 text-right">
                                                    <p class="text-[14px] leading-[20px] text-[#4A5565]">Rent Price</p>
                                                    <p class="text-[20px] leading-[28px] font-bold text-[#E7000B]">
                                                        ₹{{ number_format($product['rent_price'], 0) }} per {{ $billingLabel }}
                                                    </p>
                                                </div>
                                            @endif
                                        @endif
                                    </div>

                                <div class="mt-4 grid grid-cols-[minmax(0,1fr)_54px_54px] items-center gap-2 max-md:grid-cols-1">
                                    @if ($needsSoftwareLeadForm)
                                        <button
                                            type="button"
                                            class="js-software-license-lead h-[42px] min-w-0 bg-[#155DFC] rounded-[14px] flex items-center justify-center text-white text-[14px] font-medium"
                                            data-target-url="{{ $detailUrl }}"
                                            data-product-name="{{ $product['name'] }}"
                                            data-product-slug="{{ $product['slug'] }}"
                                            data-response-type="{{ $softwareLeadResponseType }}"
                                        >
                                            View Details
                                        </button>
                                    @else
                                        <a
                                            href="{{ $detailUrl }}"
                                            class="h-[42px] min-w-0 bg-[#155DFC] rounded-[14px] flex items-center justify-center text-white text-[14px] font-medium"
                                        >
                                            View Details
                                        </a>
                                    @endif

                                    <button
                                        type="button"
                                        class="js-product-share h-[42px] w-[54px] border-[2px] border-[#D1D5DC] rounded-[14px] flex items-center justify-center text-[#155DFC] transition hover:bg-[#EFF6FF] max-md:w-full"
                                        data-share-title="{{ $product['name'] }}"
                                        data-share-url="{{ $detailUrl }}"
                                        aria-label="Share {{ $product['name'] }}"
                                    >
                                        <svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M8.7 10.7 15.3 7M8.7 13.3l6.6 3.7M7 15.5a3.5 3.5 0 1 1 0-7 3.5 3.5 0 0 1 0 7Zm10-7a3.5 3.5 0 1 1 0-7 3.5 3.5 0 0 1 0 7Zm0 14a3.5 3.5 0 1 1 0-7 3.5 3.5 0 0 1 0 7Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </button>

                                    <a
                                        href="{{ route('contact.alt') }}"
                                        class="h-[42px] w-[54px] border-[2px] border-[#D1D5DC] rounded-[14px] flex items-center justify-center max-md:w-full"
                                        aria-label="Enquire about {{ $product['name'] }}"
                                    >
                                        <img src="{{ asset('icons/carticon.svg') }}" class="w-[18px] h-[18px]" alt="" loading="lazy" decoding="async">
                                    </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @if ($hasSoftwareLeadProducts)
        <div id="softwareLicenseLeadModal" class="fixed inset-0 z-[90] hidden items-center justify-center bg-black/50 px-4 py-6">
            <div class="w-full max-w-[420px] rounded-[8px] bg-white shadow-[0_24px_60px_rgba(15,23,42,0.22)]" style="max-height: calc(100dvh - 3rem); overflow-y: auto;">
                <div class="flex items-start justify-between gap-4 border-b border-[#E5E7EB] px-5 py-4">
                    <div>
                        <h2 id="softwareLicenseLeadTitle" class="text-[18px] font-semibold leading-[26px] text-[#101828]">View Details</h2>
                        <p id="softwareLicenseLeadSubtitle" class="mt-1 text-[13px] leading-[20px] text-[#4A5565]">Enter your details to continue.</p>
                    </div>
                    <button type="button" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-[#E5E7EB] text-[#4A5565] transition hover:bg-[#F9FAFB]" data-software-license-close aria-label="Close form">
                        <span class="text-[22px] leading-none">&times;</span>
                    </button>
                </div>

                <form id="softwareLicenseLeadForm" method="POST" action="{{ route('lead.capture.store') }}" class="flex flex-col gap-4 p-5">
                    @csrf
                    <input id="softwareLicenseRedirect" type="hidden" name="redirect_to" value="{{ $errors->softwareLeadCapture->any() ? old('redirect_to') : '' }}">
                    <input id="softwareLicenseResponseType" type="hidden" name="response_type" value="{{ $errors->softwareLeadCapture->any() ? old('response_type') : '' }}">
                    <input id="softwareLicenseProductName" type="hidden" name="product_name" value="{{ $errors->softwareLeadCapture->any() ? old('product_name') : '' }}">
                    <input id="softwareLicenseProductSlug" type="hidden" name="product_slug" value="{{ $errors->softwareLeadCapture->any() ? old('product_slug') : '' }}">

                    <div>
                        <label for="softwareLicenseName" class="mb-1.5 block text-[13px] font-medium text-[#364153]">Customer Name</label>
                        <input id="softwareLicenseName" name="name" value="{{ $errors->softwareLeadCapture->any() ? old('name') : '' }}" class="h-11 w-full rounded-[8px] border border-[#D1D5DC] px-3 text-[14px] outline-none transition focus:border-[#155DFC] focus:ring-2 focus:ring-[#155DFC]/15" required>
                    </div>

                    <div>
                        <label for="softwareLicenseMobile" class="mb-1.5 block text-[13px] font-medium text-[#364153]">Phone Number</label>
                        <input id="softwareLicenseMobile" name="mobile" value="{{ $errors->softwareLeadCapture->any() ? old('mobile') : '' }}" inputmode="tel" class="h-11 w-full rounded-[8px] border border-[#D1D5DC] px-3 text-[14px] outline-none transition focus:border-[#155DFC] focus:ring-2 focus:ring-[#155DFC]/15" required>
                    </div>

                    <div>
                        <label for="softwareLicenseEmail" class="mb-1.5 block text-[13px] font-medium text-[#364153]">Email</label>
                        <input id="softwareLicenseEmail" name="email" value="{{ $errors->softwareLeadCapture->any() ? old('email') : '' }}" type="email" class="h-11 w-full rounded-[8px] border border-[#D1D5DC] px-3 text-[14px] outline-none transition focus:border-[#155DFC] focus:ring-2 focus:ring-[#155DFC]/15" required>
                    </div>

                    <div>
                        <label for="softwareLicenseLocation" class="mb-1.5 block text-[13px] font-medium text-[#364153]">Location</label>
                        <input id="softwareLicenseLocation" name="location" value="{{ $errors->softwareLeadCapture->any() ? old('location') : '' }}" class="h-11 w-full rounded-[8px] border border-[#D1D5DC] px-3 text-[14px] outline-none transition focus:border-[#155DFC] focus:ring-2 focus:ring-[#155DFC]/15" required>
                    </div>

                    @foreach ($errors->softwareLeadCapture->getMessages() as $field => $messages)
                        @if ($field !== 'g-recaptcha-response')
                            <p role="alert" class="text-sm text-red-600">{{ $messages[0] }}</p>
                        @endif
                    @endforeach
                    @include('components.enquiry-captcha', ['captchaErrorBag' => 'softwareLeadCapture'])
                    <button type="submit" class="mt-1 h-11 rounded-[8px] bg-[#155DFC] text-[14px] font-semibold text-white transition hover:bg-[#E7000B]">
                        Submit
                    </button>
                </form>

                <div id="softwareLicenseSuccess" class="hidden p-5 text-center">
                    <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-[#DBEAFE] text-[#155DFC]">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <h3 class="text-[20px] font-semibold leading-[28px] text-[#101828]">Our team will contact you soon.</h3>
                    <button type="button" class="mt-5 h-11 w-full rounded-[8px] bg-[#155DFC] text-[14px] font-semibold text-white transition hover:bg-[#E7000B]" data-software-license-close>
                        Close
                    </button>
                </div>
            </div>
        </div>

        <script>
            (() => {
                if (window.softwareLicenseLeadReady) return;
                window.softwareLicenseLeadReady = true;

                const modal = document.getElementById('softwareLicenseLeadModal');
                const form = document.getElementById('softwareLicenseLeadForm');
                const success = document.getElementById('softwareLicenseSuccess');
                const title = document.getElementById('softwareLicenseLeadTitle');
                const subtitle = document.getElementById('softwareLicenseLeadSubtitle');
                const redirectInput = document.getElementById('softwareLicenseRedirect');
                const responseInput = document.getElementById('softwareLicenseResponseType');
                const productNameInput = document.getElementById('softwareLicenseProductName');
                const productSlugInput = document.getElementById('softwareLicenseProductSlug');

                if (!modal || !form || !success || !redirectInput || !responseInput || !productNameInput || !productSlugInput) return;

                const openModal = () => {
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                    document.body.classList.add('overflow-hidden');
                    window.renderEnquiryRecaptchaWidgets?.(modal);
                };

                const closeModal = () => {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                    document.body.classList.remove('overflow-hidden');
                };

                const showForm = (link) => {
                    const productName = link.dataset.productName || 'Product';

                    form.classList.remove('hidden');
                    success.classList.add('hidden');
                    redirectInput.value = link.dataset.responseType === 'redirect' ? (link.dataset.targetUrl || link.href) : '';
                    responseInput.value = link.dataset.responseType || 'message';
                    productNameInput.value = productName;
                    productSlugInput.value = link.dataset.productSlug || '';

                    if (title) title.textContent = productName;
                    if (subtitle) subtitle.textContent = 'Enter your details to continue.';

                    openModal();
                };

                const showSuccess = () => {
                    form.classList.add('hidden');
                    success.classList.remove('hidden');
                    if (title) title.textContent = 'Thank you';
                    if (subtitle) subtitle.textContent = '';
                    openModal();
                };

                document.addEventListener('click', (event) => {
                    const link = event.target.closest('.js-software-license-lead');
                    if (!link) return;

                    event.preventDefault();
                    event.stopPropagation();
                    showForm(link);
                });

                modal.querySelectorAll('[data-software-license-close]').forEach((button) => {
                    button.addEventListener('click', closeModal);
                });

                modal.addEventListener('click', (event) => {
                    if (event.target === modal) {
                        closeModal();
                    }
                });

                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                        closeModal();
                    }
                });

                @if (session('software_license_lead_success'))
                    showSuccess();
                @elseif ($errors->softwareLeadCapture->any())
                    if (title && productNameInput.value) title.textContent = productNameInput.value;
                    openModal();
                @endif
            })();
        </script>
    @endif

    <script>
        (() => {
            if (window.productShareReady) return;
            window.productShareReady = true;

            const copyToClipboard = async (text) => {
                if (navigator.clipboard && window.isSecureContext) {
                    await navigator.clipboard.writeText(text);
                    return;
                }

                const input = document.createElement('textarea');
                input.value = text;
                input.setAttribute('readonly', '');
                input.style.position = 'fixed';
                input.style.top = '-9999px';
                document.body.appendChild(input);
                input.select();
                document.execCommand('copy');
                input.remove();
            };

            document.addEventListener('click', async (event) => {
                const button = event.target.closest('.js-product-share');

                if (!button) return;

                const title = button.dataset.shareTitle || document.title;
                const url = button.dataset.shareUrl || window.location.href;
                const originalLabel = button.getAttribute('aria-label');

                try {
                    if (navigator.share) {
                        await navigator.share({ title, text: title, url });
                        return;
                    }

                    await copyToClipboard(url);
                    button.setAttribute('aria-label', 'Product link copied');
                    button.classList.add('bg-[#EFF6FF]');
                    window.setTimeout(() => {
                        button.setAttribute('aria-label', originalLabel || 'Share product');
                        button.classList.remove('bg-[#EFF6FF]');
                    }, 1600);
                } catch (error) {
                    if (error.name !== 'AbortError') {
                        await copyToClipboard(url);
                    }
                }
            });
        })();
    </script>
@endif
