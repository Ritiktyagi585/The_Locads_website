<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   @include('components.seo.seo-meta', [
    'title' => 'Digital Signage Rental Products | The Locads',

    'description' => 'Explore The Locads rental products including digital signage displays, media players, commercial screens, and rent-ready signage solutions for events, campaigns, and temporary deployments.',

    'keywords' => 'digital signage rental products, display rental solutions, commercial screen rental, signage hardware rental, media player rental, LED display rental, event display rental, The Locads rentals, digital signage products for rent',

    'author' => 'The Locads',

    'robots' => 'index, follow',

    'canonical' => url()->current(),

    'og_title' => 'Digital Signage Rental Products | The Locads',

    'og_description' => 'Browse rent-ready digital signage displays, commercial screens, media players, and signage hardware solutions from The Locads.',

    'og_image' => asset('icons/og-image.jpg'),

    'og_url' => url()->current(),

    'og_type' => 'website',

    'twitter_card' => 'summary_large_image',

    'twitter_title' => 'Digital Signage Rental Products | The Locads',

    'twitter_description' => 'Rent-ready signage hardware and display solutions for events, campaigns, and temporary deployments.',

    'twitter_image' => asset('icons/og-image.jpg')
])
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-white overflow-x-hidden">
    <div class="w-full max-w-[1387px] mx-auto">
        @include('components.header.signage-header', ['currentPage' => 20])

        <section class="relative z-0 w-full max-w-[1387px] mx-auto mt-[80px] px-[53.5px] py-[80px] bg-gradient-to-b from-[#F9FAFB] to-[#EFF6FF] before:absolute before:inset-y-0 before:-left-[100vmax] before:-right-[100vmax] before:-z-10 before:content-[''] before:bg-gradient-to-b before:from-[#F9FAFB] before:to-[#EFF6FF] max-md:mt-[40px] max-md:px-[16px] max-md:py-[48px]">
            <div class="w-[1280px] max-w-full mx-auto text-center">
                <h1 class="text-[60px] leading-[72px] font-medium tracking-[-1.5px] text-[#111827] max-md:text-[38px] max-md:leading-[46px]">
                    Rental <span class="text-[#4F46E5] tracking-[-1.8px]">Products</span>
                </h1>
                <p class="w-[768px] max-w-full mx-auto mt-[24px] text-[20px] leading-[28px] text-[#364153] max-md:text-[18px] max-md:leading-[26px]">
                    Rent-ready signage hardware and media devices for events, campaigns, and temporary deployments.
                </p>
            </div>
        </section>

        @include('components.product.product-filter', ['currentPage' => 20])

        @include('components.product.product-grid', [
            'products' => $rentalProducts ?? collect(),
        ])

        @include('components.footer.main-footer', ['brandDescriptionClass' => 'w-full max-w-[420px] text-[14px] leading-[22.75px] text-[#4A5565]', 'footerGridClass' => 'grid w-full grid-cols-1 gap-8 md:grid-cols-2 xl:grid-cols-[420px_1fr_1fr_1fr] xl:gap-10'])
    </div>
</body>

</html>
