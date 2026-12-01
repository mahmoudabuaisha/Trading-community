<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b0a08">
    @php($seoTitle = 'SN Tasks | منصة تنظيم المهام والأهداف وتطوير الذات من SN TRADE')
    @php($seoDescription = 'SN Tasks من SN TRADE: نظّم مهامك اليومية والأسبوعية، تابع أهدافك وعاداتك، ركّز بجلسات تركيز، تعلّم بالدروس واكسب النقاط والألقاب. أهداف أكبر .. حياة أفضل.')
    {{-- Only the public pages are for search engines; the members' space stays out of results. --}}
    @php($private = request()->is('app', 'app/*', 'reset-password/*'))
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="keywords" content="SN Tasks, SN TRADE, sntasks, تنظيم المهام, إدارة الوقت, تتبع العادات, الأهداف, تطوير الذات, جلسات التركيز, تعلم التداول">
    <meta name="robots" content="{{ $private ? 'noindex, nofollow' : 'index, follow, max-image-preview:large' }}">
    <link rel="canonical" href="{{ url(request()->is('privacy') ? '/privacy' : '/') }}">
    @if (config('services.google.site_verification'))
        <meta name="google-site-verification" content="{{ config('services.google.site_verification') }}">
    @endif
    <title>{{ $seoTitle }}</title>

    <link rel="icon" href="/favicon.ico" sizes="48x48">
    <link rel="icon" type="image/png" sizes="192x192" href="/images/icon-192.png">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    {{-- Cover shown when the link is shared (WhatsApp, Telegram, X, Facebook). --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="SN Tasks">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:locale" content="ar_AR">
    <meta property="og:locale:alternate" content="en_US">
    <meta property="og:locale:alternate" content="fr_FR">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ url('/images/sn-tasks-social.jpg') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ url('/images/sn-tasks-social.jpg') }}">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">

    {{-- Who and what the site is, for Google's results (name, logo, social accounts). --}}
    @unless ($private)
        <script type="application/ld+json">{!! json_encode([
            '@context' => 'https://schema.org',
            '@graph' => [
                ['@type' => 'Organization', '@id' => url('/').'#org', 'name' => 'SN TRADE', 'alternateName' => 'SN Tasks', 'url' => url('/'), 'logo' => url('/images/icon-192.png'), 'sameAs' => array_column(\App\Http\Controllers\OfficialLinksController::links(), 'url')],
                ['@type' => 'WebSite', '@id' => url('/').'#site', 'name' => 'SN Tasks', 'alternateName' => ['SNTasks', 'sntasks'], 'url' => url('/'), 'inLanguage' => ['ar', 'en', 'fr'], 'publisher' => ['@id' => url('/').'#org']],
                ['@type' => 'WebApplication', 'name' => 'SN Tasks', 'url' => url('/'), 'applicationCategory' => 'ProductivityApplication', 'operatingSystem' => 'Web, Android, iOS', 'description' => $seoDescription, 'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'], 'publisher' => ['@id' => url('/').'#org']],
            ],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
    @endunless

    @php($adsense = config('services.adsense.client'))
    {{-- Google AdSense: the account tag lets Google verify the site; the script loads only when ads are switched on in the admin center, and never for subscribers or staff. --}}
    @if ($adsense)
        <meta name="google-adsense-account" content="{{ $adsense }}">
    @endif
    @if ($adsense && \App\Http\Controllers\AdsController::settings()['enabled'] && ! auth()->user()?->hasActiveSubscription() && ! auth()->user()?->isStaff())
        <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client={{ urlencode($adsense) }}" crossorigin="anonymous"></script>
    @endif

    @vite(['resources/js/main.ts'])
</head>
<body>
    <div id="app"></div>
</body>
</html>
