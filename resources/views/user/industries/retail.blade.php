@extends('layouts.app', ['currentPage' => 6, 'bodyClass' => 'bg-white flex justify-center overflow-x-hidden'])

@section('seo')
    @include('components.seo.seo-meta', [
        'title' => 'Digital Signage Solutions for Retail & Malls | TheLocads',
        'description' => 'Elevate customer experiences with dynamic retail displays, interactive mall wayfinding kiosks, and synchronized storefront window screens from TheLocads.',
        'keywords' => 'retail digital signage, mall digital signage, wayfinding kiosks, storefront displays, digital window displays, programmatic DOOH retail, interactive mall signs, TheLocads',
        'robots' => 'index, follow',
        'author' => 'TheLocads',
        'canonical' => url()->current(),
        'og_title' => 'Transform Retail Spaces & Shopping Malls with Digital Signage | TheLocads',
        'og_description' => 'Drive foot traffic, boost impulse purchases, and simplify mall navigation with smart digital displays built for premium retail environments.',
        'og_image' => 'https://images.unsplash.com/photo-1567401893414-76b7b1e5a7a5?auto=format&fit=crop&w=1200&q=80',
        'og_url' => url()->current(),
        'og_type' => 'website',
        'twitter_card' => 'summary_large_image',
        'twitter_title' => 'Digital Signage Solutions for Retail & Malls | TheLocads',
        'twitter_description' => 'Drive brick-and-mortar sales and modernize mall navigation using interactive smart signage solutions.',
        'twitter_image' => 'https://images.unsplash.com/photo-1567401893414-76b7b1e5a7a5?auto=format&fit=crop&w=1200&q=80'
    ])
@endsection

@section('content')


        <section class="w-screen relative left-1/2 right-1/2 -ml-[50vw] -mr-[50vw] min-h-[547.8px] bg-[#A3A3A3] flex justify-center overflow-hidden">
            <img src="https://images.unsplash.com/photo-1567401893414-76b7b1e5a7a5?auto=format&fit=crop&w=1600&q=80" class="absolute inset-0 w-full h-full object-cover" alt="Retail and Shopping Mall Digital Signage Ecosystem" loading="eager" fetchpriority="high" decoding="async" />
            <div class="absolute inset-0 bg-black/50"></div>

            <div class="w-full max-w-[1387px] min-h-[547.8px] relative">
                <div class="relative z-10 w-full max-w-[1280px] min-h-[547.8px] mx-auto pt-16 sm:pt-20 lg:pt-[96px] px-4 sm:px-6 lg:px-[48px] flex items-center justify-center">
                    <div class="w-full max-w-[850px] mx-auto flex flex-col items-center gap-[20px] sm:gap-[24px]">
                        <h1 class="w-full text-[36px] leading-[44px] sm:text-[48px] sm:leading-[56px] lg:text-[60px] lg:leading-[72px] tracking-[-1.5px] font-bold text-white text-center">
                            Revolutionize the <br>
                            <span class="text-[#FF000C]">Shopping Experience</span>
                        </h1>
                        <p class="w-full max-w-[720px] text-[18px] leading-[30px] sm:text-[22px] sm:leading-[34px] lg:text-[24px] lg:leading-[39px] text-white text-center">
                            Captivate shoppers, power interactive wayfinding, and drive cross-store promotions with automated cloud-managed signage solutions.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="w-full max-w-[1184px] px-4 sm:px-6 lg:px-0 mx-auto mt-14 sm:mt-20 lg:mt-[96px] mb-14 sm:mb-20 lg:mb-[92px]">
             
            <div class="text-center mb-12">
                <h2 class="text-[32px] sm:text-[40px] font-bold text-[#101828] tracking-tight">Tailored Solutions for Commercial Retail</h2>
                <p class="text-[#4A5565] mt-4 max-w-[650px] mx-auto text-[16px]">From storefront displays to interactive atrium kiosks, discover hardware and cloud software optimized for physical retail conversion.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-[24px] lg:gap-[32px]">

                <div class="w-full max-w-[373.33px] min-h-[444.25px] mx-auto bg-white rounded-[24px] border border-[#E5E7EB] shadow-[0px_8px_10px_-6px_rgba(0,0,0,0.1),0px_20px_25px_-5px_rgba(0,0,0,0.1)] overflow-hidden flex flex-col">
                    <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=600&q=80" class="w-[calc(100%-2px)] h-[224px] object-cover m-[1px] rounded-t-[24px]" alt="High-Brightness Storefront Window Displays" loading="lazy" decoding="async" />
                    <div class="w-auto mx-6 sm:mx-8 mt-[17px] mb-6 flex flex-col flex-1">
                        <h3 class="text-[22px] leading-[30px] font-semibold text-[#101828]">High-Bright Storefronts</h3>
                        <p class="mt-[12px] flex-1 text-[14px] leading-[22.75px] text-[#4A5565]">
                            Cut through direct ambient sunlight with ultra-high brightness window displays that drive immediate sidewalk-to-store conversions.
                        </p>
                        <a href="{{ route('products.index') }}" class="mt-[20px] self-start w-[179.07px] h-[46px] rounded-[9999px] border border-[#8EC5FF] bg-[#EFF6FF] flex items-center justify-center group hover:bg-[#1447E6] transition-colors duration-300">
                            <span class="text-[16px] leading-[24px] font-medium text-[#1447E6] group-hover:text-white">View Hardware →</span>
                        </a>
                    </div>
                </div>

                <div class="w-full max-w-[373.33px] min-h-[444.25px] mx-auto bg-white rounded-[24px] border border-[#E5E7EB] shadow-[0px_8px_10px_-6px_rgba(0,0,0,0.1),0px_20px_25px_-5px_rgba(0,0,0,0.1)] overflow-hidden flex flex-col">
                    <img src="{{ asset('icons/waylogo.webp') }}" class="w-[calc(100%-2px)] h-[224px] object-cover m-[1px] rounded-t-[24px]" alt="Interactive Mall Directory and Wayfinding Kiosk" loading="lazy" decoding="async" />
                    <div class="w-auto mx-6 sm:mx-8 mt-[17px] mb-6 flex flex-col flex-1">
                        <h3 class="text-[22px] leading-[30px] font-semibold text-[#101828]">Interactive Wayfinding</h3>
                        <p class="mt-[12px] flex-1 text-[14px] leading-[22.75px] text-[#4A5565]">
                            Help shoppers navigate multi-level complexes with intelligent touch screen kiosks, 3D floor maps, and mobile QR routing integrations.
                        </p>
                        <a href="{{ route('products.index') }}" class="mt-[20px] self-start w-[179.07px] h-[46px] rounded-[9999px] border border-[#8EC5FF] bg-[#EFF6FF] flex items-center justify-center group hover:bg-[#1447E6] transition-colors duration-300">
                            <span class="text-[16px] leading-[24px] font-medium text-[#1447E6] group-hover:text-white">Explore Kiosks →</span>
                        </a>
                    </div>
                </div>

                <div class="w-full max-w-[373.33px] min-h-[444.25px] mx-auto bg-white rounded-[24px] border border-[#E5E7EB] shadow-[0px_8px_10px_-6px_rgba(0,0,0,0.1),0px_20px_25px_-5px_rgba(0,0,0,0.1)] overflow-hidden flex flex-col">
                    <img src="https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?auto=format&fit=crop&w=600&q=80" class="w-[calc(100%-2px)] h-[224px] object-cover m-[1px] rounded-t-[24px]" alt="Smart Shelf Edge Strips and Digital Endcaps" loading="lazy" decoding="async" />
                    <div class="w-auto mx-6 sm:mx-8 mt-[17px] mb-6 flex flex-col flex-1">
                        <h3 class="text-[22px] leading-[30px] font-semibold text-[#101828]">Smart Shelf-Edge Screens</h3>
                        <p class="mt-[12px] flex-1 text-[14px] leading-[22.75px] text-[#4A5565]">
                            Replace static pricing strips with vivid dynamic smart LCD rails to launch flash promotions and display automated pricing.
                        </p>
                        <a href="{{ route('products.index') }}" class="mt-[20px] self-start w-[179.07px] h-[46px] rounded-[9999px] border border-[#8EC5FF] bg-[#EFF6FF] flex items-center justify-center group hover:bg-[#1447E6] transition-colors duration-300">
                            <span class="text-[16px] leading-[24px] font-medium text-[#1447E6] group-hover:text-white">View Options →</span>
                        </a>
                    </div>
                </div>

                <div class="w-full max-w-[373.33px] min-h-[444.25px] mx-auto bg-white rounded-[24px] border border-[#E5E7EB] shadow-[0px_8px_10px_-6px_rgba(0,0,0,0.1),0px_20px_25px_-5px_rgba(0,0,0,0.1)] overflow-hidden flex flex-col">
                    <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=600&q=80" class="w-[calc(100%-2px)] h-[224px] object-cover m-[1px] rounded-t-[24px]" alt="Programmatic DOOH Retail Signage Advertising" loading="lazy" decoding="async" />
                    <div class="w-auto mx-6 sm:mx-8 mt-[17px] mb-6 flex flex-col flex-1">
                        <h3 class="text-[22px] leading-[30px] font-semibold text-[#101828]">Programmatic DOOH</h3>
                        <p class="mt-[12px] flex-1 text-[14px] leading-[22.75px] text-[#4A5565]">
                            Monetize mall real estate with high-impact video advertising networks that integrate seamlessly into global programmatic ad buyers.
                        </p>
                        <a href="{{ route('products.index') }}" class="mt-[20px] self-start w-[179.07px] h-[46px] rounded-[9999px] border border-[#8EC5FF] bg-[#EFF6FF] flex items-center justify-center group hover:bg-[#1447E6] transition-colors duration-300">
                            <span class="text-[16px] leading-[24px] font-medium text-[#1447E6] group-hover:text-white">Ad Solutions →</span>
                        </a>
                    </div>
                </div>

                <div class="w-full max-w-[373.33px] min-h-[444.25px] mx-auto bg-white rounded-[24px] border border-[#E5E7EB] shadow-[0px_8px_10px_-6px_rgba(0,0,0,0.1),0px_20px_25px_-5px_rgba(0,0,0,0.1)] overflow-hidden flex flex-col">
                    <img src="{{ asset('icons/wall.svg') }}" class="w-[calc(100%-2px)] h-[224px] object-cover m-[1px] rounded-t-[24px]" alt="Fine-Pitch Seamless LED Video Walls for Retail Atriums" loading="lazy" decoding="async" />
                    <div class="w-auto mx-6 sm:mx-8 mt-[17px] mb-6 flex flex-col flex-1">
                        <h3 class="text-[22px] leading-[30px] font-semibold text-[#101828]">Atrium Video Walls</h3>
                        <p class="mt-[12px] flex-1 text-[14px] leading-[22.75px] text-[#4A5565]">
                            Create immersive flagship spaces using custom fine-pitch indoor LED wrapping pillars, dynamic digital entry drop headers, and large video walls.
                        </p>
                        <a href="{{ route('products.index') }}" class="mt-[20px] self-start w-[179.07px] h-[46px] rounded-[9999px] border border-[#8EC5FF] bg-[#EFF6FF] flex items-center justify-center group hover:bg-[#1447E6] transition-colors duration-300">
                            <span class="text-[16px] leading-[24px] font-medium text-[#1447E6] group-hover:text-white">View Panels →</span>
                        </a>
                    </div>
                </div>

                <div class="w-full max-w-[373.33px] min-h-[444.25px] mx-auto bg-white rounded-[24px] border border-[#E5E7EB] shadow-[0px_8px_10px_-6px_rgba(0,0,0,0.1),0px_20px_25px_-5px_rgba(0,0,0,0.1)] overflow-hidden flex flex-col">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=600&q=80" class="w-[calc(100%-2px)] h-[224px] object-cover m-[1px] rounded-t-[24px]" alt="Centralized Enterprise Retail Digital Signage Software Control Panel" loading="lazy" decoding="async" />
                    <div class="w-auto mx-6 sm:mx-8 mt-[17px] mb-6 flex flex-col flex-1">
                        <h3 class="text-[22px] leading-[30px] font-semibold text-[#101828]">Multi-Store CMS Control</h3>
                        <p class="mt-[12px] flex-1 text-[14px] leading-[22.75px] text-[#4A5565]">
                            Instantly deploy multi-location brand campaigns, update promotional compliance, and schedule assets down to individual store zones.
                        </p>
                        <a href="{{ route('products.index') }}" class="mt-[20px] self-start w-[179.07px] h-[46px] rounded-[9999px] border border-[#8EC5FF] bg-[#EFF6FF] flex items-center justify-center group hover:bg-[#1447E6] transition-colors duration-300">
                            <span class="text-[16px] leading-[24px] font-medium text-[#1447E6] group-hover:text-white">Software Features →</span>
                        </a>
                    </div>
                </div>

            </div>
        </section>

@endsection
