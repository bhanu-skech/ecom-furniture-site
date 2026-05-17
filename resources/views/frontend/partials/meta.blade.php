@php
    $siteName = config('furniture.name');
    $defaultDesc = config('furniture.tagline') . ' — Shop beds, sofas, dining & office furniture in Rajgarh, Himachal Pradesh.';
    $pageTitle = trim($__env->yieldContent('title')) ?: $siteName;
    $metaDescription = $metaDescription ?? $defaultDesc;
    $metaKeywords = $metaKeywords ?? 'furniture, beds, sofas, dining, office furniture, Rajgarh, Himachal Pradesh, S Kumar Furniture';
    $canonical = $canonical ?? url()->current();
@endphp

<meta name="description" content="{{ Str::limit(strip_tags($metaDescription), 160) }}">
<meta name="keywords" content="{{ $metaKeywords }}">
<meta name="author" content="{{ $siteName }}">
<link rel="canonical" href="{{ $canonical }}">

<meta property="og:type" content="website">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ Str::limit(strip_tags($metaDescription), 200) }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:image" content="{{ asset('assets/images/logo.png') }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $pageTitle }}">
<meta name="twitter:description" content="{{ Str::limit(strip_tags($metaDescription), 200) }}">
