@extends('layouts.app')

@section('content')
<section id="inner-page">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6"><h1 class="mb-0">{{ $getMenuName->name }}</h1></div>
            <div class="col-md-6 text-end">
                <form class="form-filter" id="categoryForm" action="">
                    <div class="col-auto">
                        <select class="form-control" id="categoryAI">
                            <option value="">{{ __('category_select_option') }}</option>
                            @foreach ($categories as $showCategories)
                                <option value="{{ url('/ai-team/' . $showCategories->slug) }}">{{ $showCategories->name }} ({{ $showCategories->amount_prompt }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary d-flex">
                            <i class="bi bi-funnel"></i>
                            <span class="d-none d-lg-block">{{ __('category_filter') }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container section-spacing">
        <div class="row">
            <div class="col text-center">
                <h2 class="default-title">{{ __('ai_team_title') }}</h2>
            </div>
        </div>

        <div class="row mt-4">
            @foreach ($prompts as $showPrompts)
                <div class="col-lg-3 col-md-4">
                    <div class="card-ai {{ $theme_skin['ai_card_style'] ?? '' }} d-grid">
                        @include('components.vip_card', ['prompt' => $showPrompts])
                        <div class="card-ai-image">
                            <a href="{{ url('/chat/' . $showPrompts->slug) }}">
                                <img loading="lazy" src="{{ asset('public_uploads/' . $showPrompts->image) }}"
                                     onerror="this.src='{{ asset('/img/no-image.svg') }}'"
                                     alt="{{ $showPrompts->name }}" title="{{ $showPrompts->name }}">
                            </a>
                        </div>
                        <div class="card-ai-bottom">
                            <div class="card-ai-name"><h3>{{ $showPrompts->name }}</h3></div>
                            <div class="card-ai-job"><span>{{ $showPrompts->expert }}</span></div>
                            <a href="{{ url('/chat/' . $showPrompts->slug) }}">
                                <span class="btn btn-primary btn-md start-chat">
                                    <i class="bi bi-chat"></i> {{ __('chat_now') }}
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
<!-- End of the AI Team Section -->
@endsection
