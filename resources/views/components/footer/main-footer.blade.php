@php
    $marginTop = $marginTop ?? 'mt-[92px]';
    $brandDescriptionClass = $brandDescriptionClass ?? 'w-full max-w-[420px] text-[14px] leading-[22.75px] text-[#4A5565]';
    $footerGridClass = $footerGridClass ?? 'grid w-full grid-cols-1 gap-8 md:grid-cols-2 xl:grid-cols-[1.15fr_1fr_1fr_1fr] xl:gap-10';
    $chatButtonClass = $chatButtonClass ?? 'fixed right-4 bottom-4 z-50 w-[48px] h-[48px] rounded-full bg-[#E7000B] flex items-center justify-center shadow-[0_0_20px_rgba(37,99,235,0.6)]';
    $chatIconClass = $chatIconClass ?? 'w-[21px] h-[21px]';
@endphp

<div
    class="relative left-1/2 w-screen -translate-x-1/2 {{ $marginTop }} bg-[#F9FAFB] flex justify-center">

    <div class="w-full max-w-[1440px] px-4 sm:px-6 lg:px-[56px] py-10 sm:py-14 lg:py-[64px] flex flex-col">
        <div
            class="{{ $footerGridClass }}">

            <div class="flex w-full min-w-0 flex-col gap-[24px]">
                <a href="{{ route('home') }}" class="flex h-[72px] w-[189px] items-center" aria-label="Go to home" style="transform:none!important;transition:none!important;animation:none!important;filter:none!important;opacity:1!important;">
                    <img src="{{ asset('icons/footerlogo1.png') }}" alt="Logo" class="pointer-events-none h-full w-full object-contain" style="transform:none!important;transition:none!important;animation:none!important;filter:none!important;opacity:1!important;">
                </a>

                <p class="{{ $brandDescriptionClass }}">
                    Transforming spaces with smart, cloud-powered<br class="hidden sm:block">
                    digital signage solutions for every industry.
                </p>
            </div>

            <div class="flex w-full min-w-0 flex-col gap-[16px]">
                <a href="{{ route('products.index-d') }}" class="text-[14px] leading-[20px] text-[#4A5565] transition hover:text-[#E7000B]">Retail & Malls</a>
                <a href="{{ route('industries') }}" class="text-[14px] leading-[20px] text-[#4A5565] transition hover:text-[#E7000B]">Healthcare</a>
                <a href="{{ route('industries') }}" class="text-[14px] leading-[20px] text-[#4A5565] transition hover:text-[#E7000B]">Restaurants & Hotel</a>
                <a href="{{ route('industries') }}" class="text-[14px] leading-[20px] text-[#4A5565] transition hover:text-[#E7000B]">Corporate Offices</a>
                <a href="{{ route('industries') }}" class="text-[14px] leading-[20px] text-[#4A5565] transition hover:text-[#E7000B]">Transit & Airports</a>
                <a href="{{ route('industries') }}" class="text-[14px] leading-[20px] text-[#4A5565] transition hover:text-[#E7000B]">Education</a>
            </div>

            <div class="flex w-full min-w-0 flex-col gap-[16px]">
                <a href="{{ route('about') }}" class="text-[14px] leading-[20px] text-[#4A5565] transition hover:text-[#E7000B]">About Us</a>
                <a href="{{ route('services') }}" class="text-[14px] leading-[20px] text-[#4A5565] transition hover:text-[#E7000B]">Our Services</a>
                <a href="{{ route('signage') }}" class="text-[14px] leading-[20px] text-[#4A5565] transition hover:text-[#E7000B]">Franchise Program</a>
                <a href="{{ route('blog.index') }}" class="text-[14px] leading-[20px] text-[#4A5565] transition hover:text-[#E7000B]">Blog</a>
                <a href="{{ route('faq') }}" class="text-[14px] leading-[20px] text-[#4A5565] transition hover:text-[#E7000B]">FAQ</a>
                <a href="{{ route('contact.alt') }}" class="text-[14px] leading-[20px] text-[#4A5565] transition hover:text-[#E7000B]">Contact</a>
            </div>

            <div class="flex w-full min-w-0 flex-col gap-[16px]">
                <a href="mailto:info@thelocads.com" class="text-[14px] leading-[20px] text-[#4A5565] transition hover:text-[#E7000B]">
                    info@thelocads.com
                </a>

                <a href="tel:+919911916600" class="text-[14px] leading-[20px] text-[#4A5565] transition hover:text-[#E7000B]">
                    +91 9911916600
                </a>

                <p class="text-[14px] leading-[20px] text-[#4A5565] w-full max-w-[260px]">
                    Noida Uttar Pardesh, India
                </p>
            </div>
        </div>

        <div
            class="w-full min-h-[49px] flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pt-[24px] sm:pt-[32px] mt-[24px]">
            <p class="text-[12px] leading-[16px] text-[#6A7282]">
                &copy; 2026 TheLocads Solutions. All rights reserved.
            </p>

            <div class="flex flex-wrap gap-[24px] text-[12px] text-[#6A7282]">
                <a href="{{ route('privacy.policy') }}" class="transition hover:text-[#E7000B]">Privacy Policy</a>
                <a href="{{ route('terms.service') }}" class="transition hover:text-[#E7000B]">Terms of Service</a>
            </div>
        </div>
    </div>
</div>

<a href="https://wa.me/919911916600"
    class="{{ $chatButtonClass }}"
    aria-label="Chat on WhatsApp"
    target="_blank"
    rel="noopener noreferrer">
    <img src="{{ asset('icons/logoicon.svg') }}" alt="Chat support" class="{{ $chatIconClass }}">
</a>

@include('components.lead-capture-popup')
