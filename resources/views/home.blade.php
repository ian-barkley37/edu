@extends('layouts.app')

@section('content')
    <!-- Start of the Hero Section -->
    <!-- Start of the Hero Section -->
    <section id="hero" class="align-items-center hide-section" style="background: url({{ asset('public_uploads/'.$theme->image_hero_background) }});">
        <!-- Hero Content -->
        <div class="container">
            <div class="row align-items-center">
                <!-- Hero Text -->
                <div class="col-lg-6 col-md-12">
                    <h1>{!! __('messages.main_title') !!}</h1>
                    <p class="translate-sub-title">{!! __('messages.sub_title') !!}</p>
                    <a href="#ai-team" class="btn btn-lg translate-button-header-cta">{{ __('messages.button_header_cta') }}</a>
                </div>
                <!-- Hero Image -->
                <div class="col-lg-6 col-md-12 d-flex justify-content-lg-end justify-content-md-center justify-content-sm-center hero-call-action-img">
                    <img src="{{ asset('public_uploads/'.$theme->image_hero) }}" alt="{{ __('messages.company_name') }}" title="{{ __('messages.company_name') }}">
                </div>
            </div>
        </div>
    </section>

    <!-- Start of the AI Team Section -->
    <section id="ai-team">
        <div class="container section-spacing">
            <div class="row">
                <!-- AI Team Title -->
                <div class="col text-center">
                    <h2 class="default-title">{{ __('messages.body_title_cta') }}</h2>
                </div>
            </div>

            <div class="row">
                <!-- AI Team Subtitle -->
                <div class="col text-center">
                    <p>{{ __('messages.body_sub_title') }}</p>
                </div>
            </div>

            <div class="row relative mt-3">
                @php
                    $showLimit = $config->display_home_ai_number;
                    $count = 0;
                @endphp

                @foreach ($getPrompts as $showPrompts)
                    @php
                        if ($count >= $showLimit && !$config->display_load_more_button) break;
                        $extraCardClass = ($count >= $showLimit && $config->display_load_more_button) ? 'hidden-card' : '';
                    @endphp

                    <div class="col-lg-3 col-md-4 {{ $extraCardClass }}">
                        <div class="card-ai {{ $theme_skin['ai_card_style'] ?? '' }} d-grid">
                            @include('components.vip_card', ['prompt' => $showPrompts])
                            <div class="card-ai-image">
                                <a href="{{ url('/chat/'.$showPrompts->slug) }}">
                                    <img src="{{ $count < $showLimit ? asset('public_uploads/'.$showPrompts->image) : '' }}" data-src="{{ $count >= $showLimit ? asset('public_uploads/'.$showPrompts->image) : '' }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('img/no-image.svg') }}'" alt="{{ $showPrompts->name }}" title="{{ $showPrompts->name }}">
                                </a>
                            </div>
                            <div class="card-ai-bottom">
                                <div class="card-ai-name">
                                    <h3>{{ $showPrompts->name }}</h3>
                                </div>
                                <div class="card-ai-job">
                                    <span>{{ $showPrompts->expert }}</span>
                                </div>
                                <a href="{{ url('/chat/'.$showPrompts->slug) }}">
                                    <span class="btn btn-primary btn-md start-chat"><i class="bi bi-chat"></i> {{ __('messages.chat_now') }}</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    @php $count++; @endphp
                @endforeach

                @if($config->display_load_more_button && $count > $showLimit)
                    <div class="col-12 text-center mt-2">
                        <button id="showAll" class="btn btn-lg btn-dark"><i class="bi bi-arrow-clockwise"></i> {{ __('messages.ai_show_more_button') }}</button>
                    </div>
                @endif
            </div>

            @if($config->display_categories_home)
                <div class="row mt-5">
                    <hr>
                    <h3 class="title-default text-center mb-3 mt-4">{{ __('messages.category_home_label') }}</h3>
                    <div class="col-12 pb-2 pt-2">
                        <div class="wrapper-category">
                            @foreach ($getCategories as $showCategories)
                                @php
                                    $categoryLink = url('/ai-team/'.$showCategories->slug);
                                    $categoryName = $showCategories->name;
                                @endphp
                                <div class="wrapper-category-item">
                                    <a href="{{ $categoryLink }}" class="nav-link">
                                        <img src="{{ asset('public_uploads/'.$showCategories->image) }}" alt="{{ $categoryName }}" title="{{ $categoryName }}" onerror="this.src='https://placehold.co/150x150'">
                                        <span>{{ $categoryName }}</span>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </section>
    <!-- End of the AI Team Section -->
@endsection
