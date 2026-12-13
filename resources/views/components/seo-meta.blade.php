@props([
    'title' => null,
    'description' => null,
    'ogImage' => null,
    'ogType' => 'website',
    'canonical' => null,
    'robots' => 'index, follow',
])

@php
    $defaultTitle = 'PusatGTA6.id — Portal Berita, Lore, Forum, Mod & Peta GTA 6 Indonesia';
    $resolvedTitle = $title ? (str_contains($title, 'PusatGTA6.id') ? $title : $title.' — PusatGTA6.id') : $defaultTitle;
    $resolvedDescription = \Illuminate\Support\Str::limit(
        trim(preg_replace('/\s+/', ' ', strip_tags($description ?: 'Portal komunitas GTA 6 berbahasa Indonesia: berita terbaru, ensiklopedia lore Leonida, panduan misi, kode cheat, forum tanya jawab, kurasi mod aman, galeri fan art, dan peta interaktif.'))),
        160
    );
    $resolvedCanonical = $canonical ?: url()->current();
    $resolvedOgImage = $ogImage ?: asset('images/og-default.jpg');
    if (! str_starts_with($resolvedOgImage, 'http://') && ! str_starts_with($resolvedOgImage, 'https://')) {
        $resolvedOgImage = url($resolvedOgImage);
    }
@endphp

<title>{{ $resolvedTitle }}</title>
<meta name="description" content="{{ $resolvedDescription }}">
<meta name="robots" content="{{ $robots }}">
<link rel="canonical" href="{{ $resolvedCanonical }}">

<meta property="og:locale" content="id_ID">
<meta property="og:type" content="{{ $ogType }}">
<meta property="og:site_name" content="PusatGTA6.id">
<meta property="og:title" content="{{ $resolvedTitle }}">
<meta property="og:description" content="{{ $resolvedDescription }}">
<meta property="og:url" content="{{ $resolvedCanonical }}">
<meta property="og:image" content="{{ $resolvedOgImage }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $resolvedTitle }}">
<meta name="twitter:description" content="{{ $resolvedDescription }}">
<meta name="twitter:image" content="{{ $resolvedOgImage }}">
