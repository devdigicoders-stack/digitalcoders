@props([
    'title' => null,
    'description' => null,
    'keywords' => 'software development company in india, web development company lucknow, custom software development, mobile app development company, laravel development services, flutter app development, ecommerce website development, erp software company, crm software solutions, summer training in lucknow, digitalcoders',
    'canonical' => null,
    'ogType' => 'website',
    'ogImage' => null,
    'author' => 'DigitalCoders',
    'publishedTime' => null,
    'modifiedTime' => null,
    'robots' => 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
    'schemaJson' => null,
])

@php
    $pageTitle = !empty($title) ? (is_object($title) ? trim($title) : $title) : 'Software Development Company in India | DigitalCoders';
    $pageDescription = !empty($description) ? (is_object($description) ? trim($description) : $description) : 'DigitalCoders is a premier software development company in India offering custom software, web development, mobile apps, e-commerce, CRM, ERP and API development solutions.';
    $pageCanonical = !empty($canonical) ? $canonical : url()->current();
    
    $rawOgImage = !empty($ogImage) ? $ogImage : asset('images/logo.png');
    $pageOgImage = (str_starts_with($rawOgImage, 'http://') || str_starts_with($rawOgImage, 'https://'))
        ? $rawOgImage
        : url($rawOgImage);

    $pageKeywords = !empty($keywords) ? $keywords : 'software development company in india, custom web development, mobile app development, laravel development company, ecommerce website development, erp crm software, summer training in lucknow, digitalcoders';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="{{ $robots }}">
    <meta name="author" content="{{ $author }}">
    <meta name="keywords" content="{{ $pageKeywords }}">
    <meta name="theme-color" content="#1D63FE">

    <!-- SEO Primary Meta Tags -->
    <title>{{ $pageTitle }}</title>
    <meta name="title" content="{{ $pageTitle }}">
    <meta name="description" content="{{ $pageDescription }}">
    <link rel="canonical" href="{{ $pageCanonical }}">
    <link rel="image_src" href="{{ $pageOgImage }}">

    <!-- Open Graph / Facebook / LinkedIn / WhatsApp -->
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:url" content="{{ $pageCanonical }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:image" content="{{ $pageOgImage }}">
    <meta property="og:image:secure_url" content="{{ $pageOgImage }}">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $pageTitle }}">
    <meta property="og:site_name" content="DigitalCoders">
    <meta property="og:locale" content="en_US">
    @if($ogType === 'article')
        @if(!empty($publishedTime))
            <meta property="article:published_time" content="{{ \Carbon\Carbon::parse($publishedTime)->toIso8601String() }}">
        @endif
        @if(!empty($modifiedTime))
            <meta property="article:modified_time" content="{{ \Carbon\Carbon::parse($modifiedTime)->toIso8601String() }}">
        @endif
        <meta property="article:author" content="{{ $author }}">
        <meta property="article:section" content="Software & Technology">
    @endif

    <!-- Twitter Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ $pageCanonical }}">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ $pageOgImage }}">
    <meta name="twitter:image:alt" content="{{ $pageTitle }}">
    <meta name="twitter:site" content="@DigitalCoders">
    <meta name="twitter:creator" content="@DigitalCoders">

    <!-- Favicon Meta Tags -->
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">

    <!-- Fonts & Assets -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')

    <!-- Global Base Structured Data (JSON-LD) -->
    <script type="application/ld+json">
    {
      "{{ '@context' }}": "https://schema.org",
      "{{ '@graph' }}": [
        {
          "{{ '@type' }}": "Organization",
          "{{ '@id' }}": "https://digitalcoders.in/#organization",
          "name": "DigitalCoders",
          "url": "https://digitalcoders.in/",
          "logo": "{{ asset('images/logo.png') }}",
          "description": "DigitalCoders is a software development company in India delivering custom web applications, mobile apps, e-commerce platforms and business software solutions.",
          "contactPoint": {
            "{{ '@type' }}": "ContactPoint",
            "telephone": "+91-9198483820",
            "contactType": "customer service",
            "areaServed": "IN",
            "availableLanguage": ["English", "Hindi"]
          },
          "address": {
            "{{ '@type' }}": "PostalAddress",
            "addressLocality": "Lucknow",
            "addressCountry": "IN"
          }
        },
        {
          "{{ '@type' }}": "WebSite",
          "{{ '@id' }}": "https://digitalcoders.in/#website",
          "url": "https://digitalcoders.in/",
          "name": "DigitalCoders",
          "publisher": {
            "{{ '@id' }}": "https://digitalcoders.in/#organization"
          }
        }
      ]
    }
    </script>

    <!-- Custom Page Head / Structured Data Scripts Slot & Stack -->
    @stack('head')
    @if(!empty($schemaJson))
        <script type="application/ld+json">
        {!! is_array($schemaJson) ? json_encode($schemaJson, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) : $schemaJson !!}
        </script>
    @endif
</head>
<body class="min-h-screen flex flex-col selection:bg-blue-600 selection:text-white">
    <!-- Skip to main content link for keyboard accessibility -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:p-4 focus:bg-blue-600 focus:text-white focus:rounded-md">
        Skip to main content
    </a>

    <!-- Sticky Responsive Header -->
    <x-header />

    <!-- Main Content -->
    <main id="main-content" class="flex-grow">
        {{ $slot }}
    </main>

    <!-- Professional Footer -->
    <x-footer />
    @include('components.consultation-modal')
    <x-floating-widgets />
    @stack('scripts')
</body>
</html>
