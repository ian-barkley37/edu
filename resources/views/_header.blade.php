<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ defined('META_TITLE') ? META_TITLE : 'Aigency' }}</title>
    <meta name="description" content="{{ defined('META_DESCRIPTION') ? META_DESCRIPTION : $theme->company_name }}">
    @if (!is_null($seo->image_thumb))
        <meta property="og:image" content="{{ defined('OG_IMAGE') ? OG_IMAGE : asset("public_uploads/".$seo->image_thumb) }}" />
    @endif
    <meta name="theme-color" content="{{ $seoConfig['theme_color'] ?? '#000000' }}">
    <meta property="og:title" content="{{ defined('META_TITLE') ? META_TITLE : $theme->company_name }}" />
    <meta property="og:description" content="{{ defined('META_DESCRIPTION') ? META_DESCRIPTION : $theme->company_name }}" />

    <!-- Fonts and stylesheets -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <script>
    window.Laravel = {
        csrfToken: '{{ csrf_token() }}',
        user: @json(auth()->user())
    };
    </script>
    
    <script src="//{{ request()->getHost() }}:6001/socket.io/socket.io.js"></script>

    <link rel="icon" type="image/x-icon" href="{{ $theme->image_fav ? asset('public_uploads/'.$theme->image_fav) : asset('favicon.ico') }}">

    @include('_styles') {{-- Assuming you have a Blade file for additional styles --}}
</head>




