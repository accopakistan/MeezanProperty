@props(['title' => null, 'description' => null, 'canonical' => null, 'image' => null, 'imageAlt' => null, 'noindex' => false, 'robots' => null, 'type' => 'website'])
{{--
    One place for search and social metadata.
    - noindex: private pages (dashboards, sign-in): "noindex, nofollow", no canonical.
    - robots: override for public pages that should not be indexed but whose links
      are useful to follow, e.g. "noindex, follow" for filtered searches.
    - Otherwise the page is indexable with a canonical URL (defaults to the
      current URL without query string).
--}}
@php
    // The brand suffix is left off when the title already names Meezan Property, or when it would
    // push the title past what search results show (about 60 characters).
    $fullTitle = match (true) {
        ! $title => 'Meezan Property — Homes, Plots & Commercial Property in Pakistan',
        str_contains($title, 'Meezan Property') || mb_strlen($title) > 50 => $title,
        default => $title.' | Meezan Property',
    };
    $description = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', $description ?? 'Search homes, apartments, plots and commercial property for sale and rent in Lahore, Karachi, Islamabad, Multan, Faisalabad, Quetta and Peshawar. Checked listings, verified dealers and an AI Property Finder.')), 160);
    $robots = $noindex ? 'noindex, nofollow' : ($robots ?? 'index, follow, max-image-preview:large');
    $indexable = str_starts_with($robots, 'index');
    $canonical ??= url()->current();
    $image ??= \App\Support\Seo::defaultImage();
@endphp
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $fullTitle }}</title>
<meta name="description" content="{{ $description }}">
<meta name="robots" content="{{ $robots }}">
@if ($indexable)
    <link rel="canonical" href="{{ $canonical }}">
@endif
@unless ($noindex)
    <meta property="og:site_name" content="Meezan Property">
    <meta property="og:locale" content="en_PK">
    <meta property="og:type" content="{{ $type }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $image }}">
    <meta property="og:image:alt" content="{{ $imageAlt ?? $title ?? 'Meezan Property' }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $fullTitle }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $image }}">
@endunless
@if (config('meezan.seo.google_site_verification'))
    <meta name="google-site-verification" content="{{ config('meezan.seo.google_site_verification') }}">
@endif
@if (config('meezan.seo.bing_site_verification'))
    <meta name="msvalidate.01" content="{{ config('meezan.seo.bing_site_verification') }}">
@endif
@if (\App\Http\Middleware\SecurityHeaders::gtmEnabled())
    {{-- Google Tag Manager. The nonce lets it run under the Content-Security-Policy. --}}
    <script async src="https://www.googletagmanager.com/gtm.js?id={{ config('meezan.seo.gtm_id') }}" nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}"></script>
    <script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}">
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    </script>
@endif
<meta name="theme-color" content="#321064">
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
<link rel="icon" href="{{ asset('images/logo/meezan-icon-32.png') }}" type="image/png" sizes="32x32">
<link rel="icon" href="{{ asset('images/logo/meezan-icon-192.png') }}" type="image/png" sizes="192x192">
<link rel="apple-touch-icon" href="{{ asset('images/logo/meezan-apple-touch-icon.png') }}">
<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|playfair-display:600,700&display=swap" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])
{{ $slot }}
