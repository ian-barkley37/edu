@extends('layouts.app')

@section('content')
    {{-- inner-page section --}}
    <section id="inner-page">
        <div class="container">
            <div class="row">
                <div class="col"><h1>{{ $getMenuName->name }}</h1></div>
            </div>
        </div>
    </section>

    {{-- pricing section --}}
    <section class="pricing py-5">
        <div class="container">

            {{-- Title --}}
            <div class="row">
                <div class="col text-center py-4">
                    <h2 class="default-title">{{ __('price_page_title') }}</h2>
                </div>
            </div>

            {{-- Session messages --}}
            @if(session('action') && session('action_message'))
                <div class="row text-center">
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-octagon"></i> {{ session('action_message') }}
                    </div>
                </div>
            @endif

            {{-- Pricing Cards --}}
            <div class="row">

                {{-- Static card for EduGPT for Schools --}}
                <div class="col-lg-4 mb-5">
                    <div class="card mb-5 mb-lg-0 h-100">
                        <div class="card-body d-flex flex-column">
                            <div class="card-price-thumb">
                                <img alt="EduGPT for Schools" title="EduGPT for Schools" src="{{ asset('public_uploads/65121417a5296.png') }}" onerror="this.src='{{ asset('img/coin-placeholder.png') }}'">
                            </div>
                            <h5 class="card-title text-muted text-uppercase text-center">EduGPT for Schools</h5>
                            <h6 class="card-price text-center">Contact for Pricing</h6>
                            <hr>
                            <ul>
                                <li>Customizable Teacher-trained Bots</li>
                                <li>Full Moderation and Watermarking</li>
                                <li>Student - AI Tutors</li>
                                <li>Configurable to School Standards</li>
                                <li>Detailed Reporting and Analytics</li>
                                <li>Unlimited Credits</li>
                            </ul>
                            <div class="package-display-prompts-vip">
                                <div class="package-wrapper-prompt">
                                    {{-- Display VIP prompts if any (to be implemented) --}}
                                </div>
                            </div>
                            <div class="d-grid mt-auto">
                                <a class="btn btn-primary text-uppercase" href="mailto:ibarkley@edugpt.com?subject=Edugpt%20Pricing%20Inquiry">Contact For Pricing</a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Dynamic cards for each credit pack --}}
                @foreach ($getCreditsPacks as $showCreditsPack)
                    <div class="col-lg-4 mb-5">
                        <div class="card mb-5 mb-lg-0 h-100">
                            <div class="card-body d-flex flex-column">
                                <div class="card-price-thumb">
                                    <img alt="{{ $showCreditsPack->name }}" title="{{ $showCreditsPack->name }}" src="{{ asset('public_uploads/'.$showCreditsPack->image) }}" onerror="this.src='{{ asset('img/coin-placeholder.png') }}'">
                                </div>
                                <h5 class="card-title text-muted text-uppercase text-center">{{ $showCreditsPack->name }}</h5>
                                <h6 class="card-price text-center">{{ $showCreditsPack->price }}</h6>
                                <hr>
                                <ul>
                                    @php
                                        $desc = json_decode($showCreditsPack->description);
                                    @endphp
                                    @foreach ($desc as $showDescription)
                                        <li>{{ $showDescription }}</li>
                                    @endforeach
                                </ul>

                                @if($config->display_prompts_packagelist)
                                    <div class="package-display-prompts-vip">
                                        <div class="package-wrapper-prompt">
                                            @isset($organized_vip_prompts[$showCreditsPack->tier])
                                                @foreach ($organized_vip_prompts[$showCreditsPack->tier] as $prompt)
                                                    <div class="package-wrapper-prompt-thumb">
                                                        <img src="{{ asset('public_uploads/'.$prompt['image']) }}" alt="{{ $prompt['name'] }}" title="{{ $prompt['name'] }}" onerror="this.src='{{ asset('img/no-image.svg') }}'">
                                                    </div>
                                                @endforeach
                                            @endisset
                                        </div>
                                    </div>
                                @endif

                                <div class="d-grid mt-auto">
                                    <button data-id="{{ $showCreditsPack->id }}" data-href="{{ url('recharge-credits') }}" class="btn btn-primary text-uppercase purchase-btn" @if($single_payment_method) data-single-payment-method="true" @endif>{{ __('price_page_btn_purchase') }}</button>
                                    <div class="payment-options d-none">
                                        @if($stripe_active)
                                            <button class="btn btn-success stripe-btn"><i class="bi bi-stripe"></i> {{ __('price_page_pay_stripe') }}</button>
                                        @endif
                                        @if($bank_deposit_active)
                                            <button class="btn btn-secondary bank-deposit-btn"><i class="bi bi-bank"></i> {{ __('price_page_pay_bank_deposit') }}</button>
                                        @endif
                                        @if($paypal_active)
                                            <button class="btn btn-primary paypal-btn"><i class="bi bi-paypal"></i> {{ __('price_page_pay_paypal') }}</button>
                                        @endif
                                        <button type="button" class="close-payment-options">{{ __('close_payment_method') }}</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
    @endforeach
            </div>
        </div>
@endsection
