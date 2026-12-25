@extends('layouts.app', ['currentPage' => 6, 'bodyClass' => 'bg-white flex justify-center overflow-x-hidden'])

@section('seo')
    @include('components.seo.seo-meta', [
        'title' => 'Enterprise Corporate Digital Signage Solutions | TheLocads',
        'description' => 'Enhance workplace communication, display real-time KPI metrics, and simplify meeting room bookings with smart corporate office digital signage from TheLocads.',
        'keywords' => 'corporate digital signage, office display screens, workplace communication signs, meeting room displays, conference room scheduling, corporate communications, lobby video walls, TheLocads',
        'robots' => 'index, follow',
        'author' => 'TheLocads',
        'canonical' => url()->current(),
        'og_title' => 'Transform Workspaces with Corporate Digital Signage | TheLocads',
        'og_description' => 'Boost employee engagement, unify internal communications, and optimize conference room utilization with corporate smart displays.',
        'og_image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80',
        'og_url' => url()->current(),
        'og_type' => 'website',
        'twitter_card' => 'summary_large_image',
        'twitter_title' => 'Enterprise Corporate Digital Signage Solutions | TheLocads',
        'twitter_description' => 'Modernize your enterprise workplace with cloud-managed displays built for real-time internal communications and meeting scheduling.',
        'twitter_image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80'
    ])
@endsection

@section('content')


        <section class="w-screen relative left-1/2 right-1/2 -ml-[50vw] -mr-[50vw] min-h-[547.8px] bg-[#A3A3A3] flex justify-center overflow-hidden">
            <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1600&q=80" class="absolute inset-0 w-full h-full object-cover" alt="Modern Corporate Office Environment Powered by Digital Signage" loading="eager" fetchpriority="high" decoding="async" />
            <div class="absolute inset-0 bg-black/45"></div>

            <div class="w-full max-w-[1387px] min-h-[547.8px] relative">
                <div class="relative z-10 w-full max-w-[1280px] min-h-[547.8px] mx-auto pt-16 sm:pt-20 lg:pt-[96px] px-4 sm:px-6 lg:px-[48px] flex items-center justify-center">
                    <div class="w-full max-w-[850px] mx-auto flex flex-col items-center gap-[20px] sm:gap-[24px]">
                        <h1 class="w-full text-[36px] leading-[44px] sm:text-[48px] sm:leading-[56px] lg:text-[60px] lg:leading-[72px] tracking-[-1.5px] font-bold text-white text-center">
                            Connect Your Workplace with <br>
                            <span class="text-[#FF000C]">Corporate Signage</span>
                        </h1>
                        <p class="w-full max-w-[720px] text-[18px] leading-[30px] sm:text-[22px] sm:leading-[34px] lg:text-[24px] lg:leading-[39px] text-white text-center">
                            Unify internal communications, align cross-functional teams with live dashboards, and deliver an elevated brand experience for visitors.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="w-full max-w-[1184px] px-4 sm:px-6 lg:px-0 mx-auto mt-14 sm:mt-20 lg:mt-[96px] mb-14 sm:mb-20 lg:mb-[92px]">
             
            <div class="text-center mb-12">
                <h2 class="text-[32px] sm:text-[40px] font-bold text-[#101828] tracking-tight">Smart Signage Ecosystem for Enterprise Offices</h2>
                <p class="text-[#4A5565] mt-4 max-w-[650px] mx-auto text-[16px]">From interactive receptionist areas to dynamic breakrooms, deploy scalable visual infrastructure across your workspace.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-[24px] lg:gap-[32px]">

                <div class="w-full max-w-[373.33px] min-h-[444.25px] mx-auto bg-white rounded-[24px] border border-[#E5E7EB] shadow-[0px_8px_10px_-6px_rgba(0,0,0,0.1),0px_20px_25px_-5px_rgba(0,0,0,0.1)] overflow-hidden flex flex-col">
                    <img src="https://images.unsplash.com/photo-1497215728101-856f4ea42174?auto=format&fit=crop&w=600&q=80" class="w-[calc(100%-2px)] h-[224px] object-cover m-[1px] rounded-t-[24px]" alt="High-Impact Corporate Lobby Video Walls" loading="lazy" decoding="async" />
                    <div class="w-auto mx-6 sm:mx-8 mt-[17px] mb-6 flex flex-col flex-1">
                        <h3 class="text-[22px] leading-[30px] font-semibold text-[#101828]">Lobby Welcome Walls</h3>
                        <p class="mt-[12px] flex-1 text-[14px] leading-[22.75px] text-[#4A5565]">
                            Make a lasting premium impression on clients and visitors using fine-pitch seamless LED panels displaying high-definition corporate identity.
                        </p>
                        <a href="{{ route('products.index') }}" class="mt-[20px] self-start w-[179.07px] h-[46px] rounded-[9999px] border border-[#8EC5FF] bg-[#EFF6FF] flex items-center justify-center group hover:bg-[#1447E6] transition-colors duration-300">
                            <span class="text-[16px] leading-[24px] font-medium text-[#1447E6] group-hover:text-white">View Video Walls →</span>
                        </a>
                    </div>
                </div>

                <div class="w-full max-w-[373.33px] min-h-[444.25px] mx-auto bg-white rounded-[24px] border border-[#E5E7EB] shadow-[0px_8px_10px_-6px_rgba(0,0,0,0.1),0px_20px_25px_-5px_rgba(0,0,0,0.1)] overflow-hidden flex flex-col">
                    <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=600&q=80" class="w-[calc(100%-2px)] h-[224px] object-cover m-[1px] rounded-t-[24px]" alt="Real-time KPI and BI Data Dashboards on Office Wall Screens" loading="lazy" decoding="async" />
                    <div class="w-auto mx-6 sm:mx-8 mt-[17px] mb-6 flex flex-col flex-1">
                        <h3 class="text-[22px] leading-[30px] font-semibold text-[#101828]">Live KPI Dashboards</h3>
                        <p class="mt-[12px] flex-1 text-[14px] leading-[22.75px] text-[#4A5565]">
                            Keep production teams aligned by broadcasting live PowerBI, Salesforce, or custom performance metrics across specific department walls.
                        </p>
                        <a href="{{ route('products.index') }}" class="mt-[20px] self-start w-[179.07px] h-[46px] rounded-[9999px] border border-[#8EC5FF] bg-[#EFF6FF] flex items-center justify-center group hover:bg-[#1447E6] transition-colors duration-300">
                            <span class="text-[16px] leading-[24px] font-medium text-[#1447E6] group-hover:text-white">Explore Displays →</span>
                        </a>
                    </div>
                </div>

                <div class="w-full max-w-[373.33px] min-h-[444.25px] mx-auto bg-white rounded-[24px] border border-[#E5E7EB] shadow-[0px_8px_10px_-6px_rgba(0,0,0,0.1),0px_20px_25px_-5px_rgba(0,0,0,0.1)] overflow-hidden flex flex-col">
                    <img src="{{ asset('icons/room.svg') }}" class="w-[calc(100%-2px)] h-[224px] object-cover m-[1px] rounded-t-[24px]" alt="Meeting Room Scheduling Panels outside Conference Rooms" loading="lazy" decoding="async" />
                    <div class="w-auto mx-6 sm:mx-8 mt-[17px] mb-6 flex flex-col flex-1">
                        <h3 class="text-[22px] leading-[30px] font-semibold text-[#101828]">Room Scheduling Panels</h3>
                        <p class="mt-[12px] flex-1 text-[14px] leading-[22.75px] text-[#4A5565]">
                            Eliminate double bookings with smart room status displays that integrate tightly with Google Workspace, Outlook, and internal calendars.
                        </p>
                        <a href="{{ route('products.index') }}" class="mt-[20px] self-start w-[179.07px] h-[46px] rounded-[9999px] border border-[#8EC5FF] bg-[#EFF6FF] flex items-center justify-center group hover:bg-[#1447E6] transition-colors duration-300">
                            <span class="text-[16px] leading-[24px] font-medium text-[#1447E6] group-hover:text-white">View Panels →</span>
                        </a>
                    </div>
                </div>

                <div class="w-full max-w-[373.33px] min-h-[444.25px] mx-auto bg-white rounded-[24px] border border-[#E5E7EB] shadow-[0px_8px_10px_-6px_rgba(0,0,0,0.1),0px_20px_25px_-5px_rgba(0,0,0,0.1)] overflow-hidden flex flex-col">
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=600&q=80" class="w-[calc(100%-2px)] h-[224px] object-cover m-[1px] rounded-t-[24px]" alt="Internal Workplace Communications and Staff Announcement Screens" loading="lazy" decoding="async" />
                    <div class="w-auto mx-6 sm:mx-8 mt-[17px] mb-6 flex flex-col flex-1">
                        <h3 class="text-[22px] leading-[30px] font-semibold text-[#101828]">Internal Corporate Hubs</h3>
                        <p class="mt-[12px] flex-1 text-[14px] leading-[22.75px] text-[#4A5565]">
                            Publish HR announcements, highlight company achievements, introduce new team additions, and drive high cultural alignment.
                        </p>
                        <a href="{{ route('products.index') }}" class="mt-[20px] self-start w-[179.07px] h-[46px] rounded-[9999px] border border-[#8EC5FF] bg-[#EFF6FF] flex items-center justify-center group hover:bg-[#1447E6] transition-colors duration-300">
                            <span class="text-[16px] leading-[24px] font-medium text-[#1447E6] group-hover:text-white">Learn More →</span>
                        </a>
                    </div>
                </div>

                <div class="w-full max-w-[373.33px] min-h-[444.25px] mx-auto bg-white rounded-[24px] border border-[#E5E7EB] shadow-[0px_8px_10px_-6px_rgba(0,0,0,0.1),0px_20px_25px_-5px_rgba(0,0,0,0.1)] overflow-hidden flex flex-col">
                    <img src="{{ asset('icons/waylogo.webp') }}" class="w-[calc(100%-2px)] h-[224px] object-cover m-[1px] rounded-t-[24px]" alt="Interactive Corporate Campus Wayfinding Directories" loading="lazy" decoding="async" />
                    <div class="w-auto mx-6 sm:mx-8 mt-[17px] mb-6 flex flex-col flex-1">
                        <h3 class="text-[22px] leading-[30px] font-semibold text-[#101828]">Corporate Wayfinding</h3>
                        <p class="mt-[12px] flex-1 text-[14px] leading-[22.75px] text-[#4A5565]">
                            Help visitors navigate massive corporate complexes or multi-floor facilities using sleek interactive maps and searchable floor directories.
                        </p>
                        <a href="{{ route('products.index') }}" class="mt-[20px] self-start w-[179.07px] h-[46px] rounded-[9999px] border border-[#8EC5FF] bg-[#EFF6FF] flex items-center justify-center group hover:bg-[#1447E6] transition-colors duration-300">
                            <span class="text-[16px] leading-[24px] font-medium text-[#1447E6] group-hover:text-white">View Directories →</span>
                        </a>
                    </div>
                </div>

                <div class="w-full max-w-[373.33px] min-h-[444.25px] mx-auto bg-white rounded-[24px] border border-[#E5E7EB] shadow-[0px_8px_10px_-6px_rgba(0,0,0,0.1),0px_20px_25px_-5px_rgba(0,0,0,0.1)] overflow-hidden flex flex-col">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=600&q=80" class="w-[calc(100%-2px)] h-[224px] object-cover m-[1px] rounded-t-[24px]" alt="Enterprise Central Cloud CMS Workspace Control Panel" loading="lazy" decoding="async" />
                    <div class="w-auto mx-6 sm:mx-8 mt-[17px] mb-6 flex flex-col flex-1">
                        <h3 class="text-[22px] leading-[30px] font-semibold text-[#101828]">Enterprise Cloud CMS</h3>
                        <p class="mt-[12px] flex-1 text-[14px] leading-[22.75px] text-[#4A5565]">
                            Manage multi-regional screens through a secure cloud CMS featuring SOC2 compliance, single sign-on (SSO), and absolute access control.
                        </p>
                        <a href="{{ route('products.index') }}" class="mt-[20px] self-start w-[179.07px] h-[46px] rounded-[9999px] border border-[#8EC5FF] bg-[#EFF6FF] flex items-center justify-center group hover:bg-[#1447E6] transition-colors duration-300">
                            <span class="text-[16px] leading-[24px] font-medium text-[#1447E6] group-hover:text-white">Software Info →</span>
                        </a>
                    </div>
                </div>

            </div>
        </section>

@endsection
