@extends('layouts.app', ['currentPage' => 19, 'bodyClass' => 'bg-white overflow-x-hidden'])

@section('seo')
  @include('components.seo.seo-meta', [

    'title' => 'Book a Digital Signage Demo | The Locads',

    'description' => 'Book a demo with The Locads to explore smart digital signage displays, rental solutions, commercial screens, and professional signage services for your business.',

    'keywords' => 'book digital signage demo, The Locads demo, smart display consultation, digital signage solutions, commercial display demo, signage rental enquiry, LED display consultation, signage support India',

    'author' => 'The Locads',

    'robots' => 'index, follow',

    'canonical' => url()->current(),

    'og_title' => 'Book a Digital Signage Demo | The Locads',

    'og_description' => 'Schedule a demo with The Locads and discover smart digital signage solutions for your business.',

    'og_image' => asset('icons/og-image.jpg'),

    'og_url' => url()->current(),

    'og_type' => 'website',

    'twitter_card' => 'summary_large_image',

    'twitter_title' => 'Book a Demo | The Locads',

    'twitter_description' => 'Connect with The Locads team for digital signage demos, rental solutions, and business enquiries.',

    'twitter_image' => asset('icons/og-image.jpg')

  ])
@endsection

@section('content')
  @php
    $modelSlug = request()->query('model');
    $partnershipModel = is_string($modelSlug) ? (config('partnership.models')[$modelSlug] ?? null) : null;
  @endphp

  <!-- 🔷 TOP LEVEL DIV -->

    <!-- 🔷 HEADER -->


    <!-- 🔷 SECOND DIV (MAIN SECTION) -->
    <section class="w-full min-h-[1056.5px] flex justify-center">

      <!-- 🔷 INNER MAIN -->
      <div class="w-full max-w-[1152px] min-h-[864.5px] mt-10 sm:mt-14 lg:mt-[96px] px-4 sm:px-6 lg:px-[48px] flex flex-col gap-10 lg:gap-[64px]">

        <!-- 🔷 TOP HEADING WRAPPER -->
        <div class="w-full max-w-[1056px] min-h-[128px] flex flex-col items-center gap-4 lg:gap-[24px] mx-auto">

          <!-- 🔷 HEADING -->
          <div class="w-full min-h-[72px] flex justify-center">

            <h1 class="w-full max-w-[383px] min-h-[72px] text-center 
  text-[36px] sm:text-[48px] lg:text-[60px] font-bold leading-tight lg:leading-[72px] tracking-[-1.5px] text-[#111827]">

              Let’s
              <span
                class="bg-clip-text text-transparent tracking-[-1.8px]" style="background-image: linear-gradient(90deg, #A21D76 0%, #155DFC 100%); background-size: 116% 100%; background-position: left center;">
                Connect
              </span>

            </h1>

          </div>

          <!-- 🔷 PARAGRAPH -->
          <div class="w-full min-h-[32px] flex justify-center">

            <p class="w-full max-w-[694px] min-h-[32px] text-center 
      text-[16px] sm:text-[20px] lg:text-[24px] font-normal leading-7 lg:leading-[32px] tracking-[0px] text-[#364153]">

              Ready to transform your space? Our experts are here to help.

            </p>

          </div>

        </div>

        <!-- 🔷 CONTENT GRID -->
        <div class="flex flex-col lg:flex-row justify-between items-center lg:items-start gap-8 lg:gap-12">

          <!-- 🔷 LEFT SIDE (EXACT FIGMA) -->
          <div class="w-full lg:w-[496px] min-h-[672.5px] flex flex-col items-center lg:items-start text-center lg:text-left gap-8 lg:gap-[40px]">

            <!-- 🔷 TOP CONTENT -->
            <div class="w-full min-h-[356px] flex flex-col items-center lg:items-start gap-6 lg:gap-[32px]">

              <!-- 🔷 HEADING -->
              <div class="w-full min-h-[36px] flex items-center justify-center lg:justify-start">
                <h2 class="text-[24px] sm:text-[28px] lg:text-[30px] font-medium leading-[36px] text-[#101828]">
                  Get in Touch
                </h2>
              </div>

              <!-- 🔷 INFO LIST -->
              <div class="w-full min-h-[288px] flex flex-col items-center lg:items-start gap-6 lg:gap-[32px]">

                <!-- ITEM -->
                <div class="w-full max-w-[360px] flex gap-[16px] items-start mx-auto lg:mx-0">

                  <!-- ICON -->
                  <div
                    class="w-[48px] h-[48px] rounded-[14px] border border-[#BEDBFF] bg-[#EFF6FF] flex items-center justify-center shrink-0">
                    <img src="{{ asset('icons/logo1.svg') }}" alt="Trusted Digital Signage Brand Logo" class="max-w-full h-auto" loading="eager" fetchpriority="high" decoding="async">
                  </div>

                  <!-- TEXT -->
                  <div class="flex flex-col gap-[4px] text-left">

                    <p class="text-[18px] font-bold leading-[28px] text-[#101828]">
                      Global HQ
                    </p>

                    <p class="text-[14px] sm:text-[16px] leading-[24px] text-[#4A5565] w-full max-w-[266px]">
                      Noida, Uttar Pradesh, India
                    </p>

                  </div>
                </div>

                <!-- ITEM -->
                <div class="w-full max-w-[360px] flex gap-[16px] items-start mx-auto lg:mx-0">

                  <div
                    class="w-[48px] h-[48px] rounded-[14px] border border-[#BEDBFF] bg-[#EFF6FF] flex items-center justify-center shrink-0">
                    <img src="{{ asset('icons/logo2.svg') }}" alt="Digital Signage Technology Partner Logo" class="max-w-full h-auto" loading="lazy" decoding="async">
                  </div>

                  <div class="flex flex-col gap-[4px] text-left">

                    <p class="text-[18px] font-bold leading-[28px] text-[#101828]">
                      Sales & Support
                    </p>

                    <p class="text-[14px] sm:text-[16px] leading-[24px] text-[#4A5565] w-full max-w-[266px]">
                      +91 9911916600<br>
                      Mon-Fri, 9am - 6pm IST
                    </p>

                  </div>
                </div>

                <!-- ITEM -->
                <div class="w-full max-w-[360px] flex gap-[16px] items-start mx-auto lg:mx-0">

                  <div
                    class="w-[48px] h-[48px] rounded-[14px] border border-[#BEDBFF] bg-[#EFF6FF] flex items-center justify-center shrink-0">
                    <img src="{{ asset('icons/logo3.svg') }}" alt="Commercial Display Solutions Partner Logo" class="max-w-full h-auto" loading="lazy" decoding="async">
                  </div>

                  <div class="flex flex-col gap-[4px] text-left">

                    <p class="text-[18px] font-bold leading-[28px] text-[#101828]">
                      Email
                    </p>

                    <p class="text-[14px] sm:text-[16px] leading-[24px] text-[#4A5565] w-full max-w-[266px]">
                      info@thelocads.com
                    </p>

                  </div>
                </div>

              </div>
            </div>

            <x-contact.location-map />

          </div>
          <!-- 🔷 RIGHT FORM CARD -->
          <div class="relative mb-[88px] w-full lg:w-[496px] min-h-[672.5px] p-5 sm:p-6 lg:p-[41px]
  bg-[#F9FAFB] 
  border border-[#E5E7EB] rounded-[24px]">

            <!-- 🔷 INNER WRAPPER -->
            <div class="w-full flex flex-col gap-[24px]">

              <!-- 🔷 HEADING -->
              <div class="w-full min-h-[32px] flex items-center">
                <h3 class="text-[22px] sm:text-[24px] font-medium leading-[32px] text-[#101828]">
                  {{ $partnershipModel ? 'Partnership Enquiry' : 'Request a Demo' }}
                </h3>
              </div>

              <!-- 🔷 FORM -->
              <form id="enquiry-form" method="POST" action="{{ route('enquiries.store') }}" class="w-full flex flex-col gap-[24px]">
                @csrf
                @if ($partnershipModel)
                  <input type="hidden" name="partnership_model" value="{{ $modelSlug }}" />
                  <p class="text-[16px] font-medium text-[#1447E6]">
                    Selected model: {{ $partnershipModel['name'] }}
                  </p>
                @else
                  <input type="hidden" name="source_page" value="book-demo" />
                @endif

                <!-- 🔷 FIRST + LAST NAME -->
                <div class="w-full min-h-[74px] flex flex-col sm:flex-row gap-4 lg:gap-[24px]">

                  <!-- FIRST NAME -->
                  <div class="w-full sm:w-[195px] min-h-[74px] flex flex-col gap-[4px]">
                    <label class="text-[14px] font-medium leading-[20px] text-[#4A5565]">
                      First Name
                    </label>
                    <input name="first_name" value="{{ old('first_name') }}" class="w-full h-[50px] border border-[#E5E7EB] rounded-[14px] px-[16px]" />
                  </div>

                  <!-- LAST NAME -->
                  <div class="w-full sm:w-[195px] min-h-[74px] flex flex-col gap-[4px]">
                    <label class="text-[14px] font-medium leading-[20px] text-[#4A5565]">
                      Last Name
                    </label>
                    <input name="last_name" value="{{ old('last_name') }}" class="w-full h-[50px] border border-[#E5E7EB] rounded-[14px] px-[16px]" />
                  </div>

                </div>

                <!-- 🔷 WORK EMAIL -->
                <div class="w-full min-h-[74px] flex flex-col gap-[4px]">
                  <label class="text-[14px] font-medium leading-[20px] text-[#4A5565]">
                    Work Email
                  </label>
                  <input name="email" type="email" value="{{ old('email') }}" class="w-full h-[50px] border border-[#E5E7EB] rounded-[14px] px-[16px]" />
                </div>

                <!-- 🔷 COMPANY NAME -->
                <div class="w-full min-h-[74px] flex flex-col gap-[4px]">
                  <label class="text-[14px] font-medium leading-[20px] text-[#4A5565]">
                    Company Name
                  </label>
                  <input name="company_name" value="{{ old('company_name') }}" class="w-full h-[50px] border border-[#E5E7EB] rounded-[14px] px-[16px]" />
                </div>

                @unless ($partnershipModel)
                <!-- ENQUIRY -->
                <div class="w-full min-h-[74px] flex flex-col gap-[4px]">
                  <label class="text-[14px] font-medium leading-[20px] text-[#4A5565]">
                    Enquiry
                  </label>
                  <select name="enquiry_type" class="w-full h-[50px] border border-[#E5E7EB] rounded-[14px] px-[16px] bg-white text-[#101828]" required>
                    <option value="product" @selected(old('enquiry_type') === 'product')>Product</option>
                    <option value="retail" @selected(old('enquiry_type') === 'retail')>Retail</option>
                    <option value="licence" @selected(old('enquiry_type') === 'licence')>Licence</option>
                    <option value="franchise" @selected(old('enquiry_type') === 'franchise')>Franchise</option>
                    <option value="demo" @selected(old('enquiry_type', 'demo') === 'demo')>Demo</option>
                    <option value="sell" @selected(old('enquiry_type') === 'sell')>Sell</option>
                    <option value="rent" @selected(old('enquiry_type') === 'rent')>Rental</option>
                    <option value="ticket" @selected(old('enquiry_type') === 'ticket')>Ticket</option>
                  </select>
                </div>
                @include('components.enquiry-licence-product')
                @endunless

                <!-- 🔷 HOW CAN WE HELP -->
                <div class="w-full min-h-[152.5px] flex flex-col gap-[4px]">
                  <label class="text-[14px] font-medium leading-[20px] text-[#4A5565]">
                    How can we help?
                  </label>
                  <textarea name="message"
                    class="w-full h-[120px] border border-[#E5E7EB] rounded-[14px] px-[16px] py-[12px] resize-none">{{ old('message') }}</textarea>
                </div>

                <!-- 🔷 BUTTON -->
                @include('components.enquiry-captcha')
                <div class="absolute -bottom-[72px] left-5 right-5 h-[56px] sm:left-6 sm:right-6 lg:left-[41px] lg:right-[41px]">
                  <button
                    type="submit"
                    class="w-full h-full rounded-[14px] bg-[#155DFC] shadow-[0px_0px_15px_0px_rgba(37,99,235,0.4)] flex items-center justify-center">

                    <span class="text-[16px] font-bold leading-[24px] text-white">
                      Send Message
                    </span>

                  </button>
                </div>

              </form>

            </div>
          </div>
        </div>

      </div>
    </section>


    <!-- 🔷 THIRD DIV (FOOTER) -->

  <div id="signage19-popup" class="hidden fixed inset-0 z-50 items-center justify-center bg-black/50 px-4" hidden>
    <div class="w-full max-w-[420px] rounded-[24px] bg-white px-6 py-7 text-center shadow-[0_25px_50px_-12px_rgba(0,0,0,0.35)]">
      <div class="mx-auto flex h-[56px] w-[56px] items-center justify-center rounded-full bg-[#DCFCE7]">
        <svg class="h-[28px] w-[28px] text-[#16A34A]" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>

      <h2 class="mt-5 text-[24px] font-medium leading-[32px] text-[#101828]">
        Submitted Successfully
      </h2>

      <p class="mt-3 text-[15px] leading-[24px] text-[#4A5565]">
        Your enquiry has been submitted successfully. Our team will get back to you soon.
      </p>

      <button type="button" data-popup-close class="mt-6 h-[48px] w-full rounded-[14px] bg-[#155DFC] text-[15px] font-bold text-white">
        OK
      </button>
    </div>
  </div>

  <script>
    (() => {
      const popup = document.getElementById('signage19-popup');
      const closeButtons = document.querySelectorAll('[data-popup-close]');

      if (!popup) return;

      const openPopup = () => {
        popup.hidden = false;
        popup.classList.remove('hidden');
        popup.classList.add('flex');
        document.body.classList.add('overflow-hidden');
      };

      const closePopup = () => {
        popup.hidden = true;
        popup.classList.remove('flex');
        popup.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
      };

      closeButtons.forEach((element) => element.addEventListener('click', closePopup));

      document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !popup.hidden) {
          closePopup();
        }
      });

      @if (session('contact_success'))
      openPopup();
      @endif
    })();
  </script>
@endsection
