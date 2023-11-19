<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ defined('META_TITLE') ? META_TITLE : 'Aigency' }}</title>
    <meta name="description" content="{{ defined('META_DESCRIPTION') ? META_DESCRIPTION : 'Aigency' }}">
    @if (!is_null($seo->image_thumb))
        <meta property="og:image" content="{{ defined('OG_IMAGE') ? OG_IMAGE : asset("public_uploads/".$seo->image_thumb) }}" />
    @endif
    <meta name="theme-color" content="{{ $seoConfig['theme_color'] ?? '#000000' }}">
    <meta property="og:title" content="{{ defined('META_TITLE') ? META_TITLE : 'Aigency' }}" />
    <meta property="og:description" content="{{ defined('META_DESCRIPTION') ? META_DESCRIPTION : 'Aigency' }}" />

    <!-- Fonts and stylesheets -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <link rel="icon" type="image/x-icon" href="{{ $getTheme->image_fav ? asset('public_uploads/'.$getTheme->image_fav) : asset('favicon.ico') }}">

    {{--  @include('styles') {{-- Assuming you have a Blade file for additional styles --}}
</head>

<body class="{{ $config->force_dark_mode ?? '' }} {{ $mobile_bg ?? '' }} {{ ($bg_white ?? false) || ($embed_chat ?? false) ? 'bg-white' : '' }}">

@if($config->maintenance_mode && session('admin_id'))
    <div class="maintenance-mode">{{ __('maintenance_mode') }}</div>
@endif

@unless(isset($no_header) && $no_header)
    <header class="{{ $header_min ?? '' }}">
        <!-- header content -->
    </header>
@endunless


