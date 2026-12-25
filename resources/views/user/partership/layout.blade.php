@extends('layouts.app', ['currentPage' => $partnershipPage, 'bodyClass' => 'bg-white flex justify-center overflow-x-hidden'])

@section('styles')
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Inter', sans-serif;
    }
    .partnership-models {
      display: grid;
      grid-template-columns: minmax(0, 1fr);
      gap: 24px;
    }

    .partnership-model {
      gap: 24px;
      padding: 32px 24px;
    }

    .partnership-model-badge {
      visibility: hidden;
    }

    @media (hover: hover) {
      .partnership-model:hover {
        border-color: #2E74FF;
        background: linear-gradient(to bottom, rgba(28, 57, 142, 0.1), transparent);
      }

      .partnership-model:hover .partnership-model-badge {
        visibility: visible;
      }

      .partnership-model:hover .partnership-model-label {
        color: #193CB8;
      }

      .partnership-model:hover .partnership-model-check {
        background-color: #2563EB;
        color: white;
      }

      .partnership-model:hover .partnership-model-button {
        background-color: #155DFC;
        border-color: #155DFC;
        color: white;
        font-weight: 600;
        box-shadow: 0 0 20px rgba(37, 99, 235, 0.37);
      }

      .partnership-model:hover .partnership-model-button:hover {
        background-color: #1447E6;
        border-color: #1447E6;
      }
    }

    @media (min-width: 1024px) {
      .partnership-models {
        grid-template-columns: repeat(3, minmax(0, 1fr));
      }

      .partnership-model {
        padding: 41px 32px;
      }
    }
  </style>
@endsection

@section('content')

  <!-- 🔷 PAGE -->

    <!-- 🔷 HEADER -->

    <!-- 🔷 HERO -->
    <div class="w-screen relative left-1/2 right-1/2 -ml-[50vw] -mr-[50vw] min-h-[652px] px-4 sm:px-6 border-b border-[#E5E7EB] flex justify-center overflow-hidden bg-[#F3F4F6]">

      <!-- Hero background -->
      <img
        src="{{ asset('icons/franchise.webp') }}"
        alt=""
        class="absolute inset-0 h-full w-full scale-[1.03] object-cover object-center blur-[3px]"
        aria-hidden="true" loading="eager" fetchpriority="high" decoding="async">

      <div class="absolute inset-0 bg-white/70"></div>

      <!-- 🔷 INNER -->
      <div class="w-full max-w-[896px] min-h-[395px] mt-16 sm:mt-20 lg:mt-[128px] mb-16 flex flex-col items-center gap-[24px] text-center relative z-10">

        <!-- 🔷 PARTNER PROGRAM -->
        <div class="w-[162.54px] h-[42px] flex items-center justify-center 
      bg-[#DBEAFE] border border-[#8EC5FF] rounded-full">

          <span class="text-[16px] font-bold leading-[24px] text-[#1447E6]">
            Partner Program
          </span>
        </div>

        <!-- 🔷 HEADING -->
        <div class="w-full flex justify-center">
          <h1 class="w-full max-w-[454px] text-center text-[40px] sm:text-[52px] lg:text-[60px] font-medium leading-[48px] sm:leading-[60px] lg:leading-[72px] tracking-[-1px] lg:tracking-[-1.5px] text-[#111827]">

            @yield('partnership-heading')

            <span class="block bg-clip-text text-transparent" style="background-image: linear-gradient(90deg, #E7000B 0%, #155DFC 100%); background-size: 116% 100%; background-position: left center;">
              @yield('partnership-heading-accent')
            </span>

          </h1>
        </div>

        <!-- 🔷 PARAGRAPH -->
        <div class="w-full flex justify-center">
          <p class="w-full max-w-[896px] text-[16px] sm:text-[18px] lg:text-[20px] leading-[28px] lg:leading-[32.5px] text-[#000000] text-center">
            @yield('partnership-intro')
          </p>
        </div>

        <!-- 🔷 BUTTON -->
        <div class="w-[233.02px] h-[56px] flex items-center justify-center">
          <a href="{{ route('contact.alt') }}" class="w-full h-full rounded-full bg-[#155DFC] 
        shadow-[0px_0px_20px_0px_rgba(37,99,235,0.37)] 
        flex items-center justify-center">

            <span class="text-[16px] font-bold leading-[24px] text-white">
              @yield('partnership-cta')
            </span>

          </a>
        </div>

      </div>
    </div>

    <!-- 🔷 BUSINESS SECTION -->
    <div class="w-full bg-[#F9FAFB] py-16 lg:pt-[96px] lg:pb-[96px] px-4 sm:px-6 lg:px-[53.5px] flex justify-center">

      <!-- 🔷 INNER -->
      <div class="w-full max-w-[1280px] flex flex-col items-center gap-10 lg:gap-[64px]">

        <!-- 🔷 HEADING BLOCK -->
        <div class="w-full max-w-[768px] flex flex-col items-center gap-[24px] text-center">

          <!-- HEADING -->
          <div class="w-full flex justify-center">
            <h2 class="text-[34px] sm:text-[40px] lg:text-[48px] font-bold leading-[40px] sm:leading-[44px] lg:leading-[48px] text-[#101828]">
              @yield('partnership-models-heading')
            </h2>
          </div>

          <div class="w-full flex justify-center">
            <p class="text-[16px] sm:text-[18px] leading-[26px] sm:leading-[28px] text-[#4A5565]">
              @yield('partnership-models-intro')
            </p>
          </div>

        </div>

        <div class="partnership-models w-full">
          @foreach ($models as $modelSlug => $model)
            <article class="partnership-model min-h-[522px] rounded-[24px] border border-[#E5E7EB] bg-white relative flex flex-col">
              @if (isset($model['badge']))
                <div class="partnership-model-badge absolute -top-[14px] right-[24px] bg-[#2E74FF] text-white text-[10px] px-[12px] py-[6px] rounded-full font-medium">
                  {{ $model['badge'] }}
                </div>
              @endif

              <div class="flex flex-col gap-[16px]">
                <h3 class="text-[30px] font-bold leading-[36px] text-[#101828]">
                  {{ $model['name'] }}
                </h3>

                <p class="partnership-model-label text-[16px] leading-[24px] text-[#4A5565]">
                  {{ $model['territory'] }}
                </p>

                <ul class="mt-[24px] flex flex-col gap-[16px]">
                  @foreach ($model['features'] as $feature)
                    <li class="flex items-start gap-[12px] text-[16px] text-[#4A5565]">
                      <span aria-hidden="true" class="partnership-model-check w-[24px] h-[24px] shrink-0 rounded-full flex items-center justify-center text-[14px] bg-[#E7F0FF] text-[#2563EB]">✓</span>
                      <span>{{ $feature }}</span>
                    </li>
                  @endforeach
                </ul>
              </div>

              <div class="mt-auto">
                <p class="partnership-model-label text-[12px] tracking-wide text-[#6B7280]">
                  INVESTMENT
                </p>

                <p class="text-[32px] font-bold text-[#101828] mt-[4px]">
                  {{ $model['investment'] }}
                </p>

                <a href="{{ route('contact.alt', ['model' => $modelSlug]) }}#enquiry-form" class="partnership-model-button mt-[24px] flex h-[60px] w-full items-center justify-center rounded-[14px] text-[16px] border-[2px] border-[#D1D5DC] font-medium text-[#101828] transition">
                  Select Model
                </a>
              </div>
            </article>
          @endforeach
        </div>

      </div>
    </div>
    @yield('partnership-details')
@endsection
