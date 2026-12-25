@extends('layouts.app', ['currentPage' => 2, 'bodyClass' => 'bg-white flex justify-center overflow-x-hidden'])

@section('seo')
    @include('components.seo.seo-meta', [
        

    'title' => 'About The Locads | Digital Signage Experts & Smart Display Solutions',

    'description' => 'Learn about The Locads, our mission, vision, and expertise in cloud-powered digital signage and smart display solutions for businesses.',

    'keywords' => 'about The Locads, digital signage experts, signage company, smart display solutions, digital signage company, commercial display systems, cloud signage solutions',

    'robots' => 'index, follow',

    'author' => 'TheLocads',

    'canonical' => url()->current(),

    'og_title' => 'About The Locads | Digital Signage Experts',

    'og_description' => 'Discover The Locads and our expertise in digital signage and smart commercial display solutions.',

    'og_image' => asset('icons/about1.webp'),

    'og_url' => url()->current(),

    'og_type' => 'website',

    'twitter_card' => 'summary_large_image',

    'twitter_title' => 'About The Locads | Digital Signage Experts',

    'twitter_description' => 'Cloud-powered digital signage and smart display experts.',

    'twitter_image' => asset('icons/about1.webp')

    ])
@endsection

@section('content')

    <!-- ================= TOP LEVEL ================= -->

        <!-- 🔷 HEADER -->



        <!-- ================= HERO SECTION ================= -->
        <section class="w-full min-h-[520px] px-4 pb-16 pt-8 sm:px-6 sm:pt-10 lg:px-[53.5px] lg:pb-[120px] lg:pt-[32px]">

            <!-- INNER CONTAINER -->
            <div class="w-full max-w-[1280px] min-h-[411.33px] mx-auto flex flex-col lg:flex-row justify-between items-start gap-10 lg:gap-12">

                <!-- LEFT CONTENT -->
                <div class="w-full max-w-[616px] min-h-[273.5px] flex flex-col gap-[24px] lg:ml-[44px] lg:mt-[24px]">

                    <!-- HEADING -->
                    <div class="w-full max-w-[503px] min-h-[144px]">
                        <h1 class="break-words font-[Inter] font-bold text-[40px] leading-[48px] sm:text-[50px] sm:leading-[60px] lg:text-[60px] lg:leading-[72px] tracking-[0px] sm:tracking-[-1.5px] text-black">
                            Redefining Visual
                            <span class="bg-clip-text text-transparent tracking-[0px] sm:tracking-[-1.8px]" style="background-image: linear-gradient(90deg, #E7000B 0%, #155DFC 100%); background-size: 116% 100%; background-position: left center;"> Communication</span>
                        </h1>
                    </div>

                    <!-- PARAGRAPH -->
                    <div class="w-full max-w-[616px] min-h-[98px]">
                        <p class="font-normal text-[20px] leading-[32.5px] text-[#4A5565]">
                            Since 2012, TheLocads has delivered innovative cloud-based digital signage solutions, helping businesses
                             enhance engagement, strengthen brand visibility, and create impactful experiences.
                        </p>
                    </div>

                </div>

                <!-- RIGHT IMAGE -->
                <div
                    class="w-full max-w-[594px] h-[280px] sm:h-[326px] lg:h-[326px] rounded-[24px] overflow-hidden border border-[#8EC5FF] shadow-[0_0_50px_rgba(37,99,235,0.3)]">

                    <img src="{{ asset('icons/about1.webp') }}" class="w-full h-full object-cover" alt="About TheLocads Digital Signage Solutions" loading="eager" fetchpriority="high" decoding="async">

                </div>

            </div>
        </section>

        <!-- ================= ABOUT US CONTENT SECTION ================= -->
        <section class="w-full px-4 pb-12 pt-4 sm:px-6 sm:pt-6 lg:px-[53.5px] lg:pb-[64px] lg:pt-[24px]">
            <div class="mx-auto flex w-full max-w-[1184px] flex-col items-stretch gap-10 lg:flex-row lg:gap-12">
                <div class="w-full max-w-[500px] overflow-hidden rounded-[24px] border border-[#E5E7EB]">
                    <img src="{{ asset('icons/aboutupdated.webp') }}" class="h-full w-full object-cover" alt="TheLocads Digital Signage Team and Services" loading="lazy" decoding="async">
                </div>

                <div class="w-full max-w-[640px]">
                    <h2 class="w-fit bg-clip-text text-center text-[30px] leading-[36px] font-bold text-transparent lg:text-left" style="background-image: linear-gradient(90deg, #E7000B 0%, #155DFC 100%); background-size: 100% 100%; background-position: left center;">
                        About Us
                    </h2>

                    <div class="mt-[38px] space-y-[18px] text-[20px] leading-[32.5px] text-[#4A5565]">
                        <p>
                            Be it a promotion or running content or advertisement, we offer signage solutions to meet end to end requirements. We do believe in all end to end services from software solutions to hardware and content over screens. Our effort is to work with our customers to raise their brand level by sharing valuable content over screen or create awareness through signage screens even in the remotest of areas.
                        </p>

                        <p>
                            TheLocads is a co-brand of Enigma focusing on indoor and outdoor advertisement. TheLocads allows customers to extend their reach to end customers by sharing product information and offers at will. Customers can devise strategy and change content at will.
                        </p>

                        <p>
                            Be a part of us and avail an excellent opportunity to earn handsome.
                        </p>
                    </div>

                    <div class="mt-[12px] text-[#4A5565]">
                        <h3 class="text-[26px] leading-[34px] font-bold">
                            Some of our Esteemed Clients
                        </h3>

                        <ol class="mt-[8px] list-decimal pl-[48px] text-[20px] leading-[32.5px]">
                            <li>GMR Group, Delhi</li>
                            <li>JP Hospital, Gr.Noida</li>
                            <li>Patio Club, Gurgaon</li>
                            <li>Jaipuria Institute, Noida</li>
                            <li>Trion, Noida</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= STATS SECTION ================= -->
        <section class="relative left-1/2 right-1/2 -ml-[50vw] -mr-[50vw] w-screen min-h-[366px] bg-[#F9FAFB] px-4 pb-12 pt-14 sm:px-6 sm:pt-16 lg:px-[101.5px] lg:pb-16 lg:pt-[80px]">

            <!-- INNER CONTAINER -->
            <div class="w-full max-w-[1184px] min-h-[206px] mx-auto grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-[24px]">

                <!-- CARD 1 -->
                <div class="flex h-[206px] w-full max-w-[272px] flex-col items-center justify-center gap-4 rounded-[16px] border border-[#E5E7EB] bg-white px-6 text-center">

                    <!-- ICON -->
                    <div class="flex h-[48px] w-[48px] items-center justify-center rounded-full bg-[#DBEAFE]">
                        <img src="{{ asset('icons/40plusicon.svg') }}" alt="40 Plus Cities Presence Icon" loading="lazy" decoding="async">
                    </div>

                    <!-- NUMBER -->
                    <div class="h-[40px] w-full">
                        <h2 class="text-[36px] leading-[40px] font-bold text-[#101828]">3+</h2>
                    </div>

                    <!-- LABEL -->
                    <div class="min-h-[20px] w-full">
                        <p class="text-[14px] leading-[20px] tracking-[0.7px] uppercase font-medium text-[#4A5565]">
                            Countries Served
                        </p>
                    </div>

                </div>

                <!-- CARD 2 -->
                <div class="flex h-[206px] w-full max-w-[272px] flex-col items-center justify-center gap-4 rounded-[16px] border border-[#E5E7EB] bg-white px-6 text-center">

                    <div class="flex h-[48px] w-[48px] items-center justify-center rounded-full bg-[#DBEAFE]">
                        <img src="{{ asset('icons/happyicon.svg') }}" alt="Happy Clients Icon" loading="lazy" decoding="async">
                    </div>

                    <div class="h-[40px] w-full">
                        <h2 class="text-[36px] leading-[40px] font-bold text-[#101828]">240+</h2>
                    </div>

                    <div class="min-h-[20px] w-full">
                        <p class="text-[14px] leading-[20px] tracking-[0.7px] uppercase font-medium text-[#4A5565]">
                            Happy Clients
                        </p>
                    </div>

                </div>

                <!-- CARD 3 -->
                <div class="flex h-[206px] w-full max-w-[272px] flex-col items-center justify-center gap-4 rounded-[16px] border border-[#E5E7EB] bg-white px-6 text-center">

                    <div class="flex h-[48px] w-[48px] items-center justify-center rounded-full bg-[#DBEAFE]">
                        <img src="{{ asset('icons/screenicon.svg') }}" alt="Managed Screens Icon" loading="lazy" decoding="async">
                    </div>

                    <div class="h-[40px] w-full">
                        <h2 class="text-[36px] leading-[40px] font-bold text-[#101828]">2.4k+</h2>
                    </div>

                    <div class="min-h-[20px] w-full">
                        <p class="text-[14px] leading-[20px] tracking-[0.7px] uppercase font-medium text-[#4A5565]">
                            Screens Deployed
                        </p>
                    </div>

                </div>

                <!-- CARD 4 -->
                <div class="flex h-[206px] w-full max-w-[272px] flex-col items-center justify-center gap-4 rounded-[16px] border border-[#E5E7EB] bg-white px-6 text-center">

                    <div class="flex h-[48px] w-[48px] items-center justify-center rounded-full bg-[#DBEAFE]">
                        <img src="{{ asset('icons/uptimeivon.svg') }}" alt="99.9 Percent Uptime Icon" loading="lazy" decoding="async">
                    </div>

                    <div class="h-[40px] w-full">
                        <h2 class="text-[36px] leading-[40px] font-bold text-[#101828]">99.5%</h2>
                    </div>

                    <div class="min-h-[20px] w-full">
                        <p class="text-[14px] leading-[20px] tracking-[0.7px] uppercase font-medium text-[#4A5565]">
                            Uptime SLA
                        </p>
                    </div>

                </div>

            </div>
        </section>


        <!-- ================= MISSION / VISION ================= -->
        <section class="mx-auto mt-[24px] flex w-full max-w-[1280px] flex-col gap-14 px-4 pb-12 pt-8 sm:px-6 sm:pt-10 lg:gap-[96px] lg:px-[48px] lg:pb-16 lg:pt-0">

            <!-- ================= MISSION ================= -->
            <div class="w-full max-w-[1184px] min-h-[402px] flex flex-col lg:flex-row justify-between items-center lg:items-start gap-10 lg:gap-12">

                <!-- LEFT CONTENT -->
                <div class="w-full max-w-[568px] min-h-[151.75px] flex flex-col items-center lg:items-start gap-[24px] lg:mt-[125.13px]">

                    <!-- HEADING -->
                    <div class="w-full max-w-[212px] min-h-[40px] text-center lg:text-left">
                        <h2 class="text-[36px] leading-[40px] font-bold text-[#101828]">
                            Our Mission
                        </h2>
                    </div>

                    <!-- PARAGRAPH -->
                    <div class="w-full max-w-[568px] min-h-[88px] text-center lg:text-left">
                        <p class="text-[18px] leading-[29.25px] text-[#4A5565]">
                            To democratize digital signage by providing scalable,
                            easy-to-use, and affordable solutions that empower
                            businesses of all sizes to communicate more effectively
                            with their audience.
                        </p>
                    </div>

                </div>

                <!-- RIGHT IMAGE -->
                <div
                    class="w-full max-w-[568px] h-[280px] sm:h-[360px] lg:h-[402px] rounded-[24px] overflow-hidden border border-[#BEDBFF] shadow-[0_0_40px_rgba(37,99,235,0.2)]">
                    <img src="{{ asset('icons/our.webp') }}" class="w-full h-full object-cover"  alt="TheLocads Mission Image" loading="lazy" decoding="async" />
                </div>

            </div>


            <!-- ================= VISION ================= -->
            <div class="w-full max-w-[1184px] min-h-[402px] flex flex-col lg:flex-row justify-between items-center lg:items-start gap-10 lg:gap-12">

                <!-- LEFT IMAGE -->
                <div
                    class="w-full max-w-[568px] h-[280px] sm:h-[360px] lg:h-[402px] rounded-[24px] overflow-hidden border border-[#AD46FF]/20 shadow-[0_0_40px_rgba(168,85,247,0.2)]">
                    <img src="{{ asset('icons/ourv.webp') }}" class="w-full h-full object-cover" alt="TheLocads Vision Image" loading="lazy" decoding="async" />
                </div>

                <!-- RIGHT CONTENT -->
                <div class="w-full max-w-[568px] min-h-[151.75px] flex flex-col items-center lg:items-start gap-[24px] lg:mt-[125.13px]">

                    <!-- HEADING -->
                    <div class="w-full max-w-[212px] min-h-[40px] text-center lg:text-left">
                        <h2 class="text-[36px] leading-[40px] font-bold text-[#101828]">
                            Our Vision
                        </h2>
                    </div>

                    <!-- PARAGRAPH -->
                    <div class="w-full max-w-[568px] min-h-[88px] text-center lg:text-left">
                        <p class="text-[18px] leading-[29.25px] text-[#4A5565]">
                            A world where every physical space is dynamically connected,
                            delivering context-aware, hyper-personalized information and
                            experiences in real-time.
                        </p>
                    </div>

                </div>

            </div>

        </section>

        <!-- ================= FOOTER ================= -->
@endsection
