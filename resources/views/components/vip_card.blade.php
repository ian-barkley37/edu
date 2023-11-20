{{-- resources/views/components/vip_card.blade.php --}}

@php
    $vipCheckResult = auth()->check()
        ? $prompt->checkLoggedInVipStatus($prompt->id)
        : $prompt->checkLoggedOutVipStatus($prompt->id);

@endphp

@if($vipCheckResult)
    <div class="card-vip">
        <img src="{{ asset('img/icon-vip.svg') }}" alt="{{ __('messages.vip_label') }}" title="{{ __('messages.vip_label') }}">
        <span>{{ __('messages.vip_label') }}</span>
    </div>
@endif
