@extends('layouts.app', ['currentPage' => 6, 'bodyClass' => 'bg-white flex justify-center overflow-x-hidden'])

@section('seo')
  @include('components.seo.seo-meta', [

    'title' => 'Digital Signage Solutions for Industries | Retail, Healthcare & Corporate | TheLocads',

    'description' => 'Explore TheLocads digital signage solutions for retail stores, healthcare, restaurants, corporate offices, transit, airports, and education sectors.',

    'keywords' => 'digital signage industries, retail digital signage, healthcare signage, restaurant digital menu boards, corporate digital signage, transit signage, airport digital signage, education digital signage, TheLocads',

    'robots' => 'index, follow',

    'author' => 'TheLocads',

    'canonical' => url()->current(),

    'og_title' => 'Digital Signage Solutions for Every Industry | TheLocads',

    'og_description' => 'Smart digital signage solutions for retail, healthcare, restaurants, corporate offices, transit, airports, and education.',

    'og_image' => asset('icons/industriesimg.svg'),

    'og_url' => url()->current(),

    'og_type' => 'website',

    'twitter_card' => 'summary_large_image',

    'twitter_title' => 'Digital Signage Solutions for Industries | TheLocads',

    'twitter_description' => 'Industry-specific digital signage solutions for retail, healthcare, restaurants, corporate, transit, and education.',

    'twitter_image' => asset('icons/industriesimg.svg')

])
@endsection

@section('content')

    <!-- ================= MAIN WRAPPER ================= -->

        <!-- 🔷 HEADER -->

        <!-- ================= HERO ================= -->
        <section
            class="w-screen relative left-1/2 right-1/2 -ml-[50vw] -mr-[50vw] min-h-[547.8px] bg-[#A3A3A3] flex justify-center overflow-hidden">
            <img src="{{ asset('icons/ind1.webp') }}" class="absolute inset-0 w-full h-full object-cover" alt="Industry Specific Digital Signage Solutions" loading="eager" fetchpriority="high" decoding="async" />
            <div class="absolute inset-0 bg-black/40"></div>

            <div class="w-full max-w-[1387px] min-h-[547.8px] relative">

                <!-- MAIN INNER CONTAINER -->
                <div class="relative z-10 w-full max-w-[1280px] min-h-[547.8px] mx-auto pt-16 sm:pt-20 lg:pt-[96px] px-4 sm:px-6 lg:px-[48px] flex justify-center">

                    <!-- CONTENT WRAPPER -->
                    <div class="w-full max-w-[1184px] mx-auto flex flex-col items-center gap-[20px] sm:gap-[24px]">

                        <!-- HEADING -->
                        <h1
                            class="w-full max-w-[672px] text-[36px] leading-[44px] sm:text-[48px] sm:leading-[56px] lg:text-[60px] lg:leading-[72px] tracking-[-1.5px] font-bold text-white text-center">
                            Tailored for <br>
                            <span class="text-[#FF000C]">Every Space</span>
                        </h1>

                        <!-- PARAGRAPH -->
                        <p class="w-full max-w-[672px] text-[18px] leading-[30px] sm:text-[22px] sm:leading-[34px] lg:text-[24px] lg:leading-[39px] text-white text-center">
                            Explore how TheLocads transforms environments across different sectors.
                        </p>

                    </div>

                </div>

            </div>

        </section>
        <!-- ================= CARDS ================= -->
        <section class="w-full max-w-[1184px] px-4 sm:px-6 lg:px-0 mx-auto mt-14 sm:mt-20 lg:mt-[96px] mb-14 sm:mb-20 lg:mb-[92px] grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-[24px] lg:gap-x-[32px] gap-y-[48px] lg:gap-y-[64px]">

            <!-- CARD -->
            <div class="w-full max-w-[373.33px] min-h-[444.25px] mx-auto bg-white rounded-[24px] border border-[#E5E7EB] 
              shadow-[0px_8px_10px_-6px_rgba(0,0,0,0.1),0px_20px_25px_-5px_rgba(0,0,0,0.1)] overflow-hidden">

                <!-- IMAGE -->
                <img src="{{ asset('icons/firstdivimg.webp') }}"
                    class="w-[calc(100%-2px)] h-[224px] object-cover m-[1px] rounded-t-[24px]"  alt="Retail Digital Signage Solutions" loading="lazy" decoding="async" />



                <!-- CONTENT -->
                <div class="w-auto mx-6 sm:mx-8 mt-[17px] mb-6 flex flex-col">

                    <!-- HEADING -->
                    <h3 class="text-[24px] leading-[32px] font-semibold text-[#101828]">
                        Retail & Malls
                    </h3>

                    <!-- PARAGRAPH -->
                    <p class="mt-[20px] flex-1 text-[14px] leading-[22.75px] text-[#4A5565]">
                        Increase foot traffic, promote seasonal campaigns instantly, and deliver interactive wayfinding experiences across large retail environments.

                    </p>

                    <!-- BUTTON -->
                    <a href="{{ route('industries.retail') }}" class="mt-[20px] self-start w-[179.07px] h-[46px] 
               rounded-[9999px] border border-[#8EC5FF] 
               bg-[#EFF6FF] flex items-center justify-center">

                        <span class="text-[16px] leading-[24px] font-medium text-[#1447E6]">
                            View Products →
                        </span>

                    </a>

                </div>

            </div>

            <!-- COPY SAME CARD (5 MORE TIMES) -->

            <!-- CARD 2 -->
            <div class="w-full max-w-[373.33px] min-h-[444.25px] mx-auto bg-white rounded-[24px] border border-[#E5E7EB] 
              shadow-[0px_8px_10px_-6px_rgba(0,0,0,0.1),0px_20px_25px_-5px_rgba(0,0,0,0.1)] overflow-hidden">

                <img src="{{ asset('icons/seconddivimg.webp') }}"
                    class="w-[calc(100%-2px)] h-[224px] object-cover m-[1px] rounded-t-[24px]" alt="Healthcare Digital Signage Solutions" loading="lazy" decoding="async" />
                <div class="w-auto mx-6 sm:mx-8 mt-[17px] mb-6 flex flex-col">

                    <h3 class="text-[24px] leading-[32px] font-semibold text-[#101828]">
                        Healthcare
                    </h3>

                    <p class="mt-[20px] flex-1 text-[14px] leading-[22.75px] text-[#4A5565]">
                       Streamline patient check-ins with smart kiosks, manage queues efficiently, and broadcast emergency alerts instantly across your network.

                    </p>

                    <a href="{{ route('industries.healthcare') }}" class="mt-[20px] self-start w-[179.07px] h-[46px] 
               rounded-[9999px] border border-[#8EC5FF] 
               bg-[#EFF6FF] flex items-center justify-center">

                        <span class="text-[16px] leading-[24px] font-medium text-[#1447E6]">
                            View Products →
                        </span>

                    </a>

                </div>

            </div>

            <!-- CARD 3 -->
            <div class="w-full max-w-[373.33px] min-h-[444.25px] mx-auto bg-white rounded-[24px] border border-[#E5E7EB] 
              shadow-[0px_8px_10px_-6px_rgba(0,0,0,0.1),0px_20px_25px_-5px_rgba(0,0,0,0.1)] overflow-hidden">

                <img src="{{ asset('icons/hotel.webp') }}"
                    class="w-[calc(100%-2px)] h-[224px] object-cover m-[1px] rounded-t-[24px]" alt="Hospitality and Hotel Digital Signage Solutions"  loading="lazy" decoding="async" />

                <div class="w-auto mx-6 sm:mx-8 mt-[17px] mb-6 flex flex-col">

                    <h3 class="text-[24px] leading-[32px] font-semibold text-[#101828]">
                        Restaurants & Hotel
                    </h3>

                    <p class="mt-[20px] flex-1 text-[14px] leading-[22.75px] text-[#4A5565]">
                       Update menus remotely, manage dynamic pricing, and launch day-part promotions designed to boost average order value.

                    </p>

                    <a href="{{ route('products.index') }}" class="mt-[20px] self-start w-[179.07px] h-[46px] 
               rounded-[9999px] border border-[#8EC5FF] 
               bg-[#EFF6FF] flex items-center justify-center">

                        <span class="text-[16px] leading-[24px] font-medium text-[#1447E6]">
                            View Products →
                        </span>

                    </a>

                </div>

            </div>

            <!-- ROW 2 -->

            <div class="w-full max-w-[373.33px] min-h-[444.25px] mx-auto bg-white rounded-[24px] border border-[#E5E7EB] 
              shadow-[0px_8px_10px_-6px_rgba(0,0,0,0.1),0px_20px_25px_-5px_rgba(0,0,0,0.1)] overflow-hidden">

                <img src="{{ asset('icons/ofc.webp') }}"
                    class="w-[calc(100%-2px)] h-[224px] object-cover m-[1px] rounded-t-[24px]" alt="Corporate Office Digital Signage Solutions" loading="lazy" decoding="async" />

                <div class="w-auto mx-6 sm:mx-8 mt-[17px] mb-6 flex flex-col">

                    <h3 class="text-[24px] leading-[32px] font-semibold text-[#101828]">
                        Corporate Offices
                    </h3>

                    <p class="mt-[20px] flex-1 text-[14px] leading-[22.75px] text-[#4A5565]">
                        Enhance internal communication, display real-time KPI dashboards, and simplify meeting room management with intelligent digital signage.

                    </p>

                    <a href="{{ route('industries.corporate') }}" class="mt-[20px] self-start w-[179.07px] h-[46px] 
               rounded-[9999px] border border-[#8EC5FF] 
               bg-[#EFF6FF] flex items-center justify-center">

                        <span class="text-[16px] leading-[24px] font-medium text-[#1447E6]">
                            View Products →
                        </span>

                    </a>

                </div>

            </div>

            <div class="w-full max-w-[373.33px] min-h-[444.25px] mx-auto bg-white rounded-[24px] border border-[#E5E7EB] 
              shadow-[0px_8px_10px_-6px_rgba(0,0,0,0.1),0px_20px_25px_-5px_rgba(0,0,0,0.1)] overflow-hidden">

                <img src="{{ asset('icons/fifthdivimg.webp') }}"
                    class="w-[calc(100%-2px)] h-[224px] object-cover m-[1px] rounded-t-[24px]" alt="Educational Digital Signage Solutions" loading="lazy" decoding="async" />

                <div class="w-auto mx-6 sm:mx-8 mt-[17px] mb-6 flex flex-col">

                    <h3 class="text-[24px] leading-[32px] font-semibold text-[#101828]">
                        Transit & Airports
                    </h3>

                    <p class="mt-[20px] flex-1 text-[14px] leading-[22.75px] text-[#4A5565]">
                        Deliver real-time FIDS updates, enable multilingual wayfinding, and generate advertising revenue through programmatic DOOH solutions.

                    </p>

                    <a href="{{ route('products.index') }}" class="mt-[20px] self-start w-[179.07px] h-[46px] 
               rounded-[9999px] border border-[#8EC5FF] 
               bg-[#EFF6FF] flex items-center justify-center">

                        <span class="text-[16px] leading-[24px] font-semibold text-[#1447E6]">
                            View Products →
                        </span>

                    </a>

                </div>

            </div>

            <div class="w-full max-w-[373.33px] min-h-[444.25px] mx-auto bg-white rounded-[24px] border border-[#E5E7EB] 
              shadow-[0px_8px_10px_-6px_rgba(0,0,0,0.1),0px_20px_25px_-5px_rgba(0,0,0,0.1)] overflow-hidden">

                <img src="{{ asset('icons/sixthdivimg.webp') }}"
                    class="w-[calc(100%-2px)] h-[224px] object-cover m-[1px] rounded-t-[24px]" alt="Airport and Transit Digital Signage Solutions" loading="lazy" decoding="async" />

                <div class="w-auto mx-6 sm:mx-8 mt-[17px] mb-6 flex flex-col">

                    <h3 class="text-[24px] leading-[32px] font-medium text-[#101828]">
                        Education
                    </h3>

                    <p class="mt-[20px] flex-1 text-[14px] leading-[22.75px] text-[#4A5565]">
                        Connect campuses with synchronized announcements, event schedules, and emergency broadcast notifications across multiple locations.
                    </p>

                    <a href="{{ route('products.index') }}" class="mt-[20px] self-start w-[179.07px] h-[46px] 
               rounded-[9999px] border border-[#8EC5FF] 
               bg-[#EFF6FF] flex items-center justify-center">

                        <span class="text-[16px] leading-[24px] font-medium text-[#1447E6]">
                            View Products →
                        </span>

                    </a>

                </div>

            </div>

        </section>
@endsection
