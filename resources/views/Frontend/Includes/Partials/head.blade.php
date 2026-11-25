@php
    $seo = cms('global.seo');
    $metaDesc = trim($__env->yieldContent('meta_description')) ?: $seo['description'];
    $pageTitle = trim($__env->yieldContent('title'));
    $fullTitle = $pageTitle ? $seo['site_title'] . ' | ' . $pageTitle : $seo['site_title'];
@endphp
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="description" content="{{ $metaDesc }}">
<meta name="keywords" content="{{ $seo['keywords'] }}">
<link rel="canonical" href="{{ url()->current() }}">
<meta name="robots" content="index, follow">
<!-- for open graph social media -->
<meta property="og:title" content="{{ $fullTitle }}">
<meta property="og:description" content="{{ $metaDesc }}">
<meta property="og:image" content="{{ cms_img($seo['og_image']) }}">
<meta property="og:url" content="{{ url()->current() }}">
<!-- for twitter sharing -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $fullTitle }}">
<meta name="twitter:description" content="{{ $metaDesc }}">
<meta name="twitter:image" content="{{ cms_img($seo['og_image']) }}">
<!-- favicon -->
<link rel="shortcut icon" type="image/x-icon" href="{{ cms_img($seo['favicon']) }}">

<title>{{ $fullTitle }}</title>
<!-- Preconnect to Google Fonts and Google Fonts Static -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<!-- Importing Google Fonts -->
<link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@200;300;400;500;600;700;800&family=Plus+Jakarta+Sans:ital,wght@0,500;0,600;0,700;1,400;1,800&display=swap" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@200;300;400;500;600;700;800&family=Plus+Jakarta+Sans:ital,wght@0,500;0,600;0,700;1,400;1,800&display=swap"></noscript>
<!-- all styles -->
<link rel="preload stylesheet" href="{{ asset_v('assets/css/plugins.min.css') }}" as="style">
<!-- fontawesome css -->
<link rel="preload stylesheet" href="{{ asset_v('assets/css/plugins/fontawesome.min.css') }}" as="style">
<link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@500;700&display=swap&text=%E0%A7%B3" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@500;700&display=swap&text=%E0%A7%B3"></noscript>
<!-- Custom css -->
<link rel="preload stylesheet" href="{{ asset_v('assets/scss/style.css') }}" as="style">
<!-- Hostixe overrides (mobile fixes, icon alignment) -->
<style>{!! file_get_contents(public_path('assets/css/custom.css')) !!}</style>