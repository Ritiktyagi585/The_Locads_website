<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @yield('preload')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .page-sections > section {
            padding-bottom: 3rem;
        }

        .page-sections > div.border-b {
            border-bottom-width: 0 !important;
        }

        .site-logo-link,
        .site-logo-link:hover,
        .site-logo-link img,
        .site-logo-link img:hover {
            animation: none !important;
            bottom: auto !important;
            margin-bottom: 0 !important;
            margin-top: 0 !important;
            position: relative !important;
            top: auto !important;
            transform: none !important;
            transition: none !important;
        }

        @media (min-width: 1024px) {
            .page-sections > section {
                padding-bottom: 4rem;
            }

        }

        @media (max-width: 767px) {
            .page-sections {
                max-width: 100vw;
            }

            .page-sections > section {
                width: 100% !important;
                left: auto !important;
                right: auto !important;
                margin-left: 0 !important;
                margin-right: 0 !important;
                min-height: auto !important;
                padding-bottom: 2rem;
                overflow-x: clip;
            }

            .home-hero-section,
            .home-hero-copy,
            .home-hero-heading,
            .home-hero-description,
            .home-hero-actions {
                min-height: auto !important;
            }

            .home-hero-heading h1 {
                font-size: 38px !important;
                line-height: 46px !important;
                letter-spacing: 0 !important;
            }

            .home-hero-description p {
                font-size: 18px !important;
                line-height: 29px !important;
            }

            .home-hero-actions a {
                width: 100% !important;
                max-width: 260px;
            }

            .home-case-study-card {
                min-height: auto !important;
            }

            .home-case-study-card > img {
                position: absolute;
                inset: 0;
            }

            .home-case-study-content {
                position: relative !important;
                inset: auto !important;
                height: auto !important;
                max-width: none !important;
                padding: 32px 24px;
                display: flex;
                flex-direction: column;
                gap: 24px;
            }

            .home-case-study-content > div {
                position: static !important;
                inset: auto !important;
                width: 100% !important;
                min-height: auto !important;
                margin: 0 !important;
            }

            .home-case-study-badge {
                width: fit-content !important;
            }

            .home-case-study-stats {
                gap: 18px 24px !important;
            }

            .home-case-study-stat {
                width: calc(50% - 12px) !important;
            }

            .home-service-dashboard-card {
                max-height: none !important;
                overflow: visible;
            }

            .home-feature-card {
                max-width: 100% !important;
                height: auto !important;
                min-height: 132px;
                padding: 20px;
                display: grid;
                grid-template-columns: 56px minmax(0, 1fr);
                column-gap: 16px;
                row-gap: 6px;
                align-items: start;
            }

            .home-feature-card > div {
                position: static !important;
                inset: auto !important;
                width: auto !important;
                height: auto !important;
            }

            .home-feature-card > div:first-child {
                width: 56px !important;
                height: 56px !important;
                grid-row: 1 / 3;
            }

            .home-feature-card h3 {
                font-size: 18px !important;
                line-height: 24px !important;
            }

            .home-feature-card p {
                line-height: 22px !important;
            }

            .page-sections [class*="w-[307.33px]"],
            .page-sections [class*="w-[312.66px]"],
            .page-sections [class*="w-[205px]"],
            .page-sections [class*="w-[216px]"] {
                width: auto !important;
                max-width: 100%;
            }

            .page-sections [class*="ml-[33px]"] {
                margin-left: 24px !important;
                margin-right: 24px !important;
            }

            .page-sections [class*="px-[32px]"] {
                padding-left: 24px !important;
                padding-right: 24px !important;
            }
        }
    </style>
    @yield('styles')
    @hasSection('seo')
        @yield('seo')
    @else
        @include('components.seo.seo-meta', [
            'title' => 'Digital Signage Displays & Smart Display Solutions | TheLocads',
            'description' => 'TheLocads provides smart digital signage displays, commercial screens, cloud-based CMS, indoor & outdoor signage solutions for businesses, retail stores, healthcare, and corporate spaces.',
            'keywords' => 'digital signage displays, smart display solutions, commercial digital signage, signage CMS, indoor LED displays, cloud signage software, TheLocads'
        ])
    @endif

<!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '888836803916594');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=888836803916594&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-9QJF8YG3HY"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-9QJF8YG3HY');
</script>

</head>

<body class="{{ $bodyClass ?? 'bg-white flex justify-center overflow-x-hidden' }}">

    <!-- 🔷 TOP LEVEL CONTAINER -->
    <div class="page-sections w-full max-w-[1387px]">

        <!-- ================= HEADER ================= -->
        <!-- 🔷 HEADER -->
        @include('components.header.signage-header', ['currentPage' => $currentPage ?? 1])

        <!-- ================= HERO SECTION ================= -->

@yield('content')

<!-- ******** -->
@php
    $marginTop = $marginTop ?? 'mt-[92px]';
    $footerGridClass = $footerGridClass ?? 'grid w-full grid-cols-1 gap-8 md:grid-cols-2 xl:grid-cols-[1.15fr_1fr_1fr_1fr] xl:gap-10';
    $brandDescriptionClass = $brandDescriptionClass ?? 'w-full max-w-[420px] text-[14px] leading-[22.75px] text-[#4A5565]';
@endphp

<div
    class="relative left-1/2 w-screen -translate-x-1/2 {{ $marginTop }} bg-[#F9FAFB] flex justify-center">

    <div class="w-full max-w-[1440px] px-4 sm:px-6 lg:px-[56px] py-10 sm:py-14 lg:py-[64px] flex flex-col">
        <div class="{{ $footerGridClass }}">

            <div class="flex w-full min-w-0 flex-col gap-[24px]">
                <a href="{{ route('home') }}" class="site-logo-link flex h-[72px] w-[189px] items-center" aria-label="Go to home" style="transform:none!important;transition:none!important;animation:none!important;margin-top:0!important;top:auto!important;bottom:auto!important;">
                    <img src="{{ asset('icons/footerlogo1.webp') }}" alt="Logo" class="pointer-events-none h-full w-full object-contain" style="transform:none!important;transition:none!important;animation:none!important;filter:none!important;opacity:1!important;margin-top:0!important;top:auto!important;bottom:auto!important;" loading="lazy" decoding="async">
                </a>

                <p class="{{ $brandDescriptionClass }}">
                    Transforming spaces with smart, cloud-powered<br class="hidden sm:block">
                    digital signage solutions for every industry.
                </p>
            </div>

            <div class="flex w-full min-w-0 flex-col gap-[16px]">
                <a href="{{ route('products.index-d') }}" class="text-[14px] leading-[20px] text-[#4A5565] transition hover:text-[#E7000B]">Retail & Malls</a>
                <a href="{{ route('industries.healthcare') }}" class="text-[14px] leading-[20px] text-[#4A5565] transition hover:text-[#E7000B]">Healthcare</a>
                <a href="{{ route('industries') }}" class="text-[14px] leading-[20px] text-[#4A5565] transition hover:text-[#E7000B]">Restaurants & Hotel</a>
                <a href="{{ route('industries.corporate') }}" class="text-[14px] leading-[20px] text-[#4A5565] transition hover:text-[#E7000B]">Corporate Offices</a>
                <a href="{{ route('industries') }}" class="text-[14px] leading-[20px] text-[#4A5565] transition hover:text-[#E7000B]">Transit & Airports</a>
                <a href="{{ route('industries') }}" class="text-[14px] leading-[20px] text-[#4A5565] transition hover:text-[#E7000B]">Education</a>
            </div>

            <div class="flex w-full min-w-0 flex-col gap-[16px]">
                <a href="{{ route('about') }}" class="text-[14px] leading-[20px] text-[#4A5565] transition hover:text-[#E7000B]">About Us</a>
                <a href="{{ route('services') }}" class="text-[14px] leading-[20px] text-[#4A5565] transition hover:text-[#E7000B]">Our Services</a>
                <a href="{{ route('signage') }}" class="text-[14px] leading-[20px] text-[#4A5565] transition hover:text-[#E7000B]">Franchise Program</a>
                <a href="{{ route('blog.index') }}" class="text-[14px] leading-[20px] text-[#4A5565] transition hover:text-[#E7000B]">Blog</a>
                <a href="{{ route('faq') }}" class="text-[14px] leading-[20px] text-[#4A5565] transition hover:text-[#E7000B]">FAQ</a>
                <a href="{{ route('contact') }}" class="text-[14px] leading-[20px] text-[#4A5565] transition hover:text-[#E7000B]">Contact</a>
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
    class="fixed right-4 bottom-4 z-50 w-[56px] h-[56px] rounded-full bg-[#E7000B] flex items-center justify-center shadow-[0_0_20px_rgba(37,99,235,0.6)]"
    aria-label="Chat on WhatsApp"
    target="_blank"
    rel="noopener noreferrer">
    <img src="{{ asset('icons/logoicon.svg') }}" alt="Chat support" class="w-[24px] h-[24px]" loading="lazy" decoding="async">
</a>

@include('components.lead-capture-popup')


</body>

</html>
