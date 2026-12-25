@extends('layouts.app', ['currentPage' => 1, 'bodyClass' => 'bg-white flex justify-center overflow-x-hidden', 'marginTop' => 'mt-0'])

@section('preload')
    <link rel="preload" as="image" href="{{ asset('icons/home1img.webp') }}" type="image/webp" fetchpriority="high">
@endsection

@section('styles')
    <style>
        .page-sections > section {
            padding-bottom: 3rem;
        }

        .page-sections > section + section {
            margin-top: 0;
        }

        .page-sections > div.border-b {
            border-bottom-width: 0 !important;
        }

        @media (min-width: 1024px) {
            .page-sections > section {
                padding-bottom: 4rem;
            }

            .page-sections > section + section {
                margin-top: 0;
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
@endsection

@section('seo')
@include('components.seo.seo-meta', [

    'title' => 'Digital Signage Displays & Smart Display Solutions | TheLocads',

    'description' => 'TheLocads provides smart digital signage displays, commercial screens, cloud-based CMS, indoor & outdoor signage solutions for businesses, retail stores, healthcare, and corporate spaces.',

    'keywords' => 'digital signage displays, smart display solutions, commercial digital signage, signage CMS, indoor LED displays, cloud signage software, TheLocads',

    'author' => 'TheLocads',

    'robots' => 'index, follow',

    'canonical' => url()->current(),

    'og_title' => 'Digital Signage Displays & Smart Display Solutions | TheLocads',

    'og_description' => 'TheLocads provides smart digital signage displays, commercial screens, cloud-based CMS, indoor & outdoor signage solutions for businesses, retail stores, healthcare, and corporate spaces.',

    'og_image' => asset('icons/og-image.jpg'),

    'og_url' => url()->current(),

    'og_type' => 'website',

    'twitter_card' => 'summary_large_image',

    'twitter_title' => 'Digital Signage Displays & Smart Display Solutions | TheLocads',

    'twitter_description' => 'TheLocads provides smart digital signage displays, commercial screens, cloud-based CMS, indoor & outdoor signage solutions for businesses, retail stores, healthcare, and corporate spaces.',

    'twitter_image' => asset('icons/og-image.jpg')

])
@endsection

@section('content')

    <!-- 🔷 TOP LEVEL CONTAINER -->

        <!-- ================= HEADER ================= -->
        <!-- 🔷 HEADER -->

        <!-- ================= HERO SECTION ================= -->
        <section class="home-hero-section w-full min-h-[auto] lg:h-[821.7px] lg:min-h-[821.7px] bg-white flex flex-col lg:flex-row relative">

            <!-- OUTER WRAPPER (matches left: 53.5px) -->
            <div class="w-full max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-[48px] mt-8 sm:mt-12 lg:mt-[86.09px] flex justify-between relative">

                <!-- INNER WRAPPER (1184px exact) -->
                <div class="w-full max-w-[1184px] mx-auto flex flex-col lg:flex-row justify-between items-center lg:items-start gap-10 lg:gap-0">

                    <!-- LEFT CONTENT (First Div) -->
                    <div class="home-hero-copy w-full max-w-[464px] lg:mr-[39.5px] min-h-[auto] lg:min-h-[649.5px] flex flex-col">

                        <!-- ✅ BADGE (exact size + border + color) -->
                        <div class="w-[249.61px] h-[38px] rounded-full bg-[#EFF6FF] border border-[#BEDBFF] 
            flex items-center gap-[8px] pl-[16px]">

                            <!-- DOT -->
                            <div class="w-[6px] h-[6px] bg-[#1447E6] rounded-full"></div>

                            <!-- TEXT -->
                            <span class="text-[14px] leading-[20px] font-medium text-[#1447E6]">
                                Next-Gen Display Technology
                            </span>

                        </div>

                        <!-- ✅ HEADING BLOCK -->
                        <div class="home-hero-heading w-full max-w-[464px] min-h-[auto] lg:min-h-[360px] mt-6 lg:mt-[32px] flex flex-col">

                            <!-- Top Text -->
                            <h1 class="text-[42px] leading-[52px] sm:text-[56px] sm:leading-[68px] lg:text-[72px] lg:leading-[90px] font-medium text-[#101828] tracking-[-1.8px]">
                                Transform Spaces with
                            </h1>

                            <!-- Gradient Text -->
                            <h1 class="text-[42px] leading-[52px] sm:text-[56px] sm:leading-[68px] lg:text-[72px] lg:leading-[90px] font-medium tracking-[-1.8px] bg-clip-text text-transparent"
                                style="background-image: linear-gradient(90deg, #E7000B 0%, #155DFC 100%); background-size: 116% 100%; background-position: left center;">
                                Smart Digital Signage
                            </h1>

                        </div>

                        <!-- ✅ PARAGRAPH BLOCK -->
                        <div class="home-hero-description w-full max-w-[464px] min-h-[auto] lg:min-h-[97.5px] mt-5 lg:mt-[24px]">
                            <p class="text-[20px] leading-[32.5px] text-[#364153] font-normal">
                                Empowering brands through innovative digital signage, impactful advertising, strategic content solutions, and trusted partnerships across diverse industries.

                            </p>
                        </div> 

                        <!-- ✅ BUTTON GROUP -->
                        <div class="home-hero-actions w-full max-w-[464px] min-h-[auto] lg:min-h-[58px] flex flex-col sm:flex-row gap-[16px] mt-7 lg:mt-[40px]">

                            <!-- Primary Button -->
                            <a href="{{ route('contact.alt') }}" class="w-[191.23px] h-[56px] rounded-full bg-[#E7000B] text-white text-sm font-medium transition hover:bg-[#155DFC]
                   shadow-[0_4px_6px_-4px_rgba(0,0,0,0.1),0_10px_15px_-3px_rgba(0,0,0,0.1)] flex items-center justify-center">
                                Book a Demo ➜
                            </a>

                            <!-- Secondary Button -->
                            <a href="{{ route('services') }}" class="w-[198.74px] h-[58px] rounded-full border border-[#D1D5DC] 
                   px-[32px] py-[16px] text-sm font-medium text-black bg-white transition hover:border-[#E7000B] hover:bg-[#E7000B] hover:text-white flex items-center justify-center">
                                Explore Solutions
                            </a>

                        </div>

                    </div>

                    <!-- RIGHT IMAGE (matches 681px × 454px, radius 24px, left 503.5px) -->
                    <div class="w-full max-w-[681px] h-[320px] sm:h-[400px] lg:h-[454px] lg:w-[681px] lg:min-w-[681px] lg:max-w-[681px] lg:mt-[96px] rounded-[24px] overflow-hidden shadow-[0_28px_55px_rgba(15,23,42,0.20),0_0_60px_rgba(147,197,253,0.26),0_0_90px_rgba(216,180,254,0.18)]">
                        <img src="{{ asset('icons/home1img.webp') }}" class="w-full h-full object-cover" alt="Smart Digital Signage Display Solutions by TheLocads"  loading="eager" fetchpriority="high" decoding="async" />
                    </div>

                </div>

            </div>

            <!-- DASHBOARD LINK INDICATOR -->
            <!-- <a
                href="{{ route('login') }}"
                aria-label="Login to dashboard"
                class="flex self-center mt-[16px] mb-[8px] h-[34px] w-[20px] rounded-full border-[2px] border-[#99A1AF] items-start justify-center px-[6px] pt-[7px] transition hover:border-[#155DFC] hover:bg-[#EFF6FF] lg:absolute lg:left-[681.5px] lg:top-[751.65px] lg:mt-0">

                 INNER DOT -->
                <!-- <div class="w-[4px] h-[4px] bg-[#155DFC] rounded-full"></div>

            </a> --> 

        </section>

        <!-- ================= SECOND SECTION ================= -->
        <section class="w-screen relative left-1/2 right-1/2 -ml-[50vw] -mr-[50vw] min-h-[686.25px] overflow-hidden bg-[#F9FAFB] flex">
            <div class="pointer-events-none absolute right-0 top-0 h-[520px] w-[58%] bg-[linear-gradient(90deg,rgba(249,250,251,0)_0%,rgba(221,233,255,0.36)_34%,rgba(221,233,255,0.60)_72%,rgba(221,233,255,0.60)_100%)]" style="-webkit-mask-image: linear-gradient(180deg, #000 0%, #000 72%, transparent 100%); mask-image: linear-gradient(180deg, #000 0%, #000 72%, transparent 100%);"></div>

            <!-- OUTER WRAPPER -->
            <div class="relative w-full max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-[48px] mt-16 lg:mt-[96px]">

                <!-- INNER WRAPPER -->
                <div class="w-full max-w-[1184px] mx-auto">

                    <!-- HEADING BLOCK -->
                    <div class="w-full max-w-[768px] mx-auto flex flex-col gap-[20px]">

                        <!-- HEADING -->
                        <div class="w-full min-h-[96px] flex items-center justify-center">
                            <h2 class="text-[36px] leading-[40px] sm:text-[42px] sm:leading-[44px] lg:text-[48px] lg:leading-[48px] font-medium text-[#101828] text-center">
                                Engineered for Scale & <div>Reliability</div>
                            </h2>
                        </div>

                        <!-- PARAGRAPH -->
                        <div class="w-full min-h-[56px] flex items-center justify-center">
                            <p class="text-[18px] leading-[28px] text-[#364153] text-center">
                                Our comprehensive ecosystem combines cutting-edge hardware
                                with intelligent cloud software.
                            </p>
                        </div>

                    </div>

                    <!-- CARDS WRAPPER -->
                    <div class="w-full max-w-[1184px] min-h-[254.25px] mt-[48px] lg:mt-[64px] grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-[24px]">

                        <!-- CARD 1 -->
                        <div class="home-feature-card w-full max-w-[278px] mx-auto h-[254.25px] bg-white rounded-[16px] border border-[#E5E7EB] 
            shadow-[0_2px_4px_-2px_rgba(0,0,0,0.1),0_4px_6px_-1px_rgba(0,0,0,0.1)] 
            relative">

                            <!-- ICON -->
                            <div class="absolute top-[33px] left-[33px] w-[56px] h-[56px] 
              rounded-[14px] border border-[#BEDBFF] bg-[#DBEAFE] 
              flex items-center justify-center">

                                <!-- Replace with your icon -->
                                <span class="text-blue-600 text-[20px]"> <img src="{{ asset('icons/24.svg') }}" alt="24/7 NOC Support Icon" loading="lazy" decoding="async"></span>

                            </div>

                            <!-- HEADING -->
                            <div class="absolute top-[113px] left-[33px] w-[212px] h-[28px] flex items-center">
                                <h3 class="text-[20px] leading-[28px] font-bold text-[#101828]">
                                    24/7 NOC Support
                                </h3>
                            </div>

                            <!-- PARAGRAPH -->
                            <div class="absolute top-[153px] left-[33px] w-[212px]">
                                <p class="text-[14px] leading-[22.75px] text-[#4A5565]">
                                    Network Operations Center monitoring your screens around the clock.
                                </p>
                            </div>

                        </div>

                        <!-- CARD 2 -->
                        <div class="home-feature-card w-full max-w-[278px] mx-auto h-[254.25px] bg-white rounded-[16px] border border-[#E5E7EB] 
            shadow-[0_2px_4px_-2px_rgba(0,0,0,0.1),0_4px_6px_-1px_rgba(0,0,0,0.1)] 
            relative">

                            <!-- ICON -->
                            <div class="absolute top-[33px] left-[33px] w-[56px] h-[56px] 
              rounded-[14px] border border-[#BEDBFF] bg-[#DBEAFE] 
              flex items-center justify-center">

                                <!-- Replace with your icon -->
                                <span class="text-blue-600 text-[20px]"> 
                                        <img src="{{ asset('icons/cloud.svg') }}" alt="Cloud CMS Icon" loading="lazy" decoding="async"></span>

                            </div>

                            <!-- HEADING -->
                            <div class="absolute top-[113px] left-[33px] w-[212px] h-[28px] flex items-center">
                                <h3 class="text-[20px] leading-[28px] font-bold text-[#101828]">
                                    Cloud CMS
                                </h3>
                            </div>

                            <!-- PARAGRAPH -->
                            <div class="absolute top-[153px] left-[33px] w-[212px]">
                                <p class="text-[14px] leading-[22.75px] text-[#4A5565]">
                                    Manage content from anywhere. Schedule, deploy, and monitor easily.
                                </p>
                            </div>

                        </div>

                        <!-- CARD 3 -->
                        <div class="home-feature-card w-full max-w-[278px] mx-auto h-[254.25px] bg-white rounded-[16px] border border-[#E5E7EB] 
            shadow-[0_2px_4px_-2px_rgba(0,0,0,0.1),0_4px_6px_-1px_rgba(0,0,0,0.1)] 
            relative">

                            <!-- ICON -->
                            <div class="absolute top-[33px] left-[33px] w-[56px] h-[56px] 
              rounded-[14px] border border-[#BEDBFF] bg-[#DBEAFE] 
              flex items-center justify-center">

                                <!-- Replace with your icon -->
                                <span class="text-blue-600 text-[20px]"> 
                                    <img src="{{ asset('icons/real.svg') }}" alt="Real Time Updates Icon" loading="lazy" decoding="async"></span>

                            </div>

                            <!-- HEADING -->
                            <div class="absolute top-[113px] left-[33px] w-[212px] h-[28px] flex items-center">
                                <h3 class="text-[20px] leading-[28px] font-bold text-[#101828]">
                                    Real-time Updates
                                </h3>
                            </div>

                            <!-- PARAGRAPH -->
                            <div class="absolute top-[153px] left-[33px] w-[212px]">
                                <p class="text-[14px] leading-[22.75px] text-[#4A5565]">
                                    Push critical information across thousands of screens instantly.
                                </p>
                            </div>

                        </div>

                        <!-- CARD 4 -->
                        <div class="home-feature-card w-full max-w-[278px] mx-auto h-[254.25px] bg-white rounded-[16px] border border-[#E5E7EB] 
            shadow-[0_2px_4px_-2px_rgba(0,0,0,0.1),0_4px_6px_-1px_rgba(0,0,0,0.1)] 
            relative">

                            <!-- ICON -->
                            <div class="absolute top-[33px] left-[33px] w-[56px] h-[56px] 
              rounded-[14px] border border-[#BEDBFF] bg-[#DBEAFE] 
              flex items-center justify-center">

                                <!-- Replace with your icon -->
                                <span class="text-blue-600 text-[20px]"> 
                                    <img src="{{ asset('icons/analytics.svg') }}" alt="Analytics and ROI Icon" loading="lazy" decoding="async"></span>

                            </div>

                            <!-- HEADING -->
                            <div class="absolute top-[113px] left-[33px] w-[212px] h-[28px] flex items-center">
                                <h3 class="text-[20px] leading-[28px] font-bold text-[#101828]">
                                    Analytics & ROI
                                </h3>
                            </div>

                            <!-- PARAGRAPH -->
                            <div class="absolute top-[153px] left-[33px] w-[212px]">
                                <p class="text-[14px] leading-[22.75px] text-[#4A5565]">
                                    Track viewer engagement and optimize your digital strategy.
                                </p>
                            </div>

                        </div>

                    </div>

                </div>
            </div>

        </section>


        <!-- ********** -->
        <section class="w-full max-w-[1387px] h-[864px] bg-white flex mx-auto">

            <!-- OUTER WRAPPER -->
            <div class="w-full max-w-[1387px] pt-16 lg:pt-[96px] px-4 sm:px-6 lg:px-[101.5px] mx-auto flex flex-col gap-[48px] lg:gap-[64px]">

                <!-- ================= TOP ROW ================= -->
                <div class="w-full max-w-[1184px] min-h-[176px] mx-auto flex flex-col lg:flex-row justify-between items-center lg:items-start gap-6 lg:gap-10">

                    <!-- LEFT CONTENT -->
                    <div class="w-full max-w-[672px] flex flex-col gap-[24px]">

                        <!-- HEADING -->
                        <h2 class="text-[36px] leading-[40px] sm:text-[42px] sm:leading-[44px] lg:text-[48px] lg:leading-[48px] font-bold text-[#101828]">
                            Commercial-Grade <br /> Hardware
                        </h2>

                        <!-- PARAGRAPH -->
                        <p class="text-[18px] leading-[28px] text-[#364153]">
                            Built to run 24/7 in the most demanding environments. Crystal clear resolution,
                            robust build quality, and integrated media players.
                        </p>

                    </div>

                    <!-- RIGHT LINK -->
                    <div class="flex items-end lg:h-[176px]">
                        <a href="{{ route('products.index') }}"
                            class="text-[16px] leading-[24px] font-medium text-[#1447E6] flex items-center gap-[6px]">
                            View All Products →
                        </a>
                    </div>

                </div>

                <!-- ================= CARDS ================= -->
                <div class="w-full max-w-[1184px] min-h-[432px] mx-auto flex flex-col lg:flex-row gap-[24px] lg:gap-[32px]">

                    <!-- CARD 1 -->
                    <div class="w-full max-w-[576px] h-[320px] sm:h-[380px] lg:h-[432px] mx-auto rounded-[24px] overflow-hidden relative bg-[#F3F4F6]">

                        <img src="{{ asset('icons/indout.webp') }}" class="w-full h-full object-cover" alt="Indoor and Outdoor Digital Signage Displays" loading="lazy" decoding="async" />

                        <!-- OVERLAY -->
                        <div class="absolute bottom-[24px] left-[24px] text-white">

                            <span class="text-[12px] bg-[#2563EB] px-[10px] py-[4px] rounded-full">
                                Indoor & Outdoor
                            </span>

                            <!-- <h3 class="text-[22px] font-medium mt-[10px]">
                                Ultra-Slim 4K Displays
                            </h3> -->

                            <p class="text-[#F8FAFC] drop-shadow-[0_2px_8px_rgba(0,0,0,0.7)]">
                                 Smart Displays For Impactful Branding & Advertising.
                            </p>

                        </div>

                    </div>

                    <!-- CARD 2 -->
                    <div class="w-full max-w-[576px] h-[320px] sm:h-[380px] lg:h-[432px] mx-auto rounded-[24px] overflow-hidden relative bg-[#F3F4F6]">

                        <img src="{{ asset('icons/onthe.webp') }}" class="w-full h-full object-cover" alt="On The Move Digital Signage Solutions"  loading="lazy" decoding="async" />

                        <!-- OVERLAY -->
                        <div class="absolute bottom-[24px] left-[24px] text-white">

                            <span class="text-[12px] bg-[#DC2626] px-[10px] py-[4px] rounded-full">
                                On The Move Signages
                            </span>
<!-- 
                            <h3 class="text-[22px] font-medium mt-[10px]">
                                Edge Media Players
                            </h3> -->

                            <p class="text-[#F8FAFC] drop-shadow-[0_2px_8px_rgba(0,0,0,0.7)]">
                                Best for Road Promotions.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- Built for Every Industry -->

        <section class="w-full  h-[794px] max-md:h-auto max-md:pb-[48px] bg-[#F9FAFB] flex mx-auto">

            <!-- OUTER -->
            <div class="w-full max-w-[1387px] pt-16 lg:pt-[96px] px-4 sm:px-6 lg:px-[53.5px] mx-auto flex flex-col items-center">

                <!-- ================= HEADING ================= -->
                <div class="w-full max-w-[768px] flex flex-col items-center gap-[24px]">

                    <h2 class="text-[36px] leading-[40px] sm:text-[42px] sm:leading-[44px] lg:text-[48px] lg:leading-[48px] font-medium text-[#101828] text-center">
                        Built for Every Industry
                    </h2>

                    <p class="text-[18px] leading-[28px] text-[#4A5565] text-center">
                        Tailored solutions that drive engagement, deliver information, and increase sales.
                    </p>

                </div>

                <!-- ================= CARDS ================= -->
                <div class="w-full max-w-[1184px] min-h-[438px] grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-[24px] mt-[48px] lg:mt-[64px]">

                    <!-- ===== CARD ===== -->
                    <div class="w-full max-w-[378.66px] h-[438px] mx-auto bg-white rounded-[16px] border border-[#E5E7EB] overflow-hidden">

                        <!-- IMAGE -->
                        <div class="w-full h-[192px]">
                            <img src="{{ asset('icons/homeretailimg.svg') }}" class="w-full h-full object-cover" alt="Retail and Mall Digital Signage Solutions" loading="lazy" decoding="async" />
                        </div>

                        <!-- CONTENT -->
                        <div class="w-full h-[246px] pt-[32px] px-[32px] pb-[24px] flex flex-col">

                            <!-- HEADING -->
                            <div class="w-[312.66px] h-[32px]">
                                <h3 class="text-[24px] leading-[32px] font-bold text-[#101828]">
                                    Retail & Malls
                                </h3>
                            </div>

                            <!-- FEATURES -->
                            <div class="w-[312.66px] mt-[24px] flex flex-col gap-[12px]">

                                <!-- ITEM -->
                                <div class="flex items-start gap-[8px]">

                                    <!-- ICON -->
                                    <img src="{{ asset('icons/commonicon.svg') }}" class="w-[16px] h-[16px] mt-[2px]" alt="Feature Icon" loading="lazy" decoding="async" />

                                    <!-- TEXT -->
                                    <p class="text-[14px] leading-[20px] text-[#4A5565]">
                                        Drive foot traffic
                                    </p>

                                </div>

                                <div class="flex items-start gap-[8px]">
                                    <img src="{{ asset('icons/commonicon.svg') }}" class="w-[16px] h-[16px] mt-[2px]" alt="Feature Icon" loading="lazy" decoding="async" />
                                    <p class="text-[14px] leading-[20px] text-[#4A5565]">
                                        Promote offers instantly
                                    </p>
                                </div>

                                <div class="flex items-start gap-[8px]">
                                    <img src="{{ asset('icons/commonicon.svg') }}" class="w-[16px] h-[16px] mt-[2px]" alt="Feature Icon" loading="lazy" decoding="async" />
                                    <p class="text-[14px] leading-[20px] text-[#4A5565]">
                                        Interactive wayfinding
                                    </p>
                                </div>

                            </div>

                            <!-- LEARN MORE -->
                            <a href="{{ route('industries.retail') }}" class="mt-auto flex items-center gap-[6px]">

                                <span class="text-[16px] leading-[24px] font-medium text-[#101828]">
                                    Retail Signage
                                </span>

                                <!-- ARROW -->
                                <img src="{{ asset('icons/arrow.svg') }}" class="w-[16px] h-[16px] mt-[4px]" alt="Arrow Icon" loading="lazy" decoding="async" />

                            </a>

                        </div>

                    </div>

                    <!-- ===== CARD 2 ===== -->
                    <div class="w-full max-w-[378.66px] h-[438px] mx-auto bg-white rounded-[16px] border border-[#E5E7EB] overflow-hidden">

                        <div class="w-full h-[192px]">
                            <img src="{{ asset('icons/healthcare.webp') }}" class="w-full h-full object-cover" alt="Healthcare Digital Signage Solutions" loading="lazy" decoding="async" />
                        </div>

                        <div class="w-full h-[246px] pt-[32px] px-[32px] pb-[24px] flex flex-col">

                            <h3 class="text-[24px] leading-[32px] font-bold text-[#101828]">
                                Healthcare
                            </h3>

                            <div class="mt-[24px] flex flex-col gap-[12px]">

                                <div class="flex items-start gap-[8px]">
                                    <img src="{{ asset('icons/commonicon.svg') }}" class="w-[16px] h-[16px] mt-[2px]" alt="Feature Icon"  loading="lazy" decoding="async" />
                                    <p class="text-[14px] leading-[20px] text-[#4A5565]">
                                        Patient check-in kiosks
                                    </p>
                                </div>

                                <div class="flex items-start gap-[8px]">
                                    <img src="{{ asset('icons/commonicon.svg') }}" class="w-[16px] h-[16px] mt-[2px]" alt="Feature Icon" loading="lazy" decoding="async" />
                                    <p class="text-[14px] leading-[20px] text-[#4A5565]">
                                        Queue management
                                    </p>
                                </div>

                                <div class="flex items-start gap-[8px]">
                                    <img src="{{ asset('icons/commonicon.svg') }}" class="w-[16px] h-[16px] mt-[2px]" alt="Feature Icon" loading="lazy" decoding="async" />
                                    <p class="text-[14px] leading-[20px] text-[#4A5565]">
                                        Emergency broadcasts
                                    </p>
                                </div>

                            </div>

                            <a href="{{ route('industries.healthcare') }}" class="mt-auto flex items-center gap-[6px]">
                                <span class="text-[16px] font-medium text-[#101828]">
                                    Healthcare Signage
                                </span>
                                <img src="{{ asset('icons/arrow.svg') }}" class="w-[16px] h-[16px] mt-[4px]" alt="Arrow Icon" loading="lazy" decoding="async" />
                            </a>

                        </div>

                    </div>

                    <!-- ===== CARD 3 ===== -->
                    <div class="w-full max-w-[378.66px] h-[438px] mx-auto bg-white rounded-[16px] border border-[#E5E7EB] overflow-hidden">

                        <div class="w-full h-[192px]">
                            <img src="{{ asset('icons/ofc.webp') }}" class="w-full h-full object-cover" alt="Corporate Office Digital Signage Solutions" loading="lazy" decoding="async" />
                        </div>

                        <div class="w-full h-[246px] pt-[32px] px-[32px] pb-[24px] flex flex-col">

                            <h3 class="text-[24px] leading-[32px] font-bold text-[#101828]">
                                Corporate Offices
                            </h3>

                            <div class="mt-[24px] flex flex-col gap-[12px]">

                                <div class="flex items-start gap-[8px]">
                                    <img src="{{ asset('icons/commonicon.svg') }}" class="w-[16px] h-[16px] mt-[2px]" alt="Feature Icon" loading="lazy" decoding="async" />
                                    <p class="text-[14px] leading-[20px] text-[#4A5565]">
                                        Internal communications
                                    </p>
                                </div>

                                <div class="flex items-start gap-[8px]">
                                    <img src="{{ asset('icons/commonicon.svg') }}" class="w-[16px] h-[16px] mt-[2px]" alt="Feature Icon" loading="lazy" decoding="async" />
                                    <p class="text-[14px] leading-[20px] text-[#4A5565]">
                                        Meeting room booking
                                    </p>
                                </div>

                                <div class="flex items-start gap-[8px]">
                                    <img src="{{ asset('icons/commonicon.svg') }}" class="w-[16px] h-[16px] mt-[2px]" alt="Feature Icon" loading="lazy" decoding="async" />
                                    <p class="text-[14px] leading-[20px] text-[#4A5565]">
                                        Data dashboards
                                    </p>
                                </div>

                            </div>

                            <a href="{{ route('industries.corporate') }}" class="mt-auto flex items-center gap-[6px]">
                                <span class="text-[16px] font-medium text-[#101828]">
                                    Corporate Signage
                                </span>
                                <img src="{{ asset('icons/arrow.svg') }}" class="w-[16px] h-[16px] mt-[4px]" alt="Arrow Icon" loading="lazy" decoding="async" />
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </section>
        <!--More than just screens. -->

        <section class="w-full min-h-[866.25px] bg-white border-t border-b border-[#E5E7EB] flex">

            <!-- OUTER WRAPPER -->
            <div class="w-full max-w-[1387px] pt-16 lg:pt-[97px] px-4 sm:px-6 lg:px-[101.5px] mx-auto flex justify-center">

                <!-- INNER WRAPPER -->
                <div class="w-full max-w-[1184px] min-h-[672.25px] flex flex-col lg:flex-row justify-between items-center lg:items-start gap-10 lg:gap-16">

                    <!-- ================= LEFT ================= -->
                    <div class="w-full max-w-[560px] flex flex-col">

                        <!-- BADGE -->
                        <div class="w-[121.1px] h-[26px] rounded-full border border-[#2B7FFF33] 
                    bg-[#155DFC1A] flex items-center justify-center">
                            <span
                                class="text-[12px] leading-[16px] font-bold tracking-[0.6px] text-[#1447E6] uppercase">
                                Our Services
                            </span>
                        </div>

                        <!-- HEADING -->
                        <div class="mt-[24px]">
                            <h2 class="text-[36px] leading-[40px] sm:text-[42px] sm:leading-[44px] lg:text-[48px] lg:leading-[48px] font-medium text-[#101828]">
                                More than just screens.<br />
                                We provide full solutions.
                            </h2>
                        </div>

                        <!-- PARAGRAPH -->
                        <div class="mt-[24px]">
                            <p class="text-[18px] leading-[29.25px] text-[#364153]">
                                From initial consultation to installation and ongoing content
                                management, our team ensures your digital signage network
                                operates flawlessly.
                            </p>
                        </div>

                      <!-- FEATURES -->
                        <div class="mt-[24px] flex flex-col gap-[24px]">

                            <!-- ITEM -->
                            <div class="flex gap-[16px]">
                                <div class="w-[40px] h-[40px] rounded-full border border-[#2B7FFF4D] 
                        bg-[#155DFC33] flex items-center justify-center mt-[4px]">
                                     <img src="{{ asset('icons/ourservicecommonicon.svg') }}" class="w-[20px] h-[20px]" alt="Service Feature Icon" loading="lazy" decoding="async" />
                                </div>

                                <div class="w-full max-w-[504px] flex flex-col gap-[4px]">
                                    <h3 class="text-[18px] leading-[28px] font-bold text-[#101828]">
                                        Hardware as a Service (HaaS)
                                    </h3>
                                    <p class="text-[14px] leading-[20px] text-[#4A5565]">
                                        Pay a low monthly fee for premium hardware, software, and support without huge
                                        upfront capital.
                                    </p>
                                </div>
                            </div>

                            <!-- ITEM -->
                            <div class="flex gap-[16px]">
                                <div class="w-[40px] h-[40px] rounded-full border border-[#2B7FFF4D] 
                        bg-[#155DFC33] flex items-center justify-center mt-[4px]">
                                     <img src="{{ asset('icons/ourservicecommonicon.svg') }}" class="w-[20px] h-[20px]" alt="Service Feature Icon" loading="lazy" decoding="async" />
                                </div>

                                <div class="w-full max-w-[504px] flex flex-col gap-[4px]">
                                    <h3 class="text-[18px] leading-[28px] font-bold text-[#101828]">
                                        Fully Managed Content
                                    </h3>
                                    <p class="text-[14px] leading-[20px] text-[#4A5565]">
                                        Our creative team designs, schedules, and manages your content calendar.
                                    </p>
                                </div>
                            </div>

                            <!-- ITEM -->
                            <div class="flex gap-[16px]">
                                <div class="w-[40px] h-[40px] rounded-full border border-[#2B7FFF4D] 
                        bg-[#155DFC33] flex items-center justify-center mt-[4px]">
                                    <img src="{{ asset('icons/ourservicecommonicon.svg') }}" class="w-[20px] h-[20px]" alt="Service Feature Icon" loading="lazy" decoding="async" />
                                </div>

                                <div class="w-full max-w-[504px] flex flex-col gap-[4px]">
                                    <h3 class="text-[18px] leading-[28px] font-bold text-[#101828]">
                                        White-Labelling Solutions
                                    </h3>

                              
                                    <p class="text-[14px] leading-[20px] text-[#4A5565]">
                                       End-to-end white-label deployment
                                        services delivered professionally, efficiently, and without interrupting your operations.
                                    </p>
                                </div>
                            </div>

                        </div>

                        <!-- BUTTON -->
                        <div class="mt-[32px]">
                            <a href="{{ route('services') }}" class="w-[178.34px] h-[50px] rounded-full border border-[#E5E7EB] 
                         flex items-center justify-center">
                                <span class="text-[16px] leading-[24px] font-medium text-[#101828]">
                                    Explore Services
                                </span>
                            </a>
                        </div>

                    </div>

                    <!-- ================= RIGHT ================= -->
                    <div class="home-service-dashboard-card w-full max-w-[560px] max-h-[454px] lg:mt-[109.13px] rounded-[20px] bg-white 
            shadow-[0_28px_55px_rgba(15,23,42,0.20),0_0_60px_rgba(147,197,253,0.26),0_0_90px_rgba(216,180,254,0.18)] p-[24px]">

                        <!-- ================= HEADER ================= -->
                        <div
                            class="w-full min-h-[44px] flex justify-between items-center border-b border-[#E5E7EB] pb-[16px] gap-4">

                            <!-- HEADING -->
                            <div class="w-[216px] h-[27px] flex items-center">
                                <h4 class="text-[18px] leading-[27px] font-medium text-[#101828]">
                                    NOC Dashboard Preview
                                </h4>
                            </div>

                            <!-- DOTS -->
                            <div class="w-[52px] h-[12px] flex gap-[8px] items-center">
                                <div class="w-[12px] h-[12px] bg-[#FB2C36] rounded-full"></div>
                                <div class="w-[12px] h-[12px] bg-yellow-400 rounded-full"></div>
                                <div class="w-[12px] h-[12px] bg-green-500 rounded-full"></div>
                            </div>

                        </div>

                        <!-- ================= STATUS LIST ================= -->
                        <div class="w-full mt-[16px] flex flex-col gap-[16px]">

                            <!-- ROW -->
                            <div class="w-full h-[54px] rounded-[14px] border border-[#E5E7EB] bg-[#DDE9FF99] 
                px-[16px] flex justify-between items-center">

                                <div class="flex items-center gap-[12px]">
                                    <div class="w-[8px] h-[8px] bg-[#00C950] rounded-full"></div>
                                    <span class="text-[14px] font-medium text-[#101828]">
                                        Cloud Based Architecture
                                    </span>
                                </div>

                                <span class="text-[12px] text-[#4A5565]">
                                    • Available
                                </span>

                            </div>

                            <!-- ROW -->
                            <div class="w-full h-[54px] rounded-[14px] border border-[#E5E7EB] bg-[#DDE9FF99] 
                px-[16px] flex justify-between items-center">

                                <div class="flex items-center gap-[12px]">
                                    <div class="w-[8px] h-[8px] bg-[#00C950] rounded-full"></div>
                                    <span class="text-[14px] font-medium text-[#101828]">
                                        Unicast, Broadcast, Multicast
                                    </span>
                                </div>

                                <span class="text-[12px] text-[#4A5565]">
                                    • Available
                                </span>

                            </div>

                            <!-- ROW (ERROR) -->
                            <div class="w-full h-[54px] rounded-[14px] border border-[#FFA2A2] bg-[#FFE2E2] 
                px-[16px] flex justify-between items-center">

                                <div class="flex items-center gap-[12px]">
                                    <div class="w-[8px] h-[8px] bg-red-500 rounded-full"></div>
                                    <span class="text-[14px] font-medium text-[#991B1B]">
                                        AI Structuring 
                                    </span>
                                </div>

                                <span class="text-[12px] text-red-600">
                                     • Roadmap
                                </span>

                            </div>

                        </div>

                        <!-- ================= UPDATED STATS ================= -->
                        <div class="w-full mt-[16px] flex flex-col sm:flex-row gap-[16px]">

                            <!-- CARD 1 -->
                            <div class="w-full sm:w-[239px] h-[86px] rounded-[14px] border border-[#2B7FFF33] 
                bg-[#155DFC1A] px-[17px] pt-[17px] pb-[1px] flex flex-col gap-[4px]">

                                <div class="w-[205px] h-[32px]">
                                    <h5 class="text-[24px] leading-[32px] font-medium text-[#1447E6]">
                                        99.9%
                                    </h5>
                                </div>

                                <div class="w-[205px] h-[16px]">
                                    <p class="text-[12px] leading-[16px] text-[#4A5565] uppercase">
                                        Network Uptime
                                    </p>
                                </div>

                            </div>

                            <!-- CARD 2 -->
                            <div class="w-full sm:w-[239px] h-[86px] rounded-[14px] border border-[#AD46FF33] 
                bg-[#9810FA1A] px-[17px] pt-[17px] pb-[1px] flex flex-col gap-[4px]">

                                <div class="w-[205px] h-[32px]">
                                    <h5 class="text-[24px] leading-[32px] font-medium text-[#1447E6]">
                                        2.4k
                                    </h5>
                                </div>

                                <div class="w-[205px] h-[16px]">
                                    <p class="text-[12px] leading-[16px] text-[#4A5565] uppercase">
                                        Active Screens
                                    </p>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>
        
        <!-- Trusted by Innovators-->

        <section class="w-full  h-[678px] max-md:h-auto max-md:pb-[48px] bg-[#F9FAFB] pt-16 lg:pt-[96px] px-4 sm:px-6 lg:px-[53.5px] mx-auto">

            <!-- INNER CONTAINER -->
            <div class="w-full max-w-[1280px] min-h-[486px] mx-auto flex flex-col items-center">

                <!-- HEADING + PARA -->
                <div class="w-full max-w-[768px] min-h-[100px] flex flex-col items-center gap-[24px]">

                    <h2 class="w-full max-w-[515px] min-h-[48px] text-[36px] leading-[40px] sm:text-[42px] sm:leading-[44px] lg:text-[48px] lg:leading-[48px] font-medium text-[#101828] text-center">
                        Trusted by Innovators
                    </h2>

                    <p class="w-full max-w-[566px] min-h-[28px] text-[18px] leading-[28px] text-[#4A5565] text-center">
                        Hear what our clients have to say about TheLocads Experience.
                    </p>
                </div>

                <!-- CARDS -->
                <div class="w-full max-w-[1184px] min-h-[322px] mt-[48px] lg:mt-[64px] grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-[24px]">

                    <!-- CARD 1 -->
                    <div class="w-full max-w-[373.33px] h-[322px] mx-auto bg-white rounded-[16px] border border-[#E5E7EB]">

                        <!-- STARS -->
                        <div
                            class="w-[307.33px] h-[16px] mt-[33px] ml-[33px] flex gap-[4px] text-[#2B7FFF] text-[13px] leading-none">
                            ★ ★ ★ ★ ★
                        </div>

                        <!-- TEXT -->
                        <p
                            class="w-[307.33px] h-[140px] mt-[24px] ml-[33px] text-[18px] leading-[28px] italic text-[#364153]">
                            "TheLocads completely transformed our lobby experience. The NOC support is incredible—they
                            usually fix issues before we even notice them."
                        </p>

                        <!-- AUTHOR -->
                        <div class="w-[307.33px] h-[44px] mt-[32px] ml-[33px] flex flex-col">

                            <span class="text-[16px] font-bold text-[#101828] leading-[24px]">
                                Priya Sharma
                            </span>

                            <span class="text-[14px] leading-[20px] text-[#6A7282]">
                                VP of Operations
                            </span>

                        </div>               
                    </div>

                    <!-- CARD 2 -->
                    <div class="w-full max-w-[373.33px] h-[322px] mx-auto bg-white rounded-[16px] border border-[#E5E7EB]">

                        <div
                            class="w-[307.33px] h-[16px] mt-[33px] ml-[33px] flex gap-[4px] text-[#2B7FFF] text-[13px] leading-none">
                            ★ ★ ★ ★ ★
                        </div>

                        <p
                            class="w-[307.33px] h-[140px] mt-[24px] ml-[33px] text-[18px] leading-[28px] italic text-[#364153]">
                            "Managing content across 400 stores used to take weeks. With TheLocads Cloud, we push global
                            campaigns in minutes. The ROI has been phenomenal."
                        </p>

                        <div class="w-[307.33px] h-[44px] mt-[32px] ml-[33px] flex flex-col">

                            <span class="text-[16px] font-bold text-[#101828] leading-[24px]">
                                Arjun Mehta
                            </span>

                            <span class="text-[14px] leading-[20px] text-[#6A7282]">
                                IT Director
                            </span>

                        </div>
                    </div>

                    <!-- CARD 3 -->
                    <div class="w-full max-w-[373.33px] h-[322px] mx-auto bg-white rounded-[16px] border border-[#E5E7EB]">

                        <div
                            class="w-[307.33px] h-[16px] mt-[33px] ml-[33px] flex gap-[4px] text-[#2B7FFF] text-[13px] leading-none">
                            ★ ★ ★ ★ ★
                        </div>

                        <p
                            class="w-[307.33px] h-[140px] mt-[24px] ml-[33px] text-[18px] leading-[28px] italic text-[#364153]">
                            "The stability and security of TheLocads hardware and software ecosystem is unmatched.
                            It's the only solution we trust for our hospital networks."
                        </p>

                        <div class="w-[307.33px] h-[44px] mt-[32px] ml-[33px] flex flex-col">

                            <span class="text-[16px] font-bold text-[#101828] leading-[24px]">
                                Neha Kapoor
                            </span>

                            <span class="text-[14px] leading-[20px] text-[#6A7282]">
                                CMO
                            </span>

                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!--  Featured Case Study-->

        <section class="w-full min-h-[765px] bg-gray-100 pt-8 lg:pt-[32px] px-4 sm:px-6 lg:px-[101.5px]">
            <h2 class="mb-8 text-center text-[36px] leading-[40px] sm:text-[42px] sm:leading-[44px] lg:text-[48px] lg:leading-[48px] font-semibold text-[#101828]">
                Way Finder Kiosk
            </h2>
            <p class="-mt-5 py-4 mb-8 text-center text-[18px] leading-[28px] text-[#4A5565]">
                Helping Visitors Reach Their Destination with Ease.
            </p>

            <!-- MAIN CONTAINER -->
            <div class="home-case-study-card w-full max-w-[1200px] min-h-[573.25px] mx-auto relative rounded-[24px] overflow-hidden bg-gradient-to-r from-[#3F4A53] via-[#69747C] to-[#D6D9DC]">

                <!-- DARK OVERLAY -->
                <div class="absolute inset-0 bg-gradient-to-r from-[#3F4A53]/95 via-[#65717B]/70 to-[#D6D9DC]/15"></div>

                <!-- CONTENT -->
                <div class="home-case-study-content relative z-10 w-full max-w-[560px] min-h-[573.25px] px-[28px] py-[48px] sm:px-[54px] sm:py-[60px] text-white">

                    <!-- HEADING -->
                    <div class="max-w-[490px]">
                        <h2 class="text-[32px] leading-[36px] sm:text-[40px] sm:leading-[44px] lg:text-[48px] lg:leading-[52px] font-bold text-white">
                            Best-in-Class Interactive Way Finder Kiosk
                        </h2>
                        <p class="mt-[8px] text-[16px] sm:text-[18px] leading-[24px] font-semibold text-white">
                            Smart Navigation. Seamless Visitor Experience.
                        </p>
                    </div>

                    <!-- PARAGRAPH -->
                    <div class="mt-[24px] max-w-[450px]">
                        <p class="text-[14px] sm:text-[15px] leading-[24px] text-white/90">
                            Help visitors find their way effortlessly with an interactive touch-enabled kiosk featuring smart maps,
                            digital directories, and real-time information.
                        </p>
                        <p class="hidden">
                            How metro airport increased passenger flow by 40% and generated ₹2M in new ad revenue
                            through a massive 500-screen TheLocads deployment.
                        </p>
                    </div>

                    <!-- FEATURES -->
                    <div class="mt-[22px] max-w-[420px]">
                        <h3 class="text-[16px] font-bold text-white">Key Features</h3>
                        <div class="mt-[10px] flex flex-col gap-[8px] text-[14px] leading-[18px] text-white/95">
                            <div class="flex items-center gap-[10px]">
                                <span class="flex h-[18px] w-[18px] items-center justify-center rounded-full border border-white/85 text-[11px] leading-none">&#10003;</span>
                                <span>Touch-Enabled Display</span>
                            </div>
                            <div class="flex items-center gap-[10px]">
                                <span class="flex h-[18px] w-[18px] items-center justify-center rounded-full border border-white/85 text-[11px] leading-none">&#10003;</span>
                                <span>Interactive Maps &amp; Directories</span>
                            </div>
                            <div class="flex items-center gap-[10px]">
                                <span class="flex h-[18px] w-[18px] items-center justify-center rounded-full border border-white/85 text-[11px] leading-none">&#10003;</span>
                                <span>Real-Time Updates</span>
                            </div>
                            <div class="flex items-center gap-[10px]">
                                <span class="flex h-[18px] w-[18px] items-center justify-center rounded-full border border-white/85 text-[11px] leading-none">&#10003;</span>
                                <span>Modern &amp; Durable Design</span>
                            </div>
                            <div class="flex items-center gap-[10px]">
                                <span class="flex h-[18px] w-[18px] items-center justify-center rounded-full border border-white/85 text-[11px] leading-none">&#10003;</span>
                                <span>Custom Branding Support</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-[20px] h-px w-full max-w-[430px] bg-white/18"></div>

                    <!-- IDEAL FOR -->
                    <div class="mt-[18px] max-w-[430px]">
                        <h3 class="text-[16px] font-bold text-white">Ideal For</h3>
                        <div class="mt-[16px] grid grid-cols-3 gap-x-[20px] gap-y-[18px] sm:grid-cols-6 sm:gap-x-[22px] text-white/90">
                            <div class="flex flex-col items-center gap-[7px] text-center">
                                <span class="relative flex h-[26px] w-[26px] items-end justify-center">
                                    <span class="absolute top-0 flex h-[8px] min-w-[22px] items-center justify-center rounded-[2px] bg-[#FF4D5A] px-[2px] text-[7px] font-bold leading-none tracking-[0.4px] text-white">
                                        MALL
                                    </span>
                                    <span class="relative mt-[7px] flex h-[17px] w-[20px] items-end justify-center rounded-t-[6px] border-x-[2px] border-t-[2px] border-[#1D9BF0] bg-[#2BB3FF]">
                                        <span class="absolute inset-x-[3px] top-[2px] h-[2px] bg-white/70"></span>
                                        <span class="absolute inset-x-[3px] top-[6px] h-[2px] bg-white/70"></span>
                                        <span class="absolute bottom-0 h-[6px] w-[8px] rounded-t-[3px] bg-[#0B8DDA]"></span>
                                        <span class="absolute left-[6px] top-[2px] h-[9px] w-[2px] bg-white/70"></span>
                                        <span class="absolute right-[6px] top-[2px] h-[9px] w-[2px] bg-white/70"></span>
                                    </span>
                                    <span class="absolute bottom-0 h-[3px] w-[26px] rounded-[1px] bg-[#4B5563]"></span>
                                </span>
                                <span class="text-[11px] leading-[14px]">Malls</span>
                            </div>
                            <div class="flex flex-col items-center gap-[7px] text-center">
                                <span class="relative flex h-[26px] w-[26px] items-center justify-center rounded-full bg-[linear-gradient(90deg,#FF4D5A_0%,#E0007A_100%)]">
                                    <span class="absolute h-[14px] w-[5px] rounded-[1px] bg-white"></span>
                                    <span class="absolute h-[5px] w-[14px] rounded-[1px] bg-white"></span>
                                </span>
                                <span class="text-[11px] leading-[14px]">Hospitals</span>
                            </div>
                            <div class="flex flex-col items-center gap-[7px] text-center">
                                <span class="relative flex h-[26px] w-[26px] items-end justify-center">
                                    <span class="absolute top-[1px] h-0 w-0 border-l-[8px] border-r-[8px] border-b-[3px] border-l-transparent border-r-transparent border-b-[#475569]"></span>
                                    <span class="absolute top-[4px] h-0 w-0 border-l-[13px] border-r-[13px] border-t-[4px] border-l-transparent border-r-transparent border-t-[#475569]"></span>
                                    <span class="absolute top-[7px] h-[4px] w-[10px] rounded-t-[1px] bg-[#334155]"></span>
                                    <span class="absolute right-[3px] top-[6px] h-[4px] w-[2px] rounded-full bg-[#FACC15]"></span>
                                    <span class="absolute bottom-[3px] h-[13px] w-[22px] rounded-t-[3px] border-[2px] border-[#5B7FA6] bg-[#7EC3F6]">
                                        <span class="absolute left-[2px] top-[3px] h-[2px] w-[2px] bg-[#5B7FA6]"></span>
                                        <span class="absolute left-[6px] top-[3px] h-[2px] w-[2px] bg-[#5B7FA6]"></span>
                                        <span class="absolute right-[6px] top-[3px] h-[2px] w-[2px] bg-[#5B7FA6]"></span>
                                        <span class="absolute right-[2px] top-[3px] h-[2px] w-[2px] bg-[#5B7FA6]"></span>
                                        <span class="absolute left-[2px] top-[7px] h-[2px] w-[2px] bg-[#5B7FA6]"></span>
                                        <span class="absolute left-[6px] top-[7px] h-[2px] w-[2px] bg-[#5B7FA6]"></span>
                                        <span class="absolute right-[6px] top-[7px] h-[2px] w-[2px] bg-[#5B7FA6]"></span>
                                        <span class="absolute right-[2px] top-[7px] h-[2px] w-[2px] bg-[#5B7FA6]"></span>
                                        <span class="absolute bottom-0 left-[8px] h-[6px] w-[6px] bg-[#94A3B8]"></span>
                                    </span>
                                    <span class="absolute bottom-0 h-[3px] w-[24px] bg-[#FACC15]"></span>
                                </span>
                                <span class="text-[11px] leading-[14px]">Campuses</span>
                            </div>
                            <div class="flex flex-col items-center gap-[7px] text-center">
                                <span class="relative flex h-[26px] w-[26px] items-end justify-center">
                                    <span class="absolute left-[2px] bottom-[1px] h-[16px] w-[12px] rounded-t-[3px] border-[2px] border-[#111827] bg-[#D9F1FF]">
                                        <span class="absolute left-[2px] top-[3px] h-[2px] w-[6px] bg-[#60A5FA]"></span>
                                        <span class="absolute left-[2px] top-[7px] h-[2px] w-[6px] bg-[#60A5FA]"></span>
                                        <span class="absolute left-[2px] top-[11px] h-[2px] w-[6px] bg-[#60A5FA]"></span>
                                        <span class="absolute bottom-0 left-[3px] h-[5px] w-[4px] bg-[#38BDF8]"></span>
                                    </span>
                                    <span class="absolute left-[6px] top-[0px] h-[4px] w-[2px] rounded-full bg-[#A78BFA]"></span>
                                    <span class="absolute left-[13px] bottom-[1px] h-[10px] w-[10px] rounded-[2px] border-[2px] border-[#111827] bg-white">
                                        <span class="absolute left-[2px] top-[2px] h-[2px] w-[4px] bg-[#94A3B8]"></span>
                                        <span class="absolute left-[2px] top-[5px] h-[2px] w-[4px] bg-[#94A3B8]"></span>
                                    </span>
                                    <span class="absolute left-[0px] bottom-[1px] h-[3px] w-[3px] rounded-full bg-[#A3E635]"></span>
                                    <span class="absolute right-[1px] bottom-[1px] h-[3px] w-[3px] rounded-full bg-[#A3E635]"></span>
                                </span>
                                <span class="text-[11px] leading-[14px]">Offices</span>
                            </div>
                            <div class="flex flex-col items-center gap-[7px] text-center">
                                <span class="flex h-[26px] w-[26px] items-center justify-center text-[23px] leading-none">&#9992;</span>
                                <span class="text-[11px] leading-[14px]">Airports</span>
                            </div>
                            <div class="flex flex-col items-center gap-[7px] text-center">
                                <span class="relative flex h-[26px] w-[26px] items-end justify-center">
                                    <span class="absolute left-[1px] bottom-[2px] h-[10px] w-[4px] rounded-t-[3px] bg-[#0F766E]"></span>
                                    <span class="absolute left-[4px] bottom-[10px] h-[8px] w-[4px] rounded-full bg-[#FDBA74]"></span>
                                    <span class="absolute left-[7px] bottom-[2px] h-[12px] w-[4px] rounded-t-[3px] bg-[#1D4ED8]"></span>
                                    <span class="absolute left-[10px] bottom-[12px] h-[7px] w-[4px] rounded-full bg-[#F59E0B]"></span>
                                    <span class="absolute left-[11px] top-[3px] h-[13px] w-[14px] rounded-[2px] border-[2px] border-[#F472B6] bg-[#F9A8D4]">
                                        <span class="absolute left-[2px] top-[2px] h-[5px] w-[8px] bg-[#60A5FA]"></span>
                                        <span class="absolute left-[4px] top-[4px] h-[2px] w-[4px] bg-[#FDE047]"></span>
                                    </span>
                                    <span class="absolute right-[5px] bottom-[2px] h-[10px] w-[4px] rounded-t-[3px] bg-[#6B7280]"></span>
                                    <span class="absolute right-[4px] bottom-[10px] h-[8px] w-[4px] rounded-full bg-[#FCA5A5]"></span>
                                    <span class="absolute right-[1px] bottom-[2px] h-[10px] w-[4px] rounded-t-[3px] bg-[#2563EB]"></span>
                                    <span class="absolute bottom-[2px] left-[9px] h-[6px] w-[2px] rotate-[18deg] bg-[#111827]"></span>
                                    <span class="absolute bottom-[2px] left-[16px] h-[6px] w-[2px] -rotate-[18deg] bg-[#111827]"></span>
                                </span>
                                <span class="text-[11px] leading-[14px]">Exhibitions</span>
                            </div>
                        </div>
                    </div>

                    <!-- STATS -->
                    <div class="hidden home-case-study-stats absolute top-[320px] sm:top-[350px] lg:top-[369.25px] left-[24px] sm:left-[40px] lg:left-[80px] w-[calc(100%-48px)] max-w-[512px] min-h-[60px] flex-wrap gap-[24px] sm:gap-[32px]">

                        <!-- STAT 1 -->
                        <div class="home-case-study-stat flex flex-col gap-[4px] w-[105px]">
                            <span class="text-[24px] font-bold text-white">+40%</span>
                            <span class="text-[14px] text-white">Passenger Flow</span>
                        </div>

                        <!-- STAT 2 -->
                        <div class="home-case-study-stat flex flex-col gap-[4px] w-[105px]">
                            <span class="text-[24px] font-bold text-white">500+</span>
                            <span class="text-[14px] text-white">Screens Deployed</span>
                        </div>

                        <!-- STAT 3 -->
                        <div class="home-case-study-stat flex flex-col gap-[4px] w-[105px]">
                            <span class="text-[24px] font-bold text-white">₹2M</span>
                            <span class="text-[14px] text-white">Ad Revenue</span>
                        </div>

                    </div>

                    <!-- CTA -->
                    <div class="hidden absolute top-[430px] sm:top-[455px] lg:top-[469.25px] left-[24px] sm:left-[40px] lg:left-[80px]">
                        <a href="{{ route('blog.show', 'airport-wayfinding-case-study') }}" class="text-[16px] font-bold text-white flex items-center gap-[8px]">
                            Read Full Story →
                        </a>
                    </div>

                </div>

                <div class="relative z-10 flex w-full justify-center px-[28px] pb-[44px] lg:absolute lg:inset-y-0 lg:-right-[42px] lg:w-[58%] lg:items-stretch lg:justify-end lg:p-0">
                    <img src="{{ asset('icons/waylogo.webp') }}"
                        class="h-auto w-full max-w-[560px] object-contain drop-shadow-[0_24px_40px_rgba(0,0,0,0.25)] lg:h-full lg:max-w-none lg:object-cover lg:object-right"
                        alt="Interactive Way Finder Kiosk"  loading="lazy" decoding="async" />
                </div>

            </div>
        </section>

        <!-- Why The Locads -->


<section class="w-screen relative left-1/2 right-1/2 -ml-[50vw] -mr-[50vw] min-h-[892px] bg-[#F9FAFB] pt-16 lg:pt-[96px] px-4 sm:px-6 lg:px-[101.5px]">

  <!-- INNER CONTAINER -->
  <div class="w-full max-w-[1184px] min-h-[700px] mx-auto flex flex-col lg:flex-row justify-between items-center lg:items-start gap-10 lg:gap-16">

    <!-- LEFT CONTENT -->
    <div class="w-full max-w-[560px] min-h-[462.5px] lg:mt-[118.75px] flex flex-col">

      <!-- HEADING -->
      <div class="w-full max-w-[560px] min-h-[48px]">
        <h2 class="text-[36px] leading-[40px] sm:text-[42px] sm:leading-[44px] lg:text-[48px] lg:leading-[48px] font-bold text-[#101828]">
          Why TheLocads?
        </h2>
      </div>

      <!-- PARAGRAPH -->
      <div class="w-full max-w-[560px] min-h-[59px] mt-[24px]">
        <p class="text-[18px] leading-[29.25px] text-[#4A5565]">
          Unlike competitors that offer only software or basic hardware, TheLocads provides a complete digital signage ecosystem built for reliability, performance, and scalability.
        </p>
      </div>

      <!-- FEATURES -->
      <div class="w-full max-w-[560px] min-h-[292px] mt-[48px] flex flex-col gap-[32px]">

        <!-- ITEM 1 -->
        <div class="flex gap-[16px] items-start">

          <!-- ICON -->
          <div class="w-[48px] h-[48px] min-w-[48px] shrink-0 rounded-full border border-[#2B7FFF]/30 bg-[#155DFC]/20 flex items-center justify-center">
                <img src="{{ asset('icons/dedicatedicon.svg') }}" class="w-[24px] h-[24px]" alt="Dedicated 24/7 NOC Support Icon" loading="lazy" decoding="async">
          </div>

          <!-- TEXT -->
          <div class="flex flex-col">

            <div class="w-full max-w-[496px] min-h-[28px]">
              <h3 class="text-[20px] leading-[28px] font-bold text-[#101828]">
                Dedicated 24/7 NOC
              </h3>
            </div>

            <div class="w-full max-w-[496px] min-h-[40px] mt-[4px]">
              <p class="text-[14px] leading-[20px] text-[#4A5565]">
               Our Network Operations Center continuously monitors your screens and systems, resolving most issues remotely before they impact your operations.
              </p>
            </div>

          </div>
        </div>

        <!-- ITEM 2 -->
        <div class="flex gap-[16px] items-start">

          <div class="w-[48px] h-[48px] min-w-[48px] shrink-0 rounded-full border border-[#2B7FFF]/30 bg-[#155DFC]/20 flex items-center justify-center">
                    <img src="{{ asset('icons/infiniteicon.svg') }}" class="w-[24px] h-[24px]" alt="Infinite Scalability Icon" loading="lazy" decoding="async">
          </div>

          <div class="flex flex-col">

            <div class="w-full max-w-[496px] min-h-[28px]">
              <h3 class="text-[20px] leading-[28px] font-bold text-[#101828]">
                Infinite Scalability
              </h3>
            </div>

            <div class="w-full max-w-[496px] min-h-[40px] mt-[4px]">
              <p class="text-[14px] leading-[20px] text-[#4A5565]">
               Whether you manage 10 screens or 10,000, our cloud-based platform ensures seamless content delivery and consistent performance across your entire network.
              </p>
            </div>

          </div>
        </div>

        <!-- ITEM 3 -->
        <div class="flex gap-[16px] items-start">

          <div class="w-[48px] h-[48px] min-w-[48px] shrink-0 rounded-full border border-[#2B7FFF]/30 bg-[#155DFC]/20 flex items-center justify-center">
                   <img src="{{ asset('icons/enterpriseicon.svg') }}" class="w-[24px] h-[24px]" alt="Enterprise Grade Security Icon" loading="lazy" decoding="async">
          </div>

          <div class="flex flex-col">

            <div class="w-full max-w-[496px] min-h-[28px]">
              <h3 class="text-[20px] leading-[28px] font-bold text-[#101828]">
                Enterprise-Grade Security
              </h3>
            </div>

            <div class="w-full max-w-[496px] min-h-[40px] mt-[4px]">
              <p class="text-[14px] leading-[20px] text-[#4A5565]">
                Built with advanced security standards, including end-to-end encryption and role-based access controls, to protect your content and network at every level.
              </p>
            </div>

          </div>
        </div>

      </div>
    </div>

    <!-- RIGHT IMAGE -->
    <div class="w-full max-w-[560px] h-[360px] sm:h-[520px] lg:h-[700px] mx-auto rounded-[24px] overflow-hidden">
      <img 
        src="{{ asset('icons/display.webp') }}"
        class="w-full h-full object-cover"  alt="Commercial Digital Signage Display Solutions by TheLocads"
       loading="lazy" decoding="async" />
    </div>

  </div>
</section>

<!-- Ready to transform your space-->

<section class="w-screen relative left-1/2 right-1/2 -ml-[50vw] -mr-[50vw] min-h-[441px] bg-[#EAF4FF] border-t border-[#BEDBFF] pt-16 lg:pt-[97px]">

  <!-- INNER CONTAINER -->
  <div class="w-full  min-h-[248px] mx-auto px-4 sm:px-6 lg:px-[53.5px]">

    <!-- CONTENT WRAPPER -->
    <div class="w-full max-w-[1184px] min-h-[248px] mx-auto">

      <!-- HEADING -->
      <div class="w-full max-w-[910px] min-h-[60px] mx-auto text-center">
        <h2 class="text-[38px] leading-[42px] sm:text-[50px] sm:leading-[52px] lg:text-[60px] lg:leading-[60px] font-bold tracking-[-1.5px] text-[#101828]">
          Ready to Transform Your Space?
        </h2>
      </div>

      <!-- PARAGRAPH -->
      <div class="w-full max-w-[672px] min-h-[56px] mx-auto mt-[24px] text-center">
        <p class="text-[20px] leading-[28px] text-[#364153]">
          Join thousands of businesses already using TheLocads to captivate <br> their audience.
        </p>
      </div>

      <!-- BUTTON WRAPPER -->
      <div class="w-full max-w-[1184px] min-h-[68px] mt-[40px] lg:mt-[60px] flex justify-center">

        <!-- BUTTON -->
        <a href="{{ route('contact') }}" class="w-[285.46px] h-[68px] bg-[#155DFC] rounded-full flex items-center justify-center shadow-[0_0_30px_rgba(37,99,235,0.5)]">

          <!-- BUTTON TEXT -->
          <span class="text-[18px] leading-[28px] font-bold text-white text-center">
            Connect With Us
          </span>

        </a>
      </div>

    </div>
  </div>
</section>

<!-- ******** -->

<!-- 🔷 THIRD DIV (FOOTER) -->
@endsection
