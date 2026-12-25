@extends('user.partership.layout', ['partnershipPage' => 7, 'models' => array_filter(config('partnership.models'), fn ($model) => $model['type'] === 'franchise')])

@section('partnership-heading', 'Build Your Own')
@section('partnership-heading-accent', 'Signage Empire')
@section('partnership-intro', 'Join The Locads Franchise Network. Leverage our powerful platform, premium hardware and global brand to build a highly profitable business in your territory.')
@section('partnership-cta', 'Apply for Franchise')
@section('partnership-models-heading', 'Types of Franchises & Key Features')
@section('partnership-models-intro', 'Build and operate a The Locads-branded digital signage business in your territory. Ideal for entrepreneurs, media businesses, and advertising companies looking for recurring revenue.')

@section('seo')
 @include('components.seo.seo-meta', [
    'title' => 'Digital Signage Franchise Opportunity in India | The Locads',

    'description' => 'Join The Locads franchise network and start your own digital signage business with smart display solutions, premium hardware, and recurring revenue opportunities across India.',

    'keywords' => 'digital signage franchise, signage business opportunity, LED display franchise, smart display solutions, The Locads franchise, digital advertising screens, signage partner program, commercial display business, indoor outdoor digital signage, franchise opportunity India',

    'author' => 'The Locads',

    'robots' => 'index, follow',

    'canonical' => url()->current(),

    'og_title' => 'Digital Signage Franchise Opportunity in India | The Locads',

    'og_description' => 'Join The Locads franchise network and start your own digital signage business with smart display solutions and recurring revenue opportunities.',

    'og_image' => asset('icons/og-image.jpg'),

    'og_url' => url()->current(),

    'og_type' => 'website',

    'twitter_card' => 'summary_large_image',

    'twitter_title' => 'Digital Signage Franchise Opportunity | The Locads',

    'twitter_description' => 'Build your own signage empire with The Locads franchise program.',

    'twitter_image' => asset('icons/og-image.jpg')
])
@endsection

@section('partnership-details')

    <!-- 🔷 WHY SECTION -->
    <div class="w-full flex justify-center px-4 sm:px-6 lg:px-[53.5px] pt-16 pb-2 lg:pt-[96px] lg:pb-[10px]">

      <!-- 🔷 INNER -->
      <div class="w-full max-w-[1280px] flex flex-col items-center gap-8 lg:gap-[40px] px-0 lg:px-[48px]">

        <!-- 🔷 HEADING -->
        <div class="w-full max-w-[1184px] flex justify-center">
          <h2 class="text-[30px] font-bold leading-[36px] text-[#101828] text-center">
            Why Partner With Us?
          </h2>
        </div>

        <!-- 🔷 CARDS -->
        <div class="w-full max-w-[1184px] grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-8 lg:gap-6">

          <!-- 🔷 CARD 1 -->
          <div class="w-full max-w-[272px] mx-auto min-h-[267px] flex flex-col items-center text-center">

            <!-- ICON -->
            <div
              class="w-[64px] h-[64px] rounded-full border border-[#E5E7EB] bg-white flex items-center justify-center mb-[24px]">
              <img src="{{ asset('icons/dollaricon.svg') }}" alt="Recurring Revenue Business Model Icon" loading="lazy" decoding="async">
            </div>

            <!-- TITLE -->
            <div class="w-full max-w-[224px] min-h-[28px] flex justify-center">
              <p class="text-[20px] font-bold leading-[28px] text-[#101828] text-center">
                High Margin Potential
              </p>
            </div>

            <!-- DESC -->
            <div class="w-full max-w-[224px] min-h-[69px] flex justify-center mt-[16px]">
              <p class="text-[14px] leading-[22.75px] text-[#4A5565] text-center">
                Enjoy up to 60% gross margins on hardware sales and recurring revenue on software licenses.
              </p>
            </div>

          </div>

          <!-- 🔷 CARD 2 -->
          <div class="w-full max-w-[272px] mx-auto min-h-[267px] flex flex-col items-center text-center">

            <div
              class="w-[64px] h-[64px] rounded-full border border-[#E5E7EB] bg-white flex items-center justify-center mb-[24px]">
              <img src="{{ asset('icons/trunkeyicon.svg') }}" alt="Turnkey Digital Signage Solutions Icon" loading="lazy" decoding="async">
            </div>

            <p class="text-[20px] font-bold leading-[28px] text-[#101828]">
              Turnkey Operations
            </p>

            <p class="text-[14px] leading-[22.75px] text-[#4A5565] mt-[16px] text-center w-full max-w-[224px]">
              We provide the marketing materials, sales training, and technical support.
            </p>

          </div>

          <!-- 🔷 CARD 3 -->
          <div class="w-full max-w-[272px] mx-auto min-h-[267px] flex flex-col items-center text-center">

            <div
              class="w-[64px] h-[64px] rounded-full border border-[#E5E7EB] bg-white flex items-center justify-center mb-[24px]">
              <img src="{{ asset('icons/growicon.svg') }}" alt="Business Growth Opportunity Icon" loading="lazy" decoding="async">
            </div>

            <p class="text-[20px] font-bold leading-[28px] text-[#101828]">
              Growing Market
            </p>

            <p class="text-[14px] leading-[22.75px] text-[#4A5565] mt-[16px] text-center w-full max-w-[224px]">
              Digital signage is a fast-growing industry with strong demand.
            </p>

          </div>

          <!-- 🔷 CARD 4 -->
          <div class="w-full max-w-[272px] mx-auto min-h-[267px] flex flex-col items-center text-center">

            <div
              class="w-[64px] h-[64px] rounded-full border border-[#E5E7EB] bg-white flex items-center justify-center mb-[24px]">
             <img src="{{ asset('icons/handshakeicon.svg') }}" alt="Franchise Partnership Support Icon" loading="lazy" decoding="async">
            </div>

            <p class="text-[20px] font-bold leading-[28px] text-[#101828]">
              Exclusive Territories
            </p>

            <p class="text-[14px] leading-[22.75px] text-[#4A5565] mt-[16px] text-center w-full max-w-[224px]">
              Master franchise models offer exclusive rights to specific geographic regions.
            </p>

          </div>

        </div>

      </div>
    </div>
    <!-- 🔷 THIRD DIV (FOOTER) -->
@endsection
