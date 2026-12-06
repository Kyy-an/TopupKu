@php
    use App\Models\WebsiteSetting;
    use Illuminate\Support\Facades\Storage;

    $siteName = WebsiteSetting::getValue('site_name');
    $siteTitle = WebsiteSetting::getValue('site_title');
    $siteDescription = WebsiteSetting::getValue('site_description');

    $seoDescription = WebsiteSetting::getValue('seo_description');
    $seoImage = WebsiteSetting::getValue('seo_image');

    $favicon = WebsiteSetting::getValue('site_favicon');


    $pageDescription = filled($seoDescription)
        ? $seoDescription
        : $siteDescription;

    $faviconUrl = filled($favicon)
        ? Storage::url($favicon)
        : asset('favicon.ico');

    $seoImageUrl = filled($seoImage)
        ? Storage::url($seoImage)
        : null;
@endphp

@if (filled($pageDescription))
    <meta name="description" content="{{ $pageDescription }}">
@endif

<meta name="robots" content="index, follow">
<link rel="canonical" href="{{ url()->current() }}">

<link rel="icon" href="{{ $faviconUrl }}">
<link rel="shortcut icon" href="{{ $faviconUrl }}">

<meta property="og:type" content="website">
<meta property="og:title" content="{{ $siteTitle }}">
<meta property="og:description" content="{{ $pageDescription }}">

@if ($seoImageUrl)
    <meta property="og:image" content="{{ $seoImageUrl }}">
@endif

<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:site_name" content="{{ $siteName }}">

<meta name="twitter:card" content="{{ $seoImageUrl ? 'summary_large_image' : 'summary' }}">
<meta name="twitter:title" content="{{ $siteTitle }}">
<meta name="twitter:description" content="{{ $pageDescription }}">

@if ($seoImageUrl)
    <meta name="twitter:image" content="{{ $seoImageUrl }}">
@endif
