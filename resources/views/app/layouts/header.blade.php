
@php
    $seo = \App\Models\SeoSetting::first();

    $pageTitle = trim($__env->yieldContent('title'));
    $pageDescription = trim($__env->yieldContent('description'));

    $title = $pageTitle ?: ($seo->site_title ?? 'تاریخ‌نامه | مرجع مقالات و پژوهش‌های تاریخی');

    $description = $pageDescription ?: ($seo->site_description ?? 'تاریخ‌نامه؛ مرجع مقالات و پژوهش‌های تاریخی درباره ایران، اسلام و جهان.');

    $canonical = trim($__env->yieldContent('canonical')) ?: url()->current();

    $robots = trim($__env->yieldContent('robots')) ?: 'index, follow';

    $ogImage = trim($__env->yieldContent('og_image'));
@endphp

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title }}</title>

    <meta name="description" content="{{ $description }}">
    <meta name="robots" content="{{ $robots }}">

    <link rel="canonical" href="{{ $canonical }}">

    <meta property="og:site_name" content="تاریخ‌نامه">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ $canonical }}">

    @if($ogImage)
        <meta property="og:image" content="{{ $ogImage }}">
    @endif

    @if($seo && $seo->favicon)
        <link rel="icon" href="{{ asset('storage/' . $seo->favicon) }}">
        <link rel="apple-touch-icon" href="{{ asset('storage/' . $seo->favicon) }}">
    @else
        <link rel="icon" href="{{ asset('app/images/favicon.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('app/images/favicon.png') }}">
    @endif

    @stack('schema')

    <link rel="stylesheet" href="{{ asset('app/css/style.css') }}">
    <script src="{{ asset('app/js/app.js') }}" defer></script>
</head>
