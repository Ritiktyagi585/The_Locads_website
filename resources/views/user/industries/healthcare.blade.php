@extends('layouts.app', ['currentPage' => 6, 'bodyClass' => 'bg-white flex justify-center overflow-x-hidden'])

@section('seo')
    @include('components.seo.seo-meta', [
        'title' => 'Digital Signage Solutions for Healthcare & Hospitals | TheLocads',
        'description' => 'Enhance patient experiences, reduce perceived wait times, and simplify facility navigation with healthcare digital signage and smart clinic displays from TheLocads.',
        'keywords' => 'healthcare digital signage, hospital displays, clinic digital signs, patient check-in kiosks, digital wayfinding healthcare, medical display screens, emergency alert signs, TheLocads',
        'robots' => 'index, follow',
        'author' => 'TheLocads',
        'canonical' => url()->current(),
        'og_title' => 'Streamline Patient Journeys with Healthcare Digital Signage | TheLocads',
        'og_description' => 'Improve operational efficiency, manage queues smoothly, and broadcast critical medical updates dynamically across hospital networks.',
        'og_image' => 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=1200&q=80',
        'og_url' => url()->current(),
        'og_type' => 'website',
        'twitter_card' => 'summary_large_image',
        'twitter_title' => 'Digital Signage Solutions for Healthcare & Hospitals | TheLocads',
        'twitter_description' => 'Modernize medical environments, direct patients effectively, and optimize internal communications with cloud-managed healthcare screens.',
        'twitter_image' => 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=1200&q=80'
    ])
@endsection

@section('content')


        <section class="w-screen relative left-1/2 right-1/2 -ml-[50vw] -mr-[50vw] min-h-[547.8px] bg-[#A3A3A3] flex justify-center overflow-hidden">
            <img src="https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=1600&q=80" class="absolute inset-0 w-full h-full object-cover" alt="Smart Connected Hospital Digital Signage System" loading="eager" fetchpriority="high" decoding="async" />
            <div class="absolute inset-0 bg-black/45"></div>

            <div class="w-full max-w-[1387px] min-h-[547.8px] relative">
                <div class="relative z-10 w-full max-w-[1280px] min-h-[547.8px] mx-auto pt-16 sm:pt-20 lg:pt-[96px] px-4 sm:px-6 lg:px-[48px] flex items-center justify-center">
                    <div class="w-full max-w-[850px] mx-auto flex flex-col items-center gap-[20px] sm:gap-[24px]">
                        <h1 class="w-full text-[36px] leading-[44px] sm:text-[48px] sm:leading-[56px] lg:text-[60px] lg:leading-[72px] tracking-[-1.5px] font-bold text-white text-center">
                            Elevate Care with <br>
                            <span class="text-[#FF000C]">Smart Medical Displays</span>
                        </h1>
                        <p class="w-full max-w-[720px] text-[18px] leading-[30px] sm:text-[22px] sm:leading-[34px] lg:text-[24px] lg:leading-[39px] text-white text-center">
                            Streamline patient intake, minimize perceived wait times, and optimize communication between administrative staff and medical professionals.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="w-full max-w-[1184px] px-4 sm:px-6 lg:px-0 mx-auto mt-14 sm:mt-20 lg:mt-[96px] mb-14 sm:mb-20 lg:mb-[92px]">
             
            <div class="text-center mb-12">
                <h2 class="text-[32px] sm:text-[40px] font-bold text-[#101828] tracking-tight">Enterprise Signage for Modern Healthcare Facilities</h2>
                <p class="text-[#4A5565] mt-4 max-w-[650px] mx-auto text-[16px]">From interactive registration areas to sanitized clinical environments, explore hardware and software optimized for operational care.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-[24px] lg:gap-[32px]">

                <div class="w-full max-w-[373.33px] min-h-[444.25px] mx-auto bg-white rounded-[24px] border border-[#E5E7EB] shadow-[0px_8px_10px_-6px_rgba(0,0,0,0.1),0px_20px_25px_-5px_rgba(0,0,0,0.1)] overflow-hidden flex flex-col">
                    <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=600&q=80" class="w-[calc(100%-2px)] h-[224px] object-cover m-[1px] rounded-t-[24px]" alt="Patient Self-Service Check-In Kiosks" loading="lazy" decoding="async" />
                    <div class="w-auto mx-6 sm:mx-8 mt-[17px] mb-6 flex flex-col flex-1">
                        <h3 class="text-[22px] leading-[30px] font-semibold text-[#101828]">Patient Registration Kiosks</h3>
                        <p class="mt-[12px] flex-1 text-[14px] leading-[22.75px] text-[#4A5565]">
                            Accelerate visitor intake, capture check-in protocols, and securely update internal databases via interactive touch-screen hardware.
                        </p>
                        <a href="{{ route('products.index') }}" class="mt-[20px] self-start w-[179.07px] h-[46px] rounded-[9999px] border border-[#8EC5FF] bg-[#EFF6FF] flex items-center justify-center group hover:bg-[#1447E6] transition-colors duration-300">
                            <span class="text-[16px] leading-[24px] font-medium text-[#1447E6] group-hover:text-white">View Kiosks →</span>
                        </a>
                    </div>
                </div>

                <div class="w-full max-w-[373.33px] min-h-[444.25px] mx-auto bg-white rounded-[24px] border border-[#E5E7EB] shadow-[0px_8px_10px_-6px_rgba(0,0,0,0.1),0px_20px_25px_-5px_rgba(0,0,0,0.1)] overflow-hidden flex flex-col">
                    <img src="https://images.unsplash.com/photo-1516549655169-df83a0774514?auto=format&fit=crop&w=600&q=80" class="w-[calc(100%-2px)] h-[224px] object-cover m-[1px] rounded-t-[24px]" alt="Queue Management and Waiting Room Digital Signage" loading="lazy" decoding="async" />
                    <div class="w-auto mx-6 sm:mx-8 mt-[17px] mb-6 flex flex-col flex-1">
                        <h3 class="text-[22px] leading-[30px] font-semibold text-[#101828]">Dynamic Waiting Rooms</h3>
                        <p class="mt-[12px] flex-1 text-[14px] leading-[22.75px] text-[#4A5565]">
                            Reduce patient anxiety by blending active queuing ticket sequences alongside soothing edutainment feeds or internal wellness campaigns.
                        </p>
                        <a href="{{ route('products.index') }}" class="mt-[20px] self-start w-[179.07px] h-[46px] rounded-[9999px] border border-[#8EC5FF] bg-[#EFF6FF] flex items-center justify-center group hover:bg-[#1447E6] transition-colors duration-300">
                            <span class="text-[16px] leading-[24px] font-medium text-[#1447E6] group-hover:text-white">Explore Displays →</span>
                        </a>
                    </div>
                </div>

                <div class="w-full max-w-[373.33px] min-h-[444.25px] mx-auto bg-white rounded-[24px] border border-[#E5E7EB] shadow-[0px_8px_10px_-6px_rgba(0,0,0,0.1),0px_20px_25px_-5px_rgba(0,0,0,0.1)] overflow-hidden flex flex-col">
                    <img src="{{ asset('icons/waylogo.webp') }}" class="w-[calc(100%-2px)] h-[224px] object-cover m-[1px] rounded-t-[24px]" alt="Hospital Digital Wayfinding Directories" loading="lazy" decoding="async" />
                    <div class="w-auto mx-6 sm:mx-8 mt-[17px] mb-6 flex flex-col flex-1">
                        <h3 class="text-[22px] leading-[30px] font-semibold text-[#101828]">Medical Wayfinding</h3>
                        <p class="mt-[12px] flex-1 text-[14px] leading-[22.75px] text-[#4A5565]">
                            Guide visitors through complex healthcare structures seamlessly using interactive multi-floor maps and dynamic directories.
                        </p>
                        <a href="{{ route('products.index') }}" class="mt-[20px] self-start w-[179.07px] h-[46px] rounded-[9999px] border border-[#8EC5FF] bg-[#EFF6FF] flex items-center justify-center group hover:bg-[#1447E6] transition-colors duration-300">
                            <span class="text-[16px] leading-[24px] font-medium text-[#1447E6] group-hover:text-white">View Directories →</span>
                        </a>
                    </div>
                </div>

                <div class="w-full max-w-[373.33px] min-h-[444.25px] mx-auto bg-white rounded-[24px] border border-[#E5E7EB] shadow-[0px_8px_10px_-6px_rgba(0,0,0,0.1),0px_20px_25px_-5px_rgba(0,0,0,0.1)] overflow-hidden flex flex-col">
                    <img src="https://images.unsplash.com/photo-1584515979956-d9f6e5d09982?auto=format&fit=crop&w=600&q=80" class="w-[calc(100%-2px)] h-[224px] object-cover m-[1px] rounded-t-[24px]" alt="Emergency Broadcast Alert Notification on Digital Screen" loading="lazy" decoding="async" />
                    <div class="w-auto mx-6 sm:mx-8 mt-[17px] mb-6 flex flex-col flex-1">
                        <h3 class="text-[22px] leading-[30px] font-semibold text-[#101828]">Emergency Override</h3>
                        <p class="mt-[12px] flex-1 text-[14px] leading-[22.75px] text-[#4A5565]">
                            Override active screen playlists instantaneously across the whole campus to broadcast synchronized emergency evacuation paths or notices.
                        </p>
                        <a href="{{ route('products.index') }}" class="mt-[20px] self-start w-[179.07px] h-[46px] rounded-[9999px] border border-[#8EC5FF] bg-[#EFF6FF] flex items-center justify-center group hover:bg-[#1447E6] transition-colors duration-300">
                            <span class="text-[16px] leading-[24px] font-medium text-[#1447E6] group-hover:text-white">Safety Settings →</span>
                        </a>
                    </div>
                </div>

                <div class="w-full max-w-[373.33px] min-h-[444.25px] mx-auto bg-white rounded-[24px] border border-[#E5E7EB] shadow-[0px_8px_10px_-6px_rgba(0,0,0,0.1),0px_20px_25px_-5px_rgba(0,0,0,0.1)] overflow-hidden flex flex-col">
                    <img src="https://images.unsplash.com/photo-1551076805-e1869033e561?auto=format&fit=crop&w=600&q=80" class="w-[calc(100%-2px)] h-[224px] object-cover m-[1px] rounded-t-[24px]" alt="Staff Internal Communication Dashboard and Room Status Panel" loading="lazy" decoding="async" />
                    <div class="w-auto mx-6 sm:mx-8 mt-[17px] mb-6 flex flex-col flex-1">
                        <h3 class="text-[22px] leading-[30px] font-semibold text-[#101828]">Internal Staff Portals</h3>
                        <p class="mt-[12px] flex-1 text-[14px] leading-[22.75px] text-[#4A5565]">
                            Deliver real-time internal policy adjustments, clinical shifting schedules, and hospital KPI metrics within back-of-house staff breakrooms.
                        </p>
                        <a href="{{ route('products.index') }}" class="mt-[20px] self-start w-[179.07px] h-[46px] rounded-[9999px] border border-[#8EC5FF] bg-[#EFF6FF] flex items-center justify-center group hover:bg-[#1447E6] transition-colors duration-300">
                            <span class="text-[16px] leading-[24px] font-medium text-[#1447E6] group-hover:text-white">View Solutions →</span>
                        </a>
                    </div>
                </div>

                <div class="w-full max-w-[373.33px] min-h-[444.25px] mx-auto bg-white rounded-[24px] border border-[#E5E7EB] shadow-[0px_8px_10px_-6px_rgba(0,0,0,0.1),0px_20px_25px_-5px_rgba(0,0,0,0.1)] overflow-hidden flex flex-col">
                    <img src="https://images.unsplash.com/photo-1504868584819-f8e8b4b6d7e3?auto=format&fit=crop&w=600&q=80" class="w-[calc(100%-2px)] h-[224px] object-cover m-[1px] rounded-t-[24px]" alt="Central Cloud CMS Control Panel for Healthcare Network" loading="lazy" decoding="async" />
                    <div class="w-auto mx-6 sm:mx-8 mt-[17px] mb-6 flex flex-col flex-1">
                        <h3 class="text-[22px] leading-[30px] font-semibold text-[#101828]">Secure Healthcare CMS</h3>
                        <p class="mt-[12px] flex-1 text-[14px] leading-[22.75px] text-[#4A5565]">
                            Manage networks confidently with an enterprise cloud CMS featuring granular user roles, device health alerts, and strict system compliance.
                        </p>
                        <a href="{{ route('products.index') }}" class="mt-[20px] self-start w-[179.07px] h-[46px] rounded-[9999px] border border-[#8EC5FF] bg-[#EFF6FF] flex items-center justify-center group hover:bg-[#1447E6] transition-colors duration-300">
                            <span class="text-[16px] leading-[24px] font-medium text-[#1447E6] group-hover:text-white">Software Info →</span>
                        </a>
                    </div>
                </div>

            </div>
        </section>

@endsection
