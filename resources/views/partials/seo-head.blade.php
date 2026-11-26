@php
    $siteName = 'Vas Péter Prémium Autókozmetika';
    $canonical = $canonical ?? url()->current();
    $ogImage = $ogImage ?? asset('images/homepage/hero-banner.webp');

    $business = [
        '@context' => 'https://schema.org',
        '@type' => 'AutomotiveBusiness',
        '@id' => url('/').'#business',
        'name' => $siteName,
        'url' => url('/'),
        'image' => asset('images/homepage/hero-banner.webp'),
        'telephone' => '+36705585353',
        'email' => 'info@vasautokozmetika.hu',
        'priceRange' => '$$',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Sólyom köz 2.',
            'postalCode' => '1194',
            'addressLocality' => 'Budapest',
            'addressRegion' => 'Budapest XIX. kerület',
            'addressCountry' => 'HU',
        ],
        'areaServed' => ['@type' => 'City', 'name' => 'Budapest'],
        'founder' => ['@type' => 'Person', 'name' => 'Vas Péter'],
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name' => 'Autókozmetikai szolgáltatások',
            'itemListElement' => collect([
                'Kerámia bevonat',
                'Fényezéskorrekció, gépi polírozás',
                'Prémium belső autókozmetika',
                'Motortér tisztítás',
                'Felni és kerékagy tisztítás',
                'Komplett prémium autókozmetikai kezelés',
            ])->map(fn (string $name): array => [
                '@type' => 'Offer',
                'itemOffered' => ['@type' => 'Service', 'name' => $name],
            ])->all(),
        ],
    ];
@endphp
<link rel="canonical" href="{{ $canonical }}">
<meta name="robots" content="index, follow, max-image-preview:large">
<meta name="theme-color" content="#0a0a0a">
<meta property="og:type" content="website">
<meta property="og:locale" content="hu_HU">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:title" content="{{ $metaTitle ?? $defaultTitle }}">
<meta property="og:description" content="{{ $metaDescription ?? $defaultDescription }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:image:width" content="1600">
<meta property="og:image:height" content="1200">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="{{ asset('favicon.ico') }}">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<script type="application/ld+json">{!! json_encode($business, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@foreach($extraSchemas ?? [] as $schema)
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endforeach
