@extends('layouts.app', ['currentPage' => 3, 'marginTop' => 'mt-0', 'bodyClass' => 'flex justify-center bg-white overflow-x-hidden'])

@section('seo')
   @include('components.seo.seo-meta', [

    'title' => 'Digital Signage Services | NOC Monitoring, HaaS & Installation | TheLocads',

    'description' => 'Explore TheLocads digital signage services including 24/7 NOC monitoring, content strategy, Hardware as a Service, custom integrations, and professional installation support.',

    'keywords' => 'digital signage services, NOC monitoring, signage installation, Hardware as a Service, HaaS, content management strategy, custom signage integration, digital signage support, TheLocads services',

    'robots' => 'index, follow',

    'author' => 'TheLocads',

    'canonical' => url()->current(),

    'og_title' => 'Digital Signage Services | TheLocads',

    'og_description' => 'End-to-end digital signage services including NOC monitoring, content management, HaaS, integrations, and installation support.',

    'og_image' => asset('icons/servicesimg.svg'),

    'og_url' => url()->current(),

    'og_type' => 'website',

    'twitter_card' => 'summary_large_image',

    'twitter_title' => 'Digital Signage Services | TheLocads',

    'twitter_description' => 'Professional digital signage services for monitoring, content, hardware, integrations, and installation.',

    'twitter_image' => asset('icons/servicesimg.svg')

])
@endsection

@section('styles')
    <style>
        .page-sections > section {
            padding-bottom: 3rem;
        }

        .page-sections > section + section {
            margin-top: 0;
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
            .signage3-service-card {
                height: auto !important;
                min-height: 356px;
                padding: 32px !important;
                display: flex;
                flex-direction: column;
                gap: 20px;
            }

            .signage3-service-card > div {
                position: static !important;
                width: 100% !important;
                height: auto !important;
            }

            .signage3-service-card > div:first-child {
                width: 56px !important;
                flex-shrink: 0;
            }

            .signage3-service-card h3,
            .signage3-service-card p {
                width: 100% !important;
            }

            .signage3-noc-step-card {
                height: auto !important;
                min-height: 142px;
                padding: 48px 24px 24px !important;
            }

            .signage3-noc-step-card > div:first-child {
                left: 50% !important;
                transform: translateX(-50%);
            }

            .signage3-noc-step-card > div:last-child {
                position: static !important;
                width: 100% !important;
                text-align: center;
            }

            .signage3-noc-step-card h4,
            .signage3-noc-step-card p {
                text-align: center;
            }
        }
    </style>
@endsection

@section('content')


        <!-- ================= HEADER ================= -->
        <!-- 🔷 HEADER -->


        <!-- ================= HERO ================= -->
        <section class="w-screen relative left-1/2 right-1/2 -ml-[50vw] -mr-[50vw] min-h-[639.09px] bg-[#A3A3A3]">

            <!-- BACKGROUND IMAGE -->
            <img src="{{ asset('icons/serupt.webp') }}" class="absolute top-0 left-0 w-full h-full object-cover" alt="Digital Signage Services by TheLocads" onerror="this.remove()"  loading="eager" fetchpriority="high" decoding="async" />

            <!-- OVERLAY -->
            <div class="absolute inset-0 bg-black/40"></div>

            <!-- CONTENT WRAPPER -->
            <div class="absolute w-full max-w-[768px] min-h-[312px] top-[147.55px] left-1/2 -translate-x-1/2 px-4 sm:px-6 text-center">

                <!-- BADGE -->
                <div
                    class="w-[203.95px] h-[42px] mx-auto rounded-full border border-[#8EC5FF] bg-[#DBEAFE] flex items-center justify-center">
                    <span class="text-[16px] font-bold text-[#1447E6]">
                        Professional Services
                    </span>
                </div>

                <!-- HEADING -->
                <div class="w-full max-w-[768px] min-h-[144px] mt-[24px]">
                    <h1 class="text-white text-[38px] leading-[46px] sm:text-[50px] sm:leading-[60px] lg:text-[60px] lg:leading-[72px] font-medium tracking-[-1.5px]">
                        End - to - End
                        <span class="text-[#FF000C] tracking-[-1.5px]">
    <div>Services</div>
</span>
                    </h1>
                </div>

                <!-- PARAGRAPH -->
                <div class="w-full max-w-[768px] min-h-[78px] mt-[24px]">
                    <p class="text-white text-[18px] leading-[30px] sm:text-[22px] sm:leading-[34px] lg:text-[24px] lg:leading-[39px] font-normal">
                         We provide comprehensive solutions
                        to ensure your Digital Signage Network operates flawlessly.
                    </p>
                </div>

            </div>

        </section>

        <!-- ================= SERVICES GRID ================= -->
        <section class="w-full pt-16 lg:pt-[97px] px-4 sm:px-6 lg:px-[53.5px] mt-16 lg:mt-[92px] bg-white">

            <div class="w-full max-w-[1184px] min-h-[770px] mx-auto grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-[24px]">

                <!-- CARD 1 -->
                <div class="signage3-service-card w-full max-w-[373.33px] h-[356px] mx-auto bg-white rounded-[24px] border border-[#E5E7EB] relative">

                    <div
                        class="w-[56px] h-[56px] absolute top-[33px] left-[33px] rounded-[16px] border border-[#BEDBFF] bg-[#EFF6FF] flex items-center justify-center">
                        <img src="{{ asset('icons/networkicon.svg') }}" alt="Digital Signage Network Management Icon" loading="lazy" decoding="async">
                    </div>

                    <div class="w-[calc(100%-66px)] absolute top-[113px] left-[33px]">
                        <h3 class="text-[24px] leading-[32px] font-bold text-[#101828]">
                            Network Operations Center (NOC)
                        </h3>
                    </div>

                    <div class="w-[calc(100%-66px)] absolute top-[193px] left-[33px]">
                        <p class="text-[16px] leading-[26px] text-[#4A5565]">
                            Our state-of-the-art NOC monitors your digital signage
                             network 24/7, detecting and resolving issues before they impact operations.

                        </p>
                    </div>

                </div>


                <!-- CARD 2 -->
                <div class="signage3-service-card w-full max-w-[373.33px] h-[356px] mx-auto bg-white rounded-[24px] border border-[#E5E7EB] relative">

                    <div
                        class="w-[56px] h-[56px] absolute top-[33px] left-[33px] rounded-[16px] border border-[#BEDBFF] bg-[#EFF6FF] flex items-center justify-center">
                         <img src="{{ asset('icons/contenticon.svg') }}" alt="Digital Signage Hardware Solutions Icon" loading="lazy" decoding="async">
                    </div>

                    <div class="w-[calc(100%-66px)] absolute top-[113px] left-[33px]">
                        <h3 class="text-[24px] leading-[32px] font-bold text-[#101828]">
                            Content Management Strategy
                        </h3>
                    </div>

                    <div class="w-[calc(100%-66px)] absolute top-[193px] left-[33px]">
                        <p class="text-[16px] leading-[26px] text-[#4A5565]">
                          Our creative and strategy teams collaborate with you to build dynamic content calendars, design templates, and engaging messaging experiences.

                        </p>
                    </div>

                </div>


                <!-- CARD 3 -->
                <div class="signage3-service-card w-full max-w-[373.33px] h-[356px] mx-auto bg-white rounded-[24px] border border-[#E5E7EB] relative">

                    <div
                        class="w-[56px] h-[56px] absolute top-[33px] left-[33px] rounded-[16px] border border-[#BEDBFF] bg-[#EFF6FF] flex items-center justify-center">
                         <img src="{{ asset('icons/hardwareicon.svg') }}" alt="Digital Signage Hardware Icon" loading="lazy" decoding="async">
                    </div>

                    <div class="w-[calc(100%-66px)] absolute top-[113px] left-[33px]">
                        <h2 class="text-[24px] leading-[32px] font-bold text-[#101828]">
                            Hardware as a Service (HaaS)
                        </h2>
                    </div>

                    <div class="w-[calc(100%-66px)] absolute top-[193px] left-[33px]">
                        <p class="text-[16px] leading-[26px] text-[#4A5565]">
                            Reduce upfront infrastructure costs with our HaaS model, which includes premium displays, media players, 
                            and mounting solutions for a predictable monthly fee.


                        </p>
                    </div>

                </div>


                <!-- CARD 4 -->
                <div class="signage3-service-card w-full max-w-[373.33px] h-[356px] mx-auto bg-white rounded-[24px] border border-[#E5E7EB] relative">

                    <div
                        class="w-[56px] h-[56px] absolute top-[33px] left-[33px] rounded-[16px] border border-[#BEDBFF] bg-[#EFF6FF] flex items-center justify-center">
                         <img src="{{ asset('icons/customicon.svg') }}" alt="Custom Digital Signage Solutions Icon" loading="lazy" decoding="async">
                    </div>

                    <div class="w-[calc(100%-66px)] absolute top-[113px] left-[33px]">
                        <h3 class="text-[24px] leading-[32px] font-bold text-[#101828]">
                            Custom Software Integration
                        </h3>
                    </div>

                    <div class="w-[calc(100%-66px)] absolute top-[193px] left-[33px]">
                        <p class="text-[16px] leading-[26px] text-[#4A5565]">
                            
Need your screens to display live inventory, emergency alerts, or POS data? Our engineering team develops custom API integrations tailored to your operational needs.

                        </p>
                    </div>

                </div>


                <!-- CARD 5 -->
                <div class="signage3-service-card w-full max-w-[373.33px] h-[356px] mx-auto bg-white rounded-[24px] border border-[#E5E7EB] relative">

                    <div
                        class="w-[56px] h-[56px] absolute top-[33px] left-[33px] rounded-[16px] border border-[#BEDBFF] bg-[#EFF6FF] flex items-center justify-center">
                        <img src="{{ asset('icons/whiteicon.svg') }}"  alt="Premium Support Services Icon" loading="lazy" decoding="async">
                    </div>

                    <div class="w-[calc(100%-66px)] absolute top-[113px] left-[33px]">
                        <h3 class="text-[24px] leading-[32px] font-bold text-[#101828]">
                            White-Labelling <br> Solutions
                        </h3>
                    </div>

                    <div class="w-[calc(100%-66px)] absolute top-[193px] left-[33px]">
                        <p class="text-[16px] leading-[26px] text-[#4A5565]">
                            From planning and installation to final deployment, our certified experts deliver seamless white-label solutions with precision, reliability, and efficiency.
                        </p>
                    </div>
                    

                </div>

                <!-- CARD 6 -->
                <div class="signage3-service-card w-full max-w-[373.33px] h-[356px] mx-auto bg-white rounded-[24px] border border-[#E5E7EB] relative">

                    <div
                        class="w-[56px] h-[56px] absolute top-[33px] left-[33px] rounded-[16px] border border-[#BEDBFF] bg-[#EFF6FF] flex items-center justify-center">
                        <img src="{{ asset('icons/cloud.svg') }}" alt="Cloud CMS Services Icon" loading="lazy" decoding="async">
                    </div>

                    <div class="w-[calc(100%-66px)] absolute top-[113px] left-[33px]">
                        <h3 class="text-[24px] leading-[32px] font-bold text-[#101828]">
                            Software as a Service (SaaS)
                        </h3>
                    </div>

                    <div class="w-[calc(100%-66px)] absolute top-[193px] left-[33px]">
                        <p class="text-[16px] leading-[26px] text-[#4A5565]">
                            Access our cloud-based digital signage software with simple subscriptions, regular updates, secure hosting, and scalable management for every screen.
                        </p>
                    </div>

                </div>

            </div>
        </section>

        <!-- ================= NOC SECTION ================= -->
        <section class="w-screen relative left-1/2 right-1/2 -ml-[50vw] -mr-[50vw] min-h-[519px] bg-[#F9FAFB] border-t border-[#E5E7EB] pt-16 lg:pt-[97px] px-4 sm:px-6 lg:px-[53.5px]">

            <!-- ================= INNER ================= -->
            <div class="w-full max-w-[1280px] mx-auto">

                <!-- ================= HEADING BLOCK ================= -->
                <div class="w-full max-w-[768px] mx-auto flex flex-col items-center gap-[24px]">

                    <!-- HEADING -->
                    <div class="w-full min-h-[48px] text-center">
                        <h2 class="text-[36px] leading-[40px] sm:text-[42px] sm:leading-[44px] lg:text-[48px] lg:leading-[48px] font-bold text-[#101828]">
                            How Our NOC Works
                        </h2>
                    </div>

                    <!-- PARAGRAPH -->
                    <div class="w-full min-h-[28px] text-center">
                        <p class="text-[18px] leading-[28px] text-[#4A5565]">
                            Proactive monitoring means zero downtime for your critical communications.
                        </p>
                    </div>

                </div>


                <!-- ================= STEPS ================= -->
                <div class="w-full max-w-[1024px] min-h-[162px] mx-auto mt-[48px] lg:mt-[64px] relative flex flex-col lg:flex-row justify-between gap-[32px] lg:gap-0">

                    <!-- CONNECTING LINE -->
                    <div class="hidden lg:block absolute top-[81px] left-0 w-full h-[2px] bg-[#E5E7EB]"></div>


                    <!-- STEP 1 -->
                    <div
                        class="signage3-noc-step-card w-full max-w-[320px] h-[162px] mx-auto bg-white rounded-[16px] border border-[#E5E7EB] shadow-[0_25px_50px_-12px_rgba(0,0,0,0.08)] relative">

                        <!-- NUMBER -->
                        <div
                            class="absolute top-[-23px] left-[136px] w-[48px] h-[48px] rounded-full bg-[#155DFC] text-white flex items-center justify-center border-[2px] border-white shadow-[0_0_20px_rgba(37,99,235,0.6)]">
                            1
                        </div>

                        <!-- CONTENT -->
                        <div class="absolute top-[49px] left-[33px] w-[254px] text-center">

                            <h4 class="text-[20px] leading-[28px] font-bold text-[#101828]">
                                Continuous Monitoring
                            </h4>

                            <p class="text-[14px] leading-[20px] text-[#4A5565] mt-[12px]">
                                Heartbeat checks every 30 seconds to all connected screens globally.
                            </p>

                        </div>

                    </div>


                    <!-- STEP 2 -->
                    <div
                        class="signage3-noc-step-card w-full max-w-[320px] h-[162px] mx-auto bg-white rounded-[16px] border border-[#E5E7EB] shadow-[0_25px_50px_-12px_rgba(0,0,0,0.08)] relative">

                        <div
                            class="absolute top-[-23px] left-[136px] w-[48px] h-[48px] rounded-full bg-[#155DFC] text-white flex items-center justify-center border-[2px] border-white shadow-[0_0_20px_rgba(37,99,235,0.6)]">
                            2
                        </div>

                        <div class="absolute top-[49px] left-[33px] w-[254px] text-center">

                            <h4 class="text-[20px] leading-[28px] font-bold text-[#101828]">
                                Automated Alerts
                            </h4>

                            <p class="text-[14px] leading-[20px] text-[#4A5565] mt-[12px]">
                                AI-driven detection of issues ensures faster resolution before downtime.
                            </p>

                        </div>

                    </div>


                    <!-- STEP 3 -->
                    <div
                        class="signage3-noc-step-card w-full max-w-[320px] h-[162px] mx-auto bg-white rounded-[16px] border border-[#E5E7EB] shadow-[0_25px_50px_-12px_rgba(0,0,0,0.08)] relative">

                        <div
                            class="absolute top-[-23px] left-[136px] w-[48px] h-[48px] rounded-full bg-[#155DFC] text-white flex items-center justify-center border-[2px] border-white shadow-[0_0_20px_rgba(37,99,235,0.6)]">
                            3
                        </div>

                        <div class="absolute top-[49px] left-[33px] w-[254px] text-center">

                            <h4 class="text-[20px] leading-[28px] font-bold text-[#101828]">
                                Rapid Resolution
                            </h4>

                            <p class="text-[14px] leading-[20px] text-[#4A5565] mt-[12px]">
                                Issues are resolved quickly to minimize downtime and ensure seamless operations.
                            </p>

                        </div>

                    </div>

                </div>

            </div>
        </section>

        <!-- ================= CTA SECTION ================= -->
        <section class="w-screen relative left-1/2 right-1/2 -ml-[50vw] -mr-[50vw] border-y border-[#C7E7FF] bg-[linear-gradient(135deg,#2BA7E3_0%,#3B82F6_100%)] px-4 sm:px-6">
            <div class="mx-auto flex w-full max-w-[1280px] justify-center py-10 sm:py-12 lg:py-14">
                <div class="w-full max-w-[640px] text-center text-white">
                    <h2 class="text-[24px] font-bold leading-[32px] sm:text-[30px] sm:leading-[38px] lg:text-[36px] lg:leading-[44px]">
                        Transform Your Business With Smart Digital Signage
                    </h2>

                    <p class="mx-auto mt-3 max-w-[480px] text-[15px] leading-[24px] text-white/90 sm:text-[16px] sm:leading-[26px]">
                        Connect with our experts to discuss Digital Signage
                    </p>

                    <div class="mt-5 flex flex-col items-center gap-3 text-[15px] font-medium leading-[22px] sm:text-[16px] sm:leading-[24px]">
                        <a href="mailto:info@thelocads.com" class="transition hover:text-white/80">
                            Email: info@thelocads.com
                        </a>
                        <a href="tel:+919911916600" class="transition hover:text-white/80">
                            Call: +91 9911916600
                        </a>
                    </div>

                    <div class="mt-7 flex justify-center">
                        <a href="{{ route('contact.alt') }}" class="inline-flex min-h-[42px] items-center justify-center rounded-full bg-white px-6 text-[15px] font-bold leading-[22px] text-[#155DFC] shadow-[0_18px_40px_-18px_rgba(0,0,0,0.35)] transition hover:bg-[#EFF6FF]">
                            Get in Touch
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= FOOTER ================= -->
@endsection
